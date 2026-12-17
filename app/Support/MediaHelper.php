<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MediaHelper
{
    /**
     * Save an uploaded image into public/uploads/{folder} and return its relative path.
     */
    public static function storeImage(UploadedFile $file, string $folder): string
    {
        $cleanFolder = trim($folder, '/');
        $targetDir = public_path('uploads/'.$cleanFolder);

        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = now()->format('YmdHis').'-'.Str::random(10).'.'.$extension;
        $file->move($targetDir, $filename);

        return 'uploads/'.$cleanFolder.'/'.$filename;
    }

    /**
     * Delete a previously uploaded file inside public/uploads/ (preserves default images/).
     */
    public static function deleteUploaded(?string $relativePath): void
    {
        if (! $relativePath || ! str_starts_with($relativePath, 'uploads/')) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    /**
     * Resolve a public asset URL if the file exists.
     */
    public static function url(?string $relativePath, ?string $fallback = null): ?string
    {
        if ($relativePath && File::exists(public_path($relativePath))) {
            return asset($relativePath).'?v='.File::lastModified(public_path($relativePath));
        }

        if ($fallback && File::exists(public_path($fallback))) {
            return asset($fallback).'?v='.File::lastModified(public_path($fallback));
        }

        return null;
    }
}
