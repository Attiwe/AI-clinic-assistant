<?php

namespace App\Http\Controllers;

use App\Traits\HasWorkingHours;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('settings.edit', ['user' => auth()->user()]);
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
        ]);

        if ($request->input('whatsapp_access_token') === '********') {
            unset($validated['whatsapp_access_token']);
        }

        // Transform working_hours array checkboxes to bools
        if (isset($validated['working_hours'])) {
            $validated['working_hours'] = HasWorkingHours::transformWorkingHours($validated['working_hours']);
        }

        auth()->user()->update($validated);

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
