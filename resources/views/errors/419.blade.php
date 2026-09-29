<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Session Expired - TALENT IT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/lucide@0.344.0/dist/umd/lucide.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .error-gradient { background: linear-gradient(135deg, #6366f1, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .countdown-ring { stroke-dasharray: 283; stroke-dashoffset: 283; animation: countdown 5s linear forwards; }
        @keyframes countdown { to { stroke-dashoffset: 0; } }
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
    <div x-data="errorPage()" x-init="init()" class="w-full max-w-md mx-4 text-center">
        <div class="bg-white rounded-2xl border border-surface-200 shadow-card p-8 sm:p-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-primary-50 mb-6">
                <i data-lucide="clock" class="w-8 h-8 text-primary-600"></i>
            </div>

            <h1 class="text-7xl font-bold error-gradient mb-2">419</h1>
            <h2 class="text-xl font-semibold text-surface-900 mb-2">Session Expired</h2>
            <p class="text-sm text-surface-500 leading-relaxed mb-6">
                Sesi Anda telah berakhir karena terlalu lama tidak aktif atau token keamanan sudah tidak valid.
                Silakan kembali ke halaman sebelumnya atau login ulang.
            </p>

            <div class="flex items-center justify-center mb-6" x-show="countdown > 0">
                <div class="relative w-16 h-16">
                    <svg class="w-16 h-16 -rotate-90" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="45" fill="none" stroke="#e2e8f0" stroke-width="6"/>
                        <circle cx="50" cy="50" r="45" fill="none" stroke="url(#gradient419)" stroke-width="6"
                                stroke-linecap="round" class="countdown-ring"/>
                        <defs>
                            <linearGradient id="gradient419" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" stop-color="#6366f1"/>
                                <stop offset="100%" stop-color="#8b5cf6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-lg font-bold text-surface-900" x-text="countdown"></span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button @click="goBack()" class="btn-primary w-full sm:w-auto">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali
                </button>
                <a href="{{ route('login') }}" class="btn-secondary w-full sm:w-auto">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    Login Ulang
                </a>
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
        function errorPage() {
            return {
                countdown: 5,
                init() {
                    lucide.createIcons();
                    this.startCountdown();
                },
                startCountdown() {
                    const timer = setInterval(() => {
                        this.countdown--;
                        if (this.countdown <= 0) {
                            clearInterval(timer);
                            window.history.back();
                        }
                    }, 1000);
                },
                goBack() {
                    if (window.history.length > 1) {
                        window.history.back();
                    } else {
                        window.location.href = '{{ route('login') }}';
                    }
                }
            }
        }
    </script>
</body>
</html>
