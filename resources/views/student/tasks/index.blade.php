@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div x-data="{ showFilters: false }" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 via-purple-600 to-pink-500 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">My Tasks</h1>
                <p class="text-white/50 mt-2 text-sm">View and manage your assigned tasks</p>
            </div>
            <div class="hidden sm:block">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/15">
                    <i data-lucide="clipboard-list" class="w-7 h-7"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
        <a href="{{ route('student.tasks.index') }}"
           class="stat-card card rounded-2xl p-4 text-center {{ !request('status') ? 'ring-2 ring-primary-500' : '' }}">
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total']) }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">All</p>
        </a>
        <a href="{{ route('student.tasks.index', ['status' => 'assigned']) }}"
           class="stat-card card rounded-2xl p-4 text-center {{ request('status') === 'assigned' ? 'ring-2 ring-blue-500' : '' }}">
            <p class="text-2xl font-bold text-blue-600">{{ number_format($stats['assigned']) }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">Assigned</p>
        </a>
        <a href="{{ route('student.tasks.index', ['status' => 'in_progress']) }}"
           class="stat-card card rounded-2xl p-4 text-center {{ request('status') === 'in_progress' ? 'ring-2 ring-amber-500' : '' }}">
            <p class="text-2xl font-bold text-amber-600">{{ number_format($stats['in_progress']) }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">In Progress</p>
        </a>
        <a href="{{ route('student.tasks.index', ['status' => 'submitted']) }}"
           class="stat-card card rounded-2xl p-4 text-center {{ request('status') === 'submitted' ? 'ring-2 ring-orange-500' : '' }}">
            <p class="text-2xl font-bold text-orange-600">{{ number_format($stats['submitted']) }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">Submitted</p>
        </a>
        <a href="{{ route('student.tasks.index', ['status' => 'completed']) }}"
           class="stat-card card rounded-2xl p-4 text-center {{ request('status') === 'completed' ? 'ring-2 ring-emerald-500' : '' }}">
            <p class="text-2xl font-bold text-emerald-600">{{ number_format($stats['completed']) }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">Completed</p>
        </a>
        <a href="{{ route('student.tasks.index', ['status' => 'needs_revision']) }}"
           class="stat-card card rounded-2xl p-4 text-center {{ request('status') === 'needs_revision' ? 'ring-2 ring-red-500' : '' }}">
            <p class="text-2xl font-bold text-red-600">{{ number_format($stats['needs_revision']) }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">Revision</p>
        </a>
    </div>

    <!-- Filter Tabs (mobile toggle + desktop inline) -->
    <div class="card rounded-2xl p-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('student.tasks.index') }}"
               class="px-4 py-2 text-[13px] font-medium rounded-xl transition-colors
                      {{ !request('status') ? 'bg-primary-600 text-white' : 'text-surface-600 hover:bg-surface-100' }}">
                All
            </a>
            <a href="{{ route('student.tasks.index', ['status' => 'assigned']) }}"
               class="px-4 py-2 text-[13px] font-medium rounded-xl transition-colors
                      {{ request('status') === 'assigned' ? 'bg-blue-600 text-white' : 'text-surface-600 hover:bg-surface-100' }}">
                Assigned
            </a>
            <a href="{{ route('student.tasks.index', ['status' => 'in_progress']) }}"
               class="px-4 py-2 text-[13px] font-medium rounded-xl transition-colors
                      {{ request('status') === 'in_progress' ? 'bg-amber-600 text-white' : 'text-surface-600 hover:bg-surface-100' }}">
                In Progress
            </a>
            <a href="{{ route('student.tasks.index', ['status' => 'submitted']) }}"
               class="px-4 py-2 text-[13px] font-medium rounded-xl transition-colors
                      {{ request('status') === 'submitted' ? 'bg-orange-600 text-white' : 'text-surface-600 hover:bg-surface-100' }}">
                Submitted
            </a>
            <a href="{{ route('student.tasks.index', ['status' => 'completed']) }}"
               class="px-4 py-2 text-[13px] font-medium rounded-xl transition-colors
                      {{ request('status') === 'completed' ? 'bg-emerald-600 text-white' : 'text-surface-600 hover:bg-surface-100' }}">
                Completed
            </a>
            <a href="{{ route('student.tasks.index', ['status' => 'needs_revision']) }}"
               class="px-4 py-2 text-[13px] font-medium rounded-xl transition-colors
                      {{ request('status') === 'needs_revision' ? 'bg-red-600 text-white' : 'text-surface-600 hover:bg-surface-100' }}">
                Needs Revision
            </a>
        </div>
    </div>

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
        $diffColors = [
            'easy' => 'badge-success',
            'medium' => 'badge-warning',
            'hard' => 'badge-danger',
        ];
    @endphp

    <!-- Task Cards -->
    <div class="space-y-3">
        @forelse($assignments as $assignment)
            @php
                $deadline = $assignment->deadline ? \Carbon\Carbon::parse($assignment->deadline) : null;
                $isOverdue = $deadline && $deadline->isPast() && !in_array($assignment->status, ['completed']);
                $isUrgent = $deadline && !$deadline->isPast() && $deadline->diffInHours(now()) < 48;
            @endphp
            <a href="{{ route('student.tasks.show', $assignment) }}"
               class="block card rounded-2xl p-4 sm:p-5 transition-all duration-200
                      {{ $isOverdue ? 'border-red-200 bg-red-50/30' : ($isUrgent ? 'border-amber-200 bg-amber-50/20' : 'hover:shadow-card-hover hover:border-gray-200/80 hover:-translate-y-0.5') }}">
                <div class="flex items-start gap-3">
                    <!-- Status Indicator -->
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0
                        {{ $assignment->status === 'completed' ? 'bg-emerald-100' : ($assignment->status === 'submitted' ? 'bg-orange-100' : ($assignment->status === 'needs_revision' ? 'bg-red-100' : ($assignment->status === 'in_progress' ? 'bg-amber-100' : 'bg-primary-100'))) }}">
                        @if($assignment->status === 'completed')
                            <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                        @elseif($assignment->status === 'submitted')
                            <i data-lucide="send" class="w-5 h-5 text-orange-600"></i>
                        @elseif($assignment->status === 'needs_revision')
                            <i data-lucide="alert-circle" class="w-5 h-5 text-red-600"></i>
                        @elseif($assignment->status === 'in_progress')
                            <i data-lucide="loader" class="w-5 h-5 text-amber-600"></i>
                        @else
                            <i data-lucide="clipboard" class="w-5 h-5 text-primary-600"></i>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center flex-wrap gap-2 mb-1.5">
                            <h3 class="text-[14px] font-semibold text-gray-900 truncate">{{ $assignment->task->title ?? 'Untitled Task' }}</h3>
                            <span class="{{ $statusColors[$assignment->status] ?? 'badge bg-surface-100 text-surface-700' }}">
                                {{ $statusLabels[$assignment->status] ?? $assignment->status }}
                            </span>
                            @if($assignment->task->difficulty)
                                <span class="{{ $diffColors[$assignment->task->difficulty] ?? 'badge bg-surface-100 text-surface-700' }}">
                                    {{ ucfirst($assignment->task->difficulty) }}
                                </span>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[12px] text-surface-500">
                            @if($assignment->task->category)
                                <span class="flex items-center gap-1">
                                    <i data-lucide="folder" class="w-3.5 h-3.5 text-surface-400"></i>
                                    {{ $assignment->task->category->name }}
                                </span>
                            @endif
                            @if($assignment->task->creator)
                                <span class="flex items-center gap-1">
                                    <i data-lucide="user" class="w-3.5 h-3.5 text-surface-400"></i>
                                    {{ $assignment->task->creator->name }}
                                </span>
                            @endif
                            @if($deadline)
                                <span class="flex items-center gap-1 {{ $isOverdue ? 'text-red-600 font-semibold' : ($isUrgent ? 'text-amber-600 font-semibold' : '') }}">
                                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                    @if($isOverdue)
                                        Overdue: {{ $deadline->format('M d, Y') }}
                                    @elseif($isUrgent)
                                        Due in {{ $deadline->diffForHumans(['parts' => 2]) }}
                                    @else
                                        Due: {{ $deadline->format('M d, Y') }}
                                    @endif
                                </span>
                            @endif
                            @if($assignment->task->base_exp)
                                <span class="flex items-center gap-1 font-semibold text-primary-600">
                                    <i data-lucide="zap" class="w-3.5 h-3.5"></i>
                                    {{ $assignment->task->base_exp }} EXP
                                </span>
                            @endif
                        </div>

                        @if($assignment->task->description)
                            <p class="text-[12px] text-surface-500 mt-2 line-clamp-2">{{ Str::limit(strip_tags($assignment->task->description), 120) }}</p>
                        @endif

                        <!-- Revision Warning -->
                        @if($assignment->status === 'needs_revision')
                            <div class="mt-3 flex items-center gap-2 text-red-600 bg-red-50 rounded-lg px-3 py-2">
                                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                                <span class="text-[12px] font-medium">This task needs revision. Check feedback and resubmit.</span>
                            </div>
                        @endif
                    </div>

                    <!-- Arrow -->
                    <div class="shrink-0 mt-1">
                        <i data-lucide="chevron-right" class="w-5 h-5 text-surface-300"></i>
                    </div>
                </div>
            </a>
        @empty
            <div class="card rounded-2xl p-12 text-center">
                <div class="w-16 h-16 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="clipboard-list" class="w-8 h-8 text-surface-400"></i>
                </div>
                <h3 class="text-[15px] font-semibold text-gray-900 mb-1">No tasks found</h3>
                <p class="text-surface-500 text-[13px]">
                    @if(request('status'))
                        No tasks matching this filter.
                    @else
                        You don't have any assigned tasks yet.
                    @endif
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($assignments->hasPages())
        <div class="card rounded-2xl p-4">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-[11px] text-surface-400">
                    Showing {{ $assignments->firstItem() }} to {{ $assignments->lastItem() }} of {{ $assignments->total() }} tasks
                </p>
                {{ $assignments->withQueryString()->links('pagination::tailwind') }}
            </div>
        </div>
    @endif
</div>
@endsection
