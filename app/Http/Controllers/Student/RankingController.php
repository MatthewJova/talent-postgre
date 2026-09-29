<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\RankingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RankingController extends Controller
{
    public function index(Request $request)
    {
        $student = Auth::user();
        $className = $request->input('class');
        $search = $request->input('search');

        $topStudents = RankingService::getRankings(3, $className, $search);
        $rankings = RankingService::getPaginatedRankings(50, $className, $search);
        $studentRank = RankingService::getStudentRankData($student, $className, $search);
        $stats = RankingService::getStats($className);
        $classNames = RankingService::getClassNames();

        return view('student.ranking.index', compact('topStudents', 'rankings', 'studentRank', 'classNames', 'stats', 'className'));
    }
}
