@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div x-data="settingsManager()" x-init="$nextTick(() => lucide.createIcons())">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="page-title">Settings</h1>
            <p class="page-subtitle mt-1">Manage application settings</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" x-ref="form" @submit.prevent="saveSettings($event)">
        @csrf

        @foreach($settings as $groupName => $groupSettings)
            <div class="card mb-6 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-2xl">
                    <h2 class="text-[15px] font-semibold text-gray-900">{{ ucfirst($groupName) }}</h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($groupSettings as $setting)
                        <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="sm:w-1/3">
                                <label class="block text-[13px] font-medium text-gray-700">
                                    {{ $setting->key }}
                                </label>
                                <p class="text-[11px] text-gray-400 mt-0.5">{{ $setting->description ?? '' }}</p>
                            </div>
                            <div class="flex-1">
                                @if($setting->type === 'boolean' || $setting->type === 'toggle')
                                    <button type="button"
                                            @click="toggleSetting('{{ $setting->key }}')"
                                            class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors"
                                            :class="settings['{{ $setting->key }}'] === '1' || settings['{{ $setting->key }}'] === 'true' ? 'bg-indigo-600' : 'bg-gray-300'">
                                        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
                                              :class="settings['{{ $setting->key }}'] === '1' || settings['{{ $setting->key }}'] === 'true' ? 'translate-x-6' : 'translate-x-1'"></span>
                                    </button>
                                    <input type="hidden"
                                           name="settings[{{ $setting->key }}]"
                                           :value="settings['{{ $setting->key }}'] || '{{ $setting->value ?? '0' }}'">
                                @elseif($setting->type === 'select')
                                    <select name="settings[{{ $setting->key }}]"
                                            x-model="settings['{{ $setting->key }}']"
                                            class="select-field">
                                        @if(isset($setting->options) && is_array($setting->options))
                                            @foreach($setting->options as $option)
                                                <option value="{{ $option }}">{{ $option }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                @elseif($setting->type === 'textarea')
                                    <textarea name="settings[{{ $setting->key }}]"
                                              x-model="settings['{{ $setting->key }}']"
                                              rows="3"
                                              class="input-field">{{ $setting->value ?? '' }}</textarea>
                                @elseif($setting->type === 'image' || $setting->type === 'file')
                                    <div class="flex items-center gap-4">
                                        <input type="file"
                                               name="settings[{{ $setting->key }}]"
                                               class="flex-1 text-[13px] text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[13px] file:font-medium file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                                        @if($setting->value)
                                            <span class="text-[11px] text-gray-400">Current: {{ basename($setting->value) }}</span>
                                        @endif
                                    </div>
                                @elseif($setting->type === 'number')
                                    <input type="number"
                                           name="settings[{{ $setting->key }}]"
                                           x-model="settings['{{ $setting->key }}']"
                                           value="{{ $setting->value ?? '' }}"
                                           class="input-field">
                                @elseif($setting->type === 'color')
                                    <div class="flex items-center gap-3">
                                        <input type="color"
                                               name="settings[{{ $setting->key }}]"
                                               x-model="settings['{{ $setting->key }}']"
                                               value="{{ $setting->value ?? '#000000' }}"
                                               class="w-12 h-10 border border-gray-200 rounded-xl cursor-pointer">
                                        <input type="text"
                                               x-model="settings['{{ $setting->key }}']"
                                               value="{{ $setting->value ?? '' }}"
                                               class="w-32 input-field">
                                    </div>
                                @else
                                    <input type="text"
                                           name="settings[{{ $setting->key }}]"
                                           x-model="settings['{{ $setting->key }}']"
                                           value="{{ $setting->value ?? '' }}"
                                           class="input-field">
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="flex items-center justify-end gap-4">
            <div x-show="message" x-text="message"
                 :class="messageType === 'error' ? 'text-red-500' : 'text-green-500'"
                 class="text-[13px] mr-4"></div>
            <button type="submit"
                    :disabled="saving"
                    class="btn-primary disabled:opacity-50">
                <i data-lucide="save" class="w-4 h-4 mr-2" x-show="!saving"></i>
                <svg x-show="saving" class="animate-spin w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                Save Settings
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function settingsManager() {
    return {
        settings: {
            @foreach($settings as $groupName => $groupSettings)
                @foreach($groupSettings as $setting)
                    '{{ $setting->key }}': '{{ addslashes($setting->value ?? '') }}',
                @endforeach
            @endforeach
        },
        saving: false,
        message: '',
        messageType: '',
        toggleSetting(key) {
            this.settings[key] = (this.settings[key] === '1' || this.settings[key] === 'true') ? '0' : '1';
        },
        async saveSettings(event) {
            this.saving = true;
            this.message = '';
            try {
                const form = event.target;
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: new FormData(form),
                    signal: AbortSignal.timeout(20000)
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok) {
                    this.message = data.message || 'Settings saved successfully.';
                    this.messageType = 'success';
                } else {
                    const errors = data.errors ? Object.values(data.errors).flat() : [];
                    this.message = errors[0] || data.message || 'Failed to save settings.';
                    this.messageType = 'error';
                }
            } catch (e) {
                console.error('saveSettings failed:', e);
                this.message = e && e.name === 'TimeoutError'
                    ? 'Request timed out. Please try again.'
                    : 'An error occurred.';
                this.messageType = 'error';
            } finally {
                this.saving = false;
            }
        }
    }
}
</script>
@endpush
