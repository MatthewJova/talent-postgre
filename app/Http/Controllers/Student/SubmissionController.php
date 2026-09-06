<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function store(Request $request, TaskAssignment $taskAssignment)
    {
        $student = Auth::user();

        if ($taskAssignment->student_id !== $student->id) {
            abort(403);
        }

        $validated = $request->validate([
            'description' => ['nullable', 'string', 'max:2000'],
            'project_url' => ['nullable', 'url', 'max:500'],
            'files' => ['nullable', 'array', 'max:5'],
            'files.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $submission = Submission::create([
            'task_assignment_id' => $taskAssignment->id,
            'student_id' => $student->id,
            'description' => $validated['description'] ?? null,
            'project_url' => $validated['project_url'] ?? null,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        if (!empty($validated['files'])) {
            foreach ($validated['files'] as $file) {
                $path = $file->store('submissions', 'public');

                SubmissionFile::create([
                    'submission_id' => $submission->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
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

        // Notify teacher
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
