<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait HandlesImageUpload
{
    /**
     * Simpan gambar yang diunggah ke public/uploads/{folder} dan kembalikan path relatifnya.
     */
    protected function storePublicImage(?UploadedFile $file, string $folder, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        $targetDir = public_path('uploads/'.$folder);
        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $filename = Str::uuid()->toString().'.'.$file->extension();
        $file->move($targetDir, $filename);

        if ($oldPath && str_starts_with($oldPath, 'uploads/')) {
            $oldFullPath = public_path($oldPath);
            if (File::exists($oldFullPath)) {
                File::delete($oldFullPath);
            }
        }

        return 'uploads/'.$folder.'/'.$filename;
    }

    protected function deletePublicImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }
}
