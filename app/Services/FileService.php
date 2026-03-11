<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class FileService
{
    protected string $folder;

    public function __construct(string $folder)
    {
        $this->folder = $folder;
    }

    public function uploadImage(UploadedFile $image, int|string $entityId): string
    {
        $destination = public_path("{$this->folder}/{$entityId}");
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $filename = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME) . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
        $image->move($destination, $filename);

        return "{$this->folder}/{$entityId}/{$filename}";
    }

    public function uploadAttachments(array $files, int|string $entityId)
    {
        $paths = [];
        $destination = public_path("{$this->folder}/{$entityId}");
        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        foreach ($files as $file) {
            $filename = $file->getClientOriginalName() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move($destination, $filename);
            $paths[] = "{$this->folder}/{$entityId}/{$filename}";
        }

        return $paths;
        // return json_encode($paths);
    }

    public function deleteFileIfExists(string $path): void
    {
        $fullPath = public_path($path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
