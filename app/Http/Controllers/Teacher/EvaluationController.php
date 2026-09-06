<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Submission;
use App\Models\TaskAssignment;
use App\Services\ExpService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function store(Request $request, Submission $submission)
    {
        if (!Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', Auth::id()))->find($submission->id)) {
            abort(403, 'You are not authorized to evaluate this submission.');
        }

        $validated = $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:' . $submission->taskAssignment->task->maximum_score],
            'feedback' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:approved,needs_revision'],
        ]);

        $teacher = Auth::user();
        $task = $submission->taskAssignment->task;

        $evaluation = Evaluation::updateOrCreate(
            ['submission_id' => $submission->id],
            [
                'teacher_id' => $teacher->id,
                'score' => $validated['score'],
                'feedback' => $validated['feedback'] ?? null,
                'evaluated_at' => now(),
            ]
        );

        $expAmount = ExpService::calculateExp(
            $validated['score'],
            $task->maximum_score,
            $task->base_exp
        );

        ExpService::grantExp(
            $submission->student,
            $expAmount,
            "Evaluation for: {$task->title}",
            $submission->taskAssignment,
            $evaluation
        );

        $evaluation->update(['exp_awarded' => $expAmount]);

        $submission->update(['status' => $validated['status']]);

        $newStatus = $validated['status'] === 'approved' ? 'completed' : 'needs_revision';
        TaskAssignment::where('id', $submission->task_assignment_id)->update(['status' => $newStatus]);

        NotificationService::create(
            $submission->student,
            'Submission Evaluated',
            "Your submission for \"{$task->title}\" has been evaluated. Score: {$validated['score']}/{$task->maximum_score}, EXP: {$expAmount}",
            'evaluation',
            ['task_id' => $task->id, 'submission_id' => $submission->id, 'task_assignment_id' => $submission->task_assignment_id]
        );

        return redirect()->back()->with('success', 'Evaluation submitted successfully.');
    }
}
