@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="page-title">Edit Task</h1>
            <p class="page-subtitle mt-1">{{ $task->title }}</p>
        </div>
        <a href="{{ route('teacher.tasks.show', $task) }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back
        </a>
    </div>

    <form method="POST" action="{{ route('teacher.tasks.update', $task) }}" x-data="taskForm()" x-init="init()">
        @csrf
        @method('PUT')

        <div class="card p-6 flex flex-col gap-6">
            <!-- Title -->
            <div>
                <label for="title" class="block text-[13px] font-medium text-surface-700 mb-1">Title <span class="text-red-500">*</span></label>
                <input type="text" name="title" id="title" value="{{ old('title', $task->title) }}" required
                       class="input-field @error('title') border-red-500 @enderror"
                       placeholder="Enter task title">
                @error('title')
                    <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-[13px] font-medium text-surface-700 mb-1">Description</label>
                <textarea name="description" id="description" rows="4"
                          class="input-field resize-none @error('description') border-red-500 @enderror"
                          placeholder="Describe the task...">{{ old('description', $task->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Instructions -->
            <div>
                <label for="instructions" class="block text-[13px] font-medium text-surface-700 mb-1">Instructions</label>
                <textarea name="instructions" id="instructions" rows="4"
                          class="input-field resize-none @error('instructions') border-red-500 @enderror"
                          placeholder="Step-by-step instructions...">{{ old('instructions', $task->instructions) }}</textarea>
                @error('instructions')
                    <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-[13px] font-medium text-surface-700 mb-1">Category <span class="text-red-500">*</span></label>
                    <select name="category_id" id="category_id" required
                            class="select-field @error('category_id') border-red-500 @enderror">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $task->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deadline -->
                <div>
                    <label for="deadline" class="block text-[13px] font-medium text-surface-700 mb-1">Deadline</label>
                    <input type="datetime-local" name="deadline" id="deadline" value="{{ old('deadline', $task->deadline?->format('Y-m-d\TH:i')) }}"
                           class="input-field @error('deadline') border-red-500 @enderror">
                    @error('deadline')
                        <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Difficulty -->
                <div>
                    <label class="block text-[13px] font-medium text-surface-700 mb-1">Difficulty <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="difficulty" value="easy" x-model="difficulty" {{ old('difficulty', $task->difficulty) === 'easy' ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-3 rounded-xl border-2 border-surface-200 peer-checked:border-green-400 peer-checked:bg-green-50 hover:border-surface-300 transition-all duration-200">
                                <div class="flex items-center justify-center gap-2">
                                    <i data-lucide="feather" class="w-4 h-4 text-green-600"></i>
                                    <span class="text-[13px] font-semibold text-surface-700 peer-checked:text-green-700">Easy</span>
                                </div>
                                <div class="mt-1.5 flex items-center justify-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-green-100 text-green-700">
                                        <i data-lucide="coin" class="w-3 h-3 mr-0.5"></i> 25 EXP
                                    </span>
                                </div>
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="difficulty" value="medium" x-model="difficulty" {{ old('difficulty', $task->difficulty) === 'medium' ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-3 rounded-xl border-2 border-surface-200 peer-checked:border-yellow-400 peer-checked:bg-yellow-50 hover:border-surface-300 transition-all duration-200">
                                <div class="flex items-center justify-center gap-2">
                                    <i data-lucide="flame" class="w-4 h-4 text-yellow-600"></i>
                                    <span class="text-[13px] font-semibold text-surface-700 peer-checked:text-yellow-700">Medium</span>
                                </div>
                                <div class="mt-1.5 flex items-center justify-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-yellow-100 text-yellow-700">
                                        <i data-lucide="coin" class="w-3 h-3 mr-0.5"></i> 100 EXP
                                    </span>
                                </div>
                            </div>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="difficulty" value="hard" x-model="difficulty" {{ old('difficulty', $task->difficulty) === 'hard' ? 'checked' : '' }} class="peer sr-only">
                            <div class="p-3 rounded-xl border-2 border-surface-200 peer-checked:border-red-400 peer-checked:bg-red-50 hover:border-surface-300 transition-all duration-200">
                                <div class="flex items-center justify-center gap-2">
                                    <i data-lucide="flame-kindling" class="w-4 h-4 text-red-600"></i>
                                    <span class="text-[13px] font-semibold text-surface-700 peer-checked:text-red-700">Hard</span>
                                </div>
                                <div class="mt-1.5 flex items-center justify-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700">
                                        <i data-lucide="coin" class="w-3 h-3 mr-0.5"></i> 250 EXP
                                    </span>
                                </div>
                            </div>
                        </label>
                    </div>
                    <p class="mt-2 text-[11px] text-surface-400" x-text="getDifficultyHint()"></p>
                    @error('difficulty')
                        <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Maximum Score -->
                <div>
                    <label for="maximum_score" class="block text-[13px] font-medium text-surface-700 mb-1">Maximum Score <span class="text-red-500">*</span></label>
                    <input type="number" name="maximum_score" id="maximum_score" value="{{ old('maximum_score', $task->maximum_score) }}" min="1" required
                           class="input-field @error('maximum_score') border-red-500 @enderror">
                    @error('maximum_score')
                        <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Base EXP -->
                <div>
                    <label for="base_exp" class="block text-[13px] font-medium text-surface-700 mb-1">Base EXP <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <input type="number" name="base_exp" id="base_exp" x-model.number="baseExp" min="0" required
                               class="input-field @error('base_exp') border-red-500 @enderror"
                               placeholder="Enter EXP reward">
                        <button type="button" @click="resetExpToDefault()"
                                class="absolute right-2 top-1/2 -translate-y-1/2 p-1 text-[11px] text-primary-600 hover:text-primary-800 hover:bg-primary-50 rounded-lg transition-colors"
                                title="Reset to default EXP">
                            <i data-lucide="rotate-ccw" class="w-3 h-3 inline"></i>
                        </button>
                    </div>
                    <div class="flex items-center justify-between mt-1">
                        @error('base_exp')
                            <p class="text-[13px] text-red-600">{{ $message }}</p>
                        @else
                            <span></span>
                        @enderror
                        <span class="text-[11px] text-surface-400">Default: <span x-text="getDefaultExp()"></span> EXP</span>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-[13px] font-medium text-surface-700 mb-2">Status <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="status" value="draft" {{ old('status', $task->status) === 'draft' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-[13px] text-surface-700">Draft</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="status" value="published" {{ old('status', $task->status) === 'published' ? 'checked' : '' }} class="w-4 h-4 text-indigo-600 focus:ring-indigo-500">
                        <span class="text-[13px] text-surface-700">Published</span>
                    </label>
                </div>
                @error('status')
                    <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Assign Students -->
            <div>
                <label class="block text-[13px] font-medium text-surface-700 mb-2">Assign Students</label>
                @php
                    $assignedIds = $task->assignments->pluck('student_id')->toArray();
                @endphp
                <div class="border border-surface-200 rounded-xl overflow-hidden">
                    <div class="p-3 bg-surface-50 border-b border-surface-200">
                        <div class="relative">
                            <i data-lucide="search" class="absolute left-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400"></i>
                            <input type="text" x-model="search" placeholder="Search students..."
                                   class="input-field pl-8 bg-white">
                        </div>
                    </div>
                    <div class="max-h-64 overflow-y-auto p-3 flex flex-col gap-2">
                        @foreach($students as $student)
                            <label class="flex items-center gap-3 p-2 rounded-xl hover:bg-surface-50 cursor-pointer transition-colors"
                                   x-show="search === '' || '{{ strtolower($student->name) }}'.includes(search.toLowerCase())">
                                <input type="checkbox" name="students[]" value="{{ $student->id }}"
                                       class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-surface-300 rounded"
                                       {{ in_array($student->id, old('students', $assignedIds)) ? 'checked' : '' }}>
                                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center shrink-0">
                                    <span class="text-primary-600 font-semibold text-[11px]">{{ strtoupper(substr($student->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="text-[13px] font-medium text-surface-900">{{ $student->name }}</p>
                                    <p class="text-[11px] text-surface-500">{{ $student->student_code ?? '' }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>
                @error('students')
                    <p class="mt-1 text-[13px] text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 mt-6">
            <a href="{{ route('teacher.tasks.show', $task) }}" class="btn-secondary">Cancel</a>
            <button type="submit" class="btn-primary">Update Task</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function taskForm() {
    return {
        search: '',
        difficulty: '{{ old("difficulty", $task->difficulty) }}',
        baseExp: {{ old("base_exp", $task->base_exp) }},
        defaultExpByDifficulty: {
            easy: 25,
            medium: 100,
            hard: 250
        },
        init() {
            this.$watch('difficulty', (newVal) => {
                const defaultExp = this.defaultExpByDifficulty[newVal];
                const previousDefaults = Object.values(this.defaultExpByDifficulty);
                if (previousDefaults.includes(this.baseExp)) {
                    this.baseExp = defaultExp;
                }
            });
        },
        getDefaultExp() {
            return this.defaultExpByDifficulty[this.difficulty] || 25;
        },
        resetExpToDefault() {
            this.baseExp = this.getDefaultExp();
        },
        getDifficultyHint() {
            const hints = {
                easy: 'Tugas mudah, cocok untuk pengenalan materi baru',
                medium: 'Tugas sedang, membutuhkan pemahaman dasar',
                hard: 'Tugas sulit, membutuhkan analisis dan pemahaman mendalam'
            };
            return hints[this.difficulty] || '';
        }
    }
}
</script>
@endpush
@endsection
