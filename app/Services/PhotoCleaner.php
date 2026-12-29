<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PhotoCleaner
{
    /**
     * Phones write the GPS place inside a photo. We draw the picture again
     * and save only the picture, so the place is not in the new file.
     */
    public function save(UploadedFile $photo): string
    {
        // A big phone photo needs more memory than PHP gives by default.
        ini_set('memory_limit', '512M');

        $image = @imagecreatefromstring($photo->get());

        if (! $image) {
            throw ValidationException::withMessages(['photos' => __('Every photo must be a picture file.')]);
        }

        imagepalettetotruecolor($image);
        $image = imagerotate($image, $this->turn($photo), 0);
        imagesavealpha($image, true);

        ob_start();
        imagewebp($image, null, 85);
        $path = 'properties/'.Str::random(40).'.webp';
        Storage::disk('public')->put($path, ob_get_clean());

        return $path;
    }

    /** A phone also writes how it was held. Without this, some photos would lie on their side. */
    private function turn(UploadedFile $photo): int
    {
        if ($photo->getMimeType() !== 'image/jpeg') {
            return 0;
        }

        $details = @exif_read_data($photo->path()) ?: [];

        return match ($details['Orientation'] ?? 1) {
            3 => 180,
            6 => 270,
            8 => 90,
            default => 0,
        };
    }
}
