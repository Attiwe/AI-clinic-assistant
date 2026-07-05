<?php

namespace App\Http\Controllers;

use App\Models\Pharmacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;

class DoctorPharmacyController extends Controller
{
    /**
     * Display a listing of the pharmacies and the creation form.
     */
    public function index()
    {
        Gate::authorize('viewAny', Pharmacy::class);

        $doctor = auth()->user();
        $pharmacies = Pharmacy::orderBy('name', 'asc')->paginate(10);
        $maxPharmacies = $doctor->maxPharmacies();
        $pharmaciesCount = Pharmacy::withoutGlobalScopes()->where('doctor_id', $doctor->id)->count();
        $limitReached = $maxPharmacies !== null && $pharmaciesCount >= $maxPharmacies;

        return view('settings.pharmacies.index', compact('pharmacies', 'maxPharmacies', 'limitReached'));
    }

    /**
     * Store a newly created pharmacy in storage.
     */
    public function store(Request $request)
    {
        if (Gate::denies('create', Pharmacy::class)) {
            $doctor = auth()->user();
            $max = $doctor->maxPharmacies();
            if ($max !== null) {
                return redirect()->route('settings.pharmacies.index')
                    ->with('error', "عذراً، لقد وصلت للحد الأقصى المسموح به للباقة الحالية وهو {$max} صيدلية فقط. يرجى ترقية اشتراكك لإضافة المزيد.");
            }
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:pharmacies,email',
            'password' => 'required|string|min:6',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $pharmacy = Pharmacy::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'address' => $validated['address'] ?? null,
            'phone' => $validated['phone'] ?? null,
            'details' => [],
        ]);

        // Auto-link the newly created pharmacy to the doctor's defaults
        $doctor = auth()->user();
        $defaults = $doctor->default_pharmacy_ids ?? [];
        if (! in_array($pharmacy->id, $defaults)) {
            $defaults[] = $pharmacy->id;
            $doctor->update(['default_pharmacy_ids' => $defaults]);
        }

        $loginUrl = route('pharmacy.login');

        // Store the details in session to display the sharing details box on the next load
        return redirect()->route('settings.pharmacies.index')
            ->with('success', 'تم إنشاء حساب الصيدلية بنجاح.')
            ->with('created_pharmacy', [
                'name' => $pharmacy->name,
                'email' => $validated['email'],
                'password' => $validated['password'],
                'login_url' => $loginUrl,
            ]);
    }

    public function destroy(Pharmacy $pharmacy)
    {
        Gate::authorize('delete', $pharmacy);

        $pharmacyId = $pharmacy->id;
        $pharmacy->delete();

        // Clean up from doctor's defaults
        $doctor = auth()->user();
        $defaults = $doctor->default_pharmacy_ids ?? [];
        if (in_array($pharmacyId, $defaults)) {
            $defaults = array_values(array_filter($defaults, fn ($id) => $id != $pharmacyId));
            $doctor->update(['default_pharmacy_ids' => $defaults]);
        }

        return redirect()->route('settings.pharmacies.index')
            ->with('success', 'تم إزالة الصيدلية بنجاح.');
    }

    /**
     * Save the default pharmacies for the authenticated doctor.
     */
    public function saveDefault(Request $request)
    {
        $validated = $request->validate([
            'default_pharmacy_ids' => 'nullable|array',
            'default_pharmacy_ids.*' => 'exists:pharmacies,id',
        ]);

        auth()->user()->update([
            'default_pharmacy_ids' => $validated['default_pharmacy_ids'] ?? [],
        ]);

        return redirect()->route('settings.pharmacies.index')
            ->with('success', 'تم حفظ الصيدليات الافتراضية بنجاح.');
    }
}
