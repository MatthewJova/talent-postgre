<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TaskAssignment;
use App\Services\ProgressService;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        $progressData = ProgressService::getProgressData($student);
        $categoryProgress = ProgressService::getCategoryProgressData($student);

        $levelData = $student->getLevelData();

        $assignments = TaskAssignment::where('student_id', $student->id)
            ->with(['task.category', 'submission.evaluation'])
            ->latest('assigned_at')
            ->paginate(10)
            ->withQueryString();

        return view('student.progress.index', compact('student', 'progressData', 'categoryProgress', 'levelData', 'assignments'));
    }
}
