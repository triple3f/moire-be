<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileHelper
{
    public static function uploadImage($file, $directory, $maxSize = 2048, $driver = 'local')
    {
        // Validasi ukuran file (dalam KB)
        if ($file->getSize() > $maxSize * 1024) {
            throw new \Exception("Ukuran file melebihi batas maksimal {$maxSize}KB");
        }

        // Validasi tipe file
        $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception("Format file tidak didukung. Gunakan JPEG, JPG, atau PNG");
        }

        // Generate nama file unik
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // Simpan file berdasarkan driver yang dipilih
        if ($driver === 'google') {
            $path = $directory.'/'.$filename;
            Storage::disk('google')->put($path, file_get_contents($file));
            return [
                'path' => $path,
                'url' => Storage::disk('google')->url($path)
            ];
        } else {
            // Default ke local storage
            $path = $file->storeAs($directory, $filename, 'public');
            return [
                'path' => $path,
                'url' => Storage::disk('public')->url($path)
            ];
        }
    }
}