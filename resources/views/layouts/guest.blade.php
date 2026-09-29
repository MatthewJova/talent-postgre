<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0f172a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Talent Coding">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>TALENT Coding - @yield('title', 'Login')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo/logo coding.png') }}">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/lucide@0.344.0/dist/umd/lucide.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/pwa.js'])
    <style>
        html { overflow-x: hidden; touch-action: manipulation; }
        body { overflow-x: hidden; position: relative; width: 100%; touch-action: manipulation; }
        .bg-mesh {
            background-color: #0a0a1a;
            background-image:
                radial-gradient(at 20% 30%, rgba(99, 102, 241, 0.12) 0px, transparent 50%),
                radial-gradient(at 80% 20%, rgba(139, 92, 246, 0.08) 0px, transparent 50%),
                radial-gradient(at 50% 80%, rgba(59, 130, 246, 0.06) 0px, transparent 50%),
                radial-gradient(at 90% 70%, rgba(168, 85, 247, 0.06) 0px, transparent 50%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }
        .input-glow:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15), 0 0 24px rgba(99, 102, 241, 0.08);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #6366f1, #7c3aed);
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.35);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-gradient:hover {
            box-shadow: 0 8px 28px rgba(99, 102, 241, 0.45);
            transform: translateY(-1px);
        }
        .btn-gradient:active {
            transform: translateY(0);
        }
        .orb-container {
            position: fixed;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
            z-index: 0;
        }
        .orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            animation: float 20s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.05); }
            66% { transform: translate(-20px, 20px) scale(0.95); }
        }
        .grid-bg {
            background-image:
                linear-gradient(rgba(255,255,255,0.015) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.015) 1px, transparent 1px);
            background-size: 60px 60px;
        }
    </style>
    <script>
        // iOS Safari ignores user-scalable=no — block pinch zoom via gesture events.
        ['gesturestart', 'gesturechange'].forEach(function (evt) {
            document.addEventListener(evt, function (e) { e.preventDefault(); });
        });
    </script>
</head>
<body class="bg-mesh grid-bg min-h-screen flex items-center justify-center p-4 antialiased">
    <!-- Floating Orbs -->
    <div class="orb-container">
        <div class="orb w-80 h-80 bg-primary-600/30 top-20 -left-20" style="animation-delay: 0s;"></div>
        <div class="orb w-96 h-96 bg-purple-600/20 bottom-20 -right-24" style="animation-delay: -7s;"></div>
        <div class="orb w-64 h-64 bg-blue-500/15 top-1/2 left-1/2" style="animation-delay: -14s;"></div>
    </div>

    <div class="relative z-10 w-full max-w-md" x-data>
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl shadow-2xl shadow-primary-500/30 mb-5">
                {{-- <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg> --}}
                <img src="{{ asset('logo/logo coding.png') }}" alt="Logo" class="w-14 h-14">
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight">TALENT Coding</h1>
            <p class="text-primary-300/40 text-xs mt-1.5 tracking-[0.25em] uppercase font-medium">Build. Learn. Create. Level Up.</p>
        </div>

        <!-- Card -->
        <div class="glass-card rounded-3xl p-8 shadow-2xl">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-white">Selamat Datang</h2>
                <p class="text-sm text-gray-400/80 mt-1">Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            @if($errors->any())
                <div class="mb-5 p-3.5 bg-red-500/10 border border-red-500/15 rounded-xl">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-red-400 flex-shrink-0"></i>
                        <p class="text-[13px] text-red-300">{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            @if(session('session_expired') || request('session_expired'))
                <div class="mb-5 p-3.5 bg-amber-500/10 border border-amber-500/15 rounded-xl">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="clock" class="w-4 h-4 text-amber-400 flex-shrink-0"></i>
                        <p class="text-[13px] text-amber-300">{{ session('session_expired', 'Session expired. Please login again.') }}</p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5" id="login-form">
                @csrf
                <div>
                    <label class="block text-[13px] font-medium text-gray-300 mb-2">Email Address</label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full pl-11 pr-4 py-3 bg-white/[0.04] border border-white/[0.08] rounded-xl text-white text-sm placeholder-gray-500 focus:outline-none input-glow transition-all duration-300"
                               placeholder="you@example.com">
                        <i data-lucide="mail" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500"></i>
                    </div>
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-medium text-gray-300 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" name="password" required
                               class="w-full pl-11 pr-4 py-3 bg-white/[0.04] border border-white/[0.08] rounded-xl text-white text-sm placeholder-gray-500 focus:outline-none input-glow transition-all duration-300"
                               placeholder="Masukkan password">
                        <i data-lucide="lock" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500"></i>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-white/20 bg-white/5 text-primary-500 focus:ring-primary-500/30">
                        <span class="text-[13px] text-gray-400 group-hover:text-gray-300 transition-colors">Ingat saya</span>
                    </label>
                </div>

                <button type="submit" id="login-submit" aria-busy="false"
                        class="w-full py-3 btn-gradient text-white text-sm font-semibold rounded-xl disabled:opacity-60 disabled:cursor-not-allowed disabled:transform-none">
                    <span data-login-idle>Masuk</span>
                    <span data-login-loading style="display:none" class="flex items-center justify-center gap-2">
                        <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    </span>
                </button>
            </form>
        </div>

        <p class="text-center text-[11px] text-gray-600 mt-6">
            &copy; {{ date('Y') }} TALENT Coding. All rights reserved.
        </p>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') lucide.createIcons();

            var form = document.getElementById('login-form');
            if (!form) return;

            var btn = document.getElementById('login-submit');
            var idle = form.querySelector('[data-login-idle]');
            var loading = form.querySelector('[data-login-loading]');
            var busy = false;

            function setLoading(on) {
                busy = on;
                if (btn) { btn.disabled = on; btn.setAttribute('aria-busy', on ? 'true' : 'false'); }
                if (idle) idle.style.display = on ? 'none' : '';
                if (loading) loading.style.display = on ? 'flex' : 'none';
            }

            form.addEventListener('submit', function (e) {
                if (busy) { e.preventDefault(); return; }
                setLoading(true);
            });

            window.addEventListener('pageshow', function (e) {
                // Restored from bfcache — revalidate with server so an
                // authenticated user gets bounced to the dashboard.
                if (e.persisted) { location.reload(); return; }
                setLoading(false);
            });
        });
    </script>
</body>
</html>
