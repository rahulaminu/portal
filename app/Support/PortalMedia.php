<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PortalMedia
{
    public static function diskName(): string
    {
        return (string) config('filesystems.default', 'public');
    }

    public static function upload(?UploadedFile $file, string $directory, ?string $existingPath = null): ?string
    {
        if (! $file) {
            return $existingPath;
        }

        $disk = Storage::disk(self::diskName());

        if ($existingPath && ! self::isExternalOrAsset($existingPath)) {
            $disk->delete($existingPath);
        }

        return $disk->putFile($directory, $file);
    }

    public static function delete(?string $path): void
    {
        if (! $path || self::isExternalOrAsset($path)) {
            return;
        }

        Storage::disk(self::diskName())->delete($path);
    }

    public static function url(?string $path, string $fallback = '/images/berita-default.svg'): string
    {
        if (! $path) {
            return asset(ltrim($fallback, '/'));
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        return Storage::disk(self::diskName())->url($path);
    }

    private static function isExternalOrAsset(string $path): bool
    {
        return str_starts_with($path, '/')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://');
    }
}
