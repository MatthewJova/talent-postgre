@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('teacher.tasks.index') }}" class="p-2 text-surface-400 hover:text-surface-600 hover:bg-surface-100 rounded-xl transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="page-title">{{ $task->title }}</h1>
                <div class="flex items-center gap-2 mt-1 flex-wrap">
                    @if($task->difficulty === 'easy')
                        <span class="badge-success">Easy</span>
                    @elseif($task->difficulty === 'medium')
                        <span class="badge-warning">Medium</span>
                    @else
                        <span class="badge-danger">Hard</span>
                    @endif
                    @if($task->status === 'published')
                        <span class="badge-success">Published</span>
                    @else
                        <span class="badge-primary">Draft</span>
                    @endif
                </div>
            </div>
        </div>
        @can('tasks.edit')
            <a href="{{ route('teacher.tasks.edit', $task) }}" class="btn-primary inline-flex items-center gap-2">
                <i data-lucide="pencil" class="w-4 h-4"></i>
                Edit Task
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Task Details -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            <!-- Description & Instructions -->
            <div class="card p-6">
                <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Task Details</h2>
                <div class="flex flex-col gap-4">
                    <div>
                        <h3 class="text-[13px] font-medium text-surface-500">Description</h3>
                        <p class="mt-1 text-[13px] text-surface-900 whitespace-pre-wrap">{{ $task->description }}</p>
                    </div>
                    @if($task->instructions)
                        <div>
                            <h3 class="text-[13px] font-medium text-surface-500">Instructions</h3>
                            <p class="mt-1 text-[13px] text-surface-900 whitespace-pre-wrap">{{ $task->instructions }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Assigned Students -->
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-surface-100">
                    <h2 class="text-[15px] font-semibold text-surface-900">Assigned Students ({{ $task->assignments->count() }})</h2>
                </div>

                <!-- Desktop Table -->
                <div class="overflow-x-auto hidden sm:block">
                    <table class="w-full">
                        <thead>
                            <tr class="table-header">
                                <th class="table-cell font-semibold text-surface-500">Student</th>
                                <th class="table-cell font-semibold text-surface-500">Status</th>
                                <th class="table-cell font-semibold text-surface-500">Submission</th>
                                <th class="table-cell font-semibold text-surface-500 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($task->assignments as $assignment)
                                <tr class="table-row">
                                    <td class="table-cell">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                                <span class="text-primary-600 font-semibold text-[11px]">{{ strtoupper(substr($assignment->student->name ?? 'U', 0, 1)) }}</span>
                                            </div>
                                            <span class="text-[13px] font-medium text-surface-900">{{ $assignment->student->name ?? 'Unknown' }}</span>
                                        </div>
                                    </td>
                                    <td class="table-cell">
                                        @if($assignment->status === 'completed')
                                            <span class="badge-success">Completed</span>
                                        @elseif($assignment->status === 'in_progress')
                                            <span class="badge-warning">In Progress</span>
                                        @else
                                            <span class="badge-primary">Pending</span>
                                        @endif
                                    </td>
                                    <td class="table-cell">
                                        @if($assignment->submission)
                                            <a href="{{ route('teacher.submissions.show', $assignment->submission) }}" class="text-[13px] text-primary-600 hover:text-primary-800 font-medium">
                                                View Submission
                                            </a>
                                        @else
                                            <span class="text-[13px] text-surface-400">No submission</span>
                                        @endif
                                    </td>
                                    <td class="table-cell text-right">
                                        @if($assignment->submission)
                                            <a href="{{ route('teacher.submissions.show', $assignment->submission) }}" class="p-2 text-surface-400 hover:text-indigo-600 hover:bg-surface-100 rounded-xl transition-colors">
                                                <i data-lucide="eye" class="w-4 h-4"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center">
                                        <p class="text-surface-500 text-[13px]">No students assigned</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="sm:hidden divide-y divide-surface-100">
                    @forelse($task->assignments as $assignment)
                        <div class="p-4">
                            <div class="flex items-start justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-primary-100 rounded-full flex items-center justify-center">
                                        <span class="text-primary-600 font-semibold text-[11px]">{{ strtoupper(substr($assignment->student->name ?? 'U', 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-medium text-surface-900">{{ $assignment->student->name ?? 'Unknown' }}</p>
                                        <div class="flex items-center gap-2 mt-1">
                                            @if($assignment->status === 'completed')
                                                <span class="badge-success text-[10px]">Completed</span>
                                            @elseif($assignment->status === 'in_progress')
                                                <span class="badge-warning text-[10px]">In Progress</span>
                                            @else
                                                <span class="badge-primary text-[10px]">Pending</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if($assignment->submission)
                                    <a href="{{ route('teacher.submissions.show', $assignment->submission) }}"
                                       class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                @endif
                            </div>
                            @if($assignment->submission)
                                <a href="{{ route('teacher.submissions.show', $assignment->submission) }}" class="mt-2 block text-[12px] text-primary-600 hover:text-primary-800 font-medium">
                                    View Submission
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center">
                            <p class="text-surface-500 text-[13px]">No students assigned</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Comments Section -->
            <div class="card p-6" x-data="commentSection()" x-init="init()">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-[15px] font-semibold text-surface-900">
                        <i data-lucide="message-circle" class="w-5 h-5 inline mr-2 text-surface-400"></i>
                        Komentar (<span x-text="commentCount">{{ $task->comments->count() }}</span>)
                    </h2>
                </div>

                <!-- Comment Error -->
                <div x-show="commentError" x-cloak class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl">
                    <p class="text-[13px] text-red-600" x-text="commentError"></p>
                </div>

                <!-- Comment Form -->
                <form @submit.prevent="submitComment($event)" class="mb-6">
                    @csrf
                    <div class="flex gap-3">
                        <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center shrink-0">
                            <span class="text-amber-600 font-semibold text-[11px]">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <div class="flex-1">
                            <textarea
                                name="body"
                                x-model="newComment"
                                rows="3"
                                required
                                maxlength="1000"
                                class="input-field resize-none"
                                placeholder="Tulis komentar atau instruksi untuk siswa..."></textarea>
                            <div class="flex justify-end mt-2">
                                <button type="submit" :disabled="submitting" class="btn-primary inline-flex items-center gap-2 disabled:opacity-50">
                                    <span x-show="!submitting">
                                        <i data-lucide="send" class="w-4 h-4"></i>
                                        Kirim
                                    </span>
                                    <span x-show="submitting" class="flex items-center">
                                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Mengirim...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

                <!-- Comments List -->
                <div class="flex flex-col gap-4" id="comments-list">
                    @forelse($task->comments as $comment)
                        <div id="comment-{{ $comment->id }}" class="border border-surface-100 rounded-xl p-4 {{ $comment->isReply() ? 'ml-8 bg-surface-50' : '' }}">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 {{ $comment->user->isGuru() ? 'bg-amber-100' : 'bg-primary-100' }} rounded-full flex items-center justify-center shrink-0">
                                    <span class="{{ $comment->user->isGuru() ? 'text-amber-600' : 'text-primary-600' }} font-semibold text-[11px]">{{ strtoupper(substr($comment->user->name, 0, 1)) }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="text-[13px] font-semibold text-surface-900">{{ $comment->user->name }}</span>
                                        @if($comment->user->isGuru())
                                            <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Guru</span>
                                        @else
                                            <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-primary-100 text-primary-700">Siswa</span>
                                        @endif
                                        <span class="text-[11px] text-surface-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-1 text-[13px] text-surface-700 whitespace-pre-wrap">{{ $comment->body }}</p>
                                    <div class="mt-2 flex items-center gap-3">
                                        <button
                                            type="button"
                                            @click="replyingTo = replyingTo === {{ $comment->id }} ? null : {{ $comment->id }}; $nextTick(() => { const el = document.getElementById('reply-input-{{ $comment->id }}'); if(el) el.focus(); })"
                                            class="text-[11px] text-surface-500 hover:text-indigo-600 transition-colors inline-flex items-center">
                                            <i data-lucide="reply" class="w-3 h-3 mr-1"></i>
                                            Balas
                                        </button>
                                        @if($comment->user_id === auth()->id())
                                            <button
                                                type="button"
                                                @click="deleteComment({{ $comment->id }})"
                                                class="text-[11px] text-surface-500 hover:text-red-600 transition-colors inline-flex items-center">
                                                <i data-lucide="trash-2" class="w-3 h-3 mr-1"></i>
                                                Hapus
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Reply Form -->
                                    <div x-show="replyingTo === {{ $comment->id }}" x-cloak class="mt-3" x-transition>
                                        <form @submit.prevent="submitReply({{ $comment->id }}, {{ $comment->id }}, $event)">
                                            @csrf
                                            <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                            <textarea
                                                id="reply-input-{{ $comment->id }}"
                                                x-model="replyBody[{{ $comment->id }}]"
                                                rows="2"
                                                required
                                                maxlength="1000"
                                                class="input-field resize-none"
                                                placeholder="Tulis balasan..."></textarea>
                                            <div class="flex justify-end gap-2 mt-2">
                                                <button type="button" @click="replyingTo = null" class="btn-secondary text-[11px]">Batal</button>
                                                <button type="submit" :disabled="replySubmitting" class="btn-primary text-[11px] disabled:opacity-50">Balas</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Replies -->
                            <div class="mt-3 ml-11 flex flex-col gap-3" id="replies-{{ $comment->id }}">
                                @foreach($comment->replies as $reply)
                                    <div id="comment-{{ $reply->id }}" class="border-l-2 border-primary-200 pl-3">
                                        <div class="flex items-start gap-3">
                                            <div class="w-6 h-6 {{ $reply->user->isGuru() ? 'bg-amber-100' : 'bg-primary-100' }} rounded-full flex items-center justify-center shrink-0">
                                                <span class="{{ $reply->user->isGuru() ? 'text-amber-600' : 'text-primary-600' }} font-semibold text-[10px]">{{ strtoupper(substr($reply->user->name, 0, 1)) }}</span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <span class="text-[13px] font-semibold text-surface-900">{{ $reply->user->name }}</span>
                                                    @if($reply->user->isGuru())
                                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Guru</span>
                                                    @else
                                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-primary-100 text-primary-700">Siswa</span>
                                                    @endif
                                                    <span class="text-[11px] text-surface-400">{{ $reply->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="mt-1 text-[13px] text-surface-700 whitespace-pre-wrap">{{ $reply->body }}</p>
                                                <div class="mt-1 flex items-center gap-3">
                                                    <button
                                                        type="button"
                                                        @click="replyingTo = replyingTo === {{ $reply->id }} ? null : {{ $reply->id }}; $nextTick(() => { const el = document.getElementById('reply-input-{{ $reply->id }}'); if(el) el.focus(); })"
                                                        class="text-[11px] text-surface-500 hover:text-indigo-600 transition-colors inline-flex items-center">
                                                        <i data-lucide="reply" class="w-3 h-3 mr-1"></i>
                                                        Balas
                                                    </button>
                                                    @if($reply->user_id === auth()->id())
                                                        <button
                                                            type="button"
                                                            @click="deleteComment({{ $reply->id }})"
                                                            class="text-[11px] text-surface-500 hover:text-red-600 transition-colors inline-flex items-center">
                                                            <i data-lucide="trash-2" class="w-3 h-3 mr-1"></i>
                                                            Hapus
                                                        </button>
                                                    @endif
                                                </div>

                                                <!-- Reply Form for Reply -->
                                                <div x-show="replyingTo === {{ $reply->id }}" x-cloak class="mt-3" x-transition>
                                                    <form @submit.prevent="submitReply({{ $comment->id }}, {{ $reply->id }}, $event)">
                                                        @csrf
                                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                                        <textarea
                                                            id="reply-input-{{ $reply->id }}"
                                                            x-model="replyBody[{{ $reply->id }}]"
                                                            rows="2"
                                                            required
                                                            maxlength="1000"
                                                            class="input-field resize-none"
                                                            placeholder="Tulis balasan..."></textarea>
                                                        <div class="flex justify-end gap-2 mt-2">
                                                            <button type="button" @click="replyingTo = null" class="btn-secondary text-[11px]">Batal</button>
                                                            <button type="submit" :disabled="replySubmitting" class="btn-primary text-[11px] disabled:opacity-50">Balas</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div id="empty-comments" class="text-center py-8">
                            <div class="w-12 h-12 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="message-circle" class="w-6 h-6 text-surface-500"></i>
                            </div>
                            <p class="text-[13px] text-surface-500">Belum ada komentar. Siswa dapat bertanya melalui kolom komentar.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="flex flex-col gap-6">
            <div class="card p-6">
                <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Task Info</h2>
                <div class="flex flex-col gap-4">
                    <div>
                        <p class="text-[13px] text-surface-500">Category</p>
                        <p class="text-[13px] font-medium text-surface-900 mt-1">{{ $task->category->name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-[13px] text-surface-500">Deadline</p>
                        <p class="text-[13px] font-medium text-surface-900 mt-1">{{ $task->deadline?->format('M d, Y H:i') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-[13px] text-surface-500">Maximum Score</p>
                        <p class="text-[13px] font-medium text-surface-900 mt-1">{{ $task->maximum_score }}</p>
                    </div>
                    <div>
                        <p class="text-[13px] text-surface-500">Base EXP</p>
                        <p class="text-[13px] font-medium text-primary-600 mt-1">{{ $task->base_exp }} EXP</p>
                    </div>
                    <div>
                        <p class="text-[13px] text-surface-500">Created</p>
                        <p class="text-[13px] font-medium text-surface-900 mt-1">{{ $task->created_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function commentSection() {
    window.submitReplyFromForm = function(parentId, replyId, textareaEl) {
        const body = textareaEl.value;
        if (!body || !body.trim()) return;
        textareaEl.closest('[id^="reply-form-"]').classList.add('hidden');
        textareaEl.value = '';
        fetch('{{ route("teacher.tasks.comments.store", $task) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ body: body, parent_id: parentId }),
        })
        .then(r => r.json())
        .then(data => {
            if (data.success || data.comment) {
                document.dispatchEvent(new CustomEvent('reply-created', { detail: { parentId, comment: data.comment } }));
            }
        })
        .catch(() => alert('Gagal mengirim balasan.'));
    };

    return {
        replyingTo: null,
        replyBody: {},
        newComment: '',
        commentError: '',
        submitting: false,
        replySubmitting: false,
        commentCount: {{ $task->comments->count() }},
        taskId: {{ $task->id }},
        csrfToken: document.querySelector('meta[name="csrf-token"]').content,

        init() {
            const self = this;
            if (!window._replyCreatedListenerAdded) {
                document.addEventListener('reply-created', function(e) {
                    self.appendReply(e.detail.parentId, e.detail.comment);
                    self.commentCount++;
                });
                window._replyCreatedListenerAdded = true;
            }
            document.getElementById('comments-list').addEventListener('click', function(e) {
                const deleteBtn = e.target.closest('[data-action="delete-comment"]');
                if (deleteBtn) {
                    e.preventDefault();
                    self.deleteComment(parseInt(deleteBtn.dataset.commentId));
                    return;
                }
                const replyBtn = e.target.closest('[data-action="reply-to"]');
                if (replyBtn) {
                    e.preventDefault();
                    const commentId = parseInt(replyBtn.dataset.commentId);
                    const wasOpen = self.replyingTo === commentId;

                    document.querySelectorAll('#comments-list [id^="reply-form-"]').forEach(f => f.classList.add('hidden'));

                    self.replyingTo = wasOpen ? null : commentId;
                    self.replyBody[commentId] = '';

                    if (!wasOpen) {
                        const dynamicForm = document.getElementById('reply-form-' + commentId);
                        if (dynamicForm) {
                            dynamicForm.classList.remove('hidden');
                            const textarea = dynamicForm.querySelector('textarea');
                            if (textarea) {
                                textarea.value = '';
                                self.$nextTick(() => textarea.focus());
                            }
                            return;
                        }
                        self.$nextTick(() => {
                            const el = document.getElementById('reply-input-' + commentId);
                            if (el) el.focus();
                        });
                    }
                }
            });

            this.$nextTick(() => {
                lucide.createIcons();
            });
            window.addEventListener('load', () => {
                setTimeout(() => this.scrollToComment(), 500);
            });
            if (document.readyState === 'complete') {
                setTimeout(() => this.scrollToComment(), 500);
            }
        },

        scrollToComment() {
            const hash = window.location.hash;
            if (hash && hash.startsWith('#comment-')) {
                const el = document.querySelector(hash);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.classList.add('ring-2', 'ring-indigo-400', 'ring-offset-2', 'bg-indigo-50');
                    setTimeout(() => {
                        el.classList.remove('ring-2', 'ring-indigo-400', 'ring-offset-2', 'bg-indigo-50');
                    }, 3000);
                }
            }
        },

        async submitComment(e) {
            if (!this.newComment.trim()) return;
            this.submitting = true;
            this.commentError = '';

            try {
                const response = await fetch('{{ route("teacher.tasks.comments.store", $task) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ body: this.newComment }),
                });

                const data = await response.json();

                if (!response.ok) {
                    this.commentError = data.message || 'Gagal mengirim komentar.';
                    return;
                }

                this.appendComment(data.comment);
                this.newComment = '';
                this.commentCount++;
            } catch (err) {
                this.commentError = 'Terjadi kesalahan. Silakan coba lagi.';
            } finally {
                this.submitting = false;
            }
        },

        async submitReply(parentId, replyId, e) {
            let body = this.replyBody[replyId];
            if (!body || !body.trim()) {
                const dynamicForm = document.getElementById('reply-form-' + replyId);
                if (dynamicForm) {
                    const textarea = dynamicForm.querySelector('textarea');
                    if (textarea) body = textarea.value;
                }
            }
            if (!body || !body.trim()) return;
            this.replySubmitting = true;
            this.commentError = '';

            try {
                const response = await fetch('{{ route("teacher.tasks.comments.store", $task) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ body: body, parent_id: parentId }),
                });

                const data = await response.json();

                if (!response.ok) {
                    this.commentError = data.message || 'Gagal mengirim balasan.';
                    return;
                }

                this.appendReply(parentId, data.comment);
                this.replyBody[replyId] = '';
                const dynamicForm = document.getElementById('reply-form-' + replyId);
                if (dynamicForm) {
                    const textarea = dynamicForm.querySelector('textarea');
                    if (textarea) textarea.value = '';
                    dynamicForm.classList.add('hidden');
                }
                this.replyingTo = null;
                this.commentCount++;
            } catch (err) {
                this.commentError = 'Terjadi kesalahan. Silakan coba lagi.';
            } finally {
                this.replySubmitting = false;
            }
        },

        async deleteComment(commentId) {
            if (!confirm('Yakin ingin menghapus komentar ini?')) return;

            try {
                const response = await fetch('{{ route("teacher.tasks.comments.destroy", [$task, "__ID__"]) }}'.replace('__ID__', commentId), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': this.csrfToken,
                        'Accept': 'application/json',
                    },
                });

                const data = await response.json();

                if (data.success) {
                    const el = document.getElementById('comment-' + commentId);
                    if (el) {
                        el.style.transition = 'opacity 0.3s, transform 0.3s';
                        el.style.opacity = '0';
                        el.style.transform = 'translateX(-20px)';
                        setTimeout(() => el.remove(), 300);
                    }
                    this.commentCount--;
                }
            } catch (err) {
                alert('Gagal menghapus komentar.');
            }
        },

        appendComment(comment) {
            const emptyEl = document.getElementById('empty-comments');
            if (emptyEl) emptyEl.remove();

            const list = document.getElementById('comments-list');
            const isGuru = comment.user.is_guru;
            const avatarClass = isGuru ? 'bg-amber-100' : 'bg-primary-100';
            const nameClass = isGuru ? 'text-amber-600' : 'text-primary-600';
            const badge = isGuru
                ? '<span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Guru</span>'
                : '<span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-primary-100 text-primary-700">Siswa</span>';
            const canDelete = {{ auth()->id() }};

            const html = `
                <div id="comment-${comment.id}" class="border border-surface-100 rounded-xl p-4" style="opacity:0; transform:translateY(10px); transition: all 0.3s;">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 ${avatarClass} rounded-full flex items-center justify-center shrink-0">
                            <span class="${nameClass} font-semibold text-[11px]">${comment.user.name.charAt(0).toUpperCase()}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[13px] font-semibold text-surface-900">${comment.user.name}</span>
                                ${badge}
                                <span class="text-[11px] text-surface-400">${comment.created_at}</span>
                            </div>
                            <p class="mt-1 text-[13px] text-surface-700 whitespace-pre-wrap">${this.escapeHtml(comment.body)}</p>
                            <div class="mt-2 flex items-center gap-3">
                                <button type="button" data-action="reply-to" data-comment-id="${comment.id}"
                                    class="text-[11px] text-surface-500 hover:text-indigo-600 transition-colors inline-flex items-center">
                                    <i data-lucide="reply" class="w-3 h-3 mr-1"></i> Balas
                                </button>
                                ${comment.user.id === canDelete ? `
                                <button type="button" data-action="delete-comment" data-comment-id="${comment.id}"
                                    class="text-[11px] text-surface-500 hover:text-red-600 transition-colors inline-flex items-center">
                                    <i data-lucide="trash-2" class="w-3 h-3 mr-1"></i> Hapus
                                </button>` : ''}
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 ml-11 flex flex-col gap-3" id="replies-${comment.id}"></div>
                </div>`;

            list.insertAdjacentHTML('beforeend', html);
            const newEl = document.getElementById('comment-' + comment.id);
            requestAnimationFrame(() => {
                newEl.style.opacity = '1';
                newEl.style.transform = 'translateY(0)';
                newEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                lucide.createIcons();
            });
        },

        appendReply(parentId, comment) {
            const repliesContainer = document.getElementById('replies-' + parentId);
            if (!repliesContainer) return;

            const isGuru = comment.user.is_guru;
            const avatarClass = isGuru ? 'bg-amber-100' : 'bg-primary-100';
            const nameClass = isGuru ? 'text-amber-600' : 'text-primary-600';
            const badge = isGuru
                ? '<span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Guru</span>'
                : '<span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-primary-100 text-primary-700">Siswa</span>';
            const canDelete = {{ auth()->id() }};
            const isOwner = comment.user.id === canDelete;

            const html = `
                <div id="comment-${comment.id}" class="border-l-2 border-primary-200 pl-3" style="opacity:0; transform:translateX(-10px); transition: all 0.3s;">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 ${avatarClass} rounded-full flex items-center justify-center shrink-0">
                            <span class="${nameClass} font-semibold text-[10px]">${comment.user.name.charAt(0).toUpperCase()}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[13px] font-semibold text-surface-900">${comment.user.name}</span>
                                ${badge}
                                <span class="text-[11px] text-surface-400">${comment.created_at}</span>
                            </div>
                            <p class="mt-1 text-[13px] text-surface-700 whitespace-pre-wrap">${this.escapeHtml(comment.body)}</p>
                            <div class="mt-1 flex items-center gap-3">
                                <button type="button" data-action="reply-to" data-comment-id="${comment.id}"
                                    class="text-[11px] text-surface-500 hover:text-indigo-600 transition-colors inline-flex items-center">
                                    <i data-lucide="reply" class="w-3 h-3 mr-1"></i> Balas
                                </button>
                                ${isOwner ? `
                                <button type="button" data-action="delete-comment" data-comment-id="${comment.id}"
                                    class="text-[11px] text-surface-500 hover:text-red-600 transition-colors inline-flex items-center">
                                    <i data-lucide="trash-2" class="w-3 h-3 mr-1"></i> Hapus
                                </button>` : ''}
                            </div>

                            <div id="reply-form-${comment.id}" class="mt-3 hidden">
                                <form onsubmit="return false;">
                                    <input type="hidden" name="parent_id" value="${parentId}">
                                    <textarea
                                        id="reply-input-${comment.id}"
                                        rows="2"
                                        required
                                        maxlength="1000"
                                        class="input-field resize-none"
                                        placeholder="Tulis balasan..."></textarea>
                                    <div class="flex justify-end gap-2 mt-2">
                                        <button type="button" class="btn-secondary text-[11px]" onclick="document.getElementById('reply-form-${comment.id}').classList.add('hidden')">Batal</button>
                                        <button type="button" class="btn-primary text-[11px] disabled:opacity-50" onclick="submitReplyFromForm(${parentId}, ${comment.id}, this.closest('form').querySelector('textarea'))">Balas</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>`;

            repliesContainer.insertAdjacentHTML('beforeend', html);
            const newEl = document.getElementById('comment-' + comment.id);
            requestAnimationFrame(() => {
                newEl.style.opacity = '1';
                newEl.style.transform = 'translateX(0)';
                newEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                lucide.createIcons();
            });
        },

        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    };
}
</script>
@endpush
@endsection
