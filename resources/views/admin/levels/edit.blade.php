@extends('layouts.app')

@section('title', 'Edit Level')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="page-title">Edit Level</h1>
            <p class="page-subtitle mt-1">Update level information</p>
        </div>
        <a href="{{ route('admin.levels.index') }}" class="btn-secondary">
            <i data-lucide="arrow-left" class="w-4 h-4 mr-2"></i>
            Back
        </a>
    </div>

    <div class="card p-6 max-w-3xl">
        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200/60 rounded-2xl">
                <div class="flex items-center gap-3 mb-2">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
                    <p class="text-[13px] font-medium text-red-700">Please fix the following errors:</p>
                </div>
                <ul class="list-disc list-inside text-[13px] text-red-600 gap-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.levels.update', $level) }}">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Level -->
                <div>
                    <label for="level" class="block text-[13px] font-medium text-gray-700 mb-1">Level Number</label>
                    <input type="number"
                           id="level"
                           name="level"
                           value="{{ old('level', $level->level) }}"
                           min="1"
                           class="input-field"
                           required>
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-[13px] font-medium text-gray-700 mb-1">Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $level->name) }}"
                           placeholder="e.g., Beginner, Intermediate"
                           class="input-field"
                           required>
                </div>

                <!-- Required EXP -->
                <div>
                    <label for="required_exp" class="block text-[13px] font-medium text-gray-700 mb-1">Required EXP</label>
                    <input type="number"
                           id="required_exp"
                           name="required_exp"
                           value="{{ old('required_exp', $level->required_exp) }}"
                           placeholder="e.g., 1000"
                           min="0"
                           class="input-field"
                           required>
                </div>

                <!-- Badge -->
                <div>
                    <label for="badge" class="block text-[13px] font-medium text-gray-700 mb-1">Badge</label>
                    <input type="text"
                           id="badge"
                           name="badge"
                           value="{{ old('badge', $level->badge) }}"
                           class="input-field">
                </div>

                <!-- Description -->
                <div class="sm:col-span-2">
                    <label for="description" class="block text-[13px] font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="description"
                              name="description"
                              rows="3"
                              class="input-field">{{ old('description', $level->description) }}</textarea>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.levels.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Update Level
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
