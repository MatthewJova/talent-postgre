@extends('layouts.app')

@section('title', 'Manage Permissions')

@section('content')
<div x-data="permissionMatrix()" x-init="$nextTick(() => lucide.createIcons())">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Permissions</h1>
        <p class="text-sm text-gray-500 mt-1">Manage permissions for each role</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Permissions Reference -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-200 p-6 sticky top-24">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Available Permissions</h2>
                <div class="space-y-4">
                    @foreach($permissions as $groupName => $groupPermissions)
                        <div>
                            <h3 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">{{ $groupName }}</h3>
                            <div class="space-y-1">
                                @foreach($groupPermissions as $permission)
                                    <span class="block text-sm text-gray-700 px-2 py-1 bg-gray-50 rounded">{{ $permission->name }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Roles Permission Matrix -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($roles as $role)
                <div class="bg-white rounded-xl border border-gray-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <i data-lucide="shield" class="w-5 h-5 text-indigo-600"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900">{{ ucfirst($role->name) }}</h3>
                                <p class="text-xs text-gray-500">{{ $role->permissions->count() }} permission(s)</p>
                            </div>
                        </div>
                        <button type="button"
                                @click="savePermissions({{ $role->id }})"
                                :disabled="saving === {{ $role->id }}"
                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors disabled:opacity-50">
                            <svg x-show="saving === {{ $role->id }}" class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                            </svg>
                            Save
                        </button>
                    </div>

                    <div class="space-y-3">
                        @foreach($permissions as $groupName => $groupPermissions)
                            <div class="border border-gray-100 rounded-lg p-3">
                                <h4 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">{{ $groupName }}</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($groupPermissions as $permission)
                                        <label class="inline-flex items-center space-x-2 cursor-pointer px-3 py-1.5 rounded-lg border transition-colors
                                            {{ $role->permissions->pluck('name')->contains($permission->name) ? 'bg-indigo-50 border-indigo-200' : 'bg-gray-50 border-gray-200 hover:bg-gray-100' }}"
                                               x-data="{ checked: {{ $role->permissions->pluck('name')->contains($permission->name) ? 'true' : 'false' }} }">
                                            <input type="checkbox"
                                                   value="{{ $permission->name }}"
                                                   x-model="checked"
                                                   class="w-3.5 h-3.5 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                            <span class="text-xs text-gray-700">{{ $permission->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-3 text-xs"
                         x-show="messages[{{ $role->id }}]"
                         x-text="messages[{{ $role->id }}]"
                         :class="messages[{{ $role->id }}]?.startsWith('Error') ? 'text-red-500' : 'text-green-500'"></div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function permissionMatrix() {
    return {
        saving: null,
        messages: {},
        async savePermissions(roleId) {
            this.saving = roleId;
            const roleSection = event.target.closest('.bg-white');
            const permissions = [];
            roleSection.querySelectorAll('input[type="checkbox"]:checked').forEach(cb => {
                permissions.push(cb.value);
            });

            try {
                const response = await fetch('{{ route("admin.permissions.update") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        role_id: roleId,
                        permissions: permissions
                    })
                });
                const data = await response.json();
                this.messages[roleId] = data.message || 'Permissions updated!';
                setTimeout(() => { this.messages[roleId] = ''; }, 3000);
            } catch (error) {
                this.messages[roleId] = 'Error updating permissions';
                setTimeout(() => { this.messages[roleId] = ''; }, 3000);
            }
            this.saving = null;
        }
    }
}
</script>
@endpush
