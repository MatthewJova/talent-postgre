<?php

namespace App\Console\Commands;

use App\Models\Message;
use App\Models\SubmissionFile;
use App\Models\User;
use App\Services\FileStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StorageCleanup extends Command
{
    protected $signature = 'storage:cleanup
                            {--dry-run : List orphan files without deleting them}
                            {--grace-period= : Override grace period in hours}';

    protected $description = 'Remove orphan files from storage that are no longer referenced by any database record';

    public function handle(): int
    {
        $fileStorage = app(FileStorageService::class);
        $disk = $fileStorage->getDisk();
        $graceHours = $this->option('grace-period')
            ?? config('files.orphan_cleanup.grace_period_hours', 24);
        $cutoff = now()->subHours($graceHours);
        $dryRun = $this->option('dry-run');

        $this->info("Scanning for orphan files on disk: {$disk}");
        $this->info("Grace period: {$graceHours} hours (files older than {$cutoff->toDateTimeString()})");

        $orphanCount = 0;
        $deletedCount = 0;
        $failedCount = 0;

        $directories = [
            config('files.task.path', 'tasks'),
            config('files.avatar.path', 'avatars'),
            config('files.chat.path', 'chat'),
        ];

        $basePath = config('files.base_path', 'uploads');

        foreach ($directories as $dir) {
            $fullPath = "{$basePath}/{$dir}";
            $this->line("Scanning: {$fullPath}");

            $files = $fileStorage->listFiles($fullPath);

            foreach ($files as $filePath) {
                $file = $fileStorage->disk()->get($filePath);
                $lastModified = $fileStorage->disk()->lastModified($filePath);

                if ($lastModified > $cutoff->timestamp) {
                    continue;
                }

                $isReferenced = $this->isFileReferenced($filePath, $disk);

                if (!$isReferenced) {
                    $orphanCount++;
                    $relativePath = $filePath;

                    if ($dryRun) {
                        $this->warn("  [ORPHAN] {$relativePath}");
                    } else {
                        try {
                            $fileStorage->delete($relativePath);
                            $deletedCount++;
                            $this->info("  [DELETED] {$relativePath}");
                        } catch (\Exception $e) {
                            $failedCount++;
                            $this->error("  [FAILED] {$relativePath}: {$e->getMessage()}");
                            Log::error("Orphan cleanup failed for {$relativePath}: {$e->getMessage()}");
                        }
                    }
                }
            }
        }

        $this->newLine();
        $this->info("Scan complete.");
        $this->info("  Orphan files found: {$orphanCount}");

        if ($dryRun) {
            $this->warn("  (Dry run — no files were deleted)");
        } else {
            $this->info("  Deleted: {$deletedCount}");
            $this->warn("  Failed: {$failedCount}");
        }

        return self::SUCCESS;
    }

    private function isFileReferenced(string $filePath, string $currentDisk): bool
    {
        $submissionReferenced = SubmissionFile::where('file_path', $filePath)
            ->where('disk', $currentDisk)
            ->exists();

        if ($submissionReferenced) {
            return true;
        }

        $messageReferenced = Message::where('attachment_path', $filePath)
            ->where('disk', $currentDisk)
            ->exists();

        if ($messageReferenced) {
            return true;
        }

        $avatarReferenced = User::where('avatar', $filePath)->exists();

        if ($avatarReferenced) {
            return true;
        }

        return false;
    }
}
