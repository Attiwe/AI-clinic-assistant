<?php

namespace App\Console\Commands;

use App\Models\OrthodonticPhoto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PrivatizeOrthodonticPhotosCommand extends Command
{
    protected $signature = 'ortho:privatize-photos';

    protected $description = 'Move orthodontic photos from the public disk to private storage';

    public function handle(): int
    {
        $moved = 0;
        $failed = 0;

        OrthodonticPhoto::withoutGlobalScopes()->chunkById(100, function ($photos) use (&$moved, &$failed) {
            foreach ($photos as $photo) {
                $public = Storage::disk('public');

                if (! $public->exists($photo->photo_path)) {
                    continue;
                }

                if (Storage::disk('local')->writeStream($photo->photo_path, $public->readStream($photo->photo_path))) {
                    $public->delete($photo->photo_path);
                    $moved++;
                } else {
                    $failed++;
                }
            }
        });

        $this->info("Moved {$moved} photos, failed {$failed}.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
