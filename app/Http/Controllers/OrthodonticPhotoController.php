<?php

namespace App\Http\Controllers;

use App\Models\OrthodonticCase;
use App\Models\OrthodonticPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrthodonticPhotoController extends Controller
{
    /**
     * Store an uploaded orthodontic photo.
     */
    public function store(Request $request, OrthodonticCase $case): RedirectResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);

        $validated = $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'photo_type' => 'required|string|in:before,after,progress,xray',
            'description' => 'nullable|string|max:500',
            'taken_at' => 'required|date',
        ]);

        if ($request->hasFile('photo')) {
            $directory = 'orthodontics/'.current_actor_doctor_id()."/{$case->patient_id}";
            $path = $request->file('photo')->store($directory, 'local');

            OrthodonticPhoto::create([
                'orthodontic_case_id' => $case->id,
                'doctor_id' => current_actor_doctor_id(),
                'photo_path' => $path,
                'photo_type' => $validated['photo_type'],
                'description' => $validated['description'],
                'taken_at' => $validated['taken_at'],
            ]);
        }

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم رفع الصورة بنجاح.');
    }

    /**
     * Stream a photo to authorised clinic users only.
     */
    public function show(OrthodonticCase $case, OrthodonticPhoto $photo): StreamedResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);
        abort_unless($photo->orthodontic_case_id === $case->id, 404);

        // The public fallback covers files not yet moved by ortho:privatize-photos.
        $disk = Storage::disk('local')->exists($photo->photo_path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($photo->photo_path), 404);

        return Storage::disk($disk)->response($photo->photo_path);
    }

    /**
     * Delete an uploaded orthodontic photo.
     */
    public function destroy(OrthodonticCase $case, OrthodonticPhoto $photo): RedirectResponse
    {
        abort_unless($case->doctor_id === current_actor_doctor_id(), 403);
        abort_unless($photo->orthodontic_case_id === $case->id, 404);

        if ($photo->photo_path) {
            Storage::disk('local')->delete($photo->photo_path);
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return redirect()
            ->route('ortho.cases.show', $case)
            ->with('success', 'تم حذف الصورة بنجاح.');
    }
}
