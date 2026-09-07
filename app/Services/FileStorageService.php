<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class FileStorageService
{
    protected string $disk;
    protected string $basePath;

    public function __construct()
    {
        $this->disk = config('files.disk', 'local');
        $this->basePath = config('files.base_path', 'uploads');
    }

    /**
     * Get the active filesystem disk.
     */
    public function getDisk(): string
    {
        return $this->disk;
    }

    /**
     * Upload a file to storage with optional image compression.
     *
     * @param  UploadedFile  $file
     * @param  string        $context  e.g. 'task', 'avatar', 'chat'
     * @param  int|null      $parentId  e.g. task_id, user_id, conversation_id
     * @return array{path: string, original_name: string, mime_type: string, size: int, extension: string}
     *
     * @throws \Exception
     */
    public function upload(UploadedFile $file, string $context, ?int $parentId = null): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = \Illuminate\Support\Str::uuid() . '.' . $extension;
        $config = config("files.{$context}");
        $folder = $config['path'] ?? $context;

        $directory = $parentId
            ? "{$this->basePath}/{$folder}/{$parentId}"
            : "{$this->basePath}/{$folder}";

        $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
        $tempPath = null;

        try {
            if ($isImage) {
                $tempPath = $this->compressImage($file, $extension);
                $path = Storage::disk($this->disk)->putFileAs(
                    $directory,
                    new \Illuminate\Http\File($tempPath),
                    $filename
                );
            } else {
                $path = $file->storeAs($directory, $filename, $this->disk);
            }

            $finalPath = "{$directory}/{$filename}";
            $finalSize = Storage::disk($this->disk)->size($finalPath);

            return [
                'path' => $finalPath,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $finalSize,
                'extension' => $extension,
            ];
        } catch (\Exception $e) {
            Log::error("File upload failed: {$e->getMessage()}", [
                'context' => $context,
                'parent_id' => $parentId,
                'filename' => $filename,
            ]);
            throw $e;
        } finally {
            if ($tempPath && file_exists($tempPath)) {
                @unlink($tempPath);
            }
        }
    }

    /**
     * Compress and resize an image file. Returns path to the processed temp file.
     */
    protected function compressImage(UploadedFile $file, string $extension): string
    {
        $maxWidth = (int) config('files.image.max_width', 2000);
        $maxHeight = (int) config('files.image.max_height', 2000);
        $quality = (int) config('files.image.quality', 85);

        $img = Image::make($file->getRealPath());

        $img->resize($maxWidth, $maxHeight, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        if (in_array($extension, ['jpg', 'jpeg'])) {
            $img->encode('jpg', $quality);
        } elseif ($extension === 'png') {
            $img->encode('png');
        } elseif ($extension === 'webp') {
            $img->encode('webp', $quality);
        } else {
            $img->encode($extension, $quality);
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'upload_');
        file_put_contents($tempPath, $img->getEncoded());

        return $tempPath;
    }

    /**
     * Delete a file from storage.
     */
    public function delete(string $path): bool
    {
        try {
            if (empty($path)) {
                return false;
            }

            if (Storage::disk($this->disk)->exists($path)) {
                return Storage::disk($this->disk)->delete($path);
            }

            return false;
        } catch (\Exception $e) {
            Log::error("File deletion failed: {$e->getMessage()}", ['path' => $path]);
            return false;
        }
    }

    /**
     * Check if a file exists in storage.
     */
    public function exists(string $path): bool
    {
        if (empty($path)) {
            return false;
        }

        return Storage::disk($this->disk)->exists($path);
    }

    /**
     * Get the public URL for a file.
     */
    public function url(string $path): string
    {
        if (empty($path)) {
            return '';
        }

        return Storage::disk($this->disk)->url($path);
    }

    /**
     * Get a temporary signed URL for private files (if needed).
     */
    public function temporaryUrl(string $path, int $minutes = 60): string
    {
        if (empty($path)) {
            return '';
        }

        return Storage::disk($this->disk)->temporaryUrl($path, now()->addMinutes($minutes));
    }

    /**
     * Download a file from storage.
     */
    public function download(string $path, ?string $name = null)
    {
        return Storage::disk($this->disk)->download($path, $name);
    }

    /**
     * Build the validation rules for a given context.
     */
    public function getValidationRules(string $context): array
    {
        $config = config("files.{$context}");
        if (!$config) {
            return ['file'];
        }

        $extensions = implode(',', $config['allowed_extensions']);
        $maxSize = $config['max_size'];

        return [
            'file' => ['nullable', 'file', "mimes:{$extensions}", "max:{$maxSize}"],
        ];
    }

    /**
     * Get allowed extensions for a context.
     */
    public function getAllowedExtensions(string $context): array
    {
        return config("files.{$context}.allowed_extensions", []);
    }

    /**
     * Get max file size in KB for a context.
     */
    public function getMaxSize(string $context): int
    {
        return config("files.{$context}.max_size", 5120);
    }

    /**
     * List all files under a directory.
     */
    public function listFiles(string $directory): array
    {
        return Storage::disk($this->disk)->files($directory);
    }

    /**
     * Get the disk instance.
     */
    public function disk()
    {
        return Storage::disk($this->disk);
    }
}
