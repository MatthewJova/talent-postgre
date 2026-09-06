@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="page-title">Edit Category</h1>
            <p class="page-subtitle mt-1">Update category information</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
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

        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-[13px] font-medium text-gray-700 mb-1">Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $category->name) }}"
                           class="input-field"
                           required>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-[13px] font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="description"
                              name="description"
                              rows="3"
                              class="input-field">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Icon -->
                    <div>
                        <label for="icon" class="block text-[13px] font-medium text-gray-700 mb-1">Icon (Lucide)</label>
                        <input type="text"
                               id="icon"
                               name="icon"
                               value="{{ old('icon', $category->icon) }}"
                               class="input-field">
                    </div>

                    <!-- Color -->
                    <div>
                        <label for="color" class="block text-[13px] font-medium text-gray-700 mb-1">Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color"
                                   id="color_picker"
                                   value="{{ old('color', $category->color ?? '#6366f1') }}"
                                   class="w-12 h-10 border border-gray-200 rounded-xl cursor-pointer"
                                   onchange="document.getElementById('color').value = this.value">
                            <input type="text"
                                   id="color"
                                   name="color"
                                   value="{{ old('color', $category->color ?? '#6366f1') }}"
                                   class="flex-1 input-field"
                                   oninput="document.getElementById('color_picker').value = this.value">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Update Category
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
