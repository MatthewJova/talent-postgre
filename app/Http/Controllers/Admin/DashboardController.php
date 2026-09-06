<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evaluation;
use App\Models\Submission;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $period = in_array(request('period'), ['yearly']) ? 'yearly' : 'monthly';

        $stats = [
            'total_users' => User::count(),
            'teachers' => User::whereHas('roles', fn($q) => $q->where('name', 'Guru'))->count(),
            'students' => User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))->count(),
            'tasks' => Task::count(),
            'submissions' => Submission::count(),
            'completed' => Submission::where('status', 'approved')->count(),
            'pending' => Submission::where('status', 'pending')->count(),
            'total_exp' => DB::table('student_exp_transactions')->sum('amount'),
        ];

        $submissions = $this->getSubmissions($period);

        return view('admin.dashboard', compact('stats', 'submissions', 'period'));
    }

    public function chartData()
    {
        $period = in_array(request('period'), ['yearly']) ? 'yearly' : 'monthly';
        $submissions = $this->getSubmissions($period);

        return response()->json([
            'period' => $period,
            'submissions' => $submissions,
        ]);
    }

    private function getSubmissions(string $period)
    {
        if ($period === 'yearly') {
            return Submission::where('submitted_at', '>=', Carbon::now()->subYears(5))
                ->selectRaw("EXTRACT(YEAR FROM submitted_at) as year, COUNT(*) as count")
                ->groupBy('year')
                ->orderBy('year')
                ->get();
        }

        return Submission::where('submitted_at', '>=', Carbon::now()->subMonths(12))
            ->selectRaw("TO_CHAR(submitted_at, 'YYYY-MM') as month, COUNT(*) as count")
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }
}
