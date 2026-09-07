<?php

namespace App\Models;

use App\Services\FileStorageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubmissionFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'disk',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
        ];
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(Submission::class);
    }

    protected static function booted(): void
    {
        static::deleted(function (SubmissionFile $file) {
            $service = app(FileStorageService::class);
            $disk = $file->disk ?? config('files.disk', 'local');

            if ($service->getDisk() === $disk && $file->file_path) {
                $service->delete($file->file_path);
            }
        });
    }
}
