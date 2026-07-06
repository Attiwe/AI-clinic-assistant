<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Show profile edit form.
     */
    public function edit()
    {
        $provider = Auth::guard('service_provider')->user();

        return view('service-provider.profile.edit', compact('provider'));
    }

    /**
     * Update profile details.
     */
    public function update(Request $request)
    {
        $provider = Auth::guard('service_provider')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:100',
            'logo' => 'nullable|image|max:2048', // 2MB limit
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        $updateData = [
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'license_number' => $validated['license_number'] ?? null,
        ];

        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($provider->logo) {
                Storage::disk('public')->delete($provider->logo);
            }
            $logoPath = $request->file('logo')->store('provider-logos', 'public');
            $updateData['logo'] = $logoPath;
        }

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $provider->update($updateData);

        return redirect()->route('service-provider.profile.edit')
            ->with('success', 'تم تحديث الملف الشخصي للمركز بنجاح.');
    }
}
