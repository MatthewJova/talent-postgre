@extends('layouts.app')

@section('title', 'Create User')

@php
    $isTeacher = str_starts_with(request()->route()->getName() ?? '', 'teacher.');
    $routePrefix = $isTeacher ? 'teacher.' : 'admin.';
    $indexRoute = $routePrefix . 'users.index';
    $storeRoute = $routePrefix . 'users.store';
@endphp

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="page-title">Create User</h1>
            <p class="page-subtitle mt-1">Add a new user to the platform</p>
        </div>
        <a href="{{ route($indexRoute) }}" class="btn-secondary">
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

        <form method="POST" action="{{ route($storeRoute) }}">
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

                <!-- Username -->
                <div>
                    <label for="username" class="block text-[13px] font-medium text-gray-700 mb-1">Username</label>
                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ old('username') }}"
                           class="input-field"
                           required>
                </div>

                <!-- Email -->
                <div class="sm:col-span-2">
                    <label for="email" class="block text-[13px] font-medium text-gray-700 mb-1">Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="input-field"
                           required>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-[13px] font-medium text-gray-700 mb-1">Password</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="input-field"
                           required>
                </div>

                <!-- Password Confirmation -->
                <div>
                    <label for="password_confirmation" class="block text-[13px] font-medium text-gray-700 mb-1">Confirm Password</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="input-field"
                           required>
                </div>

                <!-- Role -->
                <div>
                    <label for="role" class="block text-[13px] font-medium text-gray-700 mb-1">Role</label>
                    <select id="role"
                            name="role"
                            class="select-field"
                            required>
                        <option value="">Select Role</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}" {{ old('role') == $r->id ? 'selected' : '' }}>
                                {{ ucfirst($r->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-[13px] font-medium text-gray-700 mb-1">Status</label>
                    <select id="status"
                            name="status"
                            class="select-field">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Student Code -->
                <div>
                    <label for="student_code" class="block text-[13px] font-medium text-gray-700 mb-1">Student Code</label>
                    <input type="text"
                           id="student_code"
                           name="student_code"
                           value="{{ old('student_code') }}"
                           class="input-field">
                </div>

                <!-- Class Name -->
                <div>
                    <label for="class_name" class="block text-[13px] font-medium text-gray-700 mb-1">Class Name</label>
                    <input type="text"
                           id="class_name"
                           name="class_name"
                           value="{{ old('class_name') }}"
                           class="input-field">
                </div>

                <!-- Teacher Code -->
                <div>
                    <label for="teacher_code" class="block text-[13px] font-medium text-gray-700 mb-1">Teacher Code</label>
                    <input type="text"
                           id="teacher_code"
                           name="teacher_code"
                           value="{{ old('teacher_code') }}"
                           class="input-field">
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route($indexRoute) }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Create User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
