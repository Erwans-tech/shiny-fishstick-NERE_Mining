<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores a carousel photo as a light WebP (at most 2400 px wide), so a 9 MB
 * camera picture becomes a few hundred KB. Keeps the original file if the
 * conversion is not possible.
 */
class HeroImage
{
    public const MAX_WIDTH = 2400;
    public const QUALITY = 80;

    /** Returns the stored path, relative to the default disk. */
    public static function store(UploadedFile $file, string $dir = 'hero'): string
    {
        $disk = config('filesystems.default');

        try {
            $webp = self::toWebp($file->getRealPath());
            if ($webp !== null) {
                $path = $dir . '/' . Str::random(40) . '.webp';
                Storage::disk($disk)->put($path, $webp);

                return $path;
            }
        } catch (\Throwable $e) {
            Log::warning('Carrousel : conversion WebP impossible, image gardée telle quelle', [
                'file' => $file->getClientOriginalName(),
                'error' => $e->getMessage(),
            ]);
        }

        return $file->store($dir, $disk);
    }

    /** WebP bytes, or null when GD cannot do it. */
    public static function toWebp(string $source): ?string
    {
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagewebp')) {
            return null;
        }

        $image = @imagecreatefromstring((string) file_get_contents($source));
        if (! $image) {
            return null;
        }

        $image = self::applyOrientation($image, $source);

        $width = imagesx($image);
        if ($width > self::MAX_WIDTH) {
            $scaled = imagescale($image, self::MAX_WIDTH, -1, IMG_BICUBIC);
            imagedestroy($image);
            $image = $scaled;
        }

        imagepalettetotruecolor($image);
        ob_start();
        $ok = imagewebp($image, null, self::QUALITY);
        $bytes = ob_get_clean();
        imagedestroy($image);

        return $ok && $bytes !== '' ? $bytes : null;
    }

    /** Phone photos are often stored sideways with an EXIF rotation flag. */
    private static function applyOrientation(\GdImage $image, string $source): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $orientation = (int) (@exif_read_data($source)['Orientation'] ?? 1);
        $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;
        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);
        imagedestroy($image);

        return $rotated;
    }
}
