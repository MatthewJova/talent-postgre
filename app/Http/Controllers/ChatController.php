<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;

class ChatController extends Controller
{
    public function conversations(Request $request)
    {
        $userId = Auth::id();

        $conversations = Conversation::query()
            ->whereHas('participants', fn($q) => $q->where('user_id', $userId))
            ->with(['participants.user:id,name,avatar,student_code,teacher_code,role_label'])
            ->get()
            ->map(function ($conversation) use ($userId) {
                $other = $conversation->getOtherParticipant($userId);
                $myParticipant = $conversation->getParticipant($userId);

                // Get latest message (reorder clears the relationship's default 'oldest' ordering)
                $lastMessage = $conversation->messages()->reorder()->latest()->first();

                $unreadCount = Message::where('conversation_id', $conversation->id)
                    ->where('user_id', '!=', $userId)
                    ->where('created_at', '>', $myParticipant->last_read_at ?? $myParticipant->created_at)
                    ->count();

                return [
                    'id' => $conversation->id,
                    'user' => [
                        'id' => $other->user->id,
                        'name' => $other->user->name,
                        'avatar' => $other->user->avatar,
                        'role' => $this->getUserRoleLabel($other->user),
                    ],
                    'last_message' => $lastMessage?->body,
                    'last_message_type' => $lastMessage?->message_type,
                    'last_message_time' => $lastMessage?->created_at?->diffForHumans(),
                    'last_message_at' => $lastMessage?->created_at?->toIso8601String(),
                    'unread_count' => $unreadCount,
                ];
            })
            ->sortByDesc('last_message_at')
            ->values();

        return response()->json($conversations);
    }

    public function storeConversation(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $userId = Auth::id();
        $otherUserId = $request->user_id;

        if ($userId === $otherUserId) {
            return response()->json(['message' => 'Tidak dapat chat dengan diri sendiri.'], 422);
        }

        $existing = Conversation::whereHas('participants', fn($q) => $q->where('user_id', $userId))
            ->whereHas('participants', fn($q) => $q->where('user_id', $otherUserId))
            ->first();

        if ($existing) {
            return response()->json(['conversation_id' => $existing->id]);
        }

        $conversation = Conversation::create();
        $conversation->participants()->create(['user_id' => $userId]);
        $conversation->participants()->create(['user_id' => $otherUserId]);

        return response()->json(['conversation_id' => $conversation->id], 201);
    }

    public function messages(Request $request, Conversation $conversation)
    {
        if (!$conversation->isParticipant(Auth::id())) {
            abort(403);
        }

        $cursor = $request->input('cursor');
        $query = $conversation->messages()
            ->with('user:id,name,avatar')
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc');

        if ($cursor) {
            $query->where('id', '>', $cursor);
        }

        $messages = $query->limit(50)->get();

        return response()->json([
            'messages' => $messages,
            'has_more' => $messages->count() === 50,
        ]);
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        if (!$conversation->isParticipant(Auth::id())) {
            abort(403);
        }

        $request->validate([
            'body' => ['nullable', 'string', 'max:5000'],
            'attachment' => ['nullable', File::image()->max(5120)],
        ]);

        $hasBody = $request->filled('body');
        $hasAttachment = $request->hasFile('attachment');

        if (!$hasBody && !$hasAttachment) {
            return response()->json(['message' => 'Pesan tidak boleh kosong.'], 422);
        }

        $messageType = 'text';
        $data = [
            'conversation_id' => $conversation->id,
            'user_id' => Auth::id(),
            'body' => $request->input('body'),
            'message_type' => 'text',
        ];

        if ($hasAttachment) {
            $file = $request->file('attachment');
            $path = $file->store('chat/attachments', 'public');
            $data['message_type'] = 'image';
            $data['attachment_path'] = $path;
            $data['attachment_original_name'] = $file->getClientOriginalName();
            $data['attachment_size'] = $file->getSize();
            $data['attachment_mime_type'] = $file->getMimeType();
        }

        $message = Message::create($data);
        $message->load('user:id,name,avatar');

        return response()->json(['message' => $message]);
    }

    public function markAsRead(Request $request, Conversation $conversation)
    {
        if (!$conversation->isParticipant(Auth::id())) {
            abort(403);
        }

        $participant = $conversation->getParticipant(Auth::id());
        if ($participant) {
            $participant->markAsRead();
        }

        return response()->json(['success' => true]);
    }

    public function destroyMessage(Request $request, Message $message)
    {
        if ($message->user_id !== Auth::id()) {
            abort(403);
        }

        if ($message->hasAttachment()) {
            Storage::disk('public')->delete($message->attachment_path);
        }

        $message->delete();

        return response()->json(['success' => true]);
    }

    public function searchUsers(Request $request)
    {
        $query = $request->input('q', '');

        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $users = User::where('id', '!=', Auth::id())
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('username', 'like', "%{$query}%")
                    ->orWhere('student_code', 'like', "%{$query}%")
                    ->orWhere('teacher_code', 'like', "%{$query}%");
            })
            ->select('id', 'name', 'avatar', 'student_code', 'teacher_code', 'role_label')
            ->limit(20)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'avatar' => $user->avatar,
                    'role' => $this->getUserRoleLabel($user),
                ];
            });

        return response()->json($users);
    }

    public function attachment(Message $message)
    {
        if (!$message->hasAttachment()) {
            abort(404);
        }

        if (!$message->conversation->isParticipant(Auth::id())) {
            abort(403);
        }

        if (!Storage::disk('public')->exists($message->attachment_path)) {
            abort(404);
        }

        return Storage::disk('public')->download(
            $message->attachment_path,
            $message->attachment_original_name
        );
    }

    private function getUserRoleLabel(User $user): string
    {
        $roles = $user->getRoleNames();
        if ($roles->contains('Admin')) return 'Admin';
        if ($roles->contains('Guru')) return 'Guru';
        if ($roles->contains('Siswa')) return 'Siswa';
        return 'User';
    }

    public function unreadCount()
    {
        $userId = Auth::id();

        // Single query: join conversations -> participants -> messages, count unread
        $totalUnread = Message::query()
            ->where('user_id', '!=', $userId)
            ->whereExists(function ($q) use ($userId) {
                $q->select(DB::raw(1))
                    ->from('conversation_participants')
                    ->whereColumn('conversation_id', 'messages.conversation_id')
                    ->where('user_id', $userId)
                    ->where(function ($q2) {
                        $q2->whereNull('last_read_at')
                            ->orWhereColumn('messages.created_at', '>', 'conversation_participants.last_read_at');
                    });
            })
            ->count();

        return response()->json(['count' => $totalUnread]);
    }
}
