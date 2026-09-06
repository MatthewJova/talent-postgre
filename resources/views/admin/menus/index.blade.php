@extends('layouts.app')

@section('title', 'Manage Menus')

@section('content')
<div x-data="menuIndex()" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-surface-900 via-primary-900 to-purple-900 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Menus</h1>
                <p class="text-white/50 mt-2 text-sm">Manage navigation menus and sidebar structure</p>
            </div>
            <a href="{{ route('admin.menus.create') }}"
               class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 bg-white text-surface-900 text-sm font-semibold rounded-xl hover:bg-white/90 transition-all duration-200 shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span class="hidden sm:inline">Create Menu</span>
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary">Total</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['total']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">All Menus</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success">Active</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['active']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Active Menus</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="folder" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700">Parent</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['parent']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Top Level</p>
        </div>

        <div class="stat-card card p-4 sm:p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="git-branch" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning">Child</span>
            </div>
            <p class="text-2xl font-bold text-surface-900">{{ number_format($stats['children']) }}</p>
            <p class="text-xs text-surface-500 mt-0.5">Sub Menus</p>
        </div>
    </div>

    <!-- Desktop Table -->
    <div class="card rounded-2xl overflow-hidden hidden sm:block">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="table-header">
                        <th class="table-cell font-semibold text-surface-500">Name</th>
                        <th class="table-cell font-semibold text-surface-500">Icon</th>
                        <th class="table-cell font-semibold text-surface-500">URL</th>
                        <th class="table-cell font-semibold text-surface-500">Route</th>
                        <th class="table-cell font-semibold text-surface-500 text-center">Order</th>
                        <th class="table-cell font-semibold text-surface-500 text-center">Status</th>
                        <th class="table-cell font-semibold text-surface-500">Roles</th>
                        <th class="table-cell font-semibold text-surface-500 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                        <tr class="table-row">
                            <td class="table-cell">
                                <div class="flex items-center gap-2">
                                    @if($menu->parent_id)
                                        <span class="text-surface-300">└</span>
                                    @endif
                                    <span class="text-[13px] font-medium text-surface-900">{{ $menu->name }}</span>
                                </div>
                            </td>
                            <td class="table-cell">
                                @if($menu->icon)
                                    <i data-lucide="{{ $menu->icon }}" class="w-5 h-5 text-surface-500"></i>
                                @else
                                    <span class="text-surface-300">—</span>
                                @endif
                            </td>
                            <td class="table-cell text-[13px] text-surface-500">{{ $menu->url ?? '—' }}</td>
                            <td class="table-cell">
                                @if($menu->route_name)
                                    <code class="text-[11px] text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded">{{ $menu->route_name }}</code>
                                @else
                                    <span class="text-surface-300">—</span>
                                @endif
                            </td>
                            <td class="table-cell text-center text-[13px] text-surface-500">{{ $menu->ordering }}</td>
                            <td class="table-cell text-center">
                                <button type="button"
                                        @click="toggleMenu({{ $menu->id }})"
                                        :class="menuStatus[{{ $menu->id }}] ? 'bg-indigo-600' : 'bg-surface-400'"
                                        class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
                                          :class="menuStatus[{{ $menu->id }}] ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                            </td>
                            <td class="table-cell">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($menu->roles as $role)
                                        <span class="badge-primary">{{ $role->name }}</span>
                                    @endforeach
                                    @if($menu->roles->isEmpty())
                                        <span class="text-[11px] text-surface-300">All roles</span>
                                    @endif
                                </div>
                            </td>
                            <td class="table-cell text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.menus.edit', $menu) }}"
                                       class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors"
                                       title="Edit menu">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                                          x-data="{ confirmDelete: false }"
                                          @submit.prevent="confirmDelete ? $el.submit() : confirmDelete = true">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                x-show="!confirmDelete"
                                                class="p-2 rounded-xl text-surface-400 hover:text-red-600 hover:bg-surface-100 transition-colors"
                                                title="Delete menu">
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
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-surface-100 rounded-2xl mb-3">
                                    <i data-lucide="menu" class="w-8 h-8 text-surface-400"></i>
                                </div>
                                <p class="text-[13px] text-surface-500 font-medium">No menus found</p>
                                <p class="text-[11px] text-surface-400 mt-1">Create your first menu to get started</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($menus->hasPages())
            <div class="px-4 sm:px-6 py-4 border-t border-surface-200 bg-surface-50/50">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-[12px] text-surface-500">
                        <span class="font-medium text-surface-700">{{ $menus->firstItem() }}</span>
                        –
                        <span class="font-medium text-surface-700">{{ $menus->lastItem() }}</span>
                        dari
                        <span class="font-medium text-surface-700">{{ $menus->total() }}</span>
                    </p>
                    {{ $menus->links() }}
                </div>
            </div>
        @endif
    </div>

    <!-- Mobile Cards -->
    <div class="sm:hidden space-y-3">
        @forelse($menus as $menu)
            <div class="card rounded-2xl p-4">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center gap-3">
                        @if($menu->icon)
                            <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center">
                                <i data-lucide="{{ $menu->icon }}" class="w-5 h-5 text-primary-600"></i>
                            </div>
                        @else
                            <div class="w-10 h-10 bg-surface-100 rounded-xl flex items-center justify-center">
                                <i data-lucide="menu" class="w-5 h-5 text-surface-400"></i>
                            </div>
                        @endif
                        <div>
                            <div class="flex items-center gap-2">
                                @if($menu->parent_id)
                                    <span class="text-[10px] text-surface-300">└</span>
                                @endif
                                <p class="text-[13px] font-semibold text-surface-900">{{ $menu->name }}</p>
                            </div>
                            @if($menu->route_name)
                                <code class="text-[10px] text-primary-600 bg-primary-50 px-1.5 py-0.5 rounded">{{ $menu->route_name }}</code>
                            @elseif($menu->url)
                                <p class="text-[11px] text-surface-400">{{ $menu->url }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button"
                                @click="toggleMenu({{ $menu->id }})"
                                :class="menuStatus[{{ $menu->id }}] ? 'bg-indigo-600' : 'bg-surface-400'"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
                                  :class="menuStatus[{{ $menu->id }}] ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                    </div>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2 flex-wrap">
                        @foreach($menu->roles as $role)
                            <span class="badge-primary text-[10px]">{{ $role->name }}</span>
                        @endforeach
                        @if($menu->roles->isEmpty())
                            <span class="text-[10px] text-surface-300">All roles</span>
                        @endif
                        <span class="text-[10px] text-surface-400 bg-surface-50 px-2 py-0.5 rounded-lg">
                            Order: {{ $menu->ordering }}
                        </span>
                    </div>
                    <div class="flex items-center gap-1">
                        <a href="{{ route('admin.menus.edit', $menu) }}"
                           class="p-2 rounded-xl text-surface-400 hover:text-indigo-600 hover:bg-surface-100 transition-colors">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </a>
                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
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
            </div>
        @empty
            <div class="card rounded-2xl p-8 text-center">
                <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="menu" class="w-7 h-7 text-surface-400"></i>
                </div>
                <p class="text-[13px] text-surface-500 font-medium">No menus found</p>
                <p class="text-[11px] text-surface-400 mt-1">Create your first menu to get started</p>
            </div>
        @endforelse

        @if($menus->hasPages())
            <div class="card rounded-2xl p-4">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-[12px] text-surface-500">
                        <span class="font-medium text-surface-700">{{ $menus->firstItem() }}</span>
                        –
                        <span class="font-medium text-surface-700">{{ $menus->lastItem() }}</span>
                        dari
                        <span class="font-medium text-surface-700">{{ $menus->total() }}</span>
                    </p>
                    <div class="flex items-center gap-2">
                        @if($menus->previousPageUrl())
                            <a href="{{ $menus->appends(request()->query())->previousPageUrl() }}"
                               class="px-3 py-1.5 text-[12px] font-semibold text-surface-600 bg-surface-100 rounded-xl hover:bg-surface-200 transition-colors">
                                Prev
                            </a>
                        @else
                            <span class="px-3 py-1.5 text-[12px] font-semibold text-surface-300 bg-surface-50 rounded-xl cursor-not-allowed">
                                Prev
                            </span>
                        @endif
                        <span class="text-[12px] text-surface-500 font-medium">
                            {{ $menus->currentPage() }} / {{ $menus->lastPage() }}
                        </span>
                        @if($menus->nextPageUrl())
                            <a href="{{ $menus->appends(request()->query())->nextPageUrl() }}"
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

@push('scripts')
<script>
function menuIndex() {
    return {
        menuStatus: {
            @foreach($menus as $menu)
                {{ $menu->id }}: {{ $menu->is_active ? 'true' : 'false' }},
            @endforeach
        },
        async toggleMenu(menuId) {
            try {
                const response = await fetch(`/admin/menus/${menuId}/toggle`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    this.menuStatus[menuId] = data.is_active;
                }
            } catch (error) {
                console.error('Error toggling menu:', error);
            }
        }
    }
}
</script>
@endpush
