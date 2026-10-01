@extends('layouts.app')

@section('title', 'Submission Details')

@section('content')
<div x-data="{ lightboxOpen: false, lightboxSrc: '', submitting: false }" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('teacher.submissions.index') }}" class="p-2 text-surface-400 hover:text-surface-600 hover:bg-surface-100 rounded-xl transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </a>
            <div>
                <h1 class="page-title">Submission Details</h1>
                <p class="page-subtitle mt-1">Review student submission</p>
            </div>
        </div>
        @if($submission->status === 'pending' && !$submission->evaluation)
            @can('submissions.review')
                <a href="#evaluate" class="btn-primary inline-flex items-center gap-2">
                    <i data-lucide="clipboard-check" class="w-4 h-4"></i>
                    Review Now
                </a>
            @endcan
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            <!-- Student Info -->
            <div class="card p-6">
                <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Student Information</h2>
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
                        <span class="text-primary-600 font-bold text-xl">{{ strtoupper(substr($submission->student->name ?? 'U', 0, 1)) }}</span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-lg font-semibold text-surface-900 truncate">{{ $submission->student->name ?? 'Unknown' }}</p>
                        <p class="text-[13px] text-surface-500 truncate">{{ $submission->student->email ?? '' }}</p>
                        @if($submission->student->student_code)
                            <p class="text-[11px] text-surface-400 mt-0.5">{{ $submission->student->student_code }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Task Info -->
            <div class="card p-6">
                <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Task Information</h2>
                <div class="flex flex-col gap-3">
                    <div>
                        <p class="text-[13px] text-surface-500">Task Title</p>
                        <p class="text-[13px] font-medium text-surface-900 mt-1">{{ $submission->taskAssignment->task->title ?? 'Unknown' }}</p>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                        <div>
                            <p class="text-[13px] text-surface-500">Category</p>
                            <span class="badge-primary mt-1">{{ $submission->taskAssignment->task->category->name ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <p class="text-[13px] text-surface-500">Max Score</p>
                            <p class="text-[13px] font-medium text-surface-900 mt-1">{{ $submission->taskAssignment->task->maximum_score ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-[13px] text-surface-500">Base EXP</p>
                            <p class="text-[13px] font-medium text-primary-600 mt-1">{{ $submission->taskAssignment->task->base_exp ?? 0 }} EXP</p>
                        </div>
                        <div>
                            <p class="text-[13px] text-surface-500">Difficulty</p>
                            <div class="mt-1">
                                @if(($submission->taskAssignment->task->difficulty ?? '') === 'easy')
                                    <span class="badge-success text-[10px]">Easy</span>
                                @elseif(($submission->taskAssignment->task->difficulty ?? '') === 'medium')
                                    <span class="badge-warning text-[10px]">Medium</span>
                                @else
                                    <span class="badge-danger text-[10px]">Hard</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if($submission->taskAssignment->task->deadline)
                        <div>
                            <p class="text-[13px] text-surface-500">Deadline</p>
                            <p class="text-[13px] font-medium text-surface-900 mt-1">{{ $submission->taskAssignment->task->deadline->format('M d, Y H:i') }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Submission Details -->
            <div class="card p-6">
                <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Submission Details</h2>
                <div class="flex flex-col gap-4">
                    <div>
                        <p class="text-[13px] text-surface-500">Description</p>
                        <p class="mt-1 text-[13px] text-surface-900 whitespace-pre-wrap">{{ $submission->description ?? 'No description provided.' }}</p>
                    </div>
                    @if($submission->project_url)
                        <div>
                            <p class="text-[13px] text-surface-500">Project URL</p>
                            <a href="{{ $submission->project_url }}" target="_blank" rel="noopener noreferrer"
                               class="mt-1 inline-flex items-center gap-1 text-[13px] text-primary-600 hover:text-primary-800 font-medium break-all">
                                <i data-lucide="external-link" class="w-4 h-4 shrink-0"></i>
                                <span>{{ $submission->project_url }}</span>
                            </a>
                        </div>
                    @endif
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[13px] text-surface-500">Submitted At</p>
                            <p class="text-[13px] font-medium text-surface-900 mt-1">{{ $submission->submitted_at?->format('M d, Y H:i') ?? $submission->created_at?->format('M d, Y H:i') ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-[13px] text-surface-500">Status</p>
                            <div class="mt-1">
                                @if($submission->status === 'approved')
                                    <span class="badge-success">Approved</span>
                                @elseif($submission->status === 'needs_revision')
                                    <span class="badge-danger">Needs Revision</span>
                                @else
                                    <span class="badge-warning">Pending</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Uploaded Files / Image Gallery -->
            @if(isset($submission->files) && count($submission->files) > 0)
                <div class="card p-6">
                    <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Uploaded Files ({{ count($submission->files) }})</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                        @foreach($submission->files as $file)
                            @php
                                $isImage = in_array(strtolower(pathinfo($file->file_path ?? $file->file_name ?? '', PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp
                            @if($isImage)
                                <div class="relative group cursor-pointer rounded-xl overflow-hidden border border-surface-200 aspect-square"
                                     @click="lightboxOpen = true; lightboxSrc = '{{ (new \App\Services\FileStorageService)->getPublicUrl($file->file_path) }}'">
                                    <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($file->file_path) }}" alt="{{ $file->file_name ?? 'File' }}"
                                         class="w-full h-full object-cover" loading="lazy">
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-colors flex items-center justify-center">
                                        <i data-lucide="maximize-2" class="w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition-opacity"></i>
                                    </div>
                                </div>
                            @else
                                <a href="{{ (new \App\Services\FileStorageService)->getPublicUrl($file->file_path) }}" target="_blank" rel="noopener noreferrer"
                                   class="flex items-center gap-3 p-3 border border-surface-200 rounded-xl hover:bg-surface-50 transition-colors">
                                    <i data-lucide="file" class="w-8 h-8 text-surface-400 shrink-0"></i>
                                    <div class="min-w-0">
                                        <span class="text-[13px] text-surface-700 truncate block">{{ $file->file_name ?? 'File' }}</span>
                                        @if($file->file_size)
                                            <span class="text-[11px] text-surface-400">{{ round($file->file_size / 1024, 1) }} KB</span>
                                        @endif
                                    </div>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="flex flex-col gap-6">
            <!-- Evaluation Section -->
            @if($submission->evaluation)
                <div class="card p-6">
                    <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Evaluation Result</h2>
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-xl">
                            <span class="text-[13px] text-green-700 font-medium">Score</span>
                            <span class="text-lg font-bold text-green-700">{{ $submission->evaluation->score }}/{{ $submission->taskAssignment->task->maximum_score ?? '?' }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-primary-50 rounded-xl">
                            <span class="text-[13px] text-primary-700 font-medium">EXP Awarded</span>
                            <span class="text-lg font-bold text-primary-700">{{ $submission->evaluation->exp_awarded ?? 0 }} EXP</span>
                        </div>
                        <div class="p-3 bg-surface-50 rounded-xl">
                            <span class="text-[13px] text-surface-500 font-medium">Status</span>
                            <div class="mt-1">
                                @if($submission->status === 'approved')
                                    <span class="badge-success">Approved</span>
                                @elseif($submission->status === 'needs_revision')
                                    <span class="badge-danger">Needs Revision</span>
                                @else
                                    <span class="badge-warning">Pending</span>
                                @endif
                            </div>
                        </div>
                        @if($submission->evaluation->feedback)
                            <div>
                                <p class="text-[13px] text-surface-500 mb-1">Feedback</p>
                                <p class="text-[13px] text-surface-900 whitespace-pre-wrap">{{ $submission->evaluation->feedback }}</p>
                            </div>
                        @endif
                        <p class="text-[11px] text-surface-400">Evaluated at {{ $submission->evaluation->evaluated_at?->format('M d, Y H:i') ?? $submission->evaluation->created_at?->format('M d, Y H:i') ?? '' }}</p>
                    </div>
                </div>
            @else
                @can('submissions.review')
                    <!-- Evaluation Form -->
                    <div id="evaluate" class="card p-6">
                        <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Evaluate Submission</h2>
                        <form method="POST" action="{{ route('teacher.submissions.evaluate', $submission) }}" class="flex flex-col gap-4"
                              x-data="{ submitting: false }" @submit.prevent="submitting = true; $el.submit()">
                            @csrf

                            <div>
                                <label for="score" class="block text-[13px] font-medium text-surface-700 mb-1">
                                    Score (0 - {{ $submission->taskAssignment->task->maximum_score ?? 100 }})
                                </label>
                                <input type="number" name="score" id="score" min="0" max="{{ $submission->taskAssignment->task->maximum_score ?? 100 }}" required
                                       value="{{ old('score') }}"
                                       class="input-field @error('score') border-red-500 @enderror"
                                       placeholder="Enter score">
                                @error('score')
                                    <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="feedback" class="block text-[13px] font-medium text-surface-700 mb-1">Feedback</label>
                                <textarea name="feedback" id="feedback" rows="4"
                                          class="input-field resize-none @error('feedback') border-red-500 @enderror"
                                          placeholder="Provide feedback for the student...">{{ old('feedback') }}</textarea>
                                @error('feedback')
                                    <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-[13px] font-medium text-surface-700 mb-2">Status <span class="text-red-500">*</span></label>
                                <div class="flex items-center gap-4">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="status" value="approved" {{ old('status') === 'approved' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                        <span class="text-[13px] text-surface-700">Approved</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="status" value="needs_revision" {{ old('status') === 'needs_revision' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                                        <span class="text-[13px] text-surface-700">Needs Revision</span>
                                    </label>
                                </div>
                                @error('status')
                                    <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" :disabled="submitting" class="btn-primary w-full justify-center disabled:opacity-50">
                                <span x-show="!submitting">Submit Evaluation</span>
                                <span x-show="submitting" class="flex items-center">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Submitting...
                                </span>
                            </button>
                        </form>
                    </div>
                @endcan
            @endif
        </div>
    </div>

    <!-- Lightbox -->
    <div x-show="lightboxOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/80"
         @click="lightboxOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        <div class="relative max-w-4xl max-h-[90vh] p-4" @click.stop>
            <button @click="lightboxOpen = false" class="absolute top-2 right-2 p-2 text-white/80 hover:text-white rounded-full bg-black/40 hover:bg-black/60 transition-colors z-10">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
            <img :src="lightboxSrc" class="max-w-full max-h-[85vh] rounded-xl object-contain mx-auto">
        </div>
    </div>
</div>
@endsection
