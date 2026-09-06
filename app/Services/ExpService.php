<?php
namespace App\Services;

use App\Models\User;
use App\Models\StudentExpTransaction;
use App\Models\Evaluation;
use App\Models\TaskAssignment;
use App\Models\Level;

class ExpService
{
    public static function calculateExp(int $score, int $maximumScore, int $baseExp): int
    {
        if ($maximumScore <= 0) return 0;
        return (int) round($baseExp * $score / $maximumScore);
    }

    public static function grantExp(User $student, int $amount, string $reason = null, ?TaskAssignment $assignment = null, ?Evaluation $evaluation = null): StudentExpTransaction
    {
        // Prevent duplicate EXP for same evaluation
        if ($evaluation) {
            $existing = StudentExpTransaction::where('evaluation_id', $evaluation->id)->first();
            if ($existing) {
                return $existing;
            }
        }

        return StudentExpTransaction::create([
            'student_id' => $student->id,
            'task_assignment_id' => $assignment?->id,
            'evaluation_id' => $evaluation?->id,
            'amount' => $amount,
            'reason' => $reason,
        ]);
    }

    public static function getTotalExp(User $student): int
    {
        return (int) StudentExpTransaction::where('student_id', $student->id)->sum('amount');
    }

    public static function getCurrentLevel(User $student): ?\App\Models\Level
    {
        $totalExp = self::getTotalExp($student);
        return Level::where('required_exp', '<=', $totalExp)->orderByDesc('required_exp')->first();
    }

    public static function getNextLevel(User $student): ?\App\Models\Level
    {
        $currentLevel = self::getCurrentLevel($student);
        if (!$currentLevel) {
            return Level::orderBy('required_exp')->first();
        }
        return Level::where('level', '>', $currentLevel->level)->orderBy('level')->first();
    }

    public static function getExpForNextLevel(User $student): int
    {
        $totalExp = self::getTotalExp($student);
        $nextLevel = self::getNextLevel($student);
        if (!$nextLevel) return 0;
        $remaining = $nextLevel->required_exp - $totalExp;
        return max(0, $remaining);
    }

    public static function getLevelProgress(User $student): float
    {
        $totalExp = self::getTotalExp($student);
        $currentLevel = self::getCurrentLevel($student);
        $nextLevel = self::getNextLevel($student);

        if (!$currentLevel) return 0;
        if (!$nextLevel) return 100;

        $currentRequired = $currentLevel->required_exp;
        $nextRequired = $nextLevel->required_exp;
        $expInLevel = $totalExp - $currentRequired;
        $expRange = $nextRequired - $currentRequired;

        if ($expRange <= 0) return 100;
        return min(100, round($expInLevel / $expRange * 100, 1));
    }
}
