<?php

namespace App\Http\Controllers\ServiceProvider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    /**
     * Show settings edit form.
     */
    public function edit()
    {
        $provider = Auth::guard('service_provider')->user();

        return view('service-provider.settings.index', compact('provider'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        $provider = Auth::guard('service_provider')->user();

        $validated = $request->validate([
            'auto_accept' => 'nullable|boolean',
            'notify_email' => 'nullable|boolean',
            'notify_whatsapp' => 'nullable|boolean',
            'notes' => 'nullable|string|max:1000',
        ]);

        $details = $provider->details ?? [];
        $details['auto_accept'] = (bool) ($validated['auto_accept'] ?? false);
        $details['notify_email'] = (bool) ($validated['notify_email'] ?? false);
        $details['notify_whatsapp'] = (bool) ($validated['notify_whatsapp'] ?? false);
        $details['notes'] = $validated['notes'] ?? '';

        $provider->update([
            'details' => $details,
        ]);

        return redirect()->route('service-provider.settings.edit')
            ->with('success', 'تم حفظ إعدادات التشغيل بنجاح.');
    }
}
