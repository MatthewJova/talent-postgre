@extends('layouts.app')

@section('title', 'Manage Roles')

@section('content')
<div x-data="{ showFilters: false, window }" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-surface-900 via-primary-900 to-purple-900 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Roles</h1>
                <p class="text-white/50 mt-2 text-sm">Manage user roles and their permissions</p>
            </div>
            <a href="{{ route('admin.roles.create') }}"
               class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 bg-white text-surface-900 text-sm font-semibold rounded-xl hover:bg-white/90 transition-all duration-200 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Create Role</span>
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="shield" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($totalRoles) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">All Roles</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="key" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Active</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($totalPermissions) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Permissions</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Active</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($totalRoleUserAssignments) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Role Assignments</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="card rounded-2xl p-4 sm:p-5" x-show="showFilters || window.innerWidth >= 640" x-transition>
        <form method="GET" action="{{ route('admin.roles.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search roles..."
                       class="input-field pl-10 w-full">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary">
                    <i data-lucide="search" class="w-4 h-4 sm:mr-1"></i>
                    <span class="hidden sm:inline">Search</span>
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.roles.index') }}" class="btn-secondary">
                        <i data-lucide="x" class="w-4 h-4 sm:mr-1"></i>
                        <span class="hidden sm:inline">Clear</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <button @click="showFilters = !showFilters" class="sm:hidden btn-secondary w-full text-sm">
        <i data-lucide="sliders-horizontal" class="w-4 h-4 mr-2"></i>
        <span x-text="showFilters ? 'Hide Filters' : 'Show Filters'">Show Filters</span>
    </button>

    <!-- Desktop Table -->
    <div class="hidden sm:block card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="table-cell font-semibold text-surface-500">Role Name</th>
                        <th class="table-cell font-semibold text-surface-500">Users</th>
                        <th class="table-cell font-semibold text-surface-500">Permissions</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        @php $userCount = $roleUserCounts->get($role->id, 0); @endphp
                        <tr class="table-row">
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                                        <i data-lucide="shield" class="w-5 h-5 text-indigo-600"></i>
                                    </div>
                                    <div>
                                        <span class="text-[13px] font-semibold text-surface-900">{{ ucfirst($role->name) }}</span>
                                        @if(in_array($role->name, ['Admin', 'Guru', 'Siswa']))
                                            <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-primary-50 text-primary-700">System</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="table-cell">
                                <span class="text-[13px] text-surface-600">{{ number_format($userCount) }}</span>
                            </td>
                            <td class="table-cell">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($role->permissions->take(5) as $permission)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-medium bg-surface-100 text-surface-600">
                                            {{ $permission->name }}
                                        </span>
                                    @empty
                                        <span class="text-[13px] text-surface-400 italic">No permissions</span>
                                    @endforelse
                                    @if($role->permissions->count() > 5)
                                        <span class="badge-primary">+{{ $role->permissions->count() - 5 }}</span>
                                    @endif
                                </div>
                                <p class="text-[11px] text-surface-400 mt-1.5">{{ $role->permissions->count() }} permission(s)</p>
                            </td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.roles.edit', $role) }}"
                                       class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    @if(!in_array($role->name, ['Admin', 'Guru', 'Siswa']) && $userCount === 0)
                                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                              x-data="{ confirmDelete: false }"
                                              @submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    x-show="!confirmDelete"
                                                    class="p-2 rounded-xl text-surface-400 hover:text-red-600 hover:bg-surface-100 transition-colors">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                            <button type="submit"
                                                    x-show="confirmDelete"
                                                    class="btn-danger text-xs">
                                                Confirm
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                                    <i data-lucide="shield" class="w-8 h-8 text-surface-400"></i>
                                </div>
                                <p class="text-[13px] text-surface-500">No roles found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($roles->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-surface-200 bg-surface-50/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[12px] text-surface-500">
                        <span class="font-medium text-surface-700">{{ $roles->firstItem() }}</span>
                        –
                        <span class="font-medium text-surface-700">{{ $roles->lastItem() }}</span>
                        dari
                        <span class="font-medium text-surface-700">{{ $roles->total() }}</span>
                    </p>
                    {{ $roles->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Mobile Cards -->
    <div class="sm:hidden space-y-3">
        @forelse($roles as $role)
            @php $userCount = $roleUserCounts->get($role->id, 0); @endphp
            <div class="card rounded-2xl p-4">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i data-lucide="shield" class="w-5 h-5 text-indigo-600"></i>
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-surface-900">{{ ucfirst($role->name) }}</p>
                            @if(in_array($role->name, ['Admin', 'Guru', 'Siswa']))
                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-primary-50 text-primary-700 mt-0.5">System</span>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.roles.edit', $role) }}"
                           class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </a>
                        @if(!in_array($role->name, ['Admin', 'Guru', 'Siswa']) && $userCount === 0)
                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                  x-data="{ confirmDelete: false }"
                                  @submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        x-show="!confirmDelete"
                                        class="p-2 rounded-xl text-surface-400 hover:text-red-600 hover:bg-surface-100 transition-colors">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                                <button type="submit"
                                        x-show="confirmDelete"
                                        class="btn-danger text-xs">
                                    Confirm
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="mt-3 flex items-center gap-4 text-[11px] text-surface-500">
                    <span class="flex items-center gap-1"><i data-lucide="users" class="w-3 h-3"></i> {{ number_format($userCount) }} users</span>
                    <span class="flex items-center gap-1"><i data-lucide="key" class="w-3 h-3"></i> {{ $role->permissions->count() }} permissions</span>
                </div>

                <div class="mt-3 flex flex-wrap gap-1.5">
                    @forelse($role->permissions->take(6) as $permission)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-lg text-[11px] font-medium bg-surface-100 text-surface-600">
                            {{ $permission->name }}
                        </span>
                    @empty
                        <span class="text-[12px] text-surface-400 italic">No permissions</span>
                    @endforelse
                    @if($role->permissions->count() > 6)
                        <span class="badge-primary">+{{ $role->permissions->count() - 6 }}</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="card rounded-2xl p-8 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                    <i data-lucide="shield" class="w-8 h-8 text-surface-400"></i>
                </div>
                <p class="text-[13px] text-surface-500">No roles found</p>
            </div>
        @endforelse

        @if($roles->hasPages())
            <div class="card rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[12px] text-surface-500">
                        <span class="font-medium text-surface-700">{{ $roles->firstItem() }}</span>
                        –
                        <span class="font-medium text-surface-700">{{ $roles->lastItem() }}</span>
                        dari
                        <span class="font-medium text-surface-700">{{ $roles->total() }}</span>
                    </p>
                    <div class="flex items-center gap-2">
                        @if($roles->previousPageUrl())
                            <a href="{{ $roles->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[12px] font-semibold text-surface-600 bg-surface-100 rounded-xl hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[12px] font-semibold text-surface-300 bg-surface-50 rounded-xl cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[12px] text-surface-500 font-medium">
                            {{ $roles->currentPage() }} / {{ $roles->lastPage() }}
                        </span>
                        @if($roles->nextPageUrl())
                            <a href="{{ $roles->appends(request()->query())->nextPageUrl() }}"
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
            </div>
        @endif
    </div>
</div>
@endsection
