<?php

namespace App\Services;

use Illuminate\Http\File;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Intervention\Image\Encoders\PngEncoder;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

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
     * @param  string  $context  e.g. 'task', 'avatar', 'chat'
     * @param  int|null  $parentId  e.g. task_id, user_id, conversation_id
     * @return array{path: string, original_name: string, mime_type: string, size: int, extension: string}
     *
     * @throws \Exception
     */
    public function upload(UploadedFile $file, string $context, ?int $parentId = null): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = Str::uuid().'.'.$extension;
        $config = config("files.{$context}");
        $folder = $config['path'] ?? $context;

        $directory = $parentId
            ? "{$this->basePath}/{$folder}/{$parentId}"
            : "{$this->basePath}/{$folder}";

        $hasGd = extension_loaded('gd');
        $isImage = $hasGd && in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif']);
        $tempPath = null;
        $compressMs = 0;
        $putMs = 0;

        try {
            if ($isImage) {
                $tC = microtime(true);
                $tempPath = $this->compressImage($file, $extension);
                $compressMs = (int) round((microtime(true) - $tC) * 1000);
                $tP = microtime(true);
                $path = Storage::disk($this->disk)->putFileAs(
                    $directory,
                    new File($tempPath),
                    $filename
                );
                $putMs = (int) round((microtime(true) - $tP) * 1000);
                $finalSize = (int) filesize($tempPath);
            } else {
                $tP = microtime(true);
                $path = $file->storeAs($directory, $filename, $this->disk);
                $putMs = (int) round((microtime(true) - $tP) * 1000);
                $finalSize = $file->getSize();
            }

            $finalPath = "{$directory}/{$filename}";

            Log::info('file_storage_timing', [
                'context' => $context,
                'is_image' => $isImage,
                'gd' => $hasGd,
                'compress_ms' => $compressMs,
                'put_ms' => $putMs,
            ]);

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

        $manager = ImageManager::usingDriver(Driver::class);
        $img = $manager->decode($file->getRealPath());
        $img->scaleDown(width: $maxWidth, height: $maxHeight);

        if (in_array($extension, ['jpg', 'jpeg'])) {
            $encoded = $img->encode(new JpegEncoder(quality: $quality));
        } elseif ($extension === 'png') {
            $encoded = $img->encode(new PngEncoder);
        } elseif ($extension === 'webp') {
            $encoded = $img->encode(new WebpEncoder(quality: $quality));
        } else {
            $encoded = $img->encode(new JpegEncoder(quality: $quality));
        }

        $tempPath = tempnam(sys_get_temp_dir(), 'upload_');
        file_put_contents($tempPath, (string) $encoded);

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

            return Storage::disk($this->disk)->delete($path);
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
     * Get the public URL for a file, using Supabase public REST API for supabase disk.
     */
    public function getPublicUrl(string $path): string
    {
        if (empty($path)) {
            return '';
        }

        if ($this->disk === 'supabase') {
            $url = config('supabase.url');
            $bucket = config('supabase.bucket');

            if ($url && $bucket) {
                return "{$url}/storage/v1/object/public/{$bucket}/{$path}";
            }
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
        if (! $config) {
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
