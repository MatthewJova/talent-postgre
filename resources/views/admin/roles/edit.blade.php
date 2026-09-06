@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<div x-data="rolePermissions()" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-surface-900 via-primary-900 to-purple-900 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Edit Role</h1>
                <p class="text-white/50 mt-2 text-sm">Update role and permissions for <span class="text-white/80 font-medium">{{ ucfirst($role->name) }}</span></p>
            </div>
            <a href="{{ route('admin.roles.index') }}"
               class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 bg-white text-surface-900 text-sm font-semibold rounded-xl hover:bg-white/90 transition-all duration-200 shadow-sm">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Back</span>
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200/60 rounded-2xl">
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

    <!-- Role Info -->
    <div class="card rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center">
                <i data-lucide="shield" class="w-6 h-6 text-indigo-600"></i>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-surface-900">{{ ucfirst($role->name) }}</p>
                <p class="text-[11px] text-surface-500">{{ $role->permissions->count() }} permission(s) assigned · {{ number_format($userCount) }} user(s)</p>
            </div>
        </div>
    </div>

    <div class="card rounded-2xl p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.roles.update', $role) }}">
            @csrf
            @method('PUT')
            <div class="space-y-6">
                <!-- Role Name -->
                <div>
                    <label for="name" class="block text-[13px] font-medium text-surface-700 mb-1">Role Name</label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $role->name) }}"
                           class="input-field"
                           required>
                </div>

                <!-- Permissions -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-[13px] font-medium text-surface-700">Permissions</label>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="checkAll()" class="text-xs text-primary-600 hover:text-primary-800 font-medium">Check All</button>
                            <span class="text-surface-300">|</span>
                            <button type="button" @click="uncheckAll()" class="text-xs text-surface-500 hover:text-surface-700 font-medium">Uncheck All</button>
                        </div>
                    </div>

                    <div class="border border-surface-200 rounded-xl overflow-hidden">
                        <!-- Tabs -->
                        <div class="border-b border-surface-200 bg-surface-50/50">
                            <div class="flex overflow-x-auto">
                                @foreach($permissions as $groupName => $groupPermissions)
                                    <button type="button"
                                            @click="activeTab = '{{ $groupName }}'"
                                            :class="activeTab === '{{ $groupName }}' ? 'bg-white text-primary-700 border-b-2 border-primary-500 shadow-sm' : 'text-surface-500 hover:text-surface-700 hover:bg-surface-100 border-b-2 border-transparent'"
                                            class="px-4 sm:px-5 py-3 text-[13px] font-medium whitespace-nowrap transition-colors flex-shrink-0">
                                        {{ ucfirst($groupName) }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            @foreach($permissions as $groupName => $groupPermissions)
                                <div x-show="activeTab === '{{ $groupName }}'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                                    <div class="flex items-center justify-between mb-3 pb-2 border-b border-surface-100">
                                        <span class="text-[13px] font-semibold text-surface-700">{{ ucfirst($groupName) }}</span>
                                        <div class="flex items-center gap-2">
                                            <button type="button" @click="checkGroup('{{ $groupName }}')" class="text-[11px] text-primary-600 hover:text-primary-800 font-medium">Select All</button>
                                            <span class="text-surface-300 text-[11px]">|</span>
                                            <button type="button" @click="uncheckGroup('{{ $groupName }}')" class="text-[11px] text-surface-500 hover:text-surface-700 font-medium">Deselect All</button>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3">
                                        @foreach($groupPermissions as $permission)
                                            <label class="flex items-center gap-3 p-2 sm:p-3 rounded-xl hover:bg-surface-50 cursor-pointer group transition-colors">
                                                <input type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $permission->name }}"
                                                       {{ $role->permissions->pluck('name')->contains($permission->name) ? 'checked' : '' }}
                                                       class="w-4 h-4 text-primary-600 border-surface-300 rounded focus:ring-primary-500">
                                                <span class="text-[13px] text-surface-700 group-hover:text-surface-900">{{ $permission->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-surface-200">
                <a href="{{ route('admin.roles.index') }}" class="btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn-primary">
                    Update Role
                </button>
            </div>
        </form>
    </div>
</div>

@php
    $groupNames = $permissions->keys()->toArray();
@endphp

<script>
    function rolePermissions() {
        return {
            activeTab: '{{ $groupNames[0] ?? "" }}',
            checkAll() {
                document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = true);
            },
            uncheckAll() {
                document.querySelectorAll('input[name="permissions[]"]').forEach(cb => cb.checked = false);
            },
            checkGroup(groupName) {
                const allPermissions = @json($permissions);
                const perms = allPermissions[groupName] || [];
                perms.forEach(p => {
                    const cb = document.querySelector(`input[name="permissions[]"][value="${p.name || p}"]`);
                    if (cb) cb.checked = true;
                });
            },
            uncheckGroup(groupName) {
                const allPermissions = @json($permissions);
                const perms = allPermissions[groupName] || [];
                perms.forEach(p => {
                    const cb = document.querySelector(`input[name="permissions[]"][value="${p.name || p}"]`);
                    if (cb) cb.checked = false;
                });
            }
        }
    }
</script>
@endsection
