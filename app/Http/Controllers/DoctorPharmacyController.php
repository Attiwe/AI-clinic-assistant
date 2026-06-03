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

        $pharmacies = Pharmacy::orderBy('name', 'asc')->paginate(10);

        return view('settings.pharmacies.index', compact('pharmacies'));
    }

    /**
     * Store a newly created pharmacy in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Pharmacy::class);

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
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'details' => [],
        ]);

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

    /**
     * Remove the specified pharmacy from storage.
     */
    public function destroy(Pharmacy $pharmacy)
    {
        Gate::authorize('delete', $pharmacy);

        $pharmacy->delete();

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
