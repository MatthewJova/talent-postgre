<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TaskAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user();

        $query = TaskAssignment::where('student_id', $student->id)
            ->with(['task.category', 'task.creator', 'submission']);

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $assignments = $query->latest('assigned_at')->paginate(15)->withQueryString();

        $baseQuery = TaskAssignment::where('student_id', $student->id);
        $stats = [
            'total' => $baseQuery->count(),
            'assigned' => (clone $baseQuery)->where('status', 'assigned')->count(),
            'in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
            'submitted' => (clone $baseQuery)->where('status', 'submitted')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'needs_revision' => (clone $baseQuery)->where('status', 'needs_revision')->count(),
        ];

        return view('student.tasks.index', compact('assignments', 'stats'));
    }

    public function show(TaskAssignment $taskAssignment)
    {
        $student = Auth::user();

        if ($taskAssignment->student_id !== $student->id) {
            abort(403);
        }

        $taskAssignment->load([
            'task.category',
            'task.creator',
            'submission.files',
            'submission.evaluation',
            'task.comments.user',
            'task.comments.replies.user',
        ]);

        return view('student.tasks.show', compact('taskAssignment'));
    }
}
