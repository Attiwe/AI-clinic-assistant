<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function edit()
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
        ]);

        if ($request->input('whatsapp_access_token') === '********') {
            unset($validated['whatsapp_access_token']);
        }

        // Transform working_hours array checkboxes to bools
        if (isset($validated['working_hours'])) {
            foreach ($validated['working_hours'] as $day => &$hours) {
                $hours['is_open'] = isset($hours['is_open']);
            }
        }

        auth()->user()->update($validated);

        return back()->with('success', 'تم تحديث الإعدادات بنجاح.');
    }
}
