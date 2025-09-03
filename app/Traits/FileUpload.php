<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait FileUpload
{
    public static function uploadImage(UploadedFile $file): false|string
    {
        $filename = $file->getFilename();

        return $file->storeAs('uploads', $filename, 'public');
    }

    public static function deleteImage(string $filepath): bool
    {
        return Storage::disk('public')->delete($filepath);
    }
}
