<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Services\FileStorageService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SubmissionController extends Controller
{
    public function store(Request $request, TaskAssignment $taskAssignment)
    {
        $t0 = microtime(true);
        $student = Auth::user();

        if ($taskAssignment->student_id !== $student->id) {
            abort(403);
        }

        $context = 'task';
        $extensions = implode(',', config('files.task.allowed_extensions'));
        $maxSize = config('files.task.max_size');
        $maxFiles = config('files.task.max_files');

        $validated = $request->validate([
            'description' => ['nullable', 'string', 'max:2000'],
            'project_url' => ['nullable', 'url', 'max:500'],
            'files' => ['nullable', 'array', "max:{$maxFiles}"],
            'files.*' => ['file', "mimes:{$extensions}", "max:{$maxSize}"],
        ]);
        $tValidate = microtime(true);

        $submission = Submission::create([
            'task_assignment_id' => $taskAssignment->id,
            'student_id' => $student->id,
            'description' => $validated['description'] ?? null,
            'project_url' => $validated['project_url'] ?? null,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $fileStorage = app(FileStorageService::class);
        $uploadTimings = [];

        if (!empty($validated['files'])) {
            foreach ($validated['files'] as $file) {
                $tUpload = microtime(true);
                $uploaded = $fileStorage->upload($file, $context, $submission->id);
                $uploadTimings[] = [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'ms' => (int) round((microtime(true) - $tUpload) * 1000),
                ];

                SubmissionFile::create([
                    'submission_id' => $submission->id,
                    'file_path' => $uploaded['path'],
                    'file_name' => $uploaded['original_name'],
                    'file_type' => $uploaded['mime_type'],
                    'file_size' => $uploaded['size'],
                    'disk' => $fileStorage->getDisk(),
                ]);
            }
        }
        $tUploaded = microtime(true);

        $taskAssignment->update(['status' => 'submitted']);

        NotificationService::create(
            $student,
            'Task Submitted',
            "You have submitted a task for: {$taskAssignment->task->title}",
            'submission',
            ['task_id' => $taskAssignment->task_id, 'submission_id' => $submission->id, 'task_assignment_id' => $taskAssignment->id]
        );

        $teacher = User::find($taskAssignment->assigned_by);
        if ($teacher) {
            NotificationService::create(
                $teacher,
                'New Submission',
                "{$student->name} has submitted a task for: \"{$taskAssignment->task->title}\"",
                'submission',
                ['task_id' => $taskAssignment->task_id, 'submission_id' => $submission->id, 'task_assignment_id' => $taskAssignment->id]
            );
        }

        $tDone = microtime(true);

        Log::info('submission_timing', [
            'assignment' => $taskAssignment->id,
            'files' => $uploadTimings,
            'validate_ms' => (int) round(($tValidate - $t0) * 1000),
            'upload_total_ms' => (int) round(($tUploaded - $tValidate) * 1000),
            'notify_ms' => (int) round(($tDone - $tUploaded) * 1000),
            'total_ms' => (int) round(($tDone - $t0) * 1000),
        ]);

        if ($request->expectsJson()) {
            session()->flash('success', 'Submission submitted successfully.');

            return response()->json([
                'redirect' => route('student.tasks.show', $taskAssignment),
                'message' => 'Submission submitted successfully.',
            ]);
        }

        return redirect()->route('student.tasks.show', $taskAssignment)
            ->with('success', 'Submission submitted successfully.');
    }

    public function show(Submission $submission)
    {
        $student = Auth::user();

        if ($submission->student_id !== $student->id) {
            abort(403);
        }

        $submission->load(['files', 'evaluation', 'taskAssignment.task.category']);

        return view('student.submissions.show', compact('submission'));
    }
}
