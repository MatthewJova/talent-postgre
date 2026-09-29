<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0f172a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Talent IT">
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
    <title>TALENT IT - @yield('title', 'Dashboard')</title>
    <link rel="icon" type="image/png" href="{{ asset('logo/logo coding.png') }}">
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//unpkg.com">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/pwa.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/lucide@0.344.0/dist/umd/lucide.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Render lucide icons on every page (safety net for pages that forget x-init)
            if (typeof lucide !== 'undefined') lucide.createIcons();

            // Global 401 handler — redirect to login on session expiry
            var originalFetch = window.fetch;
            window.fetch = function() {
                return originalFetch.apply(this, arguments).then(function(response) {
                    if (response.status === 401) {
                        var url = new URL(response.url || window.location.href);
                        if (!url.pathname.includes('/login')) {
                            window.location.href = '{{ route("login") }}?session_expired=1';
                        }
                    }
                    return response;
                });
            };
        });
    </script>
    <style>
        [x-cloak] { display: none !important; }
        html, body { touch-action: manipulation; overscroll-behavior-x: none; }
    </style>
    <script>
        // iOS Safari ignores user-scalable=no — block pinch zoom via gesture events.
        ['gesturestart', 'gesturechange'].forEach(function (evt) {
            document.addEventListener(evt, function (e) { e.preventDefault(); });
        });
    </script>
