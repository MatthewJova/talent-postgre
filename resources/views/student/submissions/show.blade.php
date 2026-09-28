@extends('layouts.app')

@section('title', 'Submission Details')

@section('content')
<div x-data="submissionLightbox()" x-init="$nextTick(() => lucide.createIcons())" class="gap-6">
    <!-- Header with Back Button -->
    <div class="flex items-center gap-4">
        <a href="{{ route('student.tasks.show', $submission->taskAssignment ?? $submission->task_assignment_id) }}" class="p-2 rounded-xl hover:bg-surface-100 transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5 text-gray-600"></i>
        </a>
        <div>
            <h1 class="page-title">Submission Details</h1>
            <p class="page-subtitle">View your submission and evaluation results</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 gap-6">
            <!-- Task Info -->
            <div class="card p-6">
                <h2 class="text-[15px] font-semibold text-gray-900 mb-4">Task Information</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-[13px] text-surface-500">Task Title</p>
                        <p class="text-[13px] font-medium text-gray-900 mt-1">{{ $submission->taskAssignment->task->title ?? 'Unknown Task' }}</p>
                    </div>
                    <div>
                        <p class="text-[13px] text-surface-500">Category</p>
                        <p class="text-[13px] font-medium text-gray-900 mt-1">{{ $submission->taskAssignment->task->category->name ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Submission Details -->
            <div class="card p-6">
                <h2 class="text-[15px] font-semibold text-gray-900 mb-4">Your Submission</h2>
                
                @if($submission->description)
                    <div class="mb-4">
                        <h3 class="text-[13px] font-medium text-gray-700 mb-2">Description</h3>
                        <div class="text-[13px] text-gray-600 bg-surface-100 rounded-xl p-4">
                            {!! nl2br(e($submission->description)) !!}
                        </div>
                    </div>
                @endif

                @if($submission->project_url)
                    <div class="mb-4">
                        <h3 class="text-[13px] font-medium text-gray-700 mb-2">Project URL</h3>
                        <a href="{{ $submission->project_url }}" target="_blank" class="text-[13px] text-primary-600 hover:text-primary-800 flex items-center">
                            <i data-lucide="external-link" class="w-4 h-4 mr-1.5"></i>
                            {{ $submission->project_url }}
                        </a>
                    </div>
                @endif

                <div class="text-[11px] text-surface-400 mt-4">
                    Submitted {{ $submission->submitted_at ? \Carbon\Carbon::parse($submission->submitted_at)->diffForHumans() : ($submission->created_at ? \Carbon\Carbon::parse($submission->created_at)->diffForHumans() : '-') }}
                </div>
            </div>

            <!-- Uploaded Files Gallery -->
            @if(isset($submission->files) && count($submission->files) > 0)
                <div class="card p-6">
                    <h2 class="text-[15px] font-semibold text-gray-900 mb-4">Uploaded Files</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach($submission->files as $file)
                            @php
                                $ext = strtolower(pathinfo($file->file_path ?? $file->file_name ?? '', PATHINFO_EXTENSION));
                                $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            @endphp
                            @if($isImage)
                                <div class="aspect-square rounded-xl overflow-hidden bg-surface-100 border border-gray-200 cursor-pointer hover:opacity-80 transition-opacity"
                                     @click="openLightbox('{{ (new \App\Services\FileStorageService)->getPublicUrl($file->file_path) }}', {{ $loop->index }})">
                                    <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($file->file_path) }}" alt="Submission file" class="w-full h-full object-cover submission-file">
                                </div>
                            @else
                                <a href="{{ (new \App\Services\FileStorageService)->getPublicUrl($file->file_path) }}" target="_blank" rel="noopener noreferrer"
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

            <!-- Evaluation Section -->
            @if($submission->evaluation)
                <div class="card p-6">
                    <h2 class="text-[15px] font-semibold text-gray-900 mb-4">Evaluation Result</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                        <div class="bg-surface-100 rounded-2xl p-4 text-center">
                            <p class="text-[13px] text-surface-500">Score</p>
                            <p class="text-3xl font-bold text-gray-900 mt-1">{{ $submission->evaluation->score ?? '-' }}<span class="text-lg text-surface-400">/100</span></p>
                        </div>
                        <div class="bg-primary-50 rounded-2xl p-4 text-center">
                            <p class="text-[13px] text-surface-500">EXP Awarded</p>
                            <p class="text-3xl font-bold text-primary-600 mt-1">+{{ $submission->evaluation->exp_awarded ?? 0 }}</p>
                        </div>
                        <div class="bg-surface-100 rounded-2xl p-4 text-center">
                            <p class="text-[13px] text-surface-500">Evaluated At</p>
                            <p class="text-[13px] font-medium text-gray-900 mt-2">{{ $submission->evaluation->evaluated_at ? \Carbon\Carbon::parse($submission->evaluation->evaluated_at)->format('M d, Y') : '-' }}</p>
                        </div>
                    </div>

                    @if($submission->evaluation->feedback)
                        <div>
                            <h3 class="text-[13px] font-medium text-gray-700 mb-2">Feedback</h3>
                            <div class="text-[13px] text-gray-600 bg-surface-100 rounded-xl p-4">
                                {!! nl2br(e($submission->evaluation->feedback)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="card p-6">
                    <div class="text-center py-8">
                        <div class="w-16 h-16 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i data-lucide="clock" class="w-8 h-8 text-surface-500"></i>
                        </div>
                        <h3 class="text-[15px] font-semibold text-gray-900 mb-1">Awaiting Evaluation</h3>
                        <p class="text-surface-500 text-[13px]">Your submission is being reviewed. You'll be notified once evaluated.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="gap-6">
            <!-- Submission Status -->
            <div class="card p-6">
                <h3 class="text-[13px] font-semibold text-gray-900 mb-4">Submission Status</h3>
                @php
                    $statusColors = [
                        'submitted' => 'badge bg-orange-50 text-orange-700',
                        'completed' => 'badge-success',
                        'needs_revision' => 'badge-danger',
                    ];
                    $statusLabels = [
                        'submitted' => 'Submitted',
                        'completed' => 'Completed',
                        'needs_revision' => 'Needs Revision',
                    ];
                @endphp
                <div class="flex items-center gap-3">
                    <span class="{{ $statusColors[$submission->taskAssignment->status ?? 'submitted'] ?? 'badge bg-surface-100 text-surface-700' }}">
                        {{ $statusLabels[$submission->taskAssignment->status ?? 'submitted'] ?? ucfirst(str_replace('_', ' ', $submission->taskAssignment->status ?? 'submitted')) }}
                    </span>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card p-6">
                <h3 class="text-[13px] font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="gap-2">
                    <a href="{{ route('student.tasks.show', $submission->taskAssignment ?? $submission->task_assignment_id) }}" class="flex items-center gap-3 px-3 py-2.5 text-[13px] text-gray-700 hover:bg-surface-100 rounded-xl transition-colors">
                        <i data-lucide="eye" class="w-4 h-4 text-surface-400"></i>
                        <span>View Task</span>
                    </a>
                    <a href="{{ route('student.tasks.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-[13px] text-gray-700 hover:bg-surface-100 rounded-xl transition-colors">
                        <i data-lucide="list" class="w-4 h-4 text-surface-400"></i>
                        <span>All Tasks</span>
                    </a>
                    <a href="{{ route('student.progress.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-[13px] text-gray-700 hover:bg-surface-100 rounded-xl transition-colors">
                        <i data-lucide="bar-chart-2" class="w-4 h-4 text-surface-400"></i>
                        <span>My Progress</span>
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
            <img :src="lightboxImages[lightboxIndex]" class="max-w-full max-h-[80vh] object-contain rounded-xl" alt="Full size image">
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
function submissionLightbox() {
    return {
        lightboxOpen: false,
        lightboxImages: [],
        lightboxIndex: 0,
        
        openLightbox(src, index) {
            this.lightboxImages = Array.from(document.querySelectorAll('.submission-file')).map(img => img.src);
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
