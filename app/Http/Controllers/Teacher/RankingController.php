<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Services\RankingService;
use Illuminate\Http\Request;

class RankingController extends Controller
{
    public function index(Request $request)
    {
        $className = $request->input('class_name');
        $search = $request->input('search');
        $limit = min((int) $request->input('limit', 50), 200);

        $topStudents = RankingService::getRankings(3, $className, $search);
        $rankings = RankingService::getPaginatedRankings($limit, $className, $search);
        $classNames = RankingService::getClassNames();
        $stats = RankingService::getStatsAdvanced($className);

        return view('teacher.ranking.index', compact('topStudents', 'rankings', 'classNames', 'className', 'stats'));
    }
}
