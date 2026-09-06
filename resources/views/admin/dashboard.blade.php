@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div x-data="dashboardChart()" x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-surface-900 via-primary-900 to-purple-900 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Admin Dashboard</h1>
                <p class="text-white/50 mt-2 text-sm">Overview of your TALENT IT platform</p>
            </div>
            <div class="hidden sm:block w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/10">
                <i data-lucide="layout-dashboard" class="w-7 h-7"></i>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="stat-card card p-3 sm:p-4 lg:p-5">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="stat-icon bg-primary-50 text-primary-600">
                    <i data-lucide="users" class="w-5 h-5"></i>
                </div>
                <span class="badge-primary text-[10px] sm:text-xs">Users</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-surface-900">{{ number_format($stats['total_users']) }}</p>
            <p class="text-[10px] sm:text-xs text-surface-500 mt-0.5">Total Users</p>
        </div>

        <div class="stat-card card p-3 sm:p-4 lg:p-5">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="stat-icon bg-purple-50 text-purple-600">
                    <i data-lucide="school" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-purple-50 text-purple-700 text-[10px] sm:text-xs">Guru</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-surface-900">{{ number_format($stats['teachers']) }}</p>
            <p class="text-[10px] sm:text-xs text-surface-500 mt-0.5">Active Teachers</p>
        </div>

        <div class="stat-card card p-3 sm:p-4 lg:p-5">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                </div>
                <span class="badge-success text-[10px] sm:text-xs">Siswa</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-surface-900">{{ number_format($stats['students']) }}</p>
            <p class="text-[10px] sm:text-xs text-surface-500 mt-0.5">Active Students</p>
        </div>

        <div class="stat-card card p-3 sm:p-4 lg:p-5">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="stat-icon bg-amber-50 text-amber-600">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>
                <span class="badge-warning text-[10px] sm:text-xs">Tasks</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-surface-900">{{ number_format($stats['tasks']) }}</p>
            <p class="text-[10px] sm:text-xs text-surface-500 mt-0.5">Total Tasks</p>
        </div>

        <div class="stat-card card p-3 sm:p-4 lg:p-5">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="stat-icon bg-sky-50 text-sky-600">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-sky-50 text-sky-700 text-[10px] sm:text-xs">Sub</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-surface-900">{{ number_format($stats['submissions']) }}</p>
            <p class="text-[10px] sm:text-xs text-surface-500 mt-0.5">Submissions</p>
        </div>

        <div class="stat-card card p-3 sm:p-4 lg:p-5">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="stat-icon bg-emerald-50 text-emerald-600">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
                <span class="badge-success text-[10px] sm:text-xs">Done</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-surface-900">{{ number_format($stats['completed']) }}</p>
            <p class="text-[10px] sm:text-xs text-surface-500 mt-0.5">Completed</p>
        </div>

        <div class="stat-card card p-3 sm:p-4 lg:p-5">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="stat-icon bg-orange-50 text-orange-600">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-orange-50 text-orange-700 text-[10px] sm:text-xs">Review</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-surface-900">{{ number_format($stats['pending']) }}</p>
            <p class="text-[10px] sm:text-xs text-surface-500 mt-0.5">Pending Reviews</p>
        </div>

        <div class="stat-card card p-3 sm:p-4 lg:p-5">
            <div class="flex items-center justify-between mb-2 sm:mb-3">
                <div class="stat-icon bg-pink-50 text-pink-600">
                    <i data-lucide="zap" class="w-5 h-5"></i>
                </div>
                <span class="badge bg-pink-50 text-pink-700 text-[10px] sm:text-xs">EXP</span>
            </div>
            <p class="text-xl sm:text-2xl font-bold text-surface-900">{{ number_format($stats['total_exp']) }}</p>
            <p class="text-[10px] sm:text-xs text-surface-500 mt-0.5">Total EXP</p>
        </div>
    </div>

    <!-- Submissions Chart -->
    <div class="card p-4 sm:p-5 lg:p-6">
        <div class="flex items-center justify-between mb-4 sm:mb-6">
            <h2 class="text-sm sm:text-[15px] font-semibold text-surface-800">Submissions Overview</h2>
            <div class="flex items-center bg-surface-100 rounded-lg p-0.5">
                <button type="button"
                        @click="setPeriod('monthly')"
                        :disabled="loading"
                        :class="period === 'monthly' ? 'bg-white text-surface-800 shadow-sm' : 'text-surface-500 hover:text-surface-700'"
                        class="px-2.5 sm:px-3 py-1.5 text-[10px] sm:text-xs font-semibold rounded-md transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    Monthly
                </button>
                <button type="button"
                        @click="setPeriod('yearly')"
                        :disabled="loading"
                        :class="period === 'yearly' ? 'bg-white text-surface-800 shadow-sm' : 'text-surface-500 hover:text-surface-700'"
                        class="px-2.5 sm:px-3 py-1.5 text-[10px] sm:text-xs font-semibold rounded-md transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                    Yearly
                </button>
            </div>
        </div>
        <div class="relative flex items-end gap-1 sm:gap-1.5 md:gap-2 h-40 sm:h-48 overflow-hidden"
             :aria-busy="loading"
             aria-live="polite">
            <!-- Chart bars (always rendered) -->
            <template x-if="!loading && submissions.length === 0 && !error">
                <div class="flex-1 flex items-center justify-center h-full text-surface-400 text-sm">
                    No data available yet
                </div>
            </template>
            <template x-for="(item, index) in submissions" :key="index">
                <div class="flex-1 min-w-0 flex flex-col items-center justify-end h-full group"
                     :class="loading ? 'opacity-40' : 'opacity-100'"
                     :style="'transition: opacity 200ms ease'">
                    <span class="text-[9px] sm:text-[10px] font-bold text-surface-500 mb-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity" x-text="item.count"></span>
                    <div class="w-full bg-gradient-to-t from-primary-500 to-purple-400 rounded-t-lg transition-all duration-500 group-hover:from-primary-600 group-hover:to-purple-500 min-h-[4px]"
                         :style="'height:' + ((item.count / maxCount) * 100) + '%'"></div>
                    <span class="text-[8px] sm:text-[10px] text-surface-400 mt-1.5 sm:mt-2 truncate whitespace-nowrap w-full text-center"
                          x-text="period === 'yearly' ? item.year : formatMonth(item.month)"></span>
                </div>
            </template>

            <!-- Loading overlay -->
            <div x-show="loading"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute inset-0 z-10 flex items-center justify-center bg-white/60 backdrop-blur-[1px] rounded-xl">
                <div class="flex flex-col items-center gap-2" role="status">
                    <svg class="animate-spin h-5 w-5 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-xs font-medium text-surface-500">Updating chart...</span>
                </div>
            </div>

            <!-- Error state -->
            <div x-show="error"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="absolute inset-0 z-10 flex items-center justify-center bg-white/80 rounded-xl">
                <div class="flex flex-col items-center gap-2 text-center px-4">
                    <div class="w-8 h-8 rounded-full bg-red-50 flex items-center justify-center">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-red-500"></i>
                    </div>
                    <p class="text-xs text-surface-600 font-medium">Failed to update chart</p>
                    <button @click="setPeriod(period)"
                            class="text-[11px] font-semibold text-primary-600 hover:text-primary-800 transition-colors">
                        Try again
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function dashboardChart() {
    return {
        period: '{{ $period }}',
        submissions: @json($submissions),
        loading: false,
        error: false,
        abortController: null,

        get maxCount() {
            if (this.submissions.length === 0) return 1;
            return Math.max(...this.submissions.map(s => s.count)) || 1;
        },

        formatMonth(month) {
            const d = new Date(month + '-01');
            return d.toLocaleDateString('en-US', { month: 'short', year: '2-digit' });
        },

        async setPeriod(p) {
            if (p === this.period && !this.error) return;

            if (this.abortController) {
                this.abortController.abort();
            }
            this.abortController = new AbortController();

            this.loading = true;
            this.error = false;
            this.period = p;

            const url = new URL(window.location.href);
            url.searchParams.set('period', p);
            history.pushState({}, '', url);

            try {
                const res = await fetch('{{ route("admin.dashboard.chart-data") }}?period=' + p, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: this.abortController.signal
                });
                if (!res.ok) throw new Error('Network error');
                const data = await res.json();
                this.submissions = data.submissions;
            } catch (e) {
                if (e.name !== 'AbortError') {
                    this.error = true;
                    console.error('Failed to fetch chart data:', e);
                }
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endpush
