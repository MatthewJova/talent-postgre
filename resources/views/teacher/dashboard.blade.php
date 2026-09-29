@extends('layouts.app')

@section('title', 'Teacher Dashboard')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 via-purple-600 to-primary-700 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Selamat datang, {{ auth()->user()->name }}!</h1>
                <p class="text-white/50 mt-2 text-sm">Kelola tugas dan pantau kemajuan siswa</p>
            </div>
            <a href="{{ route('teacher.tasks.create') }}"
               class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 bg-white text-primary-700 hover:bg-white/90 text-sm font-semibold rounded-xl transition-all duration-200">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tugas Baru
            </a>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Siswa</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['students'] ?? 0) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Total Students</p>
        </div>

        <div class="stat-card card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700">Tugas</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['tasks'] ?? 0) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">My Tasks</p>
        </div>

        <div class="stat-card card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Review</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['pending_reviews'] ?? 0) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Pending Reviews</p>
        </div>

        <div class="stat-card card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Done</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['completed'] ?? 0) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Completed</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 sm:gap-6">
        <!-- Student Progress -->
        <div class="lg:col-span-2 card rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h2 class="text-[15px] font-semibold text-surface-800">Kemajuan Siswa</h2>
                <a href="{{ route('teacher.students.index') }}" class="text-[11px] font-semibold text-primary-600 hover:text-primary-800 transition-colors">Lihat Semua</a>
            </div>
            <div class="p-3">
                @forelse($students as $student)
                    <a href="{{ route('teacher.students.show', $student['id']) }}"
                       class="flex items-center justify-between p-3 rounded-xl hover:bg-surface-50/80 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-purple-600 rounded-lg flex items-center justify-center shadow-sm">
                                <span class="text-white font-bold text-xs">{{ strtoupper(substr($student['name'], 0, 1)) }}</span>
                            </div>
                            <p class="text-[13px] font-medium text-surface-800 group-hover:text-primary-700 transition-colors">{{ $student['name'] }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-28 bg-surface-100 rounded-full h-2">
                                <div class="bg-gradient-to-r from-primary-500 to-purple-500 h-2 rounded-full transition-all duration-500" style="width: {{ $student['progress'] }}%"></div>
                            </div>
                            <span class="text-[11px] font-bold text-surface-600 w-10 text-right">{{ $student['progress'] }}%</span>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-10">
                        <div class="w-12 h-12 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="users" class="w-6 h-6 text-surface-300"></i>
                        </div>
                        <p class="text-surface-500 text-sm font-medium">Belum ada siswa</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Top Students -->
        <div class="card rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h2 class="text-[15px] font-semibold text-surface-800">Top Students</h2>
            </div>
            <div class="p-3">
                @forelse($topStudents as $index => $student)
                    <div class="flex items-center gap-3 p-3 rounded-xl {{ !$loop->last ? 'border-b border-surface-50' : '' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0
                            {{ $student->total_exp <= 0 ? 'bg-surface-100' : ($index === 0 ? 'bg-gradient-to-br from-amber-400 to-amber-500' : ($index === 1 ? 'bg-gradient-to-br from-surface-300 to-surface-400' : ($index === 2 ? 'bg-gradient-to-br from-orange-400 to-orange-500' : 'bg-surface-100'))) }}">
                            @if($student->total_exp <= 0)
                                <span class="text-xs font-bold text-surface-400">-</span>
                            @elseif($index < 3)
                                <i data-lucide="{{ $index === 0 ? 'crown' : ($index === 1 ? 'medal' : 'award') }}" class="w-4 h-4 text-white"></i>
                            @else
                                <span class="text-xs font-bold text-surface-500">{{ $index + 1 }}</span>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[13px] font-medium text-surface-800 truncate">{{ $student['name'] }}</p>
                        </div>
                        <span class="text-[11px] font-bold text-primary-600">{{ number_format($student['total_exp']) }} XP</span>
                    </div>
                @empty
                    <div class="text-center py-10">
                        <div class="w-12 h-12 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="trophy" class="w-6 h-6 text-surface-300"></i>
                        </div>
                        <p class="text-surface-500 text-sm font-medium">Belum ada ranking</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Pending Submissions -->
    <div class="card rounded-2xl overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-[15px] font-semibold text-surface-800">Submissions Pending</h2>
            <a href="{{ route('teacher.submissions.index') }}" class="text-[11px] font-semibold text-primary-600 hover:text-primary-800 transition-colors">Lihat Semua</a>
        </div>
        <div class="p-3">
            @forelse($pendingSubmissions as $submission)
                <a href="{{ route('teacher.submissions.show', $submission->id) }}"
                   class="flex items-center justify-between p-3 rounded-xl hover:bg-surface-50/80 transition-colors group">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-amber-50 rounded-lg flex items-center justify-center">
                            <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
                        </div>
                        <div>
                            <p class="text-[13px] font-medium text-surface-800 group-hover:text-primary-700 transition-colors">{{ $submission->student->name ?? 'Unknown' }}</p>
                            <p class="text-[11px] text-surface-500">{{ $submission->taskAssignment->task->title ?? 'Task' }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-[11px] text-surface-400">{{ $submission->created_at?->diffForHumans() ?? '' }}</span>
                        <i data-lucide="chevron-right" class="w-4 h-4 text-surface-300 group-hover:text-primary-500 transition-colors"></i>
                    </div>
                </a>
            @empty
                <div class="text-center py-10">
                    <div class="w-12 h-12 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="inbox" class="w-6 h-6 text-surface-300"></i>
                    </div>
                    <p class="text-surface-500 text-sm font-medium">Tidak ada submission pending</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
