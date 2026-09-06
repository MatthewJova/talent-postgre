@extends('layouts.app')

@section('title', 'My Progress')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 via-purple-600 to-pink-500 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">My Progress</h1>
                <p class="text-white/50 mt-2 text-sm">Track your learning journey and achievements</p>
            </div>
            <div class="hidden sm:block">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/15">
                    <i data-lucide="bar-chart-2" class="w-7 h-7"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Overall Progress -->
        <div class="stat-card card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Progress</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ $progressData['percentage'] }}%</p>
            <p class="text-xs text-surface-500 mt-0.5">{{ number_format($progressData['completed']) }} / {{ number_format($progressData['total']) }} tasks</p>
            <div class="mt-3">
                <div class="w-full bg-surface-100 rounded-full h-2">
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full transition-all duration-700" style="width: {{ $progressData['percentage'] }}%"></div>
                </div>
            </div>
        </div>

        <!-- Current Level -->
        <div class="stat-card card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 bg-gradient-to-br from-primary-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/20">
                    <i data-lucide="star" class="w-5 h-5 text-white"></i>
                </div>
                <span class="badge-primary">Level</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ $levelData['current_level']->name ?? 'Beginner' }}</p>
            <div class="mt-2">
                <div class="flex items-center justify-between text-[10px] text-surface-500 mb-1">
                    <span class="font-medium">{{ number_format($levelData['total_exp'] ?? 0) }} EXP</span>
                    <span>{{ $levelData['exp_for_next_level'] ?? 0 }} to next</span>
                </div>
                <div class="w-full bg-surface-100 rounded-full h-2">
                    <div class="bg-gradient-to-r from-primary-500 to-purple-500 h-2 rounded-full transition-all duration-700" style="width: {{ $levelData['level_progress'] ?? 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- Total Tasks -->
        <div class="stat-card card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-blue-50 text-blue-600">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-blue-50 text-blue-700">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($progressData['total']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Assigned Tasks</p>
        </div>

        <!-- Total EXP -->
        <div class="stat-card card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">EXP</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($levelData['total_exp'] ?? 0) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Total Experience</p>
        </div>
    </div>

    <!-- Category Progress -->
    @if(count($categoryProgress) > 0)
        <div class="card rounded-2xl p-5 sm:p-6">
            <h2 class="text-[15px] font-semibold text-surface-900 mb-4">Progress by Category</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($categoryProgress as $cat)
                    <div class="p-3 bg-surface-50 rounded-xl">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-[13px] font-medium text-surface-700">{{ $cat['name'] }}</span>
                            <span class="text-[12px] text-surface-500">{{ $cat['completed'] }}/{{ $cat['total'] }}</span>
                        </div>
                        <div class="w-full bg-surface-200 rounded-full h-2">
                            <div class="bg-primary-600 h-2 rounded-full transition-all duration-500" style="width: {{ $cat['percentage'] }}%"></div>
                        </div>
                        <p class="text-[11px] text-surface-500 mt-1.5">{{ $cat['percentage'] }}% completed</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Task History -->
    <div class="card rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-surface-100">
            <h2 class="text-[15px] font-semibold text-surface-900">Task History</h2>
        </div>
        <div class="p-4 sm:p-5">
            @php
                $statusColors = [
                    'assigned' => 'badge-primary',
                    'in_progress' => 'badge-warning',
                    'submitted' => 'badge bg-orange-50 text-orange-700',
                    'completed' => 'badge-success',
                    'needs_revision' => 'badge-danger',
                ];
                $statusLabels = [
                    'assigned' => 'Assigned',
                    'in_progress' => 'In Progress',
                    'submitted' => 'Submitted',
                    'completed' => 'Completed',
                    'needs_revision' => 'Needs Revision',
                ];
            @endphp

            @forelse($assignments as $assignment)
                @php
                    $deadline = $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline) : null;
                    $isOverdue = $deadline && $deadline->isPast() && !in_array($assignment->status, ['completed']);
                @endphp
                <a href="{{ route('student.tasks.show', $assignment) }}"
                   class="flex items-center justify-between py-3.5 group {{ !$loop->last ? 'border-b border-surface-100' : '' }}">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0
                            @if($assignment->status === 'completed') bg-emerald-100
                            @elseif($assignment->status === 'submitted') bg-orange-100
                            @elseif($assignment->status === 'needs_revision') bg-red-100
                            @elseif($assignment->status === 'in_progress') bg-amber-100
                            @else bg-primary-100 @endif">
                            @if($assignment->status === 'completed')
                                <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                            @elseif($assignment->status === 'submitted')
                                <i data-lucide="send" class="w-4 h-4 text-orange-600"></i>
                            @elseif($assignment->status === 'needs_revision')
                                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                            @elseif($assignment->status === 'in_progress')
                                <i data-lucide="loader" class="w-4 h-4 text-amber-600"></i>
                            @else
                                <i data-lucide="clipboard" class="w-4 h-4 text-primary-600"></i>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[13px] font-semibold text-surface-900 group-hover:text-primary-600 transition-colors truncate">
                                    {{ $assignment->task->title ?? 'Untitled Task' }}
                                </span>
                                <span class="{{ $statusColors[$assignment->status] ?? 'badge bg-surface-100 text-surface-700' }}">
                                    {{ $statusLabels[$assignment->status] ?? $assignment->status }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3 mt-1 text-[11px] text-surface-500 flex-wrap">
                                @if($assignment->task->category)
                                    <span class="flex items-center gap-1">
                                        <i data-lucide="folder" class="w-3 h-3"></i>
                                        {{ $assignment->task->category->name }}
                                    </span>
                                @endif
                                @if($deadline)
                                    <span class="flex items-center gap-1 {{ $isOverdue ? 'text-red-600 font-semibold' : '' }}">
                                        <i data-lucide="calendar" class="w-3 h-3"></i>
                                        {{ $isOverdue ? 'Overdue' : $deadline->format('M d, Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 ml-3 shrink-0">
                        @if($assignment->submission && $assignment->submission->evaluation)
                            <div class="text-right">
                                <p class="text-[13px] font-bold text-surface-900">{{ $assignment->submission->evaluation->score ?? '-' }}<span class="text-surface-400">/{{ $assignment->task->maximum_score ?? 100 }}</span></p>
                                <p class="text-[11px] text-primary-600 font-semibold">+{{ $assignment->submission->evaluation->exp_awarded ?? 0 }} EXP</p>
                            </div>
                        @elseif($assignment->task->base_exp && $assignment->status !== 'completed')
                            <div class="text-right">
                                <p class="text-[11px] text-surface-500">Potential</p>
                                <p class="text-[11px] text-primary-600 font-semibold">+{{ $assignment->task->base_exp }} EXP</p>
                            </div>
                        @endif
                        <i data-lucide="chevron-right" class="w-4 h-4 text-surface-300 group-hover:text-primary-500 transition-colors"></i>
                    </div>
                </a>
            @empty
                <div class="text-center py-10">
                    <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="clipboard-list" class="w-7 h-7 text-surface-400"></i>
                    </div>
                    <h3 class="text-[15px] font-semibold text-surface-900 mb-1">No tasks yet</h3>
                    <p class="text-surface-500 text-[13px]">Start completing tasks to see your progress here.</p>
                </div>
            @endforelse
        </div>

        @if($assignments->hasPages())
            <div class="px-4 sm:px-5 py-4 border-t border-surface-100">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[12px] text-surface-500">
                        <span class="font-medium text-surface-700">{{ $assignments->firstItem() }}</span>
                        –
                        <span class="font-medium text-surface-700">{{ $assignments->lastItem() }}</span>
                        dari
                        <span class="font-medium text-surface-700">{{ $assignments->total() }}</span>
                    </p>
                    <div class="flex items-center gap-2">
                        @if($assignments->previousPageUrl())
                            <a href="{{ $assignments->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[12px] font-semibold text-surface-600 bg-surface-100 rounded-xl hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[12px] font-semibold text-surface-300 bg-surface-50 rounded-xl cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[12px] text-surface-500 font-medium">
                            {{ $assignments->currentPage() }} / {{ $assignments->lastPage() }}
                        </span>
                        @if($assignments->nextPageUrl())
                            <a href="{{ $assignments->appends(request()->query())->nextPageUrl() }}"
                               class="px-3 py-1.5 text-[12px] font-semibold text-surface-600 bg-surface-100 rounded-xl hover:bg-surface-200 transition-colors">
                                Next
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[12px] font-semibold text-surface-300 bg-surface-50 rounded-xl cursor-not-allowed">
                                Next
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
