@extends('layouts.app')

@section('title', 'Create Menu')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="page-title">Create Menu</h1>
            <p class="page-subtitle mt-1">Add a new navigation menu item</p>
        </div>
        <a href="{{ route('admin.menus.index') }}" class="btn-secondary">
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

        <form method="POST" action="{{ route('admin.menus.store') }}">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-[13px] font-medium text-gray-700 mb-1">Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           class="input-field"
                           required>
                </div>

                <!-- Icon -->
                <div>
                    <label for="icon" class="block text-[13px] font-medium text-gray-700 mb-1">Icon (Lucide)</label>
                    <input type="text"
                           id="icon"
                           name="icon"
                           value="{{ old('icon') }}"
                           placeholder="e.g., home, settings, users"
                           class="input-field">
                </div>

                <!-- URL -->
                <div>
                    <label for="url" class="block text-[13px] font-medium text-gray-700 mb-1">URL</label>
                    <input type="text"
                           id="url"
                           name="url"
                           value="{{ old('url') }}"
                           placeholder="e.g., /admin/users"
                           class="input-field">
                </div>

                <!-- Route Name -->
                <div>
                    <label for="route_name" class="block text-[13px] font-medium text-gray-700 mb-1">Route Name</label>
                    <input type="text"
                           id="route_name"
                           name="route_name"
                           value="{{ old('route_name') }}"
                           placeholder="e.g., admin.users.index"
                           class="input-field">
                </div>

                <!-- Parent Menu -->
                <div>
                    <label for="parent_id" class="block text-[13px] font-medium text-gray-700 mb-1">Parent Menu</label>
                    <select id="parent_id"
                            name="parent_id"
                            class="select-field">
                        <option value="">None (Top Level)</option>
                        @foreach($parentMenus as $parentMenu)
                            <option value="{{ $parentMenu->id }}" {{ old('parent_id') == $parentMenu->id ? 'selected' : '' }}>
                                {{ $parentMenu->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Ordering -->
                <div>
                    <label for="ordering" class="block text-[13px] font-medium text-gray-700 mb-1">Ordering</label>
                    <input type="number"
                           id="ordering"
                           name="ordering"
                           value="{{ old('ordering', 0) }}"
                           class="input-field">
                </div>

                <!-- Status -->
                <div>
                    <label for="is_active" class="block text-[13px] font-medium text-gray-700 mb-1">Status</label>
                    <select id="is_active"
                            name="is_active"
                            class="select-field">
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Roles -->
                <div class="sm:col-span-2">
                    <label class="block text-[13px] font-medium text-gray-700 mb-3">Roles</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach($roles as $role)
                            <label class="inline-flex items-center gap-2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl cursor-pointer hover:bg-gray-100 transition-colors">
                                <input type="checkbox"
                                       name="roles[]"
                                       value="{{ $role->name }}"
                                       {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}
                                       class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="text-[13px] text-gray-700">{{ ucfirst($role->name) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.menus.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Create Menu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
