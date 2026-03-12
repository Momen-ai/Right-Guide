<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Http\UploadedFile;

class ImageService
{
    public static function upload(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, 'store');
    }

    public static function delete(string $path): void
    {
        $fullPath = public_path('image/' . $path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    public static function update(UploadedFile $file, string $folder, ?string $oldPath = null): string
    {
        if ($oldPath) {
            self::delete($oldPath);
        }
        return self::upload($file, $folder);
    }
}
