<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - TALENT IT</title>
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
    <div x-data x-init="$nextTick(() => lucide.createIcons())" class="w-full max-w-md mx-4 text-center">
        <div class="bg-white rounded-2xl border border-surface-200 shadow-card p-8 sm:p-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-red-50 mb-6">
                <i data-lucide="shield-off" class="w-8 h-8 text-red-600"></i>
            </div>

            <h1 class="text-7xl font-bold error-gradient mb-2">403</h1>
            <h2 class="text-xl font-semibold text-surface-900 mb-2">Akses Ditolak</h2>
            <p class="text-sm text-surface-500 leading-relaxed mb-6">
                Anda tidak memiliki izin untuk mengakses halaman ini.
                Hubungi administrator jika Anda merasa ini adalah kesalahan.
            </p>

            <div class="bg-amber-50 border border-amber-200/60 rounded-xl p-4 mb-6 text-left">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="info" class="w-4 h-4 text-amber-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-amber-800">Butuh akses?</p>
                        <p class="text-xs text-amber-600 mt-1">Minta izin kepada admin untuk role Anda atau gunakan akun yang memiliki akses ke halaman ini.</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                @auth
                    <a href="{{ auth()->user()->getDashboardRoute() }}"
                       onclick="event.preventDefault(); location.replace(this.href)"
                       class="btn-primary w-full sm:w-auto">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        Dashboard Saya
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary w-full sm:w-auto">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Login
                    </a>
                @endauth
                <button onclick="location.replace(@js(auth()->check() ? auth()->user()->getDashboardRoute() : route('login')))" class="btn-secondary w-full sm:w-auto">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali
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
</body>
</html>
