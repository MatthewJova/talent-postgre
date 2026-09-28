@extends('layouts.app')

@section('title', $taskAssignment->task->title ?? 'Task Detail')

@section('content')
    <div x-data="taskSubmission()" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Header with Back Button -->
    <div class="flex items-center gap-4">
        <a href="{{ route('student.tasks.index') }}" class="p-2 rounded-xl hover:bg-surface-100 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5 text-gray-600"></i>
        </a>
        <div>
            <h1 class="page-title">{{ $taskAssignment->task->title ?? 'Task Detail' }}</h1>
            <p class="page-subtitle">View task details and submit your work</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Task Details Card -->
            <div class="card p-6">
                <h2 class="text-[15px] font-semibold text-gray-900 mb-4">Task Details</h2>
                
                <div class="prose prose-sm max-w-none text-gray-600">
                    {!! $taskAssignment->task->description ?? '<p class="text-surface-400">No description provided.</p>' !!}
                </div>

                @if($taskAssignment->task->instructions)
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h3 class="text-[13px] font-semibold text-gray-900 mb-3">Instructions</h3>
                        <div class="prose prose-sm max-w-none text-gray-600">
                            {!! $taskAssignment->task->instructions !!}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Submission Form (if no submission yet) -->
            @if(!$taskAssignment->submission)
                @can('submissions.create')
                <div class="card p-6">
                    <h2 class="text-[15px] font-semibold text-gray-900 mb-4">Submit Your Work</h2>
                    
                    @if($errors->any())
                        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl">
                            <div class="flex items-center gap-2">
                                <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
                                <div>
                                    <p class="text-[13px] font-medium text-red-800">Please fix the following errors:</p>
                                    <ul class="mt-1 text-[13px] text-red-600 list-disc list-inside">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('student.tasks.submit', $taskAssignment) }}" method="POST" enctype="multipart/form-data" @submit.prevent="submitForm($event)">
                        @csrf
                        @method('POST')

                        <!-- Description -->
                        <div class="mb-5">
                            <label for="description" class="block text-[13px] font-medium text-gray-700 mb-2">Description *</label>
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="4"
                                required
                                class="input-field resize-none"
                                placeholder="Describe your work, approach, and any notes...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Project URL -->
                        <div class="mb-5">
                            <label for="project_url" class="block text-[13px] font-medium text-gray-700 mb-2">Project URL</label>
                            <input 
                                type="url" 
                                id="project_url" 
                                name="project_url"
                                value="{{ old('project_url') }}"
                                class="input-field"
                                placeholder="https://github.com/your-project">
                            @error('project_url')
                                <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- File Upload -->
                        <div class="mb-6">
                            @php
                                $taskMaxFiles = config('files.task.max_files', 5);
                                $taskMaxSize = config('files.task.max_size', 20480);
                                $taskMaxSizeMB = round($taskMaxSize / 1024);
                                $taskExtensions = config('files.task.allowed_extensions', []);
                                $taskExtensionsLabel = strtoupper(implode(', ', $taskExtensions));
                            @endphp
                            <label class="block text-[13px] font-medium text-gray-700 mb-2">Upload Files (Max {{ $taskMaxFiles }})</label>
                            <p class="text-[11px] text-surface-500 mb-3">Accepted formats: {{ $taskExtensionsLabel }}. Max file size: {{ $taskMaxSizeMB }}MB each.</p>
                            
                            <!-- Drop Zone -->
                            <div 
                                class="relative border-2 border-dashed rounded-2xl p-8 text-center transition-colors"
                                :class="isDragging ? 'border-primary-500 bg-primary-50' : 'border-surface-300 hover:border-primary-400'"
                                @dragover.prevent="isDragging = true"
                                @dragleave.prevent="isDragging = false"
                                @drop.prevent="handleDrop($event)">
                                
                                <input 
                                    type="file" 
                                    id="fileInput"
                                    name="files[]" 
                                    multiple 
                                    accept=".pdf,.xls,.xlsx"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                    @change="handleFiles($event.target.files)">
                                
                                <div x-show="files.length === 0">
                                    <div class="w-12 h-12 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                        <i data-lucide="upload-cloud" class="w-6 h-6 text-surface-500"></i>
                                    </div>
                                    <p class="text-[13px] text-gray-600">Drag & drop files here or click to browse</p>
                                    <p class="text-[11px] text-surface-400 mt-1">Max {{ $taskMaxFiles }} files, {{ $taskExtensionsLabel }}</p>
                                </div>

                                <!-- Selected Files Preview -->
                                <div x-show="files.length > 0" class="text-left">
                                    <div class="flex items-center justify-between mb-3">
                                        <p class="text-[13px] font-medium text-gray-700"><span x-text="files.length"></span> file(s) selected</p>
                                        <button type="button" @click="clearFiles()" class="text-[11px] text-red-600 hover:text-red-800">Clear All</button>
                                    </div>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        <template x-for="(file, index) in files" :key="index">
                                            <div class="relative group">
                                                <div class="aspect-square rounded-xl overflow-hidden bg-surface-100 border border-gray-200 flex items-center justify-center">
                                                    <template x-if="file.preview">
                                                        <img :src="file.preview" class="w-full h-full object-cover" alt="Preview">
                                                    </template>
                                                    <template x-if="!file.preview">
                                                        <div class="flex flex-col items-center justify-center p-3 text-center">
                                                            <i data-lucide="file" class="w-8 h-8 text-surface-400 mb-1"></i>
                                                            <span class="text-[11px] text-surface-500 uppercase font-medium" x-text="file.name.split('.').pop()"></span>
                                                        </div>
                                                    </template>
                                                </div>
                                                <button 
                                                    type="button" 
                                                    @click="removeFile(index)"
                                                    class="absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <i data-lucide="x" class="w-3 h-3"></i>
                                                </button>
                                                <p class="text-[11px] text-surface-500 mt-1 truncate" x-text="file.name"></p>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>

                            <!-- File validation messages -->
                            <div x-show="validationErrors.length > 0" class="mt-2">
                                <template x-for="(error, index) in validationErrors" :key="index">
                                    <p class="text-[11px] text-red-600 flex items-center">
                                        <i data-lucide="alert-circle" class="w-3 h-3 mr-1"></i>
                                        <span x-text="error"></span>
                                    </p>
                                </template>
                            </div>

                            @error('files')
                                <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('student.tasks.index') }}" class="btn-secondary">
                                Cancel
                            </a>
                            <button 
                                type="submit" 
                                :disabled="submitting"
                                class="btn-primary disabled:opacity-50 disabled:cursor-not-allowed">
                                <span x-show="!submitting" class="flex items-center">
                                    <i data-lucide="send" class="w-4 h-4"></i>
                                    Submit Work
                                </span>
                                <span x-show="submitting" class="flex items-center">
                                    <svg class="animate-spin -ml-1 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Submitting...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
                @endcan
            @else
                <!-- Submission Details (if already submitted) -->
                <div class="card p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-[15px] font-semibold text-gray-900">Your Submission</h2>
                        @php
                            $submissionStatusColors = [
                                'submitted' => 'badge bg-orange-50 text-orange-700',
                                'completed' => 'badge-success',
                                'needs_revision' => 'badge-danger',
                            ];
                        @endphp
                        <span class="{{ $submissionStatusColors[$taskAssignment->status] ?? 'badge bg-surface-100 text-surface-700' }}">
                            {{ ucfirst(str_replace('_', ' ', $taskAssignment->status)) }}
                        </span>
                    </div>

                    @if($taskAssignment->submission->description)
                        <div class="mb-4">
                            <h3 class="text-[13px] font-medium text-gray-700 mb-2">Description</h3>
                            <p class="text-[13px] text-gray-600 bg-surface-100 rounded-xl p-3">{{ $taskAssignment->submission->description }}</p>
                        </div>
                    @endif

                    @if($taskAssignment->submission->project_url)
                        <div class="mb-4">
                            <h3 class="text-[13px] font-medium text-gray-700 mb-2">Project URL</h3>
                            <a href="{{ $taskAssignment->submission->project_url }}" target="_blank" class="text-[13px] text-primary-600 hover:text-primary-800 flex items-center">
                                <i data-lucide="external-link" class="w-4 h-4 mr-1.5"></i>
                                {{ $taskAssignment->submission->project_url }}
                            </a>
                        </div>
                    @endif

                    @if(isset($taskAssignment->submission->files) && count($taskAssignment->submission->files) > 0)
                        <div class="mb-4">
                            <h3 class="text-[13px] font-medium text-gray-700 mb-2">Uploaded Files</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach($taskAssignment->submission->files as $file)
                                    @php
                                        $ext = strtolower(pathinfo($file->file_path ?? $file->file_name ?? '', PATHINFO_EXTENSION));
                                        $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                        $fileUrl = !empty($file->file_path) ? (new \App\Services\FileStorageService)->getPublicUrl($file->file_path) : '';
                                    @endphp
                                    @if($isImage && $fileUrl)
                                        <div class="aspect-square rounded-xl overflow-hidden bg-surface-100 border border-gray-200 cursor-pointer hover:opacity-80 transition-opacity"
                                             @click="openLightbox('{{ $fileUrl }}', {{ $loop->index }})">
                                            <img src="{{ $fileUrl }}" alt="Submission file" class="w-full h-full object-cover"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
                                            <div class="w-full h-full items-center justify-center hidden">
                                                <div class="text-center">
                                                    <i data-lucide="image" class="w-8 h-8 text-surface-400 mx-auto mb-1"></i>
                                                    <span class="text-[10px] text-surface-400">Image unavailable</span>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer"
                                           class="aspect-square rounded-xl overflow-hidden bg-surface-100 border border-gray-200 flex flex-col items-center justify-center p-3 hover:bg-surface-200 transition-colors">
                                            <i data-lucide="file" class="w-8 h-8 text-surface-400 mb-1"></i>
                                            <span class="text-[11px] text-surface-500 uppercase font-medium">{{ $ext }}</span>
                                            <span class="text-[10px] text-surface-400 mt-1 truncate max-w-full">{{ $file->file_name }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="text-[11px] text-surface-400">
                        Submitted {{ \Carbon\Carbon::parse($taskAssignment->submission->submitted_at ?? $taskAssignment->submission->created_at)->diffForHumans() }}
                    </div>
                </div>

                <!-- Evaluation Result -->
                @if($taskAssignment->submission->evaluation)
                    <div class="card p-6">
                        <h2 class="text-[15px] font-semibold text-gray-900 mb-4">Evaluation Result</h2>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                            <div class="bg-surface-100 rounded-2xl p-4 text-center">
                                <p class="text-[13px] text-surface-500">Score</p>
                                <p class="text-3xl font-bold text-gray-900 mt-1">{{ $taskAssignment->submission->evaluation->score ?? '-' }}<span class="text-lg text-surface-400">/100</span></p>
                            </div>
                            <div class="bg-primary-50 rounded-2xl p-4 text-center">
                                <p class="text-[13px] text-surface-500">EXP Awarded</p>
                                <p class="text-3xl font-bold text-primary-600 mt-1">+{{ $taskAssignment->submission->evaluation->exp_awarded ?? 0 }}</p>
                            </div>
                            <div class="bg-surface-100 rounded-2xl p-4 text-center">
                                <p class="text-[13px] text-surface-500">Evaluated At</p>
                                <p class="text-[13px] font-medium text-gray-900 mt-2">{{ $taskAssignment->submission->evaluation->evaluated_at ? \Carbon\Carbon::parse($taskAssignment->submission->evaluation->evaluated_at)->format('M d, Y') : '-' }}</p>
                            </div>
                        </div>

                        @if($taskAssignment->submission->evaluation->feedback)
                            <div class="mt-4">
                                <h3 class="text-[13px] font-medium text-gray-700 mb-2">Feedback</h3>
                                <div class="text-[13px] text-gray-600 bg-surface-100 rounded-xl p-4">
                                    {!! nl2br(e($taskAssignment->submission->evaluation->feedback)) !!}
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            @endif

            <!-- Comments Section -->
            <div class="card p-6" x-data="commentSection()" x-init="init()">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-[15px] font-semibold text-gray-900">
                        <i data-lucide="message-circle" class="w-5 h-5 inline mr-2 text-surface-400"></i>
                        Komentar (<span x-text="commentCount">{{ $taskAssignment->task->comments->count() }}</span>)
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
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-primary-600 font-semibold text-[11px]">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <div class="flex-1">
                            <textarea 
                                name="body" 
                                x-model="newComment"
                                rows="3"
                                required
                                maxlength="1000"
                                class="input-field resize-none"
                                placeholder="Tulis komentar atau pertanyaan Anda..."></textarea>
                            <div class="flex justify-end mt-2">
                                <button type="submit" :disabled="submitting" class="btn-primary disabled:opacity-50">
                                    <span x-show="!submitting" class="flex items-center">
                                        <i data-lucide="send" class="w-4 h-4"></i>
                                        Kirim
                                    </span>
                                    <span x-show="submitting" class="flex items-center">
                                        <svg class="animate-spin -ml-1 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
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
                <div class="gap-4" id="comments-list">
                    @forelse($taskAssignment->task->comments as $comment)
                        <div id="comment-{{ $comment->id }}" class="border border-gray-100 rounded-xl p-4 {{ $comment->isReply() ? 'ml-8 bg-surface-50' : '' }}">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 {{ $comment->user->isGuru() ? 'bg-amber-100' : 'bg-primary-100' }} rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="{{ $comment->user->isGuru() ? 'text-amber-600' : 'text-primary-600' }} font-semibold text-[11px]">{{ strtoupper(substr($comment->user->name, 0, 1)) }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-[13px] font-semibold text-gray-900">{{ $comment->user->name }}</span>
                                        @if($comment->user->isGuru())
                                            <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Guru</span>
                                        @endif
                                        <span class="text-[11px] text-surface-400">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mt-1 text-[13px] text-gray-700 whitespace-pre-wrap">{{ $comment->body }}</p>
                                    <div class="mt-2 flex items-center gap-3">
                                        <button 
                                            type="button" 
                                            @click="replyingTo = replyingTo === {{ $comment->id }} ? null : {{ $comment->id }}; $nextTick(() => { const el = document.getElementById('reply-input-{{ $comment->id }}'); if(el) el.focus(); })"
                                            class="text-[11px] text-surface-500 hover:text-primary-600 transition-colors inline-flex items-center">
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
                                                <button type="button" @click="replyingTo = null" class="btn-secondary">
                                                    Batal
                                                </button>
                                                <button type="submit" :disabled="replySubmitting" class="btn-primary disabled:opacity-50">
                                                    Balas
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Replies -->
                            <div class="mt-3 ml-11 gap-3" id="replies-{{ $comment->id }}">
                                @foreach($comment->replies as $reply)
                                    <div id="comment-{{ $reply->id }}" class="border-l-2 border-primary-200 pl-3">
                                        <div class="flex items-start gap-3">
                                            <div class="w-6 h-6 {{ $reply->user->isGuru() ? 'bg-amber-100' : 'bg-primary-100' }} rounded-full flex items-center justify-center flex-shrink-0">
                                                <span class="{{ $reply->user->isGuru() ? 'text-amber-600' : 'text-primary-600' }} font-semibold text-[11px]">{{ strtoupper(substr($reply->user->name, 0, 1)) }}</span>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-[13px] font-semibold text-gray-900">{{ $reply->user->name }}</span>
                                                    @if($reply->user->isGuru())
                                                        <span class="text-[11px] font-medium px-2 py-0.5 rounded-full bg-amber-100 text-amber-700">Guru</span>
                                                    @endif
                                                    <span class="text-[11px] text-surface-400">{{ $reply->created_at->diffForHumans() }}</span>
                                                </div>
                                                <p class="mt-1 text-[13px] text-gray-700 whitespace-pre-wrap">{{ $reply->body }}</p>
                                                <div class="mt-1 flex items-center gap-3">
                                                    <button 
                                                        type="button" 
                                                        @click="replyingTo = replyingTo === {{ $reply->id }} ? null : {{ $reply->id }}; $nextTick(() => { const el = document.getElementById('reply-input-{{ $reply->id }}'); if(el) el.focus(); })"
                                                        class="text-[11px] text-surface-500 hover:text-primary-600 transition-colors inline-flex items-center">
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
                                                            <button type="button" @click="replyingTo = null" class="btn-secondary">
                                                                Batal
                                                            </button>
                                                            <button type="submit" :disabled="replySubmitting" class="btn-primary disabled:opacity-50">
                                                                Balas
                                                            </button>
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
                            <p class="text-[13px] text-surface-500">Belum ada komentar. Mulai diskusi sekarang!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Task Info Card -->
            <div class="card p-6">
                <h3 class="text-[13px] font-semibold text-gray-900 mb-4">Task Information</h3>
                
                <div class="gap-4">
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] text-surface-500">Category</span>
                        <span class="text-[13px] font-medium text-gray-900">{{ $taskAssignment->task->category->name ?? '-' }}</span>
                    </div>
                    @if($taskAssignment->task->creator)
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] text-surface-500">Teacher</span>
                        <span class="text-[13px] font-medium text-gray-900">{{ $taskAssignment->task->creator->name }}</span>
                    </div>
                    @endif
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] text-surface-500">Difficulty</span>
                        @php
                            $diffBadge = [
                                'easy' => 'badge-success',
                                'medium' => 'badge-warning',
                                'hard' => 'badge-danger',
                            ];
                        @endphp
                        <span class="{{ $diffBadge[$taskAssignment->task->difficulty] ?? 'badge bg-surface-100 text-surface-700' }}">
                            {{ ucfirst($taskAssignment->task->difficulty ?? 'N/A') }}
                        </span>
                    </div>
                    @php
                        $deadline = $taskAssignment->deadline ? \Carbon\Carbon::parse($taskAssignment->deadline) : null;
                        $isOverdue = $deadline && $deadline->isPast() && !in_array($taskAssignment->status, ['completed']);
                        $isUrgent = $deadline && !$deadline->isPast() && $deadline->diffInHours(now()) < 48;
                    @endphp
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] text-surface-500">Deadline</span>
                        <div class="text-right">
                            @if($deadline)
                                <span class="text-[13px] font-medium {{ $isOverdue ? 'text-red-600' : ($isUrgent ? 'text-amber-600' : 'text-gray-900') }}">
                                    {{ $deadline->format('M d, Y') }}
                                </span>
                                @if($isOverdue)
                                    <p class="text-[11px] text-red-500 mt-0.5">Overdue by {{ $deadline->diffForHumans(['absolute' => false]) }}</p>
                                @elseif($isUrgent)
                                    <p class="text-[11px] text-amber-500 mt-0.5">{{ $deadline->diffForHumans(['parts' => 2]) }}</p>
                                @endif
                            @else
                                <span class="text-[13px] font-medium text-gray-900">-</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] text-surface-500">Max Score</span>
                        <span class="text-[13px] font-medium text-gray-900">{{ $taskAssignment->task->maximum_score ?? '-' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[13px] text-surface-500">Base EXP</span>
                        <span class="text-[13px] font-semibold text-primary-600">{{ $taskAssignment->task->base_exp ?? 0 }} EXP</span>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                        <span class="text-[13px] text-surface-500">Status</span>
                        @php
                            $statusBadge = [
                                'assigned' => 'badge-primary',
                                'in_progress' => 'badge-warning',
                                'submitted' => 'badge bg-orange-50 text-orange-700',
                                'completed' => 'badge-success',
                                'needs_revision' => 'badge-danger',
                            ];
                            $statusLabel = [
                                'assigned' => 'Assigned',
                                'in_progress' => 'In Progress',
                                'submitted' => 'Submitted',
                                'completed' => 'Completed',
                                'needs_revision' => 'Needs Revision',
                            ];
                        @endphp
                        <span class="{{ $statusBadge[$taskAssignment->status] ?? 'badge bg-surface-100 text-surface-700' }}">
                            {{ $statusLabel[$taskAssignment->status] ?? $taskAssignment->status }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card p-6">
                <h3 class="text-[13px] font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="gap-2">
                    <a href="{{ route('student.tasks.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-[13px] text-gray-700 hover:bg-surface-100 rounded-xl transition-colors">
                        <i data-lucide="list" class="w-4 h-4 text-surface-400"></i>
                        <span>All Tasks</span>
                    </a>
                    <a href="{{ route('student.progress.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-[13px] text-gray-700 hover:bg-surface-100 rounded-xl transition-colors">
                        <i data-lucide="bar-chart-2" class="w-4 h-4 text-surface-400"></i>
                        <span>My Progress</span>
                    </a>
                    <a href="{{ route('student.ranking.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-[13px] text-gray-700 hover:bg-surface-100 rounded-xl transition-colors">
                        <i data-lucide="trophy" class="w-4 h-4 text-surface-400"></i>
                        <span>Leaderboard</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Lightbox -->
    <div x-show="lightboxOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-4"
         @click.self="closeLightbox()">
        
        <!-- Close Button -->
        <button @click="closeLightbox()" class="absolute top-4 right-4 w-10 h-10 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
            <i data-lucide="x" class="w-5 h-5 text-white"></i>
        </button>

        <!-- Navigation -->
        <template x-if="lightboxImages.length > 1">
            <div>
                <button @click="prevImage()" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
                    <i data-lucide="chevron-left" class="w-6 h-6 text-white"></i>
                </button>
                <button @click="nextImage()" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 bg-white/10 rounded-full flex items-center justify-center hover:bg-white/20 transition-colors">
                    <i data-lucide="chevron-right" class="w-6 h-6 text-white"></i>
                </button>
            </div>
        </template>

        <!-- Image -->
        <div class="max-w-4xl max-h-[80vh]">
            <img :src="lightboxImages[lightboxIndex]" class="max-w-full max-h-[80vh] object-contain rounded-xl" alt="Full size image"
                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22200%22%3E%3Crect fill=%22%23f3f4f6%22 width=%22200%22 height=%22200%22/%3E%3Ctext x=%22100%22 y=%22100%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%239ca3af%22 font-size=%2214%22%3EImage not available%3C/text%3E%3C/svg%3E'">
        </div>

        <!-- Counter -->
        <template x-if="lightboxImages.length > 1">
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-white/10 rounded-full px-4 py-2">
                <span class="text-white text-[13px]"><span x-text="lightboxIndex + 1"></span> / <span x-text="lightboxImages.length"></span></span>
            </div>
        </template>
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
        fetch('{{ route("student.tasks.comments.store", $taskAssignment->task) }}', {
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
        commentCount: {{ $taskAssignment->task->comments->count() }},
        taskId: {{ $taskAssignment->task->id }},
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

                    // Close all dynamic reply forms
                    document.querySelectorAll('#comments-list [id^="reply-form-"]').forEach(f => f.classList.add('hidden'));

                    self.replyingTo = wasOpen ? null : commentId;
                    self.replyBody[commentId] = '';

                    if (!wasOpen) {
                        // Show dynamic reply form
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
                        // Blade-rendered reply form (Alpine x-show)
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
                    el.classList.add('ring-2', 'ring-primary-400', 'ring-offset-2', 'bg-primary-50');
                    setTimeout(() => {
                        el.classList.remove('ring-2', 'ring-primary-400', 'ring-offset-2', 'bg-primary-50');
                    }, 3000);
                }
            }
        },

        async submitComment(e) {
            if (!this.newComment.trim()) return;
            this.submitting = true;
            this.commentError = '';

            try {
                const response = await fetch('{{ route("student.tasks.comments.store", $taskAssignment->task) }}', {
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
                // Fallback: read from dynamic reply form textarea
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
                const response = await fetch('{{ route("student.tasks.comments.store", $taskAssignment->task) }}', {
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
                // Clear dynamic reply form if it exists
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
                const response = await fetch('{{ route("student.tasks.comments.destroy", [$taskAssignment->task, "__ID__"]) }}'.replace('__ID__', commentId), {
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
                : '';
            const canDelete = {{ auth()->id() }};

            const html = `
                <div id="comment-${comment.id}" class="border border-gray-100 rounded-xl p-4" style="opacity:0; transform:translateY(10px); transition: all 0.3s;">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 ${avatarClass} rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="${nameClass} font-semibold text-[11px]">${comment.user.name.charAt(0).toUpperCase()}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-[13px] font-semibold text-gray-900">${comment.user.name}</span>
                                ${badge}
                                <span class="text-[11px] text-surface-400">${comment.created_at}</span>
                            </div>
                            <p class="mt-1 text-[13px] text-gray-700 whitespace-pre-wrap">${this.escapeHtml(comment.body)}</p>
                            <div class="mt-2 flex items-center gap-3">
                                <button type="button" data-action="reply-to" data-comment-id="${comment.id}"
                                    class="text-[11px] text-surface-500 hover:text-primary-600 transition-colors inline-flex items-center">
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
                    <div class="mt-3 ml-11 gap-3" id="replies-${comment.id}"></div>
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
                : '';
            const canDelete = {{ auth()->id() }};
            const isOwner = comment.user.id === canDelete;

            const html = `
                <div id="comment-${comment.id}" class="border-l-2 border-primary-200 pl-3" style="opacity:0; transform:translateX(-10px); transition: all 0.3s;">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 ${avatarClass} rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="${nameClass} font-semibold text-[11px]">${comment.user.name.charAt(0).toUpperCase()}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-[13px] font-semibold text-gray-900">${comment.user.name}</span>
                                ${badge}
                                <span class="text-[11px] text-surface-400">${comment.created_at}</span>
                            </div>
                            <p class="mt-1 text-[13px] text-gray-700 whitespace-pre-wrap">${this.escapeHtml(comment.body)}</p>
                            <div class="mt-1 flex items-center gap-3">
                                <button type="button" data-action="reply-to" data-comment-id="${comment.id}"
                                    class="text-[11px] text-surface-500 hover:text-primary-600 transition-colors inline-flex items-center">
                                    <i data-lucide="reply" class="w-3 h-3 mr-1"></i> Balas
                                </button>
                                ${isOwner ? `
                                <button type="button" data-action="delete-comment" data-comment-id="${comment.id}"
                                    class="text-[11px] text-surface-500 hover:text-red-600 transition-colors inline-flex items-center">
                                    <i data-lucide="trash-2" class="w-3 h-3 mr-1"></i> Hapus
                                </button>` : ''}
                            </div>

                            <!-- Reply Form for Reply -->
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
                                        <button type="button" class="btn-secondary" onclick="document.getElementById('reply-form-${comment.id}').classList.add('hidden')">Batal</button>
                                        <button type="button" class="btn-primary disabled:opacity-50" onclick="submitReplyFromForm(${parentId}, ${comment.id}, this.closest('form').querySelector('textarea'))">Balas</button>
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

function taskSubmission() {
    return {
        files: [],
        isDragging: false,
        submitting: false,
        validationErrors: [],
        lightboxOpen: false,
        lightboxImages: @php
            $lightboxData = collect($taskAssignment->submission->files ?? [])
                ->filter(fn($f) => in_array(strtolower(pathinfo($f->file_path ?? '', PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif','webp']))
                ->map(fn($f) => (new \App\Services\FileStorageService)->getPublicUrl($f->file_path))
                ->values()
                ->toArray();
            echo json_encode($lightboxData);
        @endphp,
        lightboxIndex: 0,
        
        handleFiles(newFiles) {
            this.validationErrors = [];
            const allowedTypes = @json(config('files.task.allowed_mimes'));
            const allowedExtensions = @json(config('files.task.allowed_extensions'));
            const maxSize = {{ config('files.task.max_size', 20480) }} * 1024;
            const maxFiles = {{ config('files.task.max_files', 5) }};
            
            for (let i = 0; i < newFiles.length; i++) {
                const file = newFiles[i];
                
                if (this.files.length >= maxFiles) {
                    this.validationErrors.push(`Maximum ${maxFiles} files allowed.`);
                    break;
                }
                
                const ext = file.name.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(ext)) {
                    this.validationErrors.push(`${file.name}: Invalid file type. Allowed: ${allowedExtensions.map(e => e.toUpperCase()).join(', ')}`);
                    continue;
                }
                
                if (file.size > maxSize) {
                    this.validationErrors.push(`${file.name}: File too large. Maximum size is ${Math.round(maxSize / 1024 / 1024)}MB.`);
                    continue;
                }
                
                const isImage = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type);
                const preview = isImage ? URL.createObjectURL(file) : null;
                this.files.push({
                    name: file.name,
                    size: file.size,
                    type: file.type,
                    preview: preview,
                    file: file
                });
            }
            
            this.syncInput();
            this.$nextTick(() => lucide.createIcons());
        },
        
        syncInput() {
            const input = document.getElementById('fileInput');
            const dt = new DataTransfer();
            this.files.forEach(f => dt.items.add(f.file));
            input.files = dt.files;
        },
        
        handleDrop(event) {
            this.isDragging = false;
            const droppedFiles = event.dataTransfer.files;
            this.handleFiles(droppedFiles);
        },
        
        removeFile(index) {
            URL.revokeObjectURL(this.files[index].preview);
            this.files.splice(index, 1);
            this.syncInput();
        },
        
        clearFiles() {
            this.files.forEach(f => URL.revokeObjectURL(f.preview));
            this.files = [];
            this.validationErrors = [];
            this.syncInput();
        },

        async submitForm(e) {
            this.submitting = true;
            this.validationErrors = [];
            const form = e.target;
            try {
                const u = new URL(form.action, window.location.origin);
                form.action = u.pathname + u.search;
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                if (res.redirected) {
                    window.location.href = res.url;
                    return;
                }
                const data = await res.json();
                if (res.ok && data.redirect) {
                    const r = new URL(data.redirect, window.location.origin);
                    window.location.href = r.pathname + r.search;
                } else if (data.errors) {
                    Object.values(data.errors).flat().forEach(err => this.validationErrors.push(err));
                } else if (data.message) {
                    this.validationErrors.push(data.message);
                }
            } catch (err) {
                form.submit();
                return;
            }
            this.submitting = false;
        },
        
        formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        },
        
        openLightbox(src, index) {
            this.lightboxIndex = index;
            this.lightboxOpen = true;
            this.$nextTick(() => lucide.createIcons());
        },
        
        closeLightbox() {
            this.lightboxOpen = false;
        },
        
        prevImage() {
            this.lightboxIndex = (this.lightboxIndex - 1 + this.lightboxImages.length) % this.lightboxImages.length;
        },
        
        nextImage() {
            this.lightboxIndex = (this.lightboxIndex + 1) % this.lightboxImages.length;
        }
    };
}
</script>
@endpush
@endsection
