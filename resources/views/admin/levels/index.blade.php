@extends('layouts.app')

@section('title', 'Manage Levels')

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
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Levels</h1>
                <p class="text-white/50 mt-2 text-sm">Manage user experience levels and progression</p>
            </div>
            <a href="{{ route('admin.levels.create') }}"
               class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 bg-white text-surface-900 text-sm font-semibold rounded-xl hover:bg-white/90 transition-all duration-200 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Create Level</span>
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="award" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">All Levels</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="trending-down" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Min</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['minExp']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Min EXP</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Max</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['maxExp']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Max EXP</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="bar-chart-2" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700">Avg</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['avgExp']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Avg EXP</p>
        </div>
    </div>

    <!-- Search -->
    <div class="card rounded-2xl p-4">
        <form method="GET" action="{{ route('admin.levels.index') }}">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search levels..."
                               class="input-field pl-10">
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400"></i>
                    </div>
                </div>
                <button type="submit" class="btn-secondary">
                    Search
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.levels.index') }}" class="btn-ghost text-red-600 hover:text-red-700 hover:bg-red-50">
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
                        <th class="table-cell font-semibold text-surface-500 text-center">Level</th>
                        <th class="table-cell font-semibold text-surface-500">Name</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">Required EXP</th>
                        <th class="table-cell font-semibold text-surface-500 text-center">Badge</th>
                        <th class="table-cell font-semibold text-surface-500">Description</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($levels as $level)
                        <tr class="table-row">
                            <td class="table-cell text-center">
                                <span class="inline-flex items-center justify-center w-10 h-10 bg-indigo-100 text-indigo-700 rounded-full text-[13px] font-bold">
                                    {{ $level->level }}
                                </span>
                            </td>
                            <td class="table-cell">
                                <span class="text-[13px] font-medium text-surface-900">{{ $level->name }}</span>
                            </td>
                            <td class="table-cell text-right">
                                <span class="badge-warning">
                                    {{ number_format($level->required_exp) }} EXP
                                </span>
                            </td>
                            <td class="table-cell text-center">
                                @if($level->badge)
                                    <span class="text-[13px] text-surface-500">{{ $level->badge }}</span>
                                @else
                                    <span class="text-surface-300">—</span>
                                @endif
                            </td>
                            <td class="table-cell text-[13px] text-surface-500 max-w-xs truncate" title="{{ $level->description }}">
                                {{ $level->description ?? '—' }}
                            </td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.levels.edit', $level) }}"
                                       class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors"
                                       title="Edit level">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.levels.destroy', $level) }}"
                                          x-data="{ confirmDelete: false }"
                                          @submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                x-show="!confirmDelete"
                                                class="p-2 rounded-xl text-surface-400 hover:text-red-600 hover:bg-surface-100 transition-colors"
                                                title="Delete level">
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
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                                    <i data-lucide="award" class="w-8 h-8 text-surface-400"></i>
                                </div>
                                <p class="text-[13px] text-surface-500 font-medium">No levels found</p>
                                <p class="text-[11px] text-surface-400 mt-1">Create your first level to get started</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($levels->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-surface-200 bg-surface-50/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        Showing {{ $levels->firstItem() }} to {{ $levels->lastItem() }} of {{ $levels->total() }} levels
                    </p>
                    {{ $levels->withQueryString()->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Mobile Cards -->
    <div class="sm:hidden space-y-3">
        @forelse($levels as $level)
            <div class="card rounded-2xl p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center text-sm font-bold">
                            {{ $level->level }}
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-surface-900">{{ $level->name }}</p>
                            <span class="badge-warning text-[10px]">{{ number_format($level->required_exp) }} EXP</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.levels.edit', $level) }}"
                           class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.levels.destroy', $level) }}"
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
                <div class="flex items-center gap-2 flex-wrap">
                    @if($level->badge)
                        <span class="text-[11px] text-surface-400">{{ $level->badge }}</span>
                    @endif
                    @if($level->description)
                        <span class="text-[11px] text-surface-400 truncate max-w-[250px]">{{ $level->description }}</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="card rounded-2xl p-8 text-center">
                <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="award" class="w-7 h-7 text-surface-400"></i>
                </div>
                <p class="text-[13px] text-surface-500 font-medium">No levels found</p>
                <p class="text-[11px] text-surface-400 mt-1">Create your first level to get started</p>
            </div>
        @endforelse

        @if($levels->hasPages())
            <div class="card rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        {{ $levels->firstItem() }}-{{ $levels->lastItem() }} of {{ $levels->total() }}
                    </p>
                    <div class="flex items-center gap-2">
                        @if($levels->previousPageUrl())
                            <a href="{{ $levels->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[11px] font-semibold text-surface-600 bg-surface-100 rounded-lg hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[11px] font-semibold text-surface-300 bg-surface-50 rounded-lg cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[11px] text-surface-500 font-medium">
                            {{ $levels->currentPage() }} / {{ $levels->lastPage() }}
                        </span>
                        @if($levels->nextPageUrl())
                            <a href="{{ $levels->appends(request()->query())->nextPageUrl() }}"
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