</head>
<body class="bg-surface-50 font-sans antialiased text-surface-800">
    @php
        $menus = \App\Services\MenuService::getMenusForUser(auth()->user());
        $unreadCount = \App\Services\NotificationService::getUnreadCount(auth()->user());
        $notifications = \App\Services\NotificationService::getLatest(auth()->user(), 10);
        $notifUrls = \App\Services\NotificationService::getUrlsForNotifications($notifications);
        $user = auth()->user();
        $roleName = $user->getRoleNames()->first() ?? 'User';
    @endphp

    <div x-data="{ sidebarOpen: false }" class="flex min-h-screen overflow-x-clip" x-init="$watch(sidebarOpen, open => { document.body.style.overflow = open ? 'hidden' : ''; })" @keydown.escape.window="sidebarOpen = false">

        <!-- Mobile Overlay -->
        <div x-show="sidebarOpen" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 bg-surface-950/50 backdrop-blur-sm lg:hidden"
             @click="sidebarOpen = false">
        </div>

        <!-- Sidebar -->
        <aside x-cloak
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-[264px] bg-surface-900 sidebar-glow transform transition-transform duration-300 ease-out will-change-transform lg:translate-x-0 lg:static lg:z-auto flex flex-col"
               role="navigation"
               aria-label="Main navigation">

            <!-- Brand -->
            <div class="flex items-center h-16 px-5 border-b border-white/[0.06]">
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/25 group-hover:shadow-primary-500/40 transition-shadow duration-300 overflow-hidden">
                        <img src="{{ asset('logo/logo coding.png') }}" alt="Logo" class="w-9 h-9 object-cover">
                    </div>
                    <div>
                        <span class="text-[15px] font-bold text-white tracking-tight">TALENT IT</span>
                        <p class="text-[9px] text-primary-300/50 font-medium tracking-[0.2em] uppercase">Build. Learn. Create.</p>
                    </div>
                </a>
            </div>

            <!-- User Card -->
            <div class="px-3 py-3 mt-3">
                <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-white/[0.04] border border-white/[0.06] hover:bg-white/[0.06] transition-colors duration-200">
                    <div class="relative flex-shrink-0">
                        @if($user->avatar)
                            <img src="{{ (new \App\Services\FileStorageService)->getPublicUrl($user->avatar) }}" alt="{{ $user->name }}" class="w-9 h-9 rounded-lg object-cover ring-2 ring-primary-500/30">
                        @else
                            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-purple-600 rounded-lg flex items-center justify-center ring-2 ring-primary-500/30">
                                <span class="text-white font-bold text-xs">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                        <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 bg-emerald-400 rounded-full border-2 border-surface-900"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-[13px] font-semibold text-white truncate leading-tight">{{ $user->name }}</p>
                        <p class="text-[11px] text-primary-300/60 font-medium">{{ $roleName }}</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto px-3 py-3 space-y-0.5">
                <p class="text-[10px] font-semibold text-white/20 uppercase tracking-[0.15em] px-3 mb-2">Menu</p>
                @foreach($menus as $menu)
                    @php
                        $menuUrl = $menu->route_name ? route($menu->route_name) : $menu->url;
                        $isActive = $menu->route_name ? request()->routeIs($menu->route_name) : request()->is(ltrim($menu->url, '/'));
                    @endphp
                    <a href="{{ $menuUrl }}"
                       class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium transition-all duration-200
                              {{ $isActive
                                  ? 'nav-active text-white'
                                  : 'text-white/40 hover:text-white/80 hover:bg-white/[0.04]' }}">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center transition-all duration-200
                                    {{ $isActive
                                        ? 'bg-primary-500/20 text-primary-300'
                                        : 'bg-white/[0.04] text-white/30 group-hover:text-primary-300 group-hover:bg-primary-500/10' }}">
                            <i data-lucide="{{ $menu->icon }}" class="w-[18px] h-[18px]"></i>
                        </div>
                        <span>{{ $menu->name }}</span>
                        @if($isActive)
                            <div class="ml-auto w-1.5 h-1.5 rounded-full bg-primary-400 badge-glow"></div>
                        @endif
                    </a>
                @endforeach
            </nav>

            <!-- Logout -->
            <div class="p-3 border-t border-white/[0.06]">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="group w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium text-white/40 hover:text-red-400 hover:bg-red-500/10 transition-all duration-200">
                        <div class="w-8 h-8 rounded-lg bg-white/[0.04] flex items-center justify-center group-hover:bg-red-500/10 transition-colors duration-200">
                            <i data-lucide="log-out" class="w-[18px] h-[18px]"></i>
                        </div>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen min-w-0">

            <!-- Top Bar -->
            <header class="sticky top-0 z-30 bg-white/70 backdrop-blur-xl border-b border-gray-200/50">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                    <!-- Left -->
                    <div class="flex items-center gap-3">
                        <button @click="sidebarOpen = !sidebarOpen"
                                class="lg:hidden p-2 rounded-xl text-surface-500 hover:bg-surface-100 transition-colors"
                                :aria-expanded="sidebarOpen"
                                aria-label="Toggle navigation menu">
                            <i data-lucide="menu" class="w-5 h-5"></i>
                        </button>
                        <div class="hidden sm:block">
                            <h2 class="text-[15px] font-semibold text-surface-800">@yield('title', 'Dashboard')</h2>
                        </div>
                    </div>

                    <!-- Right -->
                    <div class="flex items-center gap-2">
                        <!-- Chat -->
                        <div class="relative">
                            <button @click="window.dispatchEvent(new CustomEvent('toggle-chat'))"
                                    class="chat-toggle-trigger relative p-2.5 rounded-xl text-surface-400 hover:bg-surface-100 hover:text-surface-600 transition-all duration-200"
                                    aria-label="Open chat">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
                                <span id="chat-unread-badge"
                                      class="absolute top-1.5 right-1.5 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center badge-glow"
                                      style="display:none"></span>
                            </button>
                        </div>

                        <!-- Notifications -->
                        <div x-data="{ open: false, notifUnreadCount: {{ $unreadCount }} }"
                             @notifications-marked-read.window="notifUnreadCount = 0"
                             class="relative">
                            <button @click="open = !open"
                                    class="relative p-2.5 rounded-xl text-surface-400 hover:bg-surface-100 hover:text-surface-600 transition-all duration-200">
                                <i data-lucide="bell" class="w-[18px] h-[18px]"></i>
                                <span x-show="notifUnreadCount > 0"
                                      class="absolute top-1.5 right-1.5 w-4 h-4 bg-red-500 text-white text-[9px] font-bold rounded-full flex items-center justify-center badge-glow"
                                      x-text="notifUnreadCount > 9 ? '9+' : notifUnreadCount"></span>
                            </button>
                            <div x-show="open" x-cloak @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="fixed sm:absolute right-2 sm:right-0 sm:mt-2 top-16 sm:top-auto bg-white rounded-2xl shadow-xl border border-gray-200/60 overflow-hidden z-50 w-[calc(100vw-1rem)] sm:w-[calc(100vw-2rem)] max-w-[380px]">
                                <div class="px-4 py-3 border-b border-surface-100 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-[13px] font-semibold text-surface-900">Notifications</h3>
                                        <span x-show="notifUnreadCount > 0"
                                              class="text-[10px] font-bold text-primary-600 bg-primary-100 px-1.5 py-0.5 rounded-full"
                                              x-text="notifUnreadCount"></span>
                                    </div>
                                    <button x-show="notifUnreadCount > 0"
                                            @click="markAllRead()"
                                            class="text-[11px] text-primary-600 hover:text-primary-800 font-semibold transition-colors">
                                        Mark all read
                                    </button>
                                </div>
                                <div class="max-h-80 sm:max-h-96 overflow-y-auto">
                                    @if(count($notifications) > 0)
                                        @foreach($notifications->take(8) as $notification)
                                            @php
                                                $notifUrl = $notifUrls[$notification->id] ?? null;
                                                $notifIcon = \App\Services\NotificationService::getIcon($notification->type);
                                                $notifIconColor = \App\Services\NotificationService::getIconColor($notification->type);
                                                $readRoute = !$notification->read_at ? route('notifications.read', $notification) : null;
                                            @endphp
                                            <div class="px-4 py-3 transition-colors border-b border-surface-50 last:border-0
                                                        {{ !$notification->read_at ? 'bg-primary-50/20 hover:bg-primary-50/30' : 'hover:bg-surface-50/80' }}"
                                                 x-data="{ isRead: {{ $notification->read_at ? 'true' : 'false' }} }"
                                                 @notifications-marked-read.window="isRead = true">
                                                <div class="flex items-start gap-3">
                                                    <div class="w-8 h-8 {{ $notifIconColor }} rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5">
                                                        <i data-lucide="{{ $notifIcon }}" class="w-4 h-4"></i>
                                                    </div>
                                                    <div class="flex-1 min-w-0">
                                                        @if($notifUrl)
                                                            <a href="{{ $notifUrl }}"
                                                               @if($readRoute)
                                                                   @click.prevent="if(!isRead) { markAsRead('{{ $readRoute }}').then(() => { isRead = true; notifUnreadCount = Math.max(0, notifUnreadCount - 1); }); } window.location.href = '{{ $notifUrl }}';"
                                                               @endif
                                                               class="block group">
                                                                <div class="flex items-center gap-1.5">
                                                                    <p class="text-[13px] text-surface-800 font-medium group-hover:text-primary-600 transition-colors leading-snug">{{ $notification->title }}</p>
                                                                    @if(!$notification->read_at)
                                                                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full flex-shrink-0"></span>
                                                                    @endif
                                                                </div>
                                                                <p class="text-[11px] text-surface-500 mt-0.5 line-clamp-2 leading-relaxed">{{ $notification->message }}</p>
                                                            </a>
                                                        @else
                                                            @if($readRoute)
                                                                <button @click="if(!isRead) { markAsRead('{{ $readRoute }}').then(() => { isRead = true; notifUnreadCount = Math.max(0, notifUnreadCount - 1); }); }" class="text-left w-full">
                                                            @endif
                                                                <div class="flex items-center gap-1.5">
                                                                    <p class="text-[13px] text-surface-800 font-medium leading-snug">{{ $notification->title }}</p>
                                                                    @if(!$notification->read_at)
                                                                        <span class="w-1.5 h-1.5 bg-primary-500 rounded-full flex-shrink-0"></span>
                                                                    @endif
                                                                </div>
                                                                <p class="text-[11px] text-surface-500 mt-0.5 line-clamp-2 leading-relaxed">{{ $notification->message }}</p>
                                                            @if($readRoute)
                                                                </button>
                                                            @endif
                                                        @endif
                                                        <p class="text-[10px] text-surface-400 mt-1.5">{{ $notification->created_at?->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="px-4 py-10 text-center">
                                            <div class="w-12 h-12 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                                <i data-lucide="bell-off" class="w-6 h-6 text-surface-300"></i>
                                            </div>
                                            <p class="text-[13px] text-surface-500 font-medium">No notifications</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="px-4 py-2.5 border-t border-surface-100 text-center">
                                    <a href="{{ route('notifications.index') }}" class="text-[11px] text-primary-600 hover:text-primary-800 font-semibold transition-colors">
                                        View all notifications
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- User Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                    class="flex items-center gap-2.5 p-1.5 pr-3 rounded-xl hover:bg-surface-100 transition-all duration-200">
                                <div class="w-8 h-8 bg-gradient-to-br from-primary-500 to-purple-600 rounded-lg flex items-center justify-center shadow-sm">
                                    <span class="text-white font-bold text-xs">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                                <span class="hidden sm:block text-[13px] font-medium text-surface-700">{{ $user->name }}</span>
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-surface-400"></i>
                            </button>
                            <div x-show="open" x-cloak @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="fixed sm:absolute right-2 sm:right-0 sm:mt-2 top-16 sm:top-auto w-56 bg-white rounded-2xl shadow-xl border border-gray-200/60 overflow-hidden z-50">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-[13px] font-semibold text-surface-800">{{ $user->name }}</p>
                                    <p class="text-[11px] text-surface-500">{{ $user->email }}</p>
                                </div>
                                <div class="py-1">
                                    <a href="{{ route('profile.edit') }}"
                                       class="flex items-center gap-3 px-4 py-2.5 text-[13px] text-surface-600 hover:bg-surface-50 transition-colors">
                                        <i data-lucide="user" class="w-4 h-4 text-surface-400"></i>
                                        <span>Profil</span>
                                    </a>
                                    @if($user->hasPermissionTo('settings.view'))
                                        <a href="{{ route('admin.settings.index') }}"
                                           class="flex items-center gap-3 px-4 py-2.5 text-[13px] text-surface-600 hover:bg-surface-50 transition-colors">
                                            <i data-lucide="settings" class="w-4 h-4 text-surface-400"></i>
                                            <span>Pengaturan</span>
                                        </a>
                                    @endif
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                                class="w-full flex items-center gap-3 px-4 py-2.5 text-[13px] text-red-600 hover:bg-red-50 transition-colors">
                                            <i data-lucide="log-out" class="w-4 h-4"></i>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success') || session('error') || session('warning') || session('info'))
                <div class="px-4 sm:px-6 lg:px-8 pt-4">
                    @if(session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition x-cloak
                             class="mb-4 p-3.5 bg-emerald-50 border border-emerald-200/60 rounded-xl flex items-center justify-between shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                                </div>
                                <p class="text-[13px] text-emerald-700 font-medium">{{ session('success') }}</p>
                            </div>
                            <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 p-1 rounded-lg hover:bg-emerald-100 transition-colors">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition x-cloak
                             class="mb-4 p-3.5 bg-red-50 border border-red-200/60 rounded-xl flex items-center justify-between shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                                </div>
                                <p class="text-[13px] text-red-700 font-medium">{{ session('error') }}</p>
                            </div>
                            <button @click="show = false" class="text-red-400 hover:text-red-600 p-1 rounded-lg hover:bg-red-100 transition-colors">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif
                    @if(session('warning'))
                        <div x-data="{ show: true }" x-show="show" x-transition x-cloak
                             class="mb-4 p-3.5 bg-amber-50 border border-amber-200/60 rounded-xl flex items-center justify-between shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
                                </div>
                                <p class="text-[13px] text-amber-700 font-medium">{{ session('warning') }}</p>
                            </div>
                            <button @click="show = false" class="text-amber-400 hover:text-amber-600 p-1 rounded-lg hover:bg-amber-100 transition-colors">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif
                    @if(session('info'))
                        <div x-data="{ show: true }" x-show="show" x-transition x-cloak
                             class="mb-4 p-3.5 bg-sky-50 border border-sky-200/60 rounded-xl flex items-center justify-between shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-sky-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="info" class="w-4 h-4 text-sky-600"></i>
                                </div>
                                <p class="text-[13px] text-sky-700 font-medium">{{ session('info') }}</p>
                            </div>
                            <button @click="show = false" class="text-sky-400 hover:text-sky-600 p-1 rounded-lg hover:bg-sky-100 transition-colors">
                                <i data-lucide="x" class="w-4 h-4"></i>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1">
                <div class="px-4 sm:px-6 lg:px-8 py-6">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Restored from bfcache (Back/Forward after logout) — revalidate so the
        // auth middleware redirects to the login page instead of showing stale content.
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) location.reload();
        });

        function markAsRead(url) {
            return fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).catch(() => ({}));
        }

        function markAllRead() {
            fetch('{{ route("notifications.markAllRead") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            }).then(r => r.json()).then(d => {
                if (d.success) {
                    window.dispatchEvent(new CustomEvent('notifications-marked-read', { detail: { count: d.count } }));
                }
            }).catch(() => {});
        }
    </script>

    @push('scripts')
    <script>
    function floatingChat() {
        return {
            isOpen: false,
            conversations: [],
            messages: [],
            activeConversation: null,
            currentUserId: {{ auth()->id() ?? 'null' }},
            messageText: '',
            sendError: null,
            sending: false,
            loadingConversations: false,
            loadingMessages: false,
            showNewChat: false,
            searchQuery: '',
            searchResults: [],
            newMessageCount: 0,
            pollTimer: null,
            listPollTimer: null,
            unreadPollTimer: null,
            lastMessageId: null,
            totalUnread: 0,
            isMobile: window.innerWidth < 640,

            init() {
                window.addEventListener('resize', () => {
                    this.isMobile = window.innerWidth < 640;
                });
                window.addEventListener('toggle-chat', () => {
                    this.toggleChat();
                });
                // Defer network requests to avoid blocking main thread on page load
                const deferWork = () => {
                    this.loadUnreadCount();
                    this.startBadgePolling();
                };
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(deferWork, { timeout: 2000 });
                } else {
                    setTimeout(deferWork, 200);
                }
            },

            startBadgePolling() {
                setInterval(() => {
                    this.loadUnreadCount().then(() => {
                        var badge = document.getElementById('chat-unread-badge');
                        if (!badge) return;
                        if (this.totalUnread > 0) {
                            badge.style.display = 'flex';
                            badge.textContent = this.totalUnread > 9 ? '9+' : this.totalUnread;
                        } else {
                            badge.style.display = 'none';
                        }
                    });
                }, 10000);
            },

            toggleChat() {
                this.isOpen = !this.isOpen;
                if (this.isOpen) {
                    this.loadConversations();
                    this.startListPolling();
                } else {
                    this.stopListPolling();
                }
            },

            async loadConversations() {
                this.loadingConversations = true;
                try {
                    const res = await fetch('{{ route("chat.conversations") }}', {
                        headers: { 'Accept': 'application/json' }
                    });
                    this.conversations = await res.json();
                } catch (e) { console.error(e); }
                this.loadingConversations = false;
            },

            async loadUnreadCount() {
                try {
                    const res = await fetch('{{ route("chat.unread-count") }}', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.totalUnread = data.count;
                    window.__chatUnread = data.count;
                } catch (e) {}
            },

            async openConversation(conv) {
                this.activeConversation = conv;
                this.messages = [];
                this.newMessageCount = 0;
                this.sendError = null;
                this.loadingMessages = true;
                this.showNewChat = false;
                this.searchQuery = '';
                this.searchResults = [];
                this.stopListPolling();
                try {
                    const res = await fetch('{{ route("chat.messages.index", "__ID__") }}'.replace('__ID__', conv.id), {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.messages = data.messages;
                    if (this.messages.length > 0) {
                        this.lastMessageId = this.messages[this.messages.length - 1].id;
                    }
                    this.$nextTick(() => this.scrollToBottom());
                    await this.markAsRead(conv.id);
                    conv.unread_count = 0;
                    this.loadUnreadCount();
                    this.startPolling();
                } catch (e) { console.error(e); }
                this.loadingMessages = false;
            },

            startPolling() {
                this.stopPolling();
                this.pollTimer = setInterval(() => this.pollNewMessages(), 3000);
            },

            stopPolling() {
                if (this.pollTimer) { clearInterval(this.pollTimer); this.pollTimer = null; }
            },

            startListPolling() {
                this.stopListPolling();
                this.listPollTimer = setInterval(() => this.pollConversations(), 5000);
            },

            stopListPolling() {
                if (this.listPollTimer) { clearInterval(this.listPollTimer); this.listPollTimer = null; }
            },

            async pollConversations() {
                if (!this.isOpen || this.activeConversation) return;
                try {
                    const res = await fetch('{{ route("chat.conversations") }}', {
                        headers: { 'Accept': 'application/json' }
                    });
                    const updated = await res.json();
                    this.conversations = updated;
                } catch (e) {}
            },

            async pollNewMessages() {
                if (!this.activeConversation) return;
                try {
                    const url = '{{ route("chat.messages.index", "__ID__") }}'.replace('__ID__', this.activeConversation.id) + (this.lastMessageId ? '?cursor=' + this.lastMessageId : '');
                    const res = await fetch(url, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    const incoming = data.messages;
                    if (incoming.length > 0) {
                        const isAtBottom = this.isAtBottom();
                        this.messages = [...this.messages, ...incoming];
                        this.lastMessageId = incoming[incoming.length - 1].id;
                        if (isAtBottom) {
                            this.$nextTick(() => this.scrollToBottom());
                        } else {
                            this.newMessageCount += incoming.filter(m => m.user_id !== this.currentUserId).length;
                        }
                    }
                } catch (e) {}
            },

            async markAsRead(convId) {
                try {
                    await fetch('{{ route("chat.messages.markAsRead", "__ID__") }}'.replace('__ID__', convId), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });
                } catch (e) {}
            },

            async sendMessage() {
                if (!this.messageText.trim() || this.sending) return;
                this.sending = true;
                this.sendError = null;
                const formData = new FormData();
                formData.append('body', this.messageText.trim());
                try {
                    const res = await fetch('{{ route("chat.messages.store", "__ID__") }}'.replace('__ID__', this.activeConversation.id), {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.sendError = (data.errors && Object.values(data.errors).flat()[0])
                            || data.message
                            || 'Gagal mengirim pesan.';
                        return;
                    }
                    if (data.message) {
                        this.messages.push(data.message);
                        this.lastMessageId = data.message.id;
                        this.messageText = '';
                        this.activeConversation.last_message = data.message.body || 'Pesan';
                        this.activeConversation.last_message_time = 'Baru saja';
                        this.$nextTick(() => this.scrollToBottom());
                        await this.markAsRead(this.activeConversation.id);
                    }
                } catch (e) {
                    console.error(e);
                    this.sendError = 'Gagal mengirim pesan. Periksa koneksi Anda.';
                }
                this.sending = false;
            },

            async deleteMessage(msg) {
                if (!confirm('Hapus pesan ini?')) return;
                try {
                    await fetch('{{ route("chat.messages.destroy", "__ID__") }}'.replace('__ID__', msg.id), {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    });
                    this.messages = this.messages.filter(m => m.id !== msg.id);
                } catch (e) {}
            },

            async searchUsers() {
                if (this.searchQuery.length < 2) { this.searchResults = []; return; }
                try {
                    const res = await fetch('{{ route("chat.search-users") }}?q=' + encodeURIComponent(this.searchQuery), {
                        headers: { 'Accept': 'application/json' }
                    });
                    this.searchResults = await res.json();
                } catch (e) {}
            },

            async startConversation(user) {
                try {
                    const res = await fetch('{{ route("chat.conversations.store") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ user_id: user.id })
                    });
                    const data = await res.json();
                    await this.loadConversations();
                    const conv = this.conversations.find(c => c.id === data.conversation_id);
                    if (conv) this.openConversation(conv);
                    this.showNewChat = false;
                    this.searchQuery = '';
                    this.searchResults = [];
                } catch (e) {}
            },

            goBack() {
                this.stopPolling();
                this.activeConversation = null;
                this.messages = [];
                this.newMessageCount = 0;
                this.lastMessageId = null;
                this.loadConversations();
                this.startListPolling();
            },

            scrollToBottom() {
                const el = this.$refs.messagesContainer;
                if (el) el.scrollTop = el.scrollHeight;
            },

            isAtBottom() {
                const el = this.$refs.messagesContainer;
                if (!el) return true;
                return el.scrollHeight - el.scrollTop - el.clientHeight < 50;
            },

            handleScroll() { if (this.isAtBottom()) this.newMessageCount = 0; },

            autoResize(textarea) {
                textarea.style.height = 'auto';
                textarea.style.height = Math.min(textarea.scrollHeight, 100) + 'px';
            },

            formatTime(isoString) {
                if (!isoString) return '';
                const d = new Date(isoString);
                const now = new Date();
                const diffMs = now - d;
                const diffMin = Math.floor(diffMs / 60000);
                if (diffMin < 1) return 'Baru';
                if (diffMin < 60) return diffMin + 'm';
                const diffH = Math.floor(diffMin / 60);
                if (diffH < 24) return diffH + 'j';
                return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
            },

            formatDate(isoString) {
                if (!isoString) return '';
                const d = new Date(isoString);
                const now = new Date();
                const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                const msgDate = new Date(d.getFullYear(), d.getMonth(), d.getDate());
                const diffDays = Math.floor((today - msgDate) / 86400000);
                if (diffDays === 0) return 'Hari ini';
                if (diffDays === 1) return 'Kemarin';
                return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            },

            getRoleBgColor(role) {
                switch (role) {
                    case 'Admin': return 'bg-gradient-to-br from-red-500 to-rose-600';
                    case 'Guru': return 'bg-gradient-to-br from-indigo-500 to-purple-600';
                    case 'Siswa': return 'bg-gradient-to-br from-emerald-500 to-teal-600';
                    default: return 'bg-gradient-to-br from-gray-500 to-gray-600';
                }
            }
        }
    }
    </script>
    @endpush

    @stack('scripts')

    <!-- PWA: Install Banner (Android) + iOS Guide + Offline Indicator -->
    @auth
    <div x-data="pwaBanner()" x-cloak>
        <!-- Offline Toast -->
        <div x-show="!isOnline" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
             class="fixed bottom-20 sm:bottom-6 left-1/2 -translate-x-1/2 z-[60] px-4 py-2.5 bg-surface-900 text-white text-[13px] font-medium rounded-xl shadow-xl border border-white/10 flex items-center gap-2">
            <span class="w-2 h-2 bg-amber-400 rounded-full animate-pulse"></span>
            You are offline. Some features may be unavailable.
        </div>

        <!-- Android Install Banner -->
        <div x-show="showInstallBanner && !dismissed" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
             class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-6 sm:bottom-6 sm:w-[340px] z-[60] bg-surface-900 text-white rounded-2xl shadow-2xl border border-white/10 overflow-hidden">
            <div class="p-4 flex items-start gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                    <img src="/icons/icon-192.png" alt="" class="w-6 h-6 rounded-lg">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-semibold text-white">Install Talent IT</p>
                    <p class="text-[11px] text-white/50 mt-0.5">Access Talent IT faster from your home screen</p>
                </div>
                <button @click="dismissed = true; localStorage.setItem('pwa-dismissed', '1')"
                        class="p-1 text-white/30 hover:text-white/60 transition-colors rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="px-4 pb-4 flex gap-2">
                <button @click="installApp()" class="flex-1 py-2 bg-primary-600 hover:bg-primary-700 text-white text-[12px] font-semibold rounded-xl transition-colors">
                    Install
                </button>
                <button @click="dismissed = true; localStorage.setItem('pwa-dismissed', '1')"
                        class="px-4 py-2 bg-white/10 hover:bg-white/15 text-white/70 text-[12px] font-medium rounded-xl transition-colors">
                    Later
                </button>
            </div>
        </div>

        <!-- iOS Install Guide -->
        <div x-show="showIOSGuide && !dismissed" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-4"
             class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-6 sm:bottom-6 sm:w-[340px] z-[60] bg-surface-900 text-white rounded-2xl shadow-2xl border border-white/10 overflow-hidden">
            <div class="p-4 flex items-start gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-600 rounded-xl flex items-center justify-center flex-shrink-0">
                    <img src="/icons/icon-192.png" alt="" class="w-6 h-6 rounded-lg">
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[13px] font-semibold text-white">Add to Home Screen</p>
                    <p class="text-[11px] text-white/50 mt-0.5">Tap the Share button, then "Add to Home Screen"</p>
                </div>
                <button @click="dismissed = true; localStorage.setItem('pwa-ios-dismissed', '1')"
                        class="p-1 text-white/30 hover:text-white/60 transition-colors rounded-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
            <div class="px-4 pb-4">
                <button @click="dismissed = true; localStorage.setItem('pwa-ios-dismissed', '1')"
                        class="w-full py-2 bg-white/10 hover:bg-white/15 text-white/70 text-[12px] font-medium rounded-xl transition-colors">
                    Got it
                </button>
            </div>
        </div>
    </div>
    @endauth

    <!-- Chat Widget (body-level to escape sticky header stacking context) -->
    @auth
    <div x-data="floatingChat()" x-cloak>
        <x-chat-widget />
    </div>
    @endauth

    <script>
    function pwaBanner() {
        return {
            isOnline: window.__isOnline !== false,
            showInstallBanner: false,
            showIOSGuide: false,
            dismissed: false,
            init() {
                this.dismissed = localStorage.getItem('pwa-dismissed') === '1' ||
                                localStorage.getItem('pwa-ios-dismissed') === '1';
                if (this.dismissed) return;

                // iOS install guide
                if (window.__pwaIOS && !window.__pwaStandalone) {
                    this.showIOSGuide = true;
                    return;
                }

                // Android install banner
                window.addEventListener('pwa-installable', () => {
                    if (!window.__pwaStandalone && !this.dismissed) {
                        this.showInstallBanner = true;
                    }
                });

                // Offline indicator
                window.addEventListener('pwa-online', () => { this.isOnline = true; });
                window.addEventListener('pwa-offline', () => { this.isOnline = false; });
            },
            async installApp() {
                const accepted = await window.__pwaInstall();
                if (accepted) {
                    this.showInstallBanner = false;
                }
            }
        };
    }
    </script>
</body>
</html>
