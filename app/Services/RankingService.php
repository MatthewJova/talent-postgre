<?php
namespace App\Services;

use App\Models\User;
use App\Models\StudentExpTransaction;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class RankingService
{
    private static function baseQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $totalExpExpr = '(SELECT COALESCE(SUM(student_exp_transactions.amount), 0) FROM student_exp_transactions WHERE student_id = users.id)';
        $levelExpr = '(SELECT levels.level FROM levels WHERE levels.required_exp <= (' . $totalExpExpr . ') ORDER BY levels.required_exp DESC LIMIT 1)';

        return User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->select(
                'users.id',
                'users.name',
                'users.avatar',
                'users.class_name',
                DB::raw("({$totalExpExpr}) as total_exp"),
                DB::raw("COALESCE(({$levelExpr}), 1) as level")
            )
            ->orderByDesc('total_exp');
    }

    public static function getRankings(int $limit = 50, ?string $className = null, ?string $search = null): \Illuminate\Support\Collection
    {
        $query = self::baseQuery();

        if ($className) {
            $query->where('class_name', $className);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%");
            });
        }

        return $query->limit($limit)->get();
    }

    public static function getStudentRank(User $student): int
    {
        $totalExp = $student->expTransactions()->sum('amount');
        return User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'))
            ->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM student_exp_transactions WHERE student_id = users.id) > ?', [$totalExp])
            ->count() + 1;
    }

    public static function getStudentRankData(User $student): array
    {
        $totalExp = $student->expTransactions()->sum('amount');
        $rank = self::getStudentRank($student);
        $levelData = $student->getLevelData();

        return [
            'rank' => $rank,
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

        $totalStudents = $query->count();

        $totalExpQuery = User::whereHas('roles', fn($q) => $q->where('name', 'Siswa'));
        if ($className) {
            $totalExpQuery->where('class_name', $className);
        }
        $totalExp = $totalExpQuery->join('student_exp_transactions', 'users.id', '=', 'student_exp_transactions.student_id')
            ->sum('student_exp_transactions.amount');

        return [
            'total_students' => $totalStudents,
            'total_exp' => (int) $totalExp,
        ];
    }

    public static function getTopStudents(int $limit = 10): \Illuminate\Support\Collection
    {
        return self::getRankings($limit);
    }
}
