<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

trait HandlesMediaUploads
{
    /**
     * Store a single uploaded image into the given public subdirectory and return its relative path.
     */
    protected function storeUploadedImage(UploadedFile $file, string $directory = 'img/uploads'): string
    {
        $targetDir = public_path($directory);
        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $fileName = time().'_'.Str::lower(Str::random(5)).'_'.$baseName.'.'.$ext;

        $file->move($targetDir, $fileName);

        return trim($directory, '/').'/'.$fileName;
    }

    /**
     * Resolve primary image and multi-image gallery_images from request inputs and uploaded files.
     */
    protected function resolveMediaFields(Request $request, array $data, string $directory = 'img/uploads', bool $withGallery = true): array
    {
        if ($request->hasFile('image_file')) {
            $data['image'] = $this->storeUploadedImage($request->file('image_file'), $directory);
        }

        if (! $withGallery) {
            return $data;
        }

        $kept = collect($request->input('existing_gallery_images', []))
            ->map(fn ($path) => trim((string) $path))
            ->filter()
            ->values();

        $pasted = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('gallery_paths_text', '')))
            ->map(fn ($path) => trim((string) $path))
            ->filter();

        $uploaded = collect();
        foreach ($request->file('gallery_files', []) as $file) {
            if ($file instanceof UploadedFile && $file->isValid()) {
                $uploaded->push($this->storeUploadedImage($file, $directory));
            }
        }

        $gallery = $kept->concat($pasted)->concat($uploaded)->unique()->values()->all();
        $data['gallery_images'] = $gallery;

        if (empty($data['image']) && ! empty($gallery)) {
            $data['image'] = $gallery[0];
        }

        return $data;
    }
}
