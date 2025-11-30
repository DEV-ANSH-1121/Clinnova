<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    protected string $disk;

    public function __construct()
    {
        $this->disk = config('filesystems.default', 'public');
    }

    /**
     * Upload file and return path
     */
    public function upload(UploadedFile $file, string $folder = 'uploads'): string
    {
        $year = now()->year;
        $month = now()->month;
        $path = "{$folder}/{$year}/{$month}";

        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $filePath = $file->storeAs($path, $filename, $this->disk);

        return $filePath;
    }

    /**
     * Get full URL for file path
     */
    public function getUrl(string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->url($path);
        }

        return null;
    }

    /**
     * Delete file
     */
    public function delete(string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        return Storage::disk($this->disk)->delete($path);
    }

    /**
     * Set disk
     */
    public function setDisk(string $disk): self
    {
        $this->disk = $disk;
        return $this;
    }

    /**
     * Get current disk
     */
    public function getDisk(): string
    {
        return $this->disk;
    }
}
