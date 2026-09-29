@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())" class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="page-title">Students</h1>
            <p class="page-subtitle">Track student progress and performance</p>
        </div>
    </div>

    <!-- Search -->
    <div class="card p-4">
        <form method="GET" action="{{ route('teacher.students.index') }}">
            <div class="relative max-w-md">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, code, or class..."
                       class="input-field pl-10">
            </div>
        </form>
    </div>

    <!-- Student Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($students as $studentData)
            @php
                $student = $studentData['user'] ?? $studentData;
                $progressData = $studentData['progress'] ?? ['percentage' => 0, 'completed' => 0, 'total' => 0];
                $progress = is_array($progressData) ? $progressData['percentage'] : $progressData;
            @endphp
            <a href="{{ route('teacher.students.show', $student) }}" class="card p-6 hover:shadow-lg hover:border-primary-200 transition-all group">
                <div class="flex flex-col items-center text-center">
                    <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mb-3 group-hover:bg-primary-200 transition-colors">
                        @if($student->avatar ?? null)
                            <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($student->avatar) }}" alt="{{ $student->name }}" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <span class="text-primary-600 font-bold text-xl">{{ strtoupper(substr($student->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <h3 class="text-[15px] font-semibold text-surface-900 group-hover:text-primary-600 transition-colors">{{ $student->name }}</h3>
                    @if($student->student_code)
                        <p class="text-[11px] text-surface-500 mt-0.5">{{ $student->student_code }}</p>
                    @endif
                    @if($student->class_name)
                        <span class="badge-primary mt-2">{{ $student->class_name }}</span>
                    @endif
                </div>

                <div class="mt-4 flex flex-col gap-2">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="text-surface-500">Progress</span>
                        <span class="font-medium text-surface-700">{{ $progress }}%</span>
                    </div>
                    <div class="w-full bg-surface-200 rounded-full h-2">
                        <div class="bg-primary-600 h-2 rounded-full" style="width: {{ $progress }}%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[11px] pt-1">
                        <span class="text-surface-500">Total EXP</span>
                        <span class="font-semibold text-primary-600">{{ number_format($student->total_exp ?? 0) }} EXP</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full">
                <div class="card p-12 text-center">
                    <div class="w-16 h-16 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="users" class="w-7 h-7 text-surface-500"></i>
                    </div>
                    <p class="text-surface-500 text-[13px]">No students found</p>
                </div>
            </div>
        @endforelse
    </div>

    @if($students->hasPages())
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-[12px] text-surface-500">
                <span class="font-medium text-surface-700">{{ $students->firstItem() }}</span>
                –
                <span class="font-medium text-surface-700">{{ $students->lastItem() }}</span>
                dari
                <span class="font-medium text-surface-700">{{ $students->total() }}</span>
            </p>
            <div class="flex items-center gap-2">
                @if($students->previousPageUrl())
                    <a href="{{ $students->appends(request()->query())->previousPageUrl() }}"
                       class="px-3 py-1.5 text-[12px] font-semibold text-surface-600 bg-surface-100 rounded-xl hover:bg-surface-200 transition-colors">
                        Prev
                    </a>
                @else
                    <span class="px-3 py-1.5 text-[12px] font-semibold text-surface-300 bg-surface-50 rounded-xl cursor-not-allowed">
                        Prev
                    </span>
                @endif
                <span class="text-[12px] text-surface-500 font-medium">
                    {{ $students->currentPage() }} / {{ $students->lastPage() }}
                </span>
                @if($students->nextPageUrl())
                    <a href="{{ $students->appends(request()->query())->nextPageUrl() }}"
                       class="px-3 py-1.5 text-[12px] font-semibold text-surface-600 bg-surface-100 rounded-xl hover:bg-surface-200 transition-colors">
                        Next
                    </a>
                @else
                    <span class="px-3 py-1.5 text-[12px] font-semibold text-surface-300 bg-surface-50 rounded-xl cursor-not-allowed">
                        Next
                    </span>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
