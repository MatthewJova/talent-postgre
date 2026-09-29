@extends('layouts.app')

@section('title', 'Manage Users')

@php
    $isTeacher = str_starts_with(request()->route()->getName() ?? '', 'teacher.');
    $routePrefix = $isTeacher ? 'teacher.' : 'admin.';
    $indexRoute = $routePrefix . 'users.index';
    $createRoute = $routePrefix . 'users.create';
    $editRoute = $routePrefix . 'users.edit';
    $destroyRoute = $routePrefix . 'users.destroy';
@endphp

@section('content')
<div x-data="{ showFilters: false }" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-surface-900 via-primary-900 to-purple-900 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Users</h1>
                <p class="text-white/50 mt-2 text-sm">Manage all users on the platform</p>
            </div>
            <div class="flex items-center gap-3">
                <button @click="showFilters = !showFilters"
                        class="sm:hidden p-2.5 bg-white/10 rounded-xl hover:bg-white/20 transition-colors backdrop-blur-sm border border-white/10">
                    <i data-lucide="sliders-horizontal" class="w-5 h-5"></i>
                </button>
                <a href="{{ route($createRoute) }}"
                   class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 bg-white text-surface-900 text-sm font-semibold rounded-xl hover:bg-white/90 transition-all duration-200 shadow-sm">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Create User</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">All Users</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Active</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['active']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Active Users</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="school" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700">Guru</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['teachers']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Teachers</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Siswa</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['students']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Students</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="card rounded-2xl overflow-hidden"
         x-show="showFilters || window.innerWidth >= 640"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0">
        <div class="p-4">
            <form method="GET" action="{{ route($indexRoute) }}">
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="flex-1">
                        <div class="relative">
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Search by name, email, or username..."
                                   class="input-field pl-10">
                            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400"></i>
                        </div>
                    </div>
                    <div class="w-full sm:w-40">
                        <select name="role" class="select-field">
                            <option value="">All Roles</option>
                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="guru" {{ request('role') === 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="siswa" {{ request('role') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                        </select>
                    </div>
                    <div class="w-full sm:w-40">
                        <select name="status" class="select-field">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-secondary">
                        <i data-lucide="filter" class="w-4 h-4 sm:hidden"></i>
                        Filter
                    </button>
                    @if(request('search') || request('role') || request('status'))
                        <a href="{{ route($indexRoute) }}" class="btn-ghost text-red-600 hover:text-red-700 hover:bg-red-50">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table (Desktop) -->
    <div class="card rounded-2xl overflow-hidden hidden sm:block">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                    <th class="table-cell font-semibold text-surface-500">No</th>
                        <th class="table-cell font-semibold text-surface-500">Name</th>
                        <th class="table-cell font-semibold text-surface-500">Email</th>
                        <th class="table-cell font-semibold text-surface-500">Username</th>
                        <th class="table-cell font-semibold text-surface-500">Role</th>
                        <th class="table-cell font-semibold text-surface-500">Status</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        @php
                            $roleName = $user->roles->first()?->name ?? '';
                        @endphp
                        <tr class="table-row">
                            <td class="table-cell text-[13px] text-surface-500">{{ $loop->iteration }}</td>
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    @if($user->avatar)
                                        <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($user->avatar) }}"
                                             alt="{{ $user->name }}"
                                             class="w-10 h-10 rounded-full object-cover ring-2 ring-surface-100">
                                    @else
                                        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center ring-2 ring-primary-500/20">
                                            <span class="text-white font-bold text-[13px]">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </span>
                                        </div>
                                    @endif
                                    <span class="text-[13px] font-medium text-surface-900">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="table-cell text-[13px] text-surface-500 max-w-[200px] truncate">{{ $user->email }}</td>
                            <td class="table-cell text-[13px] text-surface-500 max-w-[160px] truncate">{{ $user->username }}</td>
                            <td class="table-cell">
                                @if($roleName === 'admin')
                                    <span class="badge-danger">{{ ucfirst($roleName) }}</span>
                                @elseif($roleName === 'guru')
                                    <span class="badge-warning">{{ ucfirst($roleName) }}</span>
                                @else
                                    <span class="badge-success">{{ ucfirst($roleName) }}</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                @if(($user->status ?? 'active') === 'active')
                                    <span class="badge-success">Active</span>
                                @else
                                    <span class="badge-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route($editRoute, $user) }}"
                                       class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors"
                                       title="Edit user">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <form method="POST" action="{{ route($destroyRoute, $user) }}"
                                          x-data="{ confirmDelete: false }"
                                          @submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                x-show="!confirmDelete"
                                                class="p-2 rounded-xl text-surface-400 hover:text-red-600 hover:bg-surface-100 transition-colors"
                                                title="Delete user">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                        <button type="submit"
                                                x-show="confirmDelete"
                                                class="btn-danger text-xs py-1.5 px-3">
                                            Confirm
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                                    <i data-lucide="users" class="w-8 h-8 text-surface-400"></i>
                                </div>
                                <p class="text-[13px] text-surface-500 font-medium">No users found</p>
                                <p class="text-[11px] text-surface-400 mt-1">Try adjusting your search or filter criteria</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-surface-200 bg-surface-50/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                    </p>
                    {{ $users->withQueryString()->links('pagination::tailwind') }}
                </div>
            </div>
        @endif
    </div>

    <!-- Users Cards (Mobile) -->
    <div class="sm:hidden space-y-3">
        @forelse($users as $user)
            @php
                $roleName = $user->roles->first()?->name ?? '';
            @endphp
            <div class="card rounded-2xl p-4">
                <div class="flex items-start justify-between gap-2 mb-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if($user->avatar)
                            <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($user->avatar) }}"
                                 alt="{{ $user->name }}"
                                 class="w-11 h-11 rounded-full object-cover ring-2 ring-surface-100 shrink-0">
                        @else
                            <div class="w-11 h-11 bg-gradient-to-br from-primary-500 to-purple-600 rounded-full flex items-center justify-center ring-2 ring-primary-500/20 shrink-0">
                                <span class="text-white font-bold text-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-semibold text-surface-900 truncate">{{ $user->name }}</p>
                            <p class="text-[11px] text-surface-400 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-1 shrink-0">
                        <a href="{{ route($editRoute, $user) }}"
                           class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </a>
                        <form method="POST" action="{{ route($destroyRoute, $user) }}"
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
                                    class="btn-danger text-xs py-1.5 px-3">
                                Confirm
                            </button>
                        </form>
                    </div>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    @if($user->username)
                        <span class="text-[11px] text-surface-400 bg-surface-50 px-2 py-0.5 rounded-lg">
                            {{ $user->username }}
                        </span>
                    @endif
                    @if($roleName === 'admin')
                        <span class="badge-danger text-[10px]">{{ ucfirst($roleName) }}</span>
                    @elseif($roleName === 'guru')
                        <span class="badge-warning text-[10px]">{{ ucfirst($roleName) }}</span>
                    @else
                        <span class="badge-success text-[10px]">{{ ucfirst($roleName) }}</span>
                    @endif
                    @if(($user->status ?? 'active') === 'active')
                        <span class="badge-success text-[10px]">Active</span>
                    @else
                        <span class="badge-danger text-[10px]">Inactive</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="card rounded-2xl p-8 text-center">
                <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="users" class="w-7 h-7 text-surface-400"></i>
                </div>
                <p class="text-[13px] text-surface-500 font-medium">No users found</p>
                <p class="text-[11px] text-surface-400 mt-1">Try adjusting your search or filter criteria</p>
            </div>
        @endforelse

        @if($users->hasPages())
            <div class="card rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[11px] text-surface-400">
                        {{ $users->firstItem() }}-{{ $users->lastItem() }} of {{ $users->total() }}
                    </p>
                    <div class="flex items-center gap-2">
                        @if($users->previousPageUrl())
                            <a href="{{ $users->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[11px] font-semibold text-surface-600 bg-surface-100 rounded-lg hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[11px] font-semibold text-surface-300 bg-surface-50 rounded-lg cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[11px] text-surface-500 font-medium">
                            {{ $users->currentPage() }} / {{ $users->lastPage() }}
                        </span>
                        @if($users->nextPageUrl())
                            <a href="{{ $users->appends(request()->query())->nextPageUrl() }}"
                               class="px-3 py-1.5 text-[11px] font-semibold text-surface-600 bg-surface-100 rounded-lg hover:bg-surface-200 transition-colors">
                                Next
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[11px] font-semibold text-surface-300 bg-surface-50 rounded-lg cursor-not-allowed">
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
