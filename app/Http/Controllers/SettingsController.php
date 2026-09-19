<?php

namespace App\Http\Controllers;

use App\Traits\HasWorkingHours;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $user = auth()->user();
        $branches = $user->branches()->where('is_active', true)->get();

        return view('settings.edit', compact('user', 'branches'));
    }

    public function editPassword(): View
    {
        return view('settings.password', ['user' => auth()->user()]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'current_password.required' => 'حقل كلمة المرور الحالية مطلوب.',
            'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
            'password.required' => 'حقل كلمة المرور الجديدة مطلوب.',
            'password.confirmed' => 'تأكيد كلمة المرور الجديدة غير متطابق.',
        ], [
            'current_password' => 'كلمة المرور الحالية',
            'password' => 'كلمة المرور الجديدة',
        ]);

        auth()->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'clinic_name' => 'required|string|max:255',
            'clinic_address' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'doctor_phone' => 'nullable|string|max:20',
            'whatsapp_phone_number_id' => 'nullable|string',
            'whatsapp_access_token' => 'nullable|string',
            'working_hours' => 'nullable|array',
            'reminder_minutes_before' => 'required|integer|min:1|max:4320',
            'appointment_duration_minutes' => 'required|integer|min:5|max:120',
            'follow_up_duration_days' => 'nullable|integer|min:1|max:90',
            'online_booking_enabled' => 'nullable|boolean',
            'clinic_working_hours_text' => 'nullable|string|max:255',
        ]);

        $validated['online_booking_enabled'] = $request->boolean('online_booking_enabled');

        if ($request->input('whatsapp_access_token') === '********') {
            unset($validated['whatsapp_access_token']);
        }

        $doctor = auth()->user();

        // Update working hours for each branch individually
        if (isset($validated['working_hours'])) {
            foreach ($validated['working_hours'] as $branchId => $hoursData) {
                $branch = $doctor->branches()->find($branchId);
                if ($branch) {
                    $transformedHours = HasWorkingHours::transformWorkingHours($hoursData);
                    $branch->update(['working_hours' => $transformedHours]);

                    // Update doctor's own working_hours if it is the default branch for profile consistency
                    if ($branch->is_default) {
                        $doctor->working_hours = $transformedHours;
                    }
                }
            }
            unset($validated['working_hours']);
        }

        $doctor->update($validated);

        // Sync name, address, and phone details to the default branch
        $defaultBranch = $doctor->branches()->where('is_default', true)->first();
        if ($defaultBranch) {
            $defaultBranch->update([
                'name' => $validated['clinic_name'] ?? $defaultBranch->name,
                'address' => $validated['clinic_address'] ?? $defaultBranch->address,
                'phone' => $validated['phone'] ?? $defaultBranch->phone,
            ]);
        }

        return back()->with('success', 'تم تحديث الإعدادات بنجاح.');
    }

    /**
     * Download the doctor's booking QR Code as an SVG image.
     */
    public function downloadQrCode(Request $request): Response
    {
        $doctor = auth()->user();
        if (! $doctor->booking_slug) {
            abort(404);
        }

        $bookingUrl = url('/book/'.$doctor->booking_slug);

        $qrCode = QrCode::format('svg')
            ->size(400)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($bookingUrl);

        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="clinic-qr-code.svg"');
    }

    /**
     * Display a print-friendly page for the QR Code.
     */
    public function printQrCode(Request $request): View
    {
        $doctor = auth()->user();
        if (! $doctor->booking_slug) {
            abort(404);
        }

        $bookingUrl = url('/book/'.$doctor->booking_slug);

        return view('settings.qr-print', compact('doctor', 'bookingUrl'));
    }

    /**
     * Generate the raw QR Code SVG image.
     */
    public function qrCodeImage(Request $request): Response
    {
        $doctor = auth()->user();
        if (! $doctor->booking_slug) {
            abort(404);
        }

        $bookingUrl = url('/book/'.$doctor->booking_slug);

        $qrCode = QrCode::format('svg')
            ->size(400)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($bookingUrl);

        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml');
    }
}
