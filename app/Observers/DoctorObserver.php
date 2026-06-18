<?php

namespace App\Observers;

use App\Models\Doctor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DoctorObserver
{
    /**
     * Generate a unique booking_slug when a doctor is created.
     */
    public function creating(Doctor $doctor): void
    {
        if (empty($doctor->booking_slug)) {
            $doctor->booking_slug = $this->generateUniqueSlug($doctor->name);
        }
    }

    /**
     * Re-generate the slug when the doctor's name changes (if no custom slug set).
     */
    public function updating(Doctor $doctor): void
    {
        if ($doctor->isDirty('name') && ! $doctor->isDirty('booking_slug')) {
            // Only auto-update if slug still matches the auto-generated pattern from the old name
            $oldSlug = $this->generateSlug($doctor->getOriginal('name'));
            if ($doctor->booking_slug === $oldSlug || empty($doctor->booking_slug)) {
                $doctor->booking_slug = $this->generateUniqueSlug($doctor->name, $doctor->id);
            }
        }
    }

    /**
     * Build a URL-safe slug from a name and ensure it is unique in the users table.
     */
    protected function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $base = $this->generateSlug($name);
        $slug = $base;
        $counter = 1;

        while ($this->slugExists($slug, $excludeId)) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    protected function generateSlug(string $name): string
    {
        return Str::slug($name, '-');
    }

    protected function slugExists(string $slug, ?int $excludeId): bool
    {
        return DB::table('users')
            ->where('booking_slug', $slug)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->exists();
    }
}
