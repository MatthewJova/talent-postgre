@extends('layouts.app')

@section('title', 'Submissions')

@section('content')
<div x-data="{ showFilters: false }" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 via-purple-600 to-primary-700 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Submissions</h1>
                <p class="text-white/50 mt-2 text-sm">Review and evaluate student submissions</p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="inbox" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">All Submissions</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Review</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['pending']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Pending</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Done</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['approved']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Approved</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-red-50 text-red-600">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-danger">Fix</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['needs_revision']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Needs Revision</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card rounded-2xl p-4">
        <form method="GET" action="{{ route('teacher.submissions.index') }}">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search by student or task..."
                               class="input-field pl-10">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400"></i>
                    </div>
                </div>
                <button type="button"
                        @click="showFilters = !showFilters"
                        class="sm:hidden btn-secondary text-sm">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                    Filters
                </button>
                <div class="flex flex-col sm:flex-row gap-3"
                     :class="showFilters ? 'block' : 'hidden sm:flex'">
                    <select name="status" class="select-field sm:w-44">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="needs_revision" {{ request('status') === 'needs_revision' ? 'selected' : '' }}>Needs Revision</option>
                    </select>
                    <button type="submit" class="btn-secondary">
                        Search
                    </button>
                    @if(request('search') || request('status'))
                        <a href="{{ route('teacher.submissions.index') }}" class="btn-ghost text-red-600 hover:text-red-700 hover:bg-red-50">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Desktop Table -->
    <div class="card rounded-2xl overflow-hidden hidden sm:block">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="table-cell font-semibold text-surface-500">Student</th>
                        <th class="table-cell font-semibold text-surface-500">Task</th>
                        <th class="table-cell font-semibold text-surface-500">Submitted</th>
                        <th class="table-cell font-semibold text-surface-500">Status</th>
                        <th class="table-cell font-semibold text-surface-500">Score</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($submissions as $submission)
                        <tr class="table-row">
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                                        <span class="text-primary-600 font-semibold text-[11px]">{{ strtoupper(substr($submission->student->name ?? 'U', 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-medium text-surface-900">{{ $submission->student->name ?? 'Unknown' }}</p>
                                        @if($submission->student->student_code)
                                            <p class="text-[11px] text-surface-400">{{ $submission->student->student_code }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="table-cell">
                                <span class="text-[13px] text-surface-900">{{ $submission->taskAssignment->task->title ?? 'Unknown' }}</span>
                            </td>
                            <td class="table-cell text-[13px] text-surface-600">
                                {{ $submission->submitted_at?->format('M d, Y H:i') ?? $submission->created_at?->format('M d, Y H:i') ?? 'N/A' }}
                            </td>
                            <td class="table-cell">
                                @if($submission->status === 'approved')
                                    <span class="badge-success">Approved</span>
                                @elseif($submission->status === 'needs_revision')
                                    <span class="badge-danger">Needs Revision</span>
                                @else
                                    <span class="badge-warning">Pending</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                @if($submission->evaluation)
                                    <span class="text-[13px] font-medium text-surface-900">{{ $submission->evaluation->score }}/{{ $submission->taskAssignment->task->maximum_score ?? '?' }}</span>
                                @else
                                    <span class="text-[13px] text-surface-400">-</span>
                                @endif
                            </td>
                            <td class="table-cell text-right">
                                <a href="{{ route('teacher.submissions.show', $submission) }}"
                                   class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors"
                                   title="View submission">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                                    <i data-lucide="inbox" class="w-8 h-8 text-surface-400"></i>
                                </div>
                                <p class="text-[13px] text-surface-500 font-medium">No submissions found</p>
                                <p class="text-[11px] text-surface-400 mt-1">Submissions will appear here when students submit their tasks</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-surface-200 bg-surface-50/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        Showing {{ $submissions->firstItem() }} to {{ $submissions->lastItem() }} of {{ $submissions->total() }} submissions
                    </p>
                    {{ $submissions->withQueryString()->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Mobile Cards -->
    <div class="sm:hidden space-y-3">
        @forelse($submissions as $submission)
            <a href="{{ route('teacher.submissions.show', $submission) }}" class="card rounded-2xl p-4 block">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
                            <span class="text-primary-600 font-semibold text-[11px]">{{ strtoupper(substr($submission->student->name ?? 'U', 0, 1)) }}</span>
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-surface-900">{{ $submission->student->name ?? 'Unknown' }}</p>
                            <p class="text-[11px] text-surface-400">{{ $submission->taskAssignment->task->title ?? 'Task' }}</p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-surface-300 shrink-0 mt-1"></i>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        @if($submission->status === 'approved')
                            <span class="badge-success text-[10px]">Approved</span>
                        @elseif($submission->status === 'needs_revision')
                            <span class="badge-danger text-[10px]">Needs Revision</span>
                        @else
                            <span class="badge-warning text-[10px]">Pending</span>
                        @endif
                        @if($submission->evaluation)
                            <span class="text-[11px] font-medium text-surface-600">{{ $submission->evaluation->score }}/{{ $submission->taskAssignment->task->maximum_score ?? '?' }}</span>
                        @endif
                    </div>
                    <span class="text-[11px] text-surface-400">
                        {{ $submission->submitted_at?->format('M d, Y') ?? $submission->created_at?->format('M d, Y') ?? '' }}
                    </span>
                </div>
            </a>
        @empty
            <div class="card rounded-2xl p-8 text-center">
                <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="inbox" class="w-7 h-7 text-surface-400"></i>
                </div>
                <p class="text-[13px] text-surface-500 font-medium">No submissions found</p>
                <p class="text-[11px] text-surface-400 mt-1">Submissions will appear here when students submit their tasks</p>
            </div>
        @endforelse

        @if($submissions->hasPages())
            <div class="card rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        {{ $submissions->firstItem() }}-{{ $submissions->lastItem() }} of {{ $submissions->total() }}
                    </p>
                    <div class="flex items-center gap-2">
                        @if($submissions->previousPageUrl())
                            <a href="{{ $submissions->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[11px] font-semibold text-surface-600 bg-surface-100 rounded-lg hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[11px] font-semibold text-surface-300 bg-surface-50 rounded-lg cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[11px] text-surface-500 font-medium">
                            {{ $submissions->currentPage() }} / {{ $submissions->lastPage() }}
                        </span>
                        @if($submissions->nextPageUrl())
                            <a href="{{ $submissions->appends(request()->query())->nextPageUrl() }}"
                               class="px-3 py-1.5 text-[11px] font-semibold text-surface-600 bg-surface-100 rounded-lg hover:bg-surface-200 transition-colors">
                                Next
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[11px] font-semibold text-surface-300 bg-surface-50 rounded-lg cursor-not-allowed">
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
