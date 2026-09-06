<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $teacher = Auth::user();

        $query = Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', $teacher->id))
            ->with([
                'student:id,name,student_code',
                'taskAssignment.task:id,title,category_id,maximum_score',
                'taskAssignment.task.category:id,name',
                'evaluation:id,submission_id,score,exp_awarded',
            ]);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('student', fn($sq) => $sq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('taskAssignment.task', fn($tq) => $tq->where('title', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $submissions = $query->latest('submitted_at')->paginate(15)->withQueryString();

        $stats = [
            'total' => Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', $teacher->id))->count(),
            'pending' => Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', $teacher->id))->where('status', 'pending')->count(),
            'approved' => Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', $teacher->id))->where('status', 'approved')->count(),
            'needs_revision' => Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', $teacher->id))->where('status', 'needs_revision')->count(),
        ];

        return view('teacher.submissions.index', compact('submissions', 'stats'));
    }

    public function show(Submission $submission)
    {
        if (!Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', Auth::id()))->find($submission->id)) {
            abort(403, 'You are not authorized to view this submission.');
        }

        $submission->load([
            'student:id,name,email,student_code',
            'taskAssignment.task:id,title,description,category_id,maximum_score,base_exp,difficulty,deadline',
            'taskAssignment.task.category:id,name',
            'files:id,submission_id,file_path,file_name,file_type,file_size',
            'evaluation:id,submission_id,teacher_id,score,feedback,exp_awarded,evaluated_at',
        ]);

        return view('teacher.submissions.show', compact('submission'));
    }
}
