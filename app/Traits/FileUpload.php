<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use phpDocumentor\Reflection\Types\Boolean;

trait FileUpload
{
    public static function uploadImage(UploadedFile $file): false|string
    {
        $filename = $file->getFilename();

        return $file->storeAs('uploads', $filename, 'public');
    }

    public static function deleteImage(string $filepath): Boolean
    {
        return Storage::disk('public')->delete($filepath);
    }
}
