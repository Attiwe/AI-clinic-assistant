<?php

namespace App\Http\Controllers;

use App\Models\ProviderType;
use App\Models\ServiceProvider;
use App\Services\SubscriptionLimitService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class DoctorServiceProviderController extends Controller
{
    /**
     * Display a listing of the service providers and the creation form.
     */
    public function index()
    {
        Gate::authorize('viewAny', ServiceProvider::class);

        $doctor = current_doctor();
        $serviceProviders = ServiceProvider::with('providerType')->orderBy('name', 'asc')->paginate(10);
        $providerTypes = ProviderType::active()->orderBy('sort_order', 'asc')->get();

        $limitService = app(SubscriptionLimitService::class);
        $maxServiceProviders = $doctor ? $limitService->maxMedicalCenters($doctor) : 0;
        $limitReached = $doctor ? ! $limitService->canAddMedicalCenter($doctor) : true;

        return view('settings.service-providers.index', compact(
            'serviceProviders',
            'providerTypes',
            'maxServiceProviders',
            'limitReached'
        ));
    }

    /**
     * Store a newly created service provider in storage.
     */
    public function store(Request $request)
    {
        if (Gate::denies('create', ServiceProvider::class)) {
            $doctor = current_doctor();
            $limitService = app(SubscriptionLimitService::class);
            $max = $doctor ? $limitService->maxMedicalCenters($doctor) : 0;
            if ($max !== null) {
                return redirect()->route('settings.service-providers.index')
                    ->with('error', 'لقد وصلت إلى الحد الأقصى لعدد مراكز الأشعة/المختبرات المتصلة المسموح بها في اشتراكك.');
            }
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:service_providers,email',
            'password' => 'required|string|min:6',
            'provider_type_id' => 'required|exists:provider_types,id',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $serviceProvider = ServiceProvider::create([
            'doctor_id' => current_actor_doctor_id(),
            'provider_type_id' => $validated['provider_type_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'details' => [],
        ]);

        $loginUrl = route('service-provider.login');

        return redirect()->route('settings.service-providers.index')
            ->with('success', 'تم إنشاء حساب مقدم الخدمة بنجاح.')
            ->with('created_service_provider', [
                'name' => $serviceProvider->name,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'login_url' => $loginUrl,
            ]);
    }

    /**
     * Remove the specified service provider from storage.
     */
    public function destroy(ServiceProvider $serviceProvider)
    {
        Gate::authorize('delete', $serviceProvider);

        $serviceProvider->delete();

        return redirect()->route('settings.service-providers.index')
            ->with('success', 'تم إزالة مقدم الخدمة بنجاح.');
    }

    /**
     * Save the default service providers for the authenticated doctor.
     */
    public function saveDefault(Request $request)
    {
        $validated = $request->validate([
            'default_service_provider_ids' => 'nullable|array',
            'default_service_provider_ids.*' => 'exists:service_providers,id',
        ]);

        current_doctor()?->update([
            'default_service_provider_ids' => $validated['default_service_provider_ids'] ?? [],
        ]);

        return redirect()->route('settings.service-providers.index')
            ->with('success', 'تم حفظ مقدمي الخدمة الافتراضيين بنجاح.');
    }
}
