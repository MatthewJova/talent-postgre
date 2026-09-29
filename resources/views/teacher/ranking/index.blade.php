@extends('layouts.app')

@section('title', 'Ranking')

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
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Ranking</h1>
                <p class="text-white/50 mt-2 text-sm">Student leaderboard and rankings</p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total_students']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Students</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Active</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total_with_exp']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Have EXP</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Done</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total_completed']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Completed Tasks</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="building-2" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700">Classes</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total_classes']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Class Groups</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card rounded-2xl p-4">
        <form method="GET" action="{{ route('teacher.ranking.index') }}">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search students..."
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
                    <select name="class_name" class="select-field sm:w-44">
                        <option value="">All Classes</option>
                        @foreach($classNames as $class)
                            <option value="{{ $class }}" {{ request('class_name') === $class ? 'selected' : '' }}>{{ $class }}</option>
                        @endforeach
                    </select>
                    <select name="limit" class="select-field sm:w-32">
                        <option value="25" {{ request('limit', 50) == '25' ? 'selected' : '' }}>25</option>
                        <option value="50" {{ request('limit', 50) == '50' ? 'selected' : '' }}>50</option>
                        <option value="100" {{ request('limit', 50) == '100' ? 'selected' : '' }}>100</option>
                        <option value="200" {{ request('limit', 50) == '200' ? 'selected' : '' }}>200</option>
                    </select>
                    <button type="submit" class="btn-secondary">
                        Search
                    </button>
                    @if(request('search') || request('class_name'))
                        <a href="{{ route('teacher.ranking.index') }}" class="btn-ghost text-red-600 hover:text-red-700 hover:bg-red-50">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Top 3 Podium -->
    @if($topStudents->count() >= 3)
        <div class="grid grid-cols-3 gap-3 sm:gap-4">
            <!-- 2nd Place -->
            <div class="card p-3 sm:p-6 flex flex-col min-w-0 items-center text-center">
                <div class="relative mb-3">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 bg-surface-100 rounded-full flex items-center justify-center">
                        @if($topStudents[1]->avatar ?? null)
                            <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($topStudents[1]->avatar) }}" alt="{{ $topStudents[1]->name }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-full object-cover">
                        @else
                            <span class="text-surface-600 font-bold text-lg sm:text-xl">{{ strtoupper(substr($topStudents[1]->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    @if($topStudents[1]->total_exp > 0)
                        <div class="absolute -top-1 -right-1 sm:-top-2 sm:-right-2 w-7 h-7 sm:w-8 sm:h-8 bg-surface-400 rounded-full flex items-center justify-center shadow">
                            <i data-lucide="medal" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white"></i>
                        </div>
                    @endif
                </div>
                <p class="text-sm sm:text-lg font-bold text-surface-900 truncate max-w-full">{{ $topStudents[1]->name }}</p>
                @if($topStudents[1]->class_name)
                    <p class="text-[10px] sm:text-[11px] text-surface-500">{{ $topStudents[1]->class_name }}</p>
                @endif
                <div class="mt-2 text-center">
                    <p class="text-[10px] sm:text-[11px] text-surface-500">Level {{ $topStudents[1]->level }}</p>
                    <p class="text-sm sm:text-lg font-bold text-surface-700">{{ number_format($topStudents[1]->total_exp) }} EXP</p>
                </div>
            </div>

            <!-- 1st Place -->
            <div class="{{ $topStudents[0]->total_exp > 0 ? 'bg-gradient-to-b from-yellow-50 to-white card border-yellow-200 p-3 sm:p-6 flex flex-col min-w-0 items-center text-center -mt-2 sm:-mt-4' : 'card p-3 sm:p-6 flex flex-col min-w-0 items-center text-center' }}">
                <div class="relative mb-3">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full flex items-center justify-center {{ $topStudents[0]->total_exp > 0 ? 'bg-yellow-100 ring-3 sm:ring-4 ring-yellow-300' : 'bg-surface-100' }}">
                        @if($topStudents[0]->avatar ?? null)
                            <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($topStudents[0]->avatar) }}" alt="{{ $topStudents[0]->name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover">
                        @else
                            <span class="font-bold text-xl sm:text-2xl {{ $topStudents[0]->total_exp > 0 ? 'text-yellow-600' : 'text-surface-600' }}">{{ strtoupper(substr($topStudents[0]->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    @if($topStudents[0]->total_exp > 0)
                        <div class="absolute -top-2 -right-1 sm:-top-3 sm:-right-1 w-9 h-9 sm:w-10 sm:h-10 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                            <i data-lucide="trophy" class="w-4 h-4 sm:w-5 sm:h-5 text-white"></i>
                        </div>
                    @endif
                </div>
                <p class="text-base sm:text-xl font-bold text-surface-900 truncate max-w-full">{{ $topStudents[0]->name }}</p>
                @if($topStudents[0]->class_name)
                    <p class="text-[10px] sm:text-[11px] text-surface-500">{{ $topStudents[0]->class_name }}</p>
                @endif
                <div class="mt-2 text-center">
                    <p class="text-[10px] sm:text-[11px] text-surface-500">Level {{ $topStudents[0]->level }}</p>
                    <p class="text-base sm:text-xl font-bold {{ $topStudents[0]->total_exp > 0 ? 'text-yellow-600' : 'text-surface-700' }}">{{ number_format($topStudents[0]->total_exp) }} EXP</p>
                </div>
            </div>

            <!-- 3rd Place -->
            <div class="card p-3 sm:p-6 flex flex-col min-w-0 items-center text-center">
                <div class="relative mb-3">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 bg-orange-50 rounded-full flex items-center justify-center">
                        @if($topStudents[2]->avatar ?? null)
                            <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($topStudents[2]->avatar) }}" alt="{{ $topStudents[2]->name }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-full object-cover">
                        @else
                            <span class="text-orange-600 font-bold text-lg sm:text-xl">{{ strtoupper(substr($topStudents[2]->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    @if($topStudents[2]->total_exp > 0)
                        <div class="absolute -top-1 -right-1 sm:-top-2 sm:-right-2 w-7 h-7 sm:w-8 sm:h-8 bg-orange-400 rounded-full flex items-center justify-center shadow">
                            <i data-lucide="award" class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-white"></i>
                        </div>
                    @endif
                </div>
                <p class="text-sm sm:text-lg font-bold text-surface-900 truncate max-w-full">{{ $topStudents[2]->name }}</p>
                @if($topStudents[2]->class_name)
                    <p class="text-[10px] sm:text-[11px] text-surface-500">{{ $topStudents[2]->class_name }}</p>
                @endif
                <div class="mt-2 text-center">
                    <p class="text-[10px] sm:text-[11px] text-surface-500">Level {{ $topStudents[2]->level }}</p>
                    <p class="text-sm sm:text-lg font-bold text-orange-600">{{ number_format($topStudents[2]->total_exp) }} EXP</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Desktop Table -->
    <div class="card rounded-2xl overflow-hidden hidden sm:block">
        <div class="px-6 py-4 border-b border-surface-100">
            <h2 class="text-[15px] font-semibold text-surface-900">Full Rankings</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="table-cell font-semibold text-surface-500 w-16 text-center">Rank</th>
                        <th class="table-cell font-semibold text-surface-500">Student</th>
                        <th class="table-cell font-semibold text-surface-500">Class</th>
                        <th class="table-cell font-semibold text-surface-500 text-center">Level</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">EXP</th>
                        <th class="table-cell font-semibold text-surface-500 text-center">Completed</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rankings as $index => $student)
                        @php
                            $rank = ($rankings->currentPage() - 1) * $rankings->perPage() + $index + 1;
                            $hasExp = $student->total_exp > 0;
                        @endphp
                        <tr class="table-row
                            {{ $hasExp && $rank === 1 ? 'bg-yellow-50/50' : ($hasExp && $rank === 2 ? 'bg-surface-50/50' : ($hasExp && $rank === 3 ? 'bg-orange-50/50' : '')) }}">
                            <td class="table-cell text-center">
                                @if(!$hasExp)
                                    <span class="text-[13px] font-semibold text-surface-400">-</span>
                                @elseif($rank === 1)
                                    <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mx-auto">
                                        <i data-lucide="trophy" class="w-4 h-4 text-yellow-600"></i>
                                    </div>
                                @elseif($rank === 2)
                                    <div class="w-8 h-8 bg-surface-100 rounded-full flex items-center justify-center mx-auto">
                                        <i data-lucide="medal" class="w-4 h-4 text-surface-600"></i>
                                    </div>
                                @elseif($rank === 3)
                                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mx-auto">
                                        <i data-lucide="award" class="w-4 h-4 text-orange-600"></i>
                                    </div>
                                @else
                                    <span class="text-[13px] font-semibold text-surface-500">{{ $rank }}</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <a href="{{ route('teacher.students.show', $student) }}" class="flex items-center gap-3 group">
                                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
                                        @if($student->avatar ?? null)
                                            <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($student->avatar) }}" alt="{{ $student->name }}" class="w-10 h-10 rounded-full object-cover">
                                        @else
                                            <span class="text-primary-600 font-semibold text-[13px]">{{ strtoupper(substr($student->name, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-medium text-surface-900 group-hover:text-primary-600 transition-colors">{{ $student->name }}</p>
                                        <p class="text-[11px] text-surface-500">{{ $student->student_code ?? '' }}</p>
                                    </div>
                                </a>
                            </td>
                            <td class="table-cell">
                                @if($student->class_name)
                                    <span class="badge-primary">{{ $student->class_name }}</span>
                                @else
                                    <span class="text-[13px] text-surface-400">-</span>
                                @endif
                            </td>
                            <td class="table-cell text-center">
                                <span class="text-[13px] font-medium text-surface-900">{{ $student->level }}</span>
                            </td>
                            <td class="table-cell text-right">
                                <span class="text-[13px] font-semibold text-primary-600">{{ number_format($student->total_exp) }}</span>
                            </td>
                            <td class="table-cell text-center">
                                <span class="text-[13px] text-surface-900">{{ $student->completed_tasks }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                                    <i data-lucide="trophy" class="w-8 h-8 text-surface-400"></i>
                                </div>
                                <p class="text-[13px] text-surface-500 font-medium">No rankings available</p>
                                <p class="text-[11px] text-surface-400 mt-1">Rankings will appear when students earn EXP</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rankings->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-surface-200 bg-surface-50/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        Showing {{ $rankings->firstItem() }} to {{ $rankings->lastItem() }} of {{ $rankings->total() }} students
                    </p>
                    {{ $rankings->withQueryString()->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Mobile Ranking Cards -->
    <div class="sm:hidden space-y-3">
        @forelse($rankings as $index => $student)
            @php
                $rank = ($rankings->currentPage() - 1) * $rankings->perPage() + $index + 1;
                $hasExp = $student->total_exp > 0;
            @endphp
            <a href="{{ route('teacher.students.show', $student) }}" class="card rounded-2xl p-4 block">
                <div class="flex items-center gap-3">
                    <!-- Rank -->
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0
                        {{ !$hasExp ? 'bg-surface-50' : ($rank === 1 ? 'bg-yellow-100' : ($rank === 2 ? 'bg-surface-100' : ($rank === 3 ? 'bg-orange-100' : 'bg-surface-50'))) }}">
                        @if(!$hasExp)
                            <span class="text-[13px] font-bold text-surface-400">-</span>
                        @elseif($rank <= 3)
                            <i data-lucide="{{ $rank === 1 ? 'trophy' : ($rank === 2 ? 'medal' : 'award') }}"
                               class="w-5 h-5 {{ $rank === 1 ? 'text-yellow-600' : ($rank === 2 ? 'text-surface-600' : 'text-orange-600') }}"></i>
                        @else
                            <span class="text-[13px] font-bold text-surface-500">{{ $rank }}</span>
                        @endif
                    </div>

                    <!-- Avatar -->
                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
                        @if($student->avatar ?? null)
                            <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($student->avatar) }}" alt="{{ $student->name }}" class="w-10 h-10 rounded-full object-cover">
                        @else
                            <span class="text-primary-600 font-semibold text-[13px]">{{ strtoupper(substr($student->name, 0, 1)) }}</span>
                        @endif
                    </div>

                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold text-surface-900 truncate">{{ $student->name }}</p>
                        <div class="flex items-center gap-2 mt-0.5">
                            @if($student->class_name)
                                <span class="badge-primary text-[9px]">{{ $student->class_name }}</span>
                            @endif
                            <span class="text-[11px] text-surface-400">Lv.{{ $student->level }}</span>
                        </div>
                    </div>

                    <!-- EXP -->
                    <div class="text-right shrink-0">
                        <p class="text-[13px] font-bold text-primary-600">{{ number_format($student->total_exp) }}</p>
                        <p class="text-[10px] text-surface-400">{{ $student->completed_tasks }} done</p>
                    </div>
                </div>
            </a>
        @empty
            <div class="card rounded-2xl p-8 text-center">
                <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="trophy" class="w-7 h-7 text-surface-400"></i>
                </div>
                <p class="text-[13px] text-surface-500 font-medium">No rankings available</p>
                <p class="text-[11px] text-surface-400 mt-1">Rankings will appear when students earn EXP</p>
            </div>
        @endforelse

        @if($rankings->hasPages())
            <div class="card rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        {{ $rankings->firstItem() }}-{{ $rankings->lastItem() }} of {{ $rankings->total() }}
                    </p>
                    <div class="flex items-center gap-2">
                        @if($rankings->previousPageUrl())
                            <a href="{{ $rankings->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[11px] font-semibold text-surface-600 bg-surface-100 rounded-lg hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[11px] font-semibold text-surface-300 bg-surface-50 rounded-lg cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[11px] text-surface-500 font-medium">
                            {{ $rankings->currentPage() }} / {{ $rankings->lastPage() }}
                        </span>
                        @if($rankings->nextPageUrl())
                            <a href="{{ $rankings->appends(request()->query())->nextPageUrl() }}"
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
