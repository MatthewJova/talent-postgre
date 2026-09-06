<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Level;
use App\Models\TaskAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RankingController extends Controller
{
    public function index(Request $request)
    {
        $className = $request->input('class_name');
        $search = $request->input('search');
        $limit = min((int) $request->input('limit', 50), 200);

        $totalExpExpr = '(SELECT COALESCE(SUM(student_exp_transactions.amount), 0) FROM student_exp_transactions WHERE student_id = users.id)';
        $levelExpr = '(SELECT levels.level FROM levels WHERE levels.required_exp <= (' . $totalExpExpr . ') ORDER BY levels.required_exp DESC LIMIT 1)';
        $completedExpr = '(SELECT COUNT(*) FROM task_assignments WHERE task_assignments.student_id = users.id AND task_assignments.status = \'completed\')';

        $query = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.avatar',
                'users.class_name',
                'users.student_code',
                DB::raw("({$totalExpExpr}) as total_exp"),
                DB::raw("COALESCE(({$levelExpr}), 1) as level"),
                DB::raw("({$completedExpr}) as completed_tasks")
            )
            ->orderByDesc('total_exp');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%");
            });
        }

        if ($className) {
            $query->where('class_name', $className);
        }

        $rankings = $query->paginate($limit)->withQueryString();

        $classNames = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->whereNotNull('class_name')
            ->distinct()
            ->pluck('class_name');

        $stats = [
            'total_students' => User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))->count(),
            'total_with_exp' => User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
                ->whereRaw("({$totalExpExpr}) > 0")
                ->count(),
            'total_completed' => TaskAssignment::where('status', 'completed')
                ->whereHas('student.roles', fn($q) => $q->where('name', 'Siswa'))
                ->count(),
            'total_classes' => $classNames->count(),
        ];

        return view('teacher.ranking.index', compact('rankings', 'classNames', 'className', 'stats'));
    }
}
