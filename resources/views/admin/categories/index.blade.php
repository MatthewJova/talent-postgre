@extends('layouts.app')

@section('title', 'Manage Categories')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-surface-900 via-primary-900 to-purple-900 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Categories</h1>
                <p class="text-white/50 mt-2 text-sm">Manage task categories and organization</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 bg-white text-surface-900 text-sm font-semibold rounded-xl hover:bg-white/90 transition-all duration-200 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Create Category</span>
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="folder" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">All Categories</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Active</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['withTasks']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">With Tasks</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="inbox" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Empty</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['withoutTasks']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">No Tasks</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700">Tasks</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['totalTasks']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Total Tasks</p>
        </div>
    </div>

    <!-- Search -->
    <div class="card rounded-2xl p-4">
        <form method="GET" action="{{ route('admin.categories.index') }}">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search categories..."
                               class="input-field pl-10">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400"></i>
                    </div>
                </div>
                <button type="submit" class="btn-secondary">
                    Search
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.categories.index') }}" class="btn-ghost text-red-600 hover:text-red-700 hover:bg-red-50">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Desktop Table -->
    <div class="card rounded-2xl overflow-hidden hidden sm:block">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="table-cell font-semibold text-surface-500">Name</th>
                        <th class="table-cell font-semibold text-surface-500">Slug</th>
                        <th class="table-cell font-semibold text-surface-500">Description</th>
                        <th class="table-cell font-semibold text-surface-500 text-center">Icon</th>
                        <th class="table-cell font-semibold text-surface-500 text-center">Color</th>
                        <th class="table-cell font-semibold text-surface-500 text-center">Tasks</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr class="table-row">
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                                         style="background-color: {{ $category->color ?? '#6366f1' }}20">
                                        <i data-lucide="{{ $category->icon ?? 'folder' }}" class="w-5 h-5"
                                           style="color: {{ $category->color ?? '#6366f1' }}"></i>
                                    </div>
                                    <span class="text-[13px] font-medium text-surface-900">{{ $category->name }}</span>
                                </div>
                            </td>
                            <td class="table-cell">
                                <code class="text-[11px] text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded">{{ $category->slug }}</code>
                            </td>
                            <td class="table-cell text-[13px] text-surface-500 max-w-xs truncate">{{ $category->description ?? '—' }}</td>
                            <td class="table-cell text-center text-[13px] text-surface-500">
                                <code class="text-[11px] bg-surface-100 px-2 py-0.5 rounded-lg">{{ $category->icon ?? '—' }}</code>
                            </td>
                            <td class="table-cell text-center">
                                @if($category->color)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full"
                                          style="background-color: {{ $category->color }}"></span>
                                @else
                                    <span class="text-surface-300">—</span>
                                @endif
                            </td>
                            <td class="table-cell text-center">
                                <span class="badge-primary">
                                    {{ $category->tasks_count ?? 0 }}
                                </span>
                            </td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors"
                                       title="Edit category">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                          x-data="{ confirmDelete: false }"
                                          @submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                x-show="!confirmDelete"
                                                class="p-2 rounded-xl text-surface-400 hover:text-red-600 hover:bg-surface-100 transition-colors"
                                                title="Delete category">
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
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                                    <i data-lucide="folder" class="w-8 h-8 text-surface-400"></i>
                                </div>
                                <p class="text-[13px] text-surface-500 font-medium">No categories found</p>
                                <p class="text-[11px] text-surface-400 mt-1">Create your first category to get started</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($categories->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-surface-200 bg-surface-50/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} categories
                    </p>
                    {{ $categories->withQueryString()->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Mobile Cards -->
    <div class="sm:hidden space-y-3">
        @forelse($categories as $category)
            <div class="card rounded-2xl p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                             style="background-color: {{ $category->color ?? '#6366f1' }}20">
                            <i data-lucide="{{ $category->icon ?? 'folder' }}" class="w-5 h-5"
                               style="color: {{ $category->color ?? '#6366f1' }}"></i>
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-surface-900">{{ $category->name }}</p>
                            <code class="text-[10px] text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded">{{ $category->slug }}</code>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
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
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 flex-wrap">
                        @if($category->description)
                            <span class="text-[11px] text-surface-400 truncate max-w-[200px]">{{ $category->description }}</span>
                        @endif
                        <span class="badge-primary text-[10px]">{{ $category->tasks_count ?? 0 }} tasks</span>
                        @if($category->color)
                            <span class="w-4 h-4 rounded-full border border-surface-200"
                                  style="background-color: {{ $category->color }}"></span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="card rounded-2xl p-8 text-center">
                <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="folder" class="w-7 h-7 text-surface-400"></i>
                </div>
                <p class="text-[13px] text-surface-500 font-medium">No categories found</p>
                <p class="text-[11px] text-surface-400 mt-1">Create your first category to get started</p>
            </div>
        @endforelse

        @if($categories->hasPages())
            <div class="card rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        {{ $categories->firstItem() }}-{{ $categories->lastItem() }} of {{ $categories->total() }}
                    </p>
                    <div class="flex items-center gap-2">
                        @if($categories->previousPageUrl())
                            <a href="{{ $categories->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[11px] font-semibold text-surface-600 bg-surface-100 rounded-lg hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[11px] font-semibold text-surface-300 bg-surface-50 rounded-lg cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[11px] text-surface-500 font-medium">
                            {{ $categories->currentPage() }} / {{ $categories->lastPage() }}
                        </span>
                        @if($categories->nextPageUrl())
                            <a href="{{ $categories->appends(request()->query())->nextPageUrl() }}"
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
