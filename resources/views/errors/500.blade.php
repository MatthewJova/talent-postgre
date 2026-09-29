<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Server Error - TALENT IT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/lucide@0.344.0/dist/umd/lucide.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .error-gradient { background: linear-gradient(135deg, #6366f1, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
    <script>
        window.addEventListener('pageshow', function (e) {
            if (!e.persisted) return;
            var home = @js(auth()->check() ? auth()->user()->getDashboardRoute() : '');
            if (home) { location.replace(home); } else { location.reload(); }
        });
    </script>
</head>
<body class="bg-surface-50 font-sans antialiased min-h-screen flex items-center justify-center">
    <div x-data="serverErrorPage()" x-init="$nextTick(() => lucide.createIcons())" class="w-full max-w-md mx-4 text-center">
        <div class="bg-white rounded-2xl border border-surface-200 shadow-card p-8 sm:p-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-red-50 mb-6">
                <i data-lucide="alert-triangle" class="w-8 h-8 text-red-600"></i>
            </div>

            <h1 class="text-7xl font-bold error-gradient mb-2">500</h1>
            <h2 class="text-xl font-semibold text-surface-900 mb-2">Terjadi Kesalahan Server</h2>
            <p class="text-sm text-surface-500 leading-relaxed mb-6">
                Server mengalami masalah internal. Tim teknis telah diberitahu dan sedang
                berusaha memperbaikinya. Silakan coba lagi dalam beberapa saat.
            </p>

            <div class="bg-blue-50 border border-blue-200/60 rounded-xl p-4 mb-6 text-left">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="activity" class="w-4 h-4 text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-blue-800">Status Sistem</p>
                        <div class="flex items-center space-x-2 mt-1">
                            <div class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></div>
                            <p class="text-xs text-blue-600">Sedang dalam perbaikan</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-center mb-6" x-show="retryCount > 0">
                <div class="inline-flex items-center px-4 py-2 bg-surface-100 rounded-full">
                    <i data-lucide="refresh-cw" class="w-4 h-4 text-surface-500 mr-2" :class="isRetrying ? 'animate-spin' : ''"></i>
                    <span class="text-sm text-surface-600" x-text="'Auto-retry dalam ' + retryCount + ' detik'"></span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button @click="retry()" :disabled="isRetrying" class="btn-primary w-full sm:w-auto disabled:opacity-50 disabled:cursor-not-allowed">
                    <i data-lucide="refresh-cw" class="w-4 h-4" :class="isRetrying ? 'animate-spin' : ''"></i>
                    <span x-text="isRetrying ? 'Mencoba...' : 'Coba Lagi'"></span>
                </button>
                <button @click="goHome()" class="btn-secondary w-full sm:w-auto">
                    <i data-lucide="home" class="w-4 h-4"></i>
                    Beranda
                </button>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-center space-x-2">
            <div class="w-6 h-6 bg-primary-600 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <span class="text-xs font-semibold text-surface-400">TALENT IT</span>
        </div>
    </div>

    <script>
        function serverErrorPage() {
            return {
                retryCount: 10,
                isRetrying: false,
                timer: null,
                init() {
                    this.startCountdown();
                },
                startCountdown() {
                    this.timer = setInterval(() => {
                        this.retryCount--;
                        if (this.retryCount <= 0) {
                            clearInterval(this.timer);
                            this.retry();
                        }
                    }, 1000);
                },
                retry() {
                    this.isRetrying = true;
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                },
                goHome() {
                    @auth
                        window.location.href = '{{ auth()->user()->getDashboardRoute() }}';
                    @else
                        window.location.href = '{{ route("login") }}';
                    @endauth
                }
            }
        }
    </script>
</body>
</html>
