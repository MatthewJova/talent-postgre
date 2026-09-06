<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\User;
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

        $rankings = RankingService::getRankings(50, $className, $search);
        $studentRank = RankingService::getStudentRankData($student);
        $stats = RankingService::getStats($className);

        $classNames = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->whereNotNull('class_name')
            ->distinct()
            ->pluck('class_name');

        return view('student.ranking.index', compact('rankings', 'studentRank', 'classNames', 'stats', 'className'));
    }
}
