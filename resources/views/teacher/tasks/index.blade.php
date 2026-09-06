@extends('layouts.app')

@section('title', 'My Tasks')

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
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">My Tasks</h1>
                <p class="text-white/50 mt-2 text-sm">Manage and track your tasks</p>
            </div>
            @can('tasks.create')
                <a href="{{ route('teacher.tasks.create') }}"
                   class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 bg-white text-primary-700 text-sm font-semibold rounded-xl hover:bg-white/90 transition-all duration-200 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Create Task</span>
                </a>
            @endcan
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">All Tasks</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Live</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['published']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Published</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="file-edit" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Draft</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['draft']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Drafts</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700">Students</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total_students']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Assigned</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card rounded-2xl p-4">
        <form method="GET" action="{{ route('teacher.tasks.index') }}">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search tasks..."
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
                    <select name="status" class="select-field sm:w-40">
                        <option value="">All Status</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    <select name="category" class="select-field sm:w-44">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-secondary">
                        Search
                    </button>
                    @if(request('search') || request('status') || request('category'))
                        <a href="{{ route('teacher.tasks.index') }}" class="btn-ghost text-red-600 hover:text-red-700 hover:bg-red-50">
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
                        <th class="table-cell font-semibold text-surface-500">Title</th>
                        <th class="table-cell font-semibold text-surface-500">Category</th>
                        <th class="table-cell font-semibold text-surface-500">Difficulty</th>
                        <th class="table-cell font-semibold text-surface-500">Deadline</th>
                        <th class="table-cell font-semibold text-surface-500">Status</th>
                        <th class="table-cell font-semibold text-surface-500">Students</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                        <tr class="table-row">
                            <td class="table-cell">
                                <a href="{{ route('teacher.tasks.show', $task) }}" class="text-[13px] font-medium text-surface-900 hover:text-primary-600 transition-colors">
                                    {{ $task->title }}
                                </a>
                            </td>
                            <td class="table-cell">
                                <span class="badge-primary">
                                    {{ $task->category->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="table-cell">
                                @if($task->difficulty === 'easy')
                                    <span class="badge-success">
                                        <i data-lucide="zap" class="w-3 h-3 mr-1"></i> Easy
                                    </span>
                                @elseif($task->difficulty === 'medium')
                                    <span class="badge-warning">
                                        <i data-lucide="zap" class="w-3 h-3 mr-1"></i> Medium
                                    </span>
                                @else
                                    <span class="badge-danger">
                                        <i data-lucide="zap" class="w-3 h-3 mr-1"></i> Hard
                                    </span>
                                @endif
                            </td>
                            <td class="table-cell text-[13px] text-surface-600">
                                {{ $task->deadline?->format('M d, Y H:i') ?? 'N/A' }}
                            </td>
                            <td class="table-cell">
                                @if($task->status === 'published')
                                    <span class="badge-success">Published</span>
                                @else
                                    <span class="badge-primary">Draft</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center -space-x-2">
                                    @php
                                        $assignedStudents = $task->assignments->take(5);
                                        $remainingCount = max(0, $task->assignments_count - 5);
                                    @endphp
                                    @forelse($assignedStudents as $assignment)
                                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center ring-2 ring-white"
                                             title="{{ $assignment->student->name ?? 'Unknown' }}">
                                            <span class="text-white font-bold text-[10px]">{{ strtoupper(substr($assignment->student->name ?? '?', 0, 1)) }}</span>
                                        </div>
                                    @empty
                                        <span class="text-[11px] text-surface-400">No students</span>
                                    @endforelse
                                    @if($remainingCount > 0)
                                        <div class="w-7 h-7 rounded-full bg-surface-200 flex items-center justify-center ring-2 ring-white">
                                            <span class="text-surface-600 font-bold text-[10px]">+{{ $remainingCount }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-1">
                                    @can('tasks.view')
                                        <a href="{{ route('teacher.tasks.show', $task) }}"
                                           class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors"
                                           title="View task">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                    @endcan
                                    @can('tasks.edit')
                                        <a href="{{ route('teacher.tasks.edit', $task) }}"
                                           class="p-2 rounded-xl text-surface-400 hover:text-yellow-600 hover:bg-surface-100 transition-colors"
                                           title="Edit task">
                                            <i data-lucide="pencil" class="w-4 h-4"></i>
                                        </a>
                                    @endcan
                                    @can('tasks.delete')
                                        <form method="POST" action="{{ route('teacher.tasks.destroy', $task) }}"
                                              x-data="{ confirmDelete: false }"
                                              @submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    x-show="!confirmDelete"
                                                    class="p-2 rounded-xl text-surface-400 hover:text-red-600 hover:bg-surface-100 transition-colors"
                                                    title="Delete task">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                            <div x-show="confirmDelete" class="flex items-center gap-1">
                                                <button type="submit" class="btn-danger text-xs py-1.5 px-3">
                                                    Confirm
                                                </button>
                                                <button type="button"
                                                        @click="confirmDelete = false"
                                                        class="btn-secondary text-xs py-1.5 px-3">
                                                    Cancel
                                                </button>
                                            </div>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                                    <i data-lucide="clipboard-list" class="w-8 h-8 text-surface-400"></i>
                                </div>
                                <p class="text-[13px] text-surface-500 font-medium">No tasks found</p>
                                <p class="text-[11px] text-surface-400 mt-1">Create your first task to get started</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tasks->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-surface-200 bg-surface-50/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        Showing {{ $tasks->firstItem() }} to {{ $tasks->lastItem() }} of {{ $tasks->total() }} tasks
                    </p>
                    {{ $tasks->withQueryString()->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Mobile Cards -->
    <div class="sm:hidden space-y-3">
        @forelse($tasks as $task)
            <div class="card rounded-2xl p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('teacher.tasks.show', $task) }}" class="text-[13px] font-semibold text-surface-900 hover:text-primary-600 transition-colors line-clamp-2">
                            {{ $task->title }}
                        </a>
                        <div class="flex items-center gap-2 mt-1.5 flex-wrap">
                            @if($task->category)
                                <span class="badge-primary text-[10px]">{{ $task->category->name }}</span>
                            @endif
                            @if($task->difficulty === 'easy')
                                <span class="badge-success text-[10px]">Easy</span>
                            @elseif($task->difficulty === 'medium')
                                <span class="badge-warning text-[10px]">Medium</span>
                            @else
                                <span class="badge-danger text-[10px]">Hard</span>
                            @endif
                            @if($task->status === 'published')
                                <span class="badge-success text-[10px]">Published</span>
                            @else
                                <span class="badge-primary text-[10px]">Draft</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-1 ml-2">
                        @can('tasks.view')
                            <a href="{{ route('teacher.tasks.show', $task) }}"
                               class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                        @endcan
                        @can('tasks.edit')
                            <a href="{{ route('teacher.tasks.edit', $task) }}"
                               class="p-2 rounded-xl text-surface-400 hover:text-yellow-600 hover:bg-surface-100 transition-colors">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                        @endcan
                        @can('tasks.delete')
                            <form method="POST" action="{{ route('teacher.tasks.destroy', $task) }}"
                                  x-data="{ confirmDelete: false }"
                                  @submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        x-show="!confirmDelete"
                                        class="p-2 rounded-xl text-surface-400 hover:text-red-600 hover:bg-surface-100 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                                <div x-show="confirmDelete" class="flex items-center gap-1">
                                    <button type="submit" class="btn-danger text-xs py-1.5 px-3">
                                        Del
                                    </button>
                                    <button type="button"
                                            @click="confirmDelete = false"
                                            class="btn-secondary text-xs py-1.5 px-3">
                                        No
                                    </button>
                                </div>
                            </form>
                        @endcan
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center -space-x-2">
                        @php
                            $assignedStudents = $task->assignments->take(3);
                            $remainingCount = max(0, $task->assignments_count - 3);
                        @endphp
                        @forelse($assignedStudents as $assignment)
                            <div class="w-6 h-6 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center ring-2 ring-white">
                                <span class="text-white font-bold text-[9px]">{{ strtoupper(substr($assignment->student->name ?? '?', 0, 1)) }}</span>
                            </div>
                        @empty
                            <span class="text-[11px] text-surface-400">No students</span>
                        @endforelse
                        @if($remainingCount > 0)
                            <div class="w-6 h-6 rounded-full bg-surface-200 flex items-center justify-center ring-2 ring-white">
                                <span class="text-surface-600 font-bold text-[9px]">+{{ $remainingCount }}</span>
                            </div>
                        @endif
                    </div>
                    <span class="text-[11px] text-surface-400">
                        {{ $task->deadline?->format('M d, Y') ?? 'No deadline' }}
                    </span>
                </div>
            </div>
        @empty
            <div class="card rounded-2xl p-8 text-center">
                <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="clipboard-list" class="w-7 h-7 text-surface-400"></i>
                </div>
                <p class="text-[13px] text-surface-500 font-medium">No tasks found</p>
                <p class="text-[11px] text-surface-400 mt-1">Create your first task to get started</p>
            </div>
        @endforelse

        @if($tasks->hasPages())
            <div class="card rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        {{ $tasks->firstItem() }}-{{ $tasks->lastItem() }} of {{ $tasks->total() }}
                    </p>
                    <div class="flex items-center gap-2">
                        @if($tasks->previousPageUrl())
                            <a href="{{ $tasks->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[11px] font-semibold text-surface-600 bg-surface-100 rounded-lg hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[11px] font-semibold text-surface-300 bg-surface-50 rounded-lg cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[11px] text-surface-500 font-medium">
                            {{ $tasks->currentPage() }} / {{ $tasks->lastPage() }}
                        </span>
                        @if($tasks->nextPageUrl())
                            <a href="{{ $tasks->appends(request()->query())->nextPageUrl() }}"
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
