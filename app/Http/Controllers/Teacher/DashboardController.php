<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Services\ProgressService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::user();

        $stats = [
            'students' => User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))->count(),
            'tasks' => Task::where('created_by', $teacher->id)->count(),
            'pending_reviews' => Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', $teacher->id))
                ->where('status', 'pending')
                ->count(),
            'completed' => Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', $teacher->id))
                ->where('status', 'approved')
                ->count(),
        ];

        // Batch fetch all student progress in ONE query
        $studentIds = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))->pluck('id')->toArray();
        $progressBatch = ProgressService::getProgressDataForStudents($studentIds);
        $studentsRaw = User::whereIn('id', $studentIds)->select('id', 'name')->get();

        $students = $studentsRaw->map(fn($student) => [
            'id' => $student->id,
            'name' => $student->name,
            'progress' => $progressBatch[$student->id]['percentage'] ?? 0,
        ]);

        $pendingSubmissions = Submission::whereHas('taskAssignment.task', fn($q) => $q->where('created_by', $teacher->id))
            ->where('status', 'pending')
            ->with(['student', 'taskAssignment.task'])
            ->latest('submitted_at')
            ->limit(10)
            ->get();

        // Batch fetch top students with EXP in one query
        $topStudents = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->select('users.id', 'users.name')
            ->selectRaw('COALESCE(SUM(student_exp_transactions.amount), 0) as total_exp')
            ->leftJoin('student_exp_transactions', 'users.id', '=', 'student_exp_transactions.student_id')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_exp')
            ->take(10)
            ->get()
            ->values();

        return view('teacher.dashboard', compact('stats', 'students', 'pendingSubmissions', 'topStudents'));
    }
}
