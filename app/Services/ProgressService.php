<?php
namespace App\Services;

use App\Models\User;
use App\Models\TaskAssignment;
use Illuminate\Support\Facades\DB;

class ProgressService
{
    public static function getCompletedTasksCount(User $student): int
    {
        return TaskAssignment::where('student_id', $student->id)
            ->where('status', 'completed')
            ->count();
    }

    public static function getTotalAssignedTasksCount(User $student): int
    {
        return TaskAssignment::where('student_id', $student->id)->count();
    }

    public static function getProgressPercentage(User $student): float
    {
        $total = self::getTotalAssignedTasksCount($student);
        if ($total === 0) return 0;
        $completed = self::getCompletedTasksCount($student);
        return round($completed / $total * 100, 1);
    }

    /**
     * Get progress data for a single student using a single grouped query.
     * Returns ['total' => int, 'completed' => int, 'percentage' => float]
     */
    public static function getProgressData(User $student): array
    {
        $row = TaskAssignment::where('student_id', $student->id)
            ->select(
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            )
            ->first();

        $total = (int) ($row->total ?? 0);
        $completed = (int) ($row->completed ?? 0);

        return [
            'total' => $total,
            'completed' => $completed,
            'percentage' => $total > 0 ? round($completed / $total * 100, 1) : 0,
        ];
    }

    /**
     * Get per-category progress for a student in a single grouped query.
     * Returns collection of ['category_id', 'name', 'total', 'completed', 'percentage']
     */
    public static function getCategoryProgressData(User $student): array
    {
        $rows = TaskAssignment::where('student_id', $student->id)
            ->join('tasks', 'task_assignments.task_id', '=', 'tasks.id')
            ->leftJoin('categories', 'tasks.category_id', '=', 'categories.id')
            ->select(
                'tasks.category_id',
                'categories.name as category_name',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN task_assignments.status = 'completed' THEN 1 ELSE 0 END) as completed")
            )
            ->groupBy('tasks.category_id', 'categories.name')
            ->get();

        return $rows->map(fn($row) => [
            'id' => $row->category_id,
            'name' => $row->category_name ?? 'Uncategorized',
            'total' => (int) $row->total,
            'completed' => (int) $row->completed,
            'percentage' => $row->total > 0 ? round($row->completed / $row->total * 100, 1) : 0,
        ])->toArray();
    }

    /**
     * Batch get progress for multiple students in minimal queries.
     * Returns array keyed by student_id => ['total' => int, 'completed' => int, 'percentage' => float]
     */
    public static function getProgressDataForStudents(array $studentIds): array
    {
        if (empty($studentIds)) return [];

        $results = TaskAssignment::whereIn('student_id', $studentIds)
            ->select('student_id', DB::raw('COUNT(*) as total'), DB::raw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed"))
            ->groupBy('student_id')
            ->get()
            ->keyBy('student_id');

        $progress = [];
        foreach ($studentIds as $id) {
            $row = $results->get($id);
            $total = $row ? (int) $row->total : 0;
            $completed = $row ? (int) $row->completed : 0;
            $progress[$id] = [
                'total' => $total,
                'completed' => $completed,
                'percentage' => $total > 0 ? round($completed / $total * 100, 1) : 0,
            ];
        }

        return $progress;
    }

    /**
     * Batch get total assigned tasks count for multiple students.
     * Returns array keyed by student_id => count
     */
    public static function getTotalAssignedTasksCountForStudents(array $studentIds): array
    {
        if (empty($studentIds)) return [];

        return TaskAssignment::whereIn('student_id', $studentIds)
            ->select('student_id', DB::raw('COUNT(*) as total'))
            ->groupBy('student_id')
            ->pluck('total', 'student_id')
            ->toArray();
    }
}
