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

class SubmissionController extends Controller
{
    public function store(Request $request, TaskAssignment $taskAssignment)
    {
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

        $submission = Submission::create([
            'task_assignment_id' => $taskAssignment->id,
            'student_id' => $student->id,
            'description' => $validated['description'] ?? null,
            'project_url' => $validated['project_url'] ?? null,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $fileStorage = app(FileStorageService::class);

        if (!empty($validated['files'])) {
            foreach ($validated['files'] as $file) {
                $uploaded = $fileStorage->upload($file, $context, $submission->id);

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
