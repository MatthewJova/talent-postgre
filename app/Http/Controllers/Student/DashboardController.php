<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\TaskAssignment;
use App\Services\ExpService;
use App\Services\NotificationService;
use App\Services\ProgressService;
use App\Services\RankingService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // Use batch method to get all level data in minimal queries
        $levelData = $student->getLevelData();
        $currentLevel = $levelData['current_level'];
        $nextLevel = $levelData['next_level'];
        $totalExp = $levelData['total_exp'];
        $levelProgress = $levelData['level_progress'];
        $expForNextLevel = $levelData['exp_for_next_level'];

        $progressData = ProgressService::getProgressData($student);

        $currentTasks = TaskAssignment::where('student_id', $student->id)
            ->where('status', '!=', 'completed')
            ->with('task.category')
            ->latest('assigned_at')
            ->limit(5)
            ->get();

        $recentAchievements = $student->achievements()
            ->orderByPivot('earned_at', 'desc')
            ->limit(5)
            ->get();

        $ranking = RankingService::getStudentRank($student);
        $rankingLabel = RankingService::rankLabel($ranking, $totalExp);

        return view('student.dashboard', compact(
            'student',
            'currentLevel',
            'nextLevel',
            'totalExp',
            'levelProgress',
            'expForNextLevel',
            'progressData',
            'currentTasks',
            'recentAchievements',
            'ranking',
            'rankingLabel'
        ));
    }
}
