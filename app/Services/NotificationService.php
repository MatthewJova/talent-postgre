<?php
namespace App\Services;

use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    public static function create(User $user, string $title, string $message, string $type = null, array $data = []): Notification
    {
        return Notification::create([
            'user_id' => $user->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'data' => $data,
        ]);
    }

    public static function getUnreadCount(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->count();
    }

    public static function getLatest(User $user, int $limit = 10): \Illuminate\Database\Eloquent\Collection
    {
        return Notification::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

    public static function markAllAsRead(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public static function getUrl(?string $type, ?array $data): ?string
    {
        if (!$type || !$data) {
            return null;
        }

        $user = auth()->user();
        $isTeacher = $user && $user->hasAnyPermission(['tasks.create', 'submissions.review']);

        return match ($type) {
            'task_assigned' => isset($data['task_assignment_id'])
                ? route('student.tasks.show', $data['task_assignment_id'])
                : (isset($data['task_id']) ? route('teacher.tasks.show', $data['task_id']) : null),
            'submission' => $isTeacher
                ? (isset($data['submission_id']) ? route('teacher.submissions.show', $data['submission_id']) : null)
                : (isset($data['task_assignment_id']) ? route('student.tasks.show', $data['task_assignment_id']) : null),
            'evaluation' => isset($data['task_assignment_id'])
                ? route('student.tasks.show', $data['task_assignment_id'])
                : null,
            'comment' => ($isTeacher
                ? (isset($data['task_id']) ? route('teacher.tasks.show', $data['task_id']) : null)
                : (isset($data['task_id']) ? self::getStudentTaskUrlFromTaskId($data['task_id'], $user) : null))
                . (isset($data['comment_id']) ? '#comment-' . $data['comment_id'] : ''),
            default => null,
        };
    }

    /**
     * Batch resolve URLs for notifications to avoid per-notification queries.
     * Returns array keyed by notification ID => url
     */
    public static function getUrlsForNotifications($notifications): array
    {
        $urls = [];
        // Pre-fetch student assignments for comment notifications to avoid N+1
        $taskIds = $notifications->pluck('data.task_id')->filter()->unique()->values()->toArray();
        $user = auth()->user();
        $assignmentMap = [];

        if (!empty($taskIds) && $user && !$user->hasAnyPermission(['tasks.create', 'submissions.review'])) {
            $assignments = \App\Models\TaskAssignment::whereIn('task_id', $taskIds)
                ->where('student_id', $user->id)
                ->pluck('id', 'task_id')
                ->toArray();
            $assignmentMap = $assignments;
        }

        foreach ($notifications as $notification) {
            $urls[$notification->id] = self::getUrlFromCache($notification->type, $notification->data, $assignmentMap);
        }

        return $urls;
    }

    private static function getUrlFromCache(?string $type, ?array $data, array $assignmentMap): ?string
    {
        if (!$type || !$data) return null;

        $user = auth()->user();
        $isTeacher = $user && $user->hasAnyPermission(['tasks.create', 'submissions.review']);

        return match ($type) {
            'task_assigned' => isset($data['task_assignment_id'])
                ? route('student.tasks.show', $data['task_assignment_id'])
                : (isset($data['task_id']) ? route('teacher.tasks.show', $data['task_id']) : null),
            'submission' => $isTeacher
                ? (isset($data['submission_id']) ? route('teacher.submissions.show', $data['submission_id']) : null)
                : (isset($data['task_assignment_id']) ? route('student.tasks.show', $data['task_assignment_id']) : null),
            'evaluation' => isset($data['task_assignment_id'])
                ? route('student.tasks.show', $data['task_assignment_id'])
                : null,
            'comment' => ($isTeacher
                ? (isset($data['task_id']) ? route('teacher.tasks.show', $data['task_id']) : null)
                : (isset($data['task_id']) && isset($assignmentMap[$data['task_id']])
                    ? route('student.tasks.show', $assignmentMap[$data['task_id']])
                    : null))
                . (isset($data['comment_id']) ? '#comment-' . $data['comment_id'] : ''),
            default => null,
        };
    }

    public static function getIcon(?string $type): string
    {
        return match ($type) {
            'task_assigned' => 'clipboard-check',
            'task_created' => 'plus-circle',
            'submission' => 'send',
            'evaluation' => 'check-circle',
            'comment' => 'message-circle',
            default => 'bell',
        };
    }

    public static function getIconColor(?string $type): string
    {
        return match ($type) {
            'task_assigned' => 'bg-blue-100 text-blue-600',
            'task_created' => 'bg-purple-100 text-purple-600',
            'submission' => 'bg-orange-100 text-orange-600',
            'evaluation' => 'bg-green-100 text-green-600',
            'comment' => 'bg-cyan-100 text-cyan-600',
            default => 'bg-indigo-100 text-indigo-600',
        };
    }

    private static function getStudentTaskUrlFromTaskId(int $taskId, User $user): ?string
    {
        $assignment = \App\Models\TaskAssignment::where('task_id', $taskId)
            ->where('student_id', $user->id)
            ->first();

        return $assignment ? route('student.tasks.show', $assignment) : null;
    }
}
