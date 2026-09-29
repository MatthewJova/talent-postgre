@extends('layouts.app')

@section('title', 'Student Dashboard')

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
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Selamat datang, {{ $student->name }}!</h1>
                <p class="text-white/60 mt-2 text-sm">Terus bangun kemampuan IT Anda. Setiap tugas yang selesai adalah langkah maju.</p>
            </div>
            <div class="hidden sm:block">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/15">
                    <i data-lucide="rocket" class="w-7 h-7"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Level & Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Level Card -->
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-11 h-11 bg-gradient-to-br from-primary-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/20">
                    <i data-lucide="star" class="w-5 h-5 text-white"></i>
                </div>
                <span class="badge-primary">Level</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ $currentLevel->name ?? 'Beginner' }}</p>
            <div class="mt-3">
                <div class="flex items-center justify-between text-[10px] text-surface-500 mb-1">
                    <span class="font-medium">{{ number_format($totalExp ?? 0) }} EXP</span>
                    <span>{{ $expForNextLevel ?? 0 }} to next</span>
                </div>
                <div class="w-full bg-surface-100 rounded-full h-2">
                    <div class="bg-gradient-to-r from-primary-500 to-purple-500 h-2 rounded-full transition-all duration-700" style="width: {{ $levelProgress ?? 0 }}%"></div>
                </div>
            </div>
        </div>

        <!-- EXP Card -->
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">EXP</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($totalExp ?? 0) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Total Experience</p>
        </div>

        <!-- Progress Card -->
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Progress</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ $progressData['completed'] ?? 0 }} / {{ $progressData['total'] ?? 0 }}</p>
            <div class="mt-2">
                <div class="w-full bg-surface-100 rounded-full h-2">
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 h-2 rounded-full transition-all duration-700" style="width: {{ $progressData['percentage'] ?? 0 }}%"></div>
                </div>
                <p class="text-[10px] text-surface-500 mt-1">{{ $progressData['percentage'] ?? 0 }}% selesai</p>
            </div>
        </div>

        <!-- Ranking Card -->
        <div class="card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="trophy" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700">Rank</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ $rankingLabel ?? '-' }}</p>
            <a href="{{ route('student.ranking.index') }}" class="text-[10px] text-primary-600 hover:text-primary-800 mt-1 inline-flex items-center font-semibold gap-0.5 transition-colors">
                Lihat Leaderboard
                <i data-lucide="arrow-right" class="w-3 h-3"></i>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <!-- Current Tasks -->
        <div class="lg:col-span-2 card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-[15px] font-semibold text-surface-800">Tugas Saat Ini</h2>
                <a href="{{ route('student.tasks.index') }}" class="text-[11px] font-semibold text-primary-600 hover:text-primary-800 transition-colors">Lihat Semua</a>
            </div>
            <div class="p-3">
                @php
                    $statusColors = [
                        'assigned' => 'bg-sky-50 text-sky-700 border-sky-200',
                        'in_progress' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'submitted' => 'bg-orange-50 text-orange-700 border-orange-200',
                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'needs_revision' => 'bg-red-50 text-red-700 border-red-200',
                    ];
                    $statusLabels = [
                        'assigned' => 'Ditugaskan',
                        'in_progress' => 'Dikerjakan',
                        'submitted' => 'Dikumpulkan',
                        'completed' => 'Selesai',
                        'needs_revision' => 'Perlu Revisi',
                    ];
                    $diffColors = [
                        'easy' => 'text-emerald-600',
                        'medium' => 'text-amber-600',
                        'hard' => 'text-red-600',
                    ];
                @endphp
                @forelse($currentTasks as $taskAssignment)
                    <a href="{{ route('student.tasks.show', $taskAssignment) }}"
                       class="block p-4 rounded-xl border border-surface-100 hover:border-primary-200 hover:bg-primary-50/20 transition-all duration-200 mb-2 last:mb-0 group">
                        <div class="flex items-start justify-between">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="text-[13px] font-semibold text-surface-800 truncate group-hover:text-primary-700 transition-colors">
                                        {{ $taskAssignment->task->title ?? 'Untitled' }}
                                    </h3>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $statusColors[$taskAssignment->status] ?? 'bg-surface-50 text-surface-600 border-surface-200' }}">
                                        {{ $statusLabels[$taskAssignment->status] ?? $taskAssignment->status }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-3 mt-2 text-[11px] text-surface-500 flex-wrap">
                                    @if($taskAssignment->task->category)
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="folder" class="w-3 h-3"></i>
                                            {{ $taskAssignment->task->category->name }}
                                        </span>
                                    @endif
                                    @if($taskAssignment->task->difficulty)
                                        <span class="flex items-center gap-1 {{ $diffColors[$taskAssignment->task->difficulty] ?? '' }}">
                                            <i data-lucide="signal" class="w-3 h-3"></i>
                                            {{ ucfirst($taskAssignment->task->difficulty) }}
                                        </span>
                                    @endif
                                    @if($taskAssignment->deadline)
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="calendar" class="w-3 h-3"></i>
                                            {{ \Carbon\Carbon::parse($taskAssignment->deadline)->format('M d') }}
                                        </span>
                                    @endif
                                    @if($taskAssignment->task->base_exp)
                                        <span class="flex items-center gap-1 font-semibold text-primary-600">
                                            <i data-lucide="zap" class="w-3 h-3"></i>
                                            {{ $taskAssignment->task->base_exp }} XP
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-surface-300 group-hover:text-primary-500 transition-colors mt-1 flex-shrink-0"></i>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-10">
                        <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="clipboard-list" class="w-7 h-7 text-surface-300"></i>
                        </div>
                        <p class="text-surface-600 text-sm font-medium">Belum ada tugas</p>
                        <p class="text-surface-400 text-xs mt-1">Tugas baru akan muncul di sini saat ditugaskan</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Achievements -->
        <div class="card overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-[15px] font-semibold text-surface-800">Pencapaian</h2>
            </div>
            <div class="p-3">
                @forelse($recentAchievements as $achievement)
                    <div class="flex items-center gap-3 p-3 rounded-xl {{ !$loop->last ? 'border-b border-surface-50' : '' }}">
                        <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                            <i data-lucide="award" class="w-5 h-5 text-white"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[13px] font-medium text-surface-800 truncate">{{ $achievement->name }}</p>
                            <p class="text-[10px] text-surface-500">{{ $achievement->description ?? '' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="award" class="w-7 h-7 text-surface-300"></i>
                        </div>
                        <p class="text-surface-600 text-sm font-medium">Belum ada pencapaian</p>
                        <p class="text-surface-400 text-xs mt-1">Selesaikan tugas untuk mendapatkan badge</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Progress Overview -->
    <div class="card p-5 sm:p-6">
        <h2 class="text-[15px] font-semibold text-surface-800 mb-4">Ringkasan Kemajuan</h2>
        <div class="grid grid-cols-3 gap-3 sm:gap-4">
            <div class="text-center p-4 bg-gradient-to-br from-emerald-50 to-emerald-100/50 rounded-xl border border-emerald-200/50">
                <p class="text-2xl font-bold text-emerald-700">{{ $progressData['completed'] ?? 0 }}</p>
                <p class="text-xs text-emerald-600 font-medium mt-1">Selesai</p>
            </div>
            <div class="text-center p-4 bg-gradient-to-br from-amber-50 to-amber-100/50 rounded-xl border border-amber-200/50">
                <p class="text-2xl font-bold text-amber-700">{{ ($progressData['total'] ?? 0) - ($progressData['completed'] ?? 0) }}</p>
                <p class="text-xs text-amber-600 font-medium mt-1">Tersisa</p>
            </div>
            <div class="text-center p-4 bg-gradient-to-br from-primary-50 to-purple-100/50 rounded-xl border border-primary-200/50">
                <p class="text-2xl font-bold text-primary-700">{{ $progressData['percentage'] ?? 0 }}%</p>
                <p class="text-xs text-primary-600 font-medium mt-1">Keseluruhan</p>
            </div>
        </div>
    </div>
</div>
@endsection
