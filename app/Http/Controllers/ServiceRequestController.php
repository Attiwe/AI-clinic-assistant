<?php

namespace App\Http\Controllers;

use App\DTOs\ServiceRequestDTO;
use App\Enums\ProviderType;
use App\Enums\ServiceRequestUrgency;
use App\Http\Requests\StoreServiceRequestRequest;
use App\Http\Requests\UpdateServiceRequestRequest;
use App\Models\MedicalProvider;
use App\Models\Patient;
use App\Models\ServiceRequest;
use App\Models\ServiceRequestFile;
use App\Repositories\ServiceRequestRepository;
use App\Services\MedicalProviderService;
use App\Services\ServiceRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ServiceRequestController extends Controller
{
    public function __construct(
        private ServiceRequestService $serviceRequestService,
        private ServiceRequestRepository $repository,
        private MedicalProviderService $providerService,
    ) {}

    public function index(Request $request): View
    {
        $doctor = auth()->user();
        $stats = $this->repository->getStatsForDoctor($doctor->id);
        $serviceRequests = $this->repository->getForDoctor($doctor->id, $request->all());

        return view('service-requests.index', compact('serviceRequests', 'stats'));
    }

    public function providersDirectory(Request $request): View
    {
        $doctor = auth()->user();
        $query = MedicalProvider::active()->verified();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('type')) {
            $type = ProviderType::tryFrom($request->type);
            if ($type) {
                $query->byType($type);
            }
        }

        $providers = $query->with('serviceCatalog')->latest()->paginate(12);
        $providerTypes = ProviderType::cases();

        return view('service-requests.providers', compact('providers', 'providerTypes', 'doctor'));
    }

    public function createProvider(): View
    {
        $providerTypes = ProviderType::cases();

        return view('service-requests.create-provider', compact('providerTypes'));
    }

    public function storeProvider(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:medical_providers,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'يجب إدخال اسم مزود الخدمة.',
            'email.required' => 'يجب إدخال البريد الإلكتروني.',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل لمزود آخر.',
            'password.required' => 'يجب إدخال كلمة المرور.',
            'password.min' => 'يجب ألا تقل كلمة المرور عن 8 أحرف.',
            'phone.required' => 'يجب إدخال رقم الهاتف.',
        ]);

        $validated['is_active'] = true;
        $validated['is_verified'] = true;
        $validated['verified_at'] = now();
        $validated['doctor_id'] = auth()->id();
        $validated['branch_id'] = current_branch_id();

        $provider = $this->providerService->createProvider($validated);

        // Auto-favorite the new provider for the doctor who created it
        auth()->user()->favoriteProviders()->attach($provider->id);

        $loginUrl = route('provider.login');

        return redirect()->route('service-requests.providers.directory')
            ->with('success', 'تم تسجيل وتوثيق مزود الخدمة بنجاح وإضافته إلى مفضلتك.')
            ->with('created_provider', [
                'name' => $provider->name,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'login_url' => $loginUrl,
            ]);
    }

    public function showProvider(MedicalProvider $provider): View
    {
        $provider->load('serviceCatalog');

        return view('service-requests.show-provider', compact('provider'));
    }

    public function editProvider(MedicalProvider $provider): View
    {
        if ($provider->doctor_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بتعديل بيانات مزود الخدمة هذا.');
        }

        $providerTypes = ProviderType::cases();

        return view('service-requests.edit-provider', compact('provider', 'providerTypes'));
    }

    public function updateProvider(Request $request, MedicalProvider $provider): RedirectResponse
    {
        if ($provider->doctor_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بتعديل بيانات مزود الخدمة هذا.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'email' => ['required', 'email', 'unique:medical_providers,email,'.$provider->id],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        $this->providerService->updateProvider($provider, $validated);

        return redirect()->route('service-requests.providers.directory')
            ->with('success', 'تم تحديث بيانات مزود الخدمة بنجاح.');
    }

    public function toggleActiveProvider(MedicalProvider $provider): RedirectResponse
    {
        if ($provider->doctor_id !== auth()->id()) {
            abort(403, 'غير مصرح لك بتعديل حالة مزود الخدمة هذا.');
        }

        $provider->update(['is_active' => ! $provider->is_active]);

        $message = $provider->is_active ? 'تم تفعيل مزود الخدمة بنجاح.' : 'تم تعطيل مزود الخدمة بنجاح.';

        return redirect()->route('service-requests.providers.directory')
            ->with('success', $message);
    }

    public function create(Request $request): View
    {
        $doctor = auth()->user();
        $patients = Patient::where('doctor_id', $doctor->id)->orderBy('name')->get();
        $providers = MedicalProvider::active()->verified()->get();
        $providerTypes = ProviderType::cases();
        $urgencyLevels = ServiceRequestUrgency::cases();

        $selectedPatient = null;
        if ($request->has('patient_id')) {
            $selectedPatient = Patient::where('doctor_id', $doctor->id)->find($request->patient_id);
        }

        return view('service-requests.create', compact(
            'patients',
            'providers',
            'providerTypes',
            'urgencyLevels',
            'selectedPatient',
        ));
    }

    public function store(StoreServiceRequestRequest $request): RedirectResponse
    {
        $dto = ServiceRequestDTO::fromArray($request->validated());
        $serviceRequest = $this->serviceRequestService->createRequest($dto);

        if ($request->boolean('send_immediately')) {
            $this->serviceRequestService->sendRequest($serviceRequest);

            return redirect()->route('service-requests.show', $serviceRequest)
                ->with('success', 'تم إنشاء وإرسال طلب الخدمة بنجاح.');
        }

        return redirect()->route('service-requests.show', $serviceRequest)
            ->with('success', 'تم إنشاء طلب الخدمة كمسودة.');
    }

    public function show(ServiceRequest $serviceRequest): View
    {
        Gate::authorize('view', $serviceRequest);

        $serviceRequest->load([
            'patient',
            'provider',
            'appointment',
            'catalogItem',
            'files',
            'statusHistory',
        ]);

        return view('service-requests.show', compact('serviceRequest'));
    }

    public function edit(ServiceRequest $serviceRequest): View
    {
        Gate::authorize('update', $serviceRequest);

        $doctor = auth()->user();
        $patients = Patient::where('doctor_id', $doctor->id)->orderBy('name')->get();
        $providers = MedicalProvider::active()->verified()->get();
        $urgencyLevels = ServiceRequestUrgency::cases();

        return view('service-requests.edit', compact('serviceRequest', 'patients', 'providers', 'urgencyLevels'));
    }

    public function update(UpdateServiceRequestRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('update', $serviceRequest);

        $this->serviceRequestService->updateDraft($serviceRequest, $request->validated());

        return redirect()->route('service-requests.show', $serviceRequest)
            ->with('success', 'تم تحديث طلب الخدمة بنجاح.');
    }

    public function destroy(ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('delete', $serviceRequest);

        $serviceRequest->delete();

        return redirect()->route('service-requests.index')
            ->with('success', 'تم حذف طلب الخدمة بنجاح.');
    }

    public function send(ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('send', $serviceRequest);

        $this->serviceRequestService->sendRequest($serviceRequest);

        return redirect()->route('service-requests.show', $serviceRequest)
            ->with('success', 'تم إرسال طلب الخدمة بنجاح إلى مزود الخدمة.');
    }

    public function cancel(Request $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('cancel', $serviceRequest);

        $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:500'],
        ]);

        $this->serviceRequestService->cancelRequest($serviceRequest, $request->cancellation_reason);

        return redirect()->route('service-requests.show', $serviceRequest)
            ->with('success', 'تم إلغاء طلب الخدمة بنجاح.');
    }

    public function downloadFile(ServiceRequestFile $file): StreamedResponse
    {
        $serviceRequest = $file->serviceRequest;
        Gate::authorize('downloadFiles', $serviceRequest);

        return Storage::disk('local')->download($file->file_path, $file->original_name);
    }

    public function searchProviders(Request $request): JsonResponse
    {
        $providers = $this->providerService->searchProviders(
            type: $request->type,
            city: $request->city,
            query: $request->q,
            perPage: 20,
        );

        return response()->json([
            'providers' => $providers->map(fn (MedicalProvider $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'type' => $p->type->value,
                'type_label' => $p->type->label(),
                'city' => $p->city,
                'phone' => $p->phone,
            ]),
        ]);
    }

    public function toggleFavorite(MedicalProvider $provider): JsonResponse
    {
        $doctor = auth()->user();

        if ($doctor->favoriteProviders()->where('provider_id', $provider->id)->exists()) {
            $doctor->favoriteProviders()->detach($provider->id);

            return response()->json(['favorited' => false]);
        }

        $doctor->favoriteProviders()->attach($provider->id);

        return response()->json(['favorited' => true]);
    }

    public function getProviderCatalog(MedicalProvider $provider): JsonResponse
    {
        $catalog = $this->providerService->getProviderCatalog($provider);

        return response()->json([
            'catalog' => $catalog->map(fn ($item) => [
                'id' => $item->id,
                'code' => $item->code,
                'name' => $item->name,
                'category' => $item->category,
                'price' => $item->price,
                'turnaround_hours' => $item->turnaround_hours,
            ]),
        ]);
    }
}
