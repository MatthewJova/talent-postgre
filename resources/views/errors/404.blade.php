<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - TALENT IT</title>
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
    <div x-data="notFoundPage()" x-init="$nextTick(() => lucide.createIcons())" class="w-full max-w-md mx-4 text-center">
        <div class="bg-white rounded-2xl border border-surface-200 shadow-card p-8 sm:p-10">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-50 mb-6">
                <i data-lucide="search" class="w-8 h-8 text-blue-600"></i>
            </div>

            <h1 class="text-7xl font-bold error-gradient mb-2">404</h1>
            <h2 class="text-xl font-semibold text-surface-900 mb-2">Halaman Tidak Ditemukan</h2>
            <p class="text-sm text-surface-500 leading-relaxed mb-6">
                Halaman yang Anda cari tidak ada atau sudah dipindahkan.
                Coba gunakan pencarian di bawah untuk menemukan apa yang Anda butuhkan.
            </p>

            <div class="relative mb-6">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i data-lucide="search" class="w-4 h-4 text-surface-400"></i>
                </div>
                <input type="text"
                       x-model="searchQuery"
                       @keyup.enter="doSearch()"
                       placeholder="Cari halaman..."
                       class="input-field pl-11">
            </div>

            <div class="mb-6">
                <p class="text-xs font-semibold text-surface-400 uppercase tracking-wider mb-3">Halaman Populer</p>
                <div class="flex flex-wrap items-center justify-center gap-2">
                    @auth
                        <a href="{{ auth()->user()->getDashboardRoute() }}"
                           class="inline-flex items-center px-3 py-1.5 bg-primary-50 text-primary-700 text-xs font-medium rounded-lg hover:bg-primary-100 transition-colors">
                            <i data-lucide="layout-dashboard" class="w-3 h-3 mr-1.5"></i>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center px-3 py-1.5 bg-primary-50 text-primary-700 text-xs font-medium rounded-lg hover:bg-primary-100 transition-colors">
                            <i data-lucide="log-in" class="w-3 h-3 mr-1.5"></i>
                            Login
                        </a>
                    @endauth
                    <a href="{{ route('notifications.index') }}"
                       class="inline-flex items-center px-3 py-1.5 bg-purple-50 text-purple-700 text-xs font-medium rounded-lg hover:bg-purple-100 transition-colors">
                        <i data-lucide="bell" class="w-3 h-3 mr-1.5"></i>
                        Notifikasi
                    </a>
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center px-3 py-1.5 bg-pink-50 text-pink-700 text-xs font-medium rounded-lg hover:bg-pink-100 transition-colors">
                        <i data-lucide="user" class="w-3 h-3 mr-1.5"></i>
                        Profil
                    </a>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button @click="goHome()" class="btn-primary w-full sm:w-auto">
                    <i data-lucide="home" class="w-4 h-4"></i>
                    Beranda
                </button>
                <button onclick="window.history.back()" class="btn-secondary w-full sm:w-auto">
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

    <script>
        function notFoundPage() {
            return {
                searchQuery: '',
                doSearch() {
                    if (this.searchQuery.trim()) {
                        window.location.href = '/?search=' + encodeURIComponent(this.searchQuery);
                    }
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
