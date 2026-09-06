<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Services\NotificationService;
use App\Services\WordFilterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        if (WordFilterService::containsProfanity($validated['body'])) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Komentar mengandung kata yang tidak pantas.'], 422);
            }
            return back()->withErrors(['body' => 'Komentar mengandung kata yang tidak pantas.'])->withInput();
        }

        if (isset($validated['parent_id'])) {
            $parentComment = Comment::findOrFail($validated['parent_id']);
            if ($parentComment->task_id !== $task->id) {
                abort(400, 'Invalid parent comment.');
            }
        }

        $comment = Comment::create([
            'task_id' => $task->id,
            'user_id' => $user->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'body' => $validated['body'],
        ]);

        $this->sendCommentNotifications($comment, $user, $task);

        $comment->load('user');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'comment' => [
                    'id' => $comment->id,
                    'body' => $comment->body,
                    'created_at' => $comment->created_at->diffForHumans(),
                    'user' => [
                        'id' => $comment->user->id,
                        'name' => $comment->user->name,
                        'is_guru' => $comment->user->isGuru(),
                    ],
                    'is_reply' => $comment->isReply(),
                    'parent_id' => $comment->parent_id,
                ],
            ]);
        }

        $redirectUrl = $user->isGuru()
            ? route('teacher.tasks.show', $task)
            : $this->getStudentTaskUrl($task, $user);

        return redirect($redirectUrl . '#comment-' . $comment->id)->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroy(Task $task, Comment $comment)
    {
        $user = Auth::user();

        if ($comment->user_id !== $user->id) {
            if (request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki izin untuk menghapus komentar ini.'], 403);
            }
            abort(403, 'Anda tidak memiliki izin untuk menghapus komentar ini.');
        }

        $commentId = $comment->id;
        $comment->delete();

        if (request()->expectsJson()) {
            return response()->json(['success' => true, 'comment_id' => $commentId]);
        }

        $redirectUrl = $user->isGuru()
            ? route('teacher.tasks.show', $task)
            : $this->getStudentTaskUrl($task, $user);

        return redirect($redirectUrl)->with('success', 'Komentar berhasil dihapus.');
    }

    private function sendCommentNotifications(Comment $comment, User $sender, Task $task): void
    {
        $senderName = $sender->name;
        $taskTitle = $task->title;
        $isReply = $comment->isReply();

        if ($sender->isGuru()) {
            $notificationTitle = $isReply ? 'Balasan Guru pada Komentar' : 'Komentar Baru dari Guru';
            $notificationMessage = $isReply
                ? "{$senderName} membalas komentar Anda pada task \"{$taskTitle}\""
                : "{$senderName} mengomentari task \"{$taskTitle}\"";

            // Batch fetch students to avoid N+1
            $studentIds = TaskAssignment::where('task_id', $task->id)->pluck('student_id')->toArray();
            $students = User::whereIn('id', $studentIds)->where('id', '!=', $sender->id)->get();

            foreach ($students as $student) {
                NotificationService::create(
                    $student,
                    $notificationTitle,
                    $notificationMessage,
                    'comment',
                    ['task_id' => $task->id, 'comment_id' => $comment->id]
                );
            }
        } else {
            $teacher = User::find($task->created_by);
            if ($teacher && $teacher->id !== $sender->id) {
                $notificationTitle = $isReply ? 'Balasan Siswa pada Komentar' : 'Komentar Baru dari Siswa';
                $notificationMessage = $isReply
                    ? "{$senderName} membalas komentar Anda pada task \"{$taskTitle}\""
                    : "{$senderName} mengomentari task \"{$taskTitle}\"";

                NotificationService::create(
                    $teacher,
                    $notificationTitle,
                    $notificationMessage,
                    'comment',
                    ['task_id' => $task->id, 'comment_id' => $comment->id]
                );
            }
        }
    }

    private function getStudentTaskUrl(Task $task, User $student): string
    {
        $assignment = TaskAssignment::where('task_id', $task->id)
            ->where('student_id', $student->id)
            ->first();

        return $assignment
            ? route('student.tasks.show', $assignment)
            : route('student.tasks.index');
    }
}
