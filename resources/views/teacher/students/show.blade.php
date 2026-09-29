@extends('layouts.app')

@section('title', $user->name . ' - Student Profile')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())" class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('teacher.students.index') }}" class="p-2 text-surface-400 hover:text-surface-600 hover:bg-surface-100 rounded-xl transition-colors">
            <i data-lucide="arrow-left" class="w-5 h-5"></i>
        </a>
        <div>
            <h1 class="page-title">Student Profile</h1>
            <p class="page-subtitle">{{ $user->name }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="card p-6">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 bg-primary-100 rounded-full flex items-center justify-center mb-3">
                    @if($user->avatar ?? null)
                        <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($user->avatar) }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover">
                    @else
                        <span class="text-primary-600 font-bold text-2xl">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                    @endif
                </div>
                <h2 class="text-[15px] font-bold text-surface-900">{{ $user->name }}</h2>
                <p class="text-[13px] text-surface-500">{{ $user->email }}</p>
                @if($user->student_code)
                    <p class="text-[11px] text-surface-400 mt-0.5">{{ $user->student_code }}</p>
                @endif
                @if($user->class_name)
                    <span class="badge-primary mt-2">{{ $user->class_name }}</span>
                @endif
            </div>

            <!-- Level & EXP -->
            <div class="mt-6 p-4 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-xl text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-[13px] text-indigo-100">Level</p>
                        <p class="text-2xl font-bold">{{ $progressData['level'] ?? 1 }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[13px] text-indigo-100">Total EXP</p>
                        <p class="text-2xl font-bold">{{ number_format($user->total_exp ?? 0) }}</p>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="flex items-center justify-between text-[11px] text-indigo-100 mb-1">
                        <span>Progress to next level</span>
                        <span>{{ $progressData['exp_to_next'] ?? 0 }} EXP needed</span>
                    </div>
                    <div class="w-full bg-white/20 rounded-full h-2">
                        <div class="bg-white h-2 rounded-full" style="width: {{ $progressData['level_progress'] ?? 0 }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Progress Overview -->
            <div class="mt-6 flex flex-col gap-3">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] text-surface-500">Completed Tasks</span>
                    <span class="text-[13px] font-semibold text-surface-900">{{ $progressData['completed'] ?? 0 }}/{{ $progressData['total'] ?? 0 }}</span>
                </div>
                <div class="w-full bg-surface-200 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full" style="width: {{ $progressData['percentage'] ?? 0 }}%"></div>
                </div>
                <p class="text-[11px] text-surface-400 text-right">{{ $progressData['percentage'] ?? 0 }}% complete</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            <!-- Task Assignments -->
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-surface-100">
                    <h2 class="text-[15px] font-semibold text-surface-900">Task Assignments</h2>
                </div>
                <div class="divide-y divide-surface-100">
                    @forelse($user->taskAssignments as $assignment)
                        <div class="px-6 py-4 hover:bg-surface-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="stat-icon
                                        {{ $assignment->status === 'completed' ? 'bg-green-100' : ($assignment->status === 'in_progress' ? 'bg-yellow-100' : 'bg-surface-100') }}">
                                        @if($assignment->status === 'completed')
                                            <i data-lucide="check-circle" class="w-5 h-5 text-green-600"></i>
                                        @elseif($assignment->status === 'in_progress')
                                            <i data-lucide="clock" class="w-5 h-5 text-yellow-600"></i>
                                        @else
                                            <i data-lucide="circle" class="w-5 h-5 text-surface-400"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-medium text-surface-900">{{ $assignment->task->title ?? 'Unknown Task' }}</p>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="badge-primary">{{ $assignment->task->category->name ?? 'N/A' }}</span>
                                            <span class="text-[11px] text-surface-400">{{ $assignment->task->difficulty ?? '' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    @if($assignment->status === 'completed')
                                        <span class="badge-success">Completed</span>
                                    @elseif($assignment->status === 'in_progress')
                                        <span class="badge-warning">In Progress</span>
                                    @else
                                        <span class="badge-primary">Pending</span>
                                    @endif
                                    @if($assignment->submission)
                                        <a href="{{ route('teacher.submissions.show', $assignment->submission) }}" class="p-2 text-surface-400 hover:text-indigo-600 hover:bg-surface-100 rounded-xl transition-colors" title="View Submission">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center">
                            <div class="w-16 h-16 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="clipboard-list" class="w-7 h-7 text-surface-500"></i>
                            </div>
                            <p class="text-surface-500 text-[13px]">No task assignments yet</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- EXP Transaction History -->
            <div class="card overflow-hidden">
                <div class="px-6 py-4 border-b border-surface-100">
                    <h2 class="text-[15px] font-semibold text-surface-900">EXP Transaction History</h2>
                </div>
                <div class="divide-y divide-surface-100">
                    @forelse($user->expTransactions->sortByDesc('created_at') as $transaction)
                        <div class="px-6 py-3 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center
                                    {{ $transaction->type === 'earned' ? 'bg-green-100' : 'bg-red-100' }}">
                                    @if($transaction->type === 'earned')
                                        <i data-lucide="plus" class="w-4 h-4 text-green-600"></i>
                                    @else
                                        <i data-lucide="minus" class="w-4 h-4 text-red-600"></i>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-[13px] text-surface-900">{{ $transaction->description ?? 'EXP transaction' }}</p>
                                    <p class="text-[11px] text-surface-400">{{ $transaction->created_at?->format('M d, Y H:i') ?? '' }}</p>
                                </div>
                            </div>
                            <span class="text-[13px] font-semibold {{ $transaction->type === 'earned' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->type === 'earned' ? '+' : '-' }}{{ number_format($transaction->amount ?? 0) }} EXP
                            </span>
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center">
                            <div class="w-16 h-16 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i data-lucide="wallet" class="w-7 h-7 text-surface-500"></i>
                            </div>
                            <p class="text-surface-500 text-[13px]">No EXP transactions yet</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
