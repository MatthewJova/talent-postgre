<?php
namespace App\Services;

use App\Models\User;
use App\Models\StudentExpTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RankingService
{
    private static function totalExpExpr(): string
    {
        return '(SELECT COALESCE(SUM(student_exp_transactions.amount), 0) FROM student_exp_transactions WHERE student_id = users.id)';
    }

    private static function levelExpr(): string
    {
        $totalExp = self::totalExpExpr();
        return "(SELECT levels.level FROM levels WHERE levels.required_exp <= ({$totalExp}) ORDER BY levels.required_exp DESC LIMIT 1)";
    }

    private static function completedTasksExpr(): string
    {
        return "(SELECT COUNT(*) FROM task_assignments WHERE task_assignments.student_id = users.id AND task_assignments.status = 'completed')";
    }

    private static function baseQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.avatar',
                'users.class_name',
                'users.student_code',
                DB::raw('(' . self::totalExpExpr() . ') as total_exp'),
                DB::raw('COALESCE((' . self::levelExpr() . '), 1) as level'),
                DB::raw('(' . self::completedTasksExpr() . ') as completed_tasks')
            )
            ->orderByDesc('total_exp')
            ->orderBy('users.id');
    }

    private static function applyFilters(\Illuminate\Database\Eloquent\Builder $query, ?string $className, ?string $search): void
    {
        if ($className) {
            $query->where('users.class_name', $className);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%")
                    ->orWhere('users.student_code', 'like', "%{$search}%");
            });
        }
    }

    public static function getRankings(int $limit = 50, ?string $className = null, ?string $search = null): Collection
    {
        $query = self::baseQuery();
        self::applyFilters($query, $className, $search);

        return $query->limit($limit)->get();
    }

    public static function getPaginatedRankings(int $perPage = 50, ?string $className = null, ?string $search = null): LengthAwarePaginator
    {
        $query = self::baseQuery();
        self::applyFilters($query, $className, $search);

        return $query->paginate($perPage)->withQueryString();
    }

    public static function getStudentRank(User $student, ?string $className = null, ?string $search = null): int
    {
        $totalExp = (int) $student->expTransactions()->sum('amount');

        $query = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'));
        self::applyFilters($query, $className, $search);

        return $query
            ->where(function ($q) use ($totalExp, $student) {
                $q->whereRaw(self::totalExpExpr() . ' > ?', [$totalExp])
                    ->orWhere(function ($q2) use ($totalExp, $student) {
                        $q2->whereRaw(self::totalExpExpr() . ' = ?', [$totalExp])
                            ->where('users.id', '<', $student->id);
                    });
            })
            ->count() + 1;
    }

    public static function rankLabel(int $rank, $totalExp): string
    {
        return (int) $totalExp > 0 ? '#' . $rank : '-';
    }

    public static function getStudentRankData(User $student, ?string $className = null, ?string $search = null): array
    {
        $totalExp = (int) $student->expTransactions()->sum('amount');
        $rank = self::getStudentRank($student, $className, $search);
        $levelData = $student->getLevelData();

        return [
            'rank' => $rank,
            'rank_label' => self::rankLabel($rank, $totalExp),
            'total_exp' => $totalExp,
            'level' => $levelData['current_level']->name ?? 'Beginner',
            'level_number' => $levelData['current_level']->level ?? 1,
        ];
    }

    public static function getStats(?string $className = null): array
    {
        $query = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'));

        if ($className) {
            $query->where('class_name', $className);
        }

        $stats = (clone $query)
            ->leftJoin('student_exp_transactions', 'users.id', '=', 'student_exp_transactions.student_id')
            ->selectRaw('COUNT(DISTINCT users.id) as total_students')
            ->selectRaw('COALESCE(SUM(student_exp_transactions.amount), 0) as total_exp')
            ->first();

        return [
            'total_students' => (int) $stats->total_students,
            'total_exp' => (int) $stats->total_exp,
        ];
    }

    public static function getStatsAdvanced(?string $className = null): array
    {
        $query = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'));

        if ($className) {
            $query->where('class_name', $className);
        }

        $stats = (clone $query)
            ->leftJoin('student_exp_transactions', 'users.id', '=', 'student_exp_transactions.student_id')
            ->leftJoin('task_assignments', 'users.id', '=', 'task_assignments.student_id')
            ->selectRaw('COUNT(DISTINCT users.id) as total_students')
            ->selectRaw('COUNT(DISTINCT CASE WHEN ' . self::totalExpExpr() . ' > 0 THEN users.id END) as total_with_exp')
            ->selectRaw('COUNT(DISTINCT CASE WHEN task_assignments.status = ? THEN task_assignments.id END) as total_completed', ['completed'])
            ->first();

        $totalClasses = (clone $query)
            ->whereNotNull('class_name')
            ->distinct()
            ->count('class_name');

        return [
            'total_students' => (int) $stats->total_students,
            'total_with_exp' => (int) $stats->total_with_exp,
            'total_completed' => (int) $stats->total_completed,
            'total_classes' => $totalClasses,
        ];
    }

    public static function getTopStudents(int $limit = 10): Collection
    {
        return self::getRankings($limit);
    }

    public static function getClassNames(): Collection
    {
        return User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->whereNotNull('class_name')
            ->distinct()
            ->pluck('class_name');
    }
}
