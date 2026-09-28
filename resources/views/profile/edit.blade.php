@extends('layouts.app')

@section('title', 'Profile')

@php
    $roleName = $user->getRoleNames()->first() ?? 'User';
    $roleBadgeClass = match(strtolower($roleName)) {
        'admin' => 'badge-danger',
        'guru' => 'badge-warning',
        'siswa' => 'badge-success',
        default => 'badge-primary',
    };
    $avatarUrl = $user->avatar ? (new \App\Services\FileStorageService)->getPublicUrl($user->avatar) : null;
@endphp

@section('content')
<div x-data="profilePage()" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">

    <!-- Header Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-surface-900 via-primary-900 to-purple-900 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">My Profile</h1>
                <p class="text-white/50 mt-2 text-sm">Manage your account settings and personal information.</p>
            </div>
            <div class="hidden sm:block">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/15">
                    <i data-lucide="user-circle" class="w-7 h-7"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Summary Card -->
    <div class="card overflow-hidden">
        <div class="p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">
                <!-- Avatar -->
                <div class="flex-shrink-0">
                    <div class="relative group">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-surface-100 border-2 border-dashed border-surface-300 flex items-center justify-center transition-colors group-hover:border-primary-400">
                            <template x-if="avatarPreview">
                                <img :src="avatarPreview" alt="Avatar" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!avatarPreview">
                                <div class="text-center">
                                    <i data-lucide="camera" class="w-8 h-8 text-surface-400 mx-auto"></i>
                                    <span class="text-[11px] text-surface-400 mt-1 block">Photo</span>
                                </div>
                            </template>
                        </div>
                        <label for="avatar"
                               class="absolute inset-0 rounded-2xl bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer"
                               aria-label="Change profile photo">
                            <i data-lucide="camera" class="w-6 h-6 text-white"></i>
                        </label>
                        @if($user->avatar)
                            <button type="button"
                                    @click="avatarPreview = ''; document.getElementById('remove_avatar').value = '1';"
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center shadow-lg hover:bg-red-600 transition-colors"
                                    aria-label="Remove profile photo">
                                <i data-lucide="x" class="w-3 h-3 text-white"></i>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- User Info -->
                <div class="flex-1 text-center sm:text-left">
                    <div class="flex flex-col sm:flex-row items-center sm:items-start gap-2 sm:gap-3">
                        <h2 class="text-lg font-bold text-surface-900">{{ $user->name }}</h2>
                        <span class="{{ $roleBadgeClass }}">{{ ucfirst($roleName) }}</span>
                    </div>
                    <p class="text-[13px] text-surface-500 mt-1">{{ $user->email }}</p>
                    @if($user->username)
                        <p class="text-[12px] text-surface-400 mt-0.5">{{ $user->username }}</p>
                    @endif
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-3 mt-3 text-[11px] text-surface-400">
                        <span class="flex items-center gap-1">
                            <i data-lucide="calendar" class="w-3 h-3"></i>
                            Joined {{ $user->created_at?->format('M Y') ?? 'N/A' }}
                        </span>
                        @if($user->status)
                            <span class="flex items-center gap-1">
                                <span class="w-1.5 h-1.5 {{ ($user->status ?? 'active') === 'active' ? 'bg-emerald-400' : 'bg-red-400' }} rounded-full"></span>
                                {{ ucfirst($user->status ?? 'active') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Profile Form + Delete -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Profile Information Form -->
            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                  class="card overflow-hidden" @submit.prevent="submitForm($event)">
                @csrf
                @method('PUT')

                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-[15px] font-semibold text-gray-900">Profile Information</h2>
                        <p class="page-subtitle">Update your personal details and avatar.</p>
                    </div>
                    <div class="w-9 h-9 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="user" class="w-4 h-4 text-primary-600"></i>
                    </div>
                </div>

                <div class="p-5 sm:p-6 space-y-5">
                    @if ($errors->any())
                        <div class="p-4 bg-red-50 border border-red-200 rounded-xl">
                            <div class="flex items-start gap-3">
                                <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0"></i>
                                <div>
                                    @foreach ($errors->all() as $error)
                                        <p class="text-[13px] text-red-600">{{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Hidden file input for avatar -->
                    <input type="file" id="avatar" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="hidden"
                           @change="
                               const file = $event.target.files[0];
                               if (file) {
                                   const reader = new FileReader();
                                   reader.onload = (e) => avatarPreview = e.target.result;
                                   reader.readAsDataURL(file);
                               }
                           ">
                    @if($user->avatar)
                        <input type="hidden" id="remove_avatar" name="remove_avatar" value="0">
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-[13px] font-medium text-gray-700 mb-1.5">Full Name</label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   class="input-field @error('name') border-red-300 @enderror">
                            @error('name')
                                <p class="mt-1.5 text-[13px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-[13px] font-medium text-gray-700 mb-1.5">Email Address</label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   required
                                   class="input-field @error('email') border-red-300 @enderror">
                            @error('email')
                                <p class="mt-1.5 text-[13px] text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Bio -->
                    <div>
                        <label for="bio" class="block text-[13px] font-medium text-gray-700 mb-1.5">Bio</label>
                        <textarea id="bio" name="bio" rows="3" maxlength="1000"
                                  placeholder="Tell us a little about yourself..."
                                  class="input-field resize-none @error('bio') border-red-300 @enderror">{{ old('bio', $user->bio) }}</textarea>
                        <div class="mt-1.5 flex items-center justify-between">
                            @error('bio')
                                <p class="text-[13px] text-red-600">{{ $message }}</p>
                            @else
                                <span></span>
                            @enderror
                            <span class="text-[11px] text-surface-400">Max 1000 characters</span>
                        </div>
                    </div>
                </div>

                <div class="px-5 sm:px-6 py-4 bg-surface-50 border-t border-gray-100 flex justify-end">
                    <button type="submit" :disabled="submitting" class="btn-primary disabled:opacity-50 disabled:cursor-not-allowed">
                        <span x-show="!submitting" class="flex items-center">
                            <i data-lucide="save" class="w-4 h-4"></i>
                            Save Changes
                        </span>
                        <span x-show="submitting" class="flex items-center">
                            <svg class="animate-spin -ml-1 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Saving...
                        </span>
                    </button>
                </div>
            </form>

            <!-- Delete Account -->
            <div class="card border-red-200 overflow-hidden">
                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-red-100 bg-red-50/50 flex items-center justify-between">
                    <div>
                        <h2 class="text-[15px] font-semibold text-red-600">Delete Account</h2>
                        <p class="page-subtitle">Permanently remove your account and all associated data.</p>
                    </div>
                    <div class="w-9 h-9 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                    </div>
                </div>

                <div class="p-5 sm:p-6">
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 stat-icon bg-red-100">
                            <i data-lucide="trash-2" class="w-5 h-5 text-red-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-[13px] text-gray-700 leading-relaxed">
                                Once your account is deleted, all of its resources and data will be permanently deleted.
                                This action is <strong class="text-red-600">irreversible</strong>. Please be certain.
                            </p>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end" x-data="{ showConfirm: false }">
                        <template x-if="!showConfirm">
                            <button @click="showConfirm = true" class="btn-danger-outline">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                Delete Account
                            </button>
                        </template>
                        <template x-if="showConfirm">
                            <div class="flex items-center gap-3" x-data x-init="$nextTick(() => { lucide.createIcons(); })">
                                <p class="text-[13px] font-medium text-red-600">Are you sure?</p>
                                <form method="POST" action="{{ route('profile.destroy') }}" class="inline-flex items-center gap-2">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-primary bg-red-600 hover:bg-red-700 focus:ring-red-500">
                                        Yes, Delete
                                    </button>
                                    <button type="button" @click="showConfirm = false" class="btn-secondary">
                                        Cancel
                                    </button>
                                </form>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Password -->
        <div class="space-y-6">
            <!-- Change Password -->
            <form method="POST" action="{{ route('profile.password.update') }}"
                  class="card overflow-hidden">
                @csrf
                @method('PUT')

                <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-[15px] font-semibold text-gray-900">Update Password</h2>
                        <p class="page-subtitle">Keep your account secure.</p>
                    </div>
                    <div class="w-9 h-9 bg-amber-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="shield" class="w-4 h-4 text-amber-600"></i>
                    </div>
                </div>

                <div class="p-5 sm:p-6 space-y-4">
                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-[13px] font-medium text-gray-700 mb-1.5">Current Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i data-lucide="lock" class="w-4 h-4 text-surface-400"></i>
                            </div>
                            <input :type="showCurrentPassword ? 'text' : 'password'"
                                   id="current_password" name="current_password"
                                   autocomplete="current-password"
                                   placeholder="Enter current password"
                                   class="input-field pl-10 pr-10 @error('current_password') border-red-300 @enderror">
                            <button type="button" @click="showCurrentPassword = !showCurrentPassword"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-surface-400 hover:text-surface-600 transition-colors"
                                    :aria-label="showCurrentPassword ? 'Hide password' : 'Show password'">
                                <i data-lucide="eye" class="w-4 h-4" x-show="!showCurrentPassword"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="showCurrentPassword"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-1.5 text-[13px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-[13px] font-medium text-gray-700 mb-1.5">New Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i data-lucide="lock" class="w-4 h-4 text-surface-400"></i>
                            </div>
                            <input :type="showNewPassword ? 'text' : 'password'"
                                   id="password" name="password"
                                   autocomplete="new-password"
                                   placeholder="Enter new password"
                                   class="input-field pl-10 pr-10 @error('password') border-red-300 @enderror">
                            <button type="button" @click="showNewPassword = !showNewPassword"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-surface-400 hover:text-surface-600 transition-colors"
                                    :aria-label="showNewPassword ? 'Hide password' : 'Show password'">
                                <i data-lucide="eye" class="w-4 h-4" x-show="!showNewPassword"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="showNewPassword"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-[13px] text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-[13px] font-medium text-gray-700 mb-1.5">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i data-lucide="lock" class="w-4 h-4 text-surface-400"></i>
                            </div>
                            <input :type="showConfirmPassword ? 'text' : 'password'"
                                   id="password_confirmation" name="password_confirmation"
                                   autocomplete="new-password"
                                   placeholder="Confirm new password"
                                   class="input-field pl-10 pr-10">
                            <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-surface-400 hover:text-surface-600 transition-colors"
                                    :aria-label="showConfirmPassword ? 'Hide password' : 'Show password'">
                                <i data-lucide="eye" class="w-4 h-4" x-show="!showConfirmPassword"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="showConfirmPassword"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="px-5 sm:px-6 py-4 bg-surface-50 border-t border-gray-100 flex justify-end">
                    <button type="submit" class="btn-secondary">
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                        Update Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function profilePage() {
    return {
        avatarPreview: '{{ $avatarUrl }}',
        showCurrentPassword: false,
        showNewPassword: false,
        showConfirmPassword: false,
        submitting: false,

        async submitForm(e) {
            this.submitting = true;
            const form = e.target;
            try {
                const u = new URL(form.action, window.location.origin);
                form.action = u.pathname + u.search;
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                if (res.redirected) {
                    window.location.href = res.url;
                    return;
                }
                const data = await res.json();
                if (res.ok && data.redirect) {
                    const r = new URL(data.redirect, window.location.origin);
                    window.location.href = r.pathname + r.search;
                } else if (data.errors) {
                    const errDiv = form.querySelector('.p-4.bg-red-50');
                    if (errDiv) errDiv.remove();
                    const errHtml = Object.values(data.errors).flat().map(e => '<p class="text-[13px] text-red-600">' + e + '</p>').join('');
                    const wrapper = document.createElement('div');
                    wrapper.className = 'p-4 bg-red-50 border border-red-200 rounded-xl';
                    wrapper.innerHTML = '<div class="flex items-start gap-3"><i data-lucide="alert-circle" class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0"></i><div>' + errHtml + '</div></div>';
                    form.querySelector('.space-y-5').prepend(wrapper);
                    lucide.createIcons();
                }
            } catch (e) {
                form.submit();
                return;
            }
            this.submitting = false;
        }
    };
}
</script>
@endpush
