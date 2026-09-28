<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use App\Services\ProgressService;
use App\Services\RankingService;
use Illuminate\Support\Facades\Auth;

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

        $topStudents = RankingService::getTopStudents(10)->values();

        return view('teacher.dashboard', compact('stats', 'students', 'pendingSubmissions', 'topStudents'));
    }
}
