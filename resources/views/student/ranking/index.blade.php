@extends('layouts.app')

@section('title', 'Leaderboard')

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
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Leaderboard</h1>
                <p class="text-white/50 mt-2 text-sm">See how you rank among your classmates</p>
            </div>
            <div class="hidden sm:block">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/15">
                    <i data-lucide="trophy" class="w-7 h-7"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Your Rank Card -->
    <div class="bg-gradient-to-r from-primary-600 to-purple-600 rounded-2xl p-5 sm:p-6 text-white">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
                    <i data-lucide="trophy" class="w-7 h-7 text-white"></i>
                </div>
                <div>
                    <p class="text-white/70 text-[13px]">Your Ranking</p>
                    <p class="text-3xl font-bold">{{ $studentRank['rank_label'] ?? '-' }}</p>
                </div>
            </div>
            <div class="text-right">
                <div class="flex items-center gap-1 text-white/80 text-[13px] mb-1">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                    <span class="font-semibold">{{ number_format($studentRank['total_exp'] ?? 0) }} EXP</span>
                </div>
                <div class="flex items-center gap-1 text-white/80 text-[13px]">
                    <i data-lucide="star" class="w-4 h-4"></i>
                    <span>{{ $studentRank['level'] ?? 'Beginner' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        <div class="stat-card card rounded-2xl p-4">
            <div class="flex items-center justify-between mb-2">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Rank</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ $studentRank['rank_label'] ?? '-' }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">Your Position</p>
        </div>
        <div class="stat-card card rounded-2xl p-4">
            <div class="flex items-center justify-between mb-2">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">EXP</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($studentRank['total_exp'] ?? 0) }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">Your EXP</p>
        </div>
        <div class="stat-card card rounded-2xl p-4 col-span-2 sm:col-span-1">
            <div class="flex items-center justify-between mb-2">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="trophy" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Students</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total_students'] ?? 0) }}</p>
            <p class="text-[11px] text-surface-500 mt-0.5">Total Ranked</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card rounded-2xl p-4">
        <form method="GET" action="{{ route('student.ranking.index') }}">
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
                    <select name="class" class="select-field sm:w-44">
                        <option value="">All Classes</option>
                        @foreach($classNames as $class)
                            <option value="{{ $class }}" {{ request('class') === $class ? 'selected' : '' }}>{{ $class }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-secondary">
                        Search
                    </button>
                    @if(request('search') || request('class'))
                        <a href="{{ route('student.ranking.index') }}" class="btn-ghost text-red-600 hover:text-red-700 hover:bg-red-50">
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
            <div class="card rounded-2xl p-3 sm:p-5 flex flex-col min-w-0 items-center text-center">
                <div class="relative mb-3">
                    <div class="w-14 h-14 bg-surface-100 rounded-full flex items-center justify-center">
                        <span class="text-surface-600 font-bold text-lg">{{ strtoupper(substr($topStudents[1]->name, 0, 1)) }}</span>
                    </div>
                    @if($topStudents[1]->total_exp > 0)
                        <div class="absolute -top-1 -right-1 w-6 h-6 bg-surface-400 rounded-full flex items-center justify-center shadow">
                            <i data-lucide="medal" class="w-3 h-3 text-white"></i>
                        </div>
                    @endif
                </div>
                <p class="text-[13px] font-bold text-surface-900 truncate max-w-full">{{ $topStudents[1]->name }}</p>
                @if($topStudents[1]->class_name)
                    <p class="text-[10px] text-surface-500">{{ $topStudents[1]->class_name }}</p>
                @endif
                <p class="text-[11px] text-surface-500 mt-1">Lv.{{ $topStudents[1]->level }}</p>
                <p class="text-sm font-bold text-surface-700 mt-1">{{ number_format($topStudents[1]->total_exp) }} EXP</p>
            </div>

            <!-- 1st Place -->
            <div class="{{ $topStudents[0]->total_exp > 0 ? 'bg-gradient-to-b from-yellow-50 to-white card border-yellow-200 rounded-2xl p-3 sm:p-5 flex flex-col min-w-0 items-center text-center -mt-2 sm:-mt-3' : 'card rounded-2xl p-3 sm:p-5 flex flex-col min-w-0 items-center text-center' }}">
                <div class="relative mb-3">
                    <div class="w-16 h-16 bg-surface-100 rounded-full flex items-center justify-center {{ $topStudents[0]->total_exp > 0 ? 'ring-3 sm:ring-4 ring-yellow-300' : '' }}">
                        <span class="font-bold text-xl {{ $topStudents[0]->total_exp > 0 ? 'text-yellow-600' : 'text-surface-600' }}">{{ strtoupper(substr($topStudents[0]->name, 0, 1)) }}</span>
                    </div>
                    @if($topStudents[0]->total_exp > 0)
                        <div class="absolute -top-2 -right-1 w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg">
                            <i data-lucide="crown" class="w-4 h-4 text-white"></i>
                        </div>
                    @endif
                </div>
                <p class="text-sm font-bold text-surface-900 truncate max-w-full">{{ $topStudents[0]->name }}</p>
                @if($topStudents[0]->class_name)
                    <p class="text-[10px] text-surface-500">{{ $topStudents[0]->class_name }}</p>
                @endif
                <p class="text-[11px] text-surface-500 mt-1">Lv.{{ $topStudents[0]->level }}</p>
                <p class="text-sm font-bold mt-1 {{ $topStudents[0]->total_exp > 0 ? 'text-yellow-600' : 'text-surface-700' }}">{{ number_format($topStudents[0]->total_exp) }} EXP</p>
            </div>

            <!-- 3rd Place -->
            <div class="card rounded-2xl p-3 sm:p-5 flex flex-col min-w-0 items-center text-center">
                <div class="relative mb-3">
                    <div class="w-14 h-14 bg-orange-50 rounded-full flex items-center justify-center">
                        <span class="text-orange-600 font-bold text-lg">{{ strtoupper(substr($topStudents[2]->name, 0, 1)) }}</span>
                    </div>
                    @if($topStudents[2]->total_exp > 0)
                        <div class="absolute -top-1 -right-1 w-6 h-6 bg-orange-400 rounded-full flex items-center justify-center shadow">
                            <i data-lucide="award" class="w-3 h-3 text-white"></i>
                        </div>
                    @endif
                </div>
                <p class="text-[13px] font-bold text-surface-900 truncate max-w-full">{{ $topStudents[2]->name }}</p>
                @if($topStudents[2]->class_name)
                    <p class="text-[10px] text-surface-500">{{ $topStudents[2]->class_name }}</p>
                @endif
                <p class="text-[11px] text-surface-500 mt-1">Lv.{{ $topStudents[2]->level }}</p>
                <p class="text-sm font-bold text-orange-600 mt-1">{{ number_format($topStudents[2]->total_exp) }} EXP</p>
            </div>
        </div>
    @endif

    <!-- Desktop Table -->
    <div class="card rounded-2xl overflow-hidden hidden sm:block">
        <div class="px-6 py-4 border-b border-surface-100">
            <h2 class="text-[15px] font-semibold text-surface-900">Full Leaderboard</h2>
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
                    </tr>
                </thead>
                <tbody>
                    @forelse($rankings as $index => $rank)
                        @php
                            $rankNumber = ($rankings->currentPage() - 1) * $rankings->perPage() + $index + 1;
                            $isCurrentUser = $rank->id === auth()->id();
                            $hasExp = $rank->total_exp > 0;
                        @endphp
                        <tr class="table-row
                            {{ $isCurrentUser ? 'bg-primary-50/50' : ($hasExp && $rankNumber === 1 ? 'bg-yellow-50/50' : ($hasExp && $rankNumber === 2 ? 'bg-surface-50/50' : ($hasExp && $rankNumber === 3 ? 'bg-orange-50/50' : ''))) }}">
                            <td class="table-cell text-center">
                                @if(!$hasExp)
                                    <span class="text-[13px] font-semibold text-surface-400">-</span>
                                @elseif($rankNumber <= 3)
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center mx-auto
                                        {{ $rankNumber === 1 ? 'bg-yellow-100' : ($rankNumber === 2 ? 'bg-surface-100' : 'bg-orange-100') }}">
                                        <i data-lucide="{{ $rankNumber === 1 ? 'crown' : ($rankNumber === 2 ? 'medal' : 'award') }}"
                                           class="w-4 h-4 {{ $rankNumber === 1 ? 'text-yellow-600' : ($rankNumber === 2 ? 'text-surface-600' : 'text-orange-600') }}"></i>
                                    </div>
                                @else
                                    <span class="text-[13px] font-semibold text-surface-500">{{ $rankNumber }}</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0
                                        {{ $isCurrentUser ? 'bg-primary-200' : (($hasExp && $rankNumber <= 3) ? 'bg-primary-100' : 'bg-surface-100') }}">
                                        <span class="text-[13px] font-semibold {{ $isCurrentUser ? 'text-primary-700' : (($hasExp && $rankNumber <= 3) ? 'text-primary-600' : 'text-surface-600') }}">
                                            {{ strtoupper(substr($rank->name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-semibold {{ $isCurrentUser ? 'text-primary-700' : 'text-surface-900' }}">
                                            {{ $rank->name }}
                                            @if($isCurrentUser)
                                                <span class="ml-2 text-[11px] font-medium text-primary-600 bg-primary-100 px-2 py-0.5 rounded-full">(You)</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-cell">
                                @if($rank->class_name)
                                    <span class="badge-primary">{{ $rank->class_name }}</span>
                                @else
                                    <span class="text-[13px] text-surface-400">-</span>
                                @endif
                            </td>
                            <td class="table-cell text-center">
                                <span class="text-[13px] font-medium text-surface-900">{{ $rank->level }}</span>
                            </td>
                            <td class="table-cell text-right">
                                <span class="text-[13px] font-semibold {{ $isCurrentUser ? 'text-primary-600' : 'text-surface-900' }}">{{ number_format($rank->total_exp) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="w-16 h-16 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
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
        @forelse($rankings as $index => $rank)
            @php
                $rankNumber = ($rankings->currentPage() - 1) * $rankings->perPage() + $index + 1;
                $isCurrentUser = $rank->id === auth()->id();
                $hasExp = $rank->total_exp > 0;
            @endphp
            <div class="card rounded-2xl p-4 {{ $isCurrentUser ? 'ring-2 ring-primary-500 bg-primary-50/30' : '' }}">
                <div class="flex items-center gap-3">
                    <!-- Rank -->
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0
                        {{ !$hasExp ? 'bg-surface-50' : ($rankNumber === 1 ? 'bg-yellow-100' : ($rankNumber === 2 ? 'bg-surface-100' : ($rankNumber === 3 ? 'bg-orange-100' : 'bg-surface-50'))) }}">
                        @if(!$hasExp)
                            <span class="text-[13px] font-bold text-surface-400">-</span>
                        @elseif($rankNumber <= 3)
                            <i data-lucide="{{ $rankNumber === 1 ? 'crown' : ($rankNumber === 2 ? 'medal' : 'award') }}"
                               class="w-5 h-5 {{ $rankNumber === 1 ? 'text-yellow-600' : ($rankNumber === 2 ? 'text-surface-600' : 'text-orange-600') }}"></i>
                        @else
                            <span class="text-[13px] font-bold text-surface-500">{{ $rankNumber }}</span>
                        @endif
                    </div>

                    <!-- Avatar -->
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0
                        {{ $isCurrentUser ? 'bg-primary-200' : 'bg-surface-100' }}">
                        <span class="text-[13px] font-semibold {{ $isCurrentUser ? 'text-primary-700' : 'text-surface-600' }}">
                            {{ strtoupper(substr($rank->name, 0, 1)) }}
                        </span>
                    </div>

                    <!-- Info -->
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold {{ $isCurrentUser ? 'text-primary-700' : 'text-surface-900' }} truncate">
                            {{ $rank->name }}
                            @if($isCurrentUser)
                                <span class="ml-1 text-[10px] font-medium text-primary-600 bg-primary-100 px-1.5 py-0.5 rounded-full">(You)</span>
                            @endif
                        </p>
                        <div class="flex items-center gap-2 mt-0.5">
                            @if($rank->class_name)
                                <span class="badge-primary text-[9px]">{{ $rank->class_name }}</span>
                            @endif
                            <span class="text-[11px] text-surface-400">Lv.{{ $rank->level }}</span>
                        </div>
                    </div>

                    <!-- EXP -->
                    <div class="text-right shrink-0">
                        <p class="text-[13px] font-bold {{ $isCurrentUser ? 'text-primary-600' : 'text-surface-900' }}">{{ number_format($rank->total_exp) }}</p>
                        <p class="text-[10px] text-surface-400">EXP</p>
                    </div>
                </div>
            </div>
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
