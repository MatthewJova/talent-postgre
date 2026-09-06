@extends('layouts.app')

@section('title', $roleName . ' Dashboard')

@section('content')
<div x-data x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-10">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white rounded-full -translate-y-1/2 translate-x-1/2"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative">
            <h1 class="text-2xl sm:text-3xl font-bold">Welcome, {{ $user->name }}!</h1>
            <p class="text-indigo-100 mt-2">You are logged in as <span class="font-semibold">{{ $roleName }}</span></p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="stat-card bg-white rounded-2xl border border-gray-200/60 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5 text-blue-600"></i>
                </div>
                <span class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full uppercase tracking-wider">Users</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['total_users']) }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Total Users</p>
        </div>

        <div class="stat-card bg-white rounded-2xl border border-gray-200/60 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="shield" class="w-5 h-5 text-purple-600"></i>
                </div>
                <span class="text-[10px] font-bold text-purple-600 bg-purple-50 px-2 py-0.5 rounded-full uppercase tracking-wider">Roles</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['roles_count']) }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Total Roles</p>
        </div>

        <div class="stat-card bg-white rounded-2xl border border-gray-200/60 p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center">
                    <i data-lucide="layout-dashboard" class="w-5 h-5 text-green-600"></i>
                </div>
                <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-0.5 rounded-full uppercase tracking-wider">Menus</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ $menus->count() }}</p>
            <p class="text-xs text-gray-500 mt-0.5">Available Menus</p>
        </div>
    </div>

    <!-- Available Menus -->
    <div class="bg-white rounded-2xl border border-gray-200/60 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-900">Your Available Menus</h2>
        </div>
        <div class="p-4">
            @forelse($menus as $menu)
                @php
                    $menuUrl = $menu->route_name ? route($menu->route_name) : $menu->url;
                @endphp
                <a href="{{ $menuUrl }}"
                   class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition-colors {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 bg-indigo-50 rounded-lg flex items-center justify-center">
                            <i data-lucide="{{ $menu->icon ?? 'menu' }}" class="w-4 h-4 text-indigo-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $menu->name }}</p>
                            @if($menu->url)
                                <p class="text-xs text-gray-500">{{ $menu->url }}</p>
                            @endif
                        </div>
                    </div>
                    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                </a>
            @empty
                <div class="text-center py-8">
                    <i data-lucide="menu" class="w-10 h-10 text-gray-300 mx-auto mb-2"></i>
                    <p class="text-gray-500 text-sm">No menus assigned to your role yet.</p>
                    <p class="text-gray-400 text-xs mt-1">Contact your administrator to assign menus.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
