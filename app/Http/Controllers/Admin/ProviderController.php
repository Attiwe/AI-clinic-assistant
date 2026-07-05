<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProviderType;
use App\Http\Controllers\Controller;
use App\Models\MedicalProvider;
use App\Services\MedicalProviderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function __construct(
        private MedicalProviderService $providerService,
    ) {}

    public function index(Request $request): View
    {
        $query = MedicalProvider::query();

        if ($request->filled('type')) {
            $type = ProviderType::tryFrom($request->type);
            if ($type) {
                $query->byType($type);
            }
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'active' => $query->where('is_active', true),
                'inactive' => $query->where('is_active', false),
                'verified' => $query->where('is_verified', true),
                'unverified' => $query->where('is_verified', false),
                default => null,
            };
        }

        $providers = $query->latest()->paginate(15);
        $providerTypes = ProviderType::cases();

        return view('admin.providers.index', compact('providers', 'providerTypes'));
    }

    public function create(): View
    {
        $providerTypes = ProviderType::cases();

        return view('admin.providers.create', compact('providerTypes'));
    }

    public function store(Request $request): RedirectResponse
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
            'is_verified' => ['boolean'],
        ]);

        $validated['is_active'] = true;
        if ($request->boolean('is_verified')) {
            $validated['verified_at'] = now();
        }

        $this->providerService->createProvider($validated);

        return redirect()->route('admin.providers.index')
            ->with('success', 'تم إنشاء مزود الخدمة بنجاح.');
    }

    public function show(MedicalProvider $provider): View
    {
        $provider->load(['serviceCatalog', 'serviceRequests' => fn ($q) => $q->withoutGlobalScopes()->latest()->take(10)]);

        return view('admin.providers.show', compact('provider'));
    }

    public function edit(MedicalProvider $provider): View
    {
        $providerTypes = ProviderType::cases();

        return view('admin.providers.edit', compact('provider', 'providerTypes'));
    }

    public function update(Request $request, MedicalProvider $provider): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'string'],
            'email' => ['required', 'email', "unique:medical_providers,email,{$provider->id}"],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'license_number' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:2000'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
        ]);

        $this->providerService->updateProvider($provider, $validated);

        return redirect()->route('admin.providers.index')
            ->with('success', 'تم تحديث مزود الخدمة بنجاح.');
    }

    public function destroy(MedicalProvider $provider): RedirectResponse
    {
        $provider->delete();

        return redirect()->route('admin.providers.index')
            ->with('success', 'تم حذف مزود الخدمة بنجاح.');
    }

    public function verify(MedicalProvider $provider): RedirectResponse
    {
        $this->providerService->verifyProvider($provider);

        return redirect()->route('admin.providers.index')
            ->with('success', 'تم التحقق من مزود الخدمة بنجاح.');
    }

    public function suspend(MedicalProvider $provider): RedirectResponse
    {
        $this->providerService->suspendProvider($provider);

        return redirect()->route('admin.providers.index')
            ->with('success', 'تم تعطيل مزود الخدمة.');
    }
}
