@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div x-data="{ unreadCount: {{ $unreadCount }}, markedAll: false }"
     @notifications-marked-read.window="unreadCount = 0; markedAll = true"
     x-init="$nextTick(() => lucide.createIcons())" class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative overflow-hidden bg-gradient-to-r from-primary-600 via-purple-600 to-pink-500 rounded-2xl p-6 sm:p-8 text-white">
        <div class="absolute inset-0 opacity-[0.04]">
            <div class="absolute top-0 right-0 w-72 h-72 bg-white rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-56 h-56 bg-white rounded-full translate-y-1/2 -translate-x-1/4"></div>
        </div>
        <div class="relative flex items-center justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Notifications</h1>
                <p class="text-white/50 mt-2 text-sm">
                    <span x-show="unreadCount > 0" x-text="'You have ' + unreadCount + ' unread notification' + (unreadCount > 1 ? 's' : '')"></span>
                    <span x-show="unreadCount === 0">All caught up!</span>
                </p>
            </div>
            <div class="hidden sm:block">
                <div class="w-14 h-14 bg-white/15 rounded-2xl flex items-center justify-center backdrop-blur-sm border border-white/15">
                    <i data-lucide="bell" class="w-7 h-7"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions Bar -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="stat-icon bg-primary-50 text-primary-600">
                <i data-lucide="bell" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="text-[13px] font-semibold text-surface-900">{{ $notifications->total() }} notifications</p>
                <p class="text-[11px] text-surface-500">
                    <span x-show="unreadCount > 0" x-text="unreadCount + ' unread'"></span>
                    <span x-show="unreadCount === 0">All read</span>
                </p>
            </div>
        </div>
        <button x-show="unreadCount > 0"
                @click="markAllRead()"
                class="btn-primary">
            <i data-lucide="check-check" class="w-4 h-4"></i>
            Mark all as read
        </button>
    </div>

    <!-- Notification List -->
    <div class="card rounded-2xl overflow-hidden">
        @forelse($notifications as $notification)
            @php
                $url = $notifUrls[$notification->id] ?? null;
                $icon = \App\Services\NotificationService::getIcon($notification->type);
                $iconColor = \App\Services\NotificationService::getIconColor($notification->type);
                $readRoute = !$notification->read_at ? route('notifications.read', $notification) : null;
            @endphp
            <div class="px-4 sm:px-6 py-4 border-b border-surface-100 last:border-0 transition-colors
                        {{ !$notification->read_at ? 'bg-primary-50/20' : 'hover:bg-surface-50/50' }}"
                 x-data="{ isRead: {{ $notification->read_at ? 'true' : 'false' }}, marked: false }"
                 @notifications-marked-read.window="isRead = true; marked = true">
                <div class="flex items-start gap-3 sm:gap-4">
                    <!-- Icon -->
                    <div class="w-9 h-9 sm:w-10 sm:h-10 {{ $iconColor }} rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                        <i data-lucide="{{ $icon }}" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                    </div>

                    <!-- Content -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="text-[13px] font-semibold text-surface-900">{{ $notification->title }}</p>
                                    @if(!$notification->read_at && !$notification->wasRecentlyCreated)
                                        <span class="w-2 h-2 bg-primary-500 rounded-full flex-shrink-0"></span>
                                    @endif
                                </div>
                                <p class="text-[13px] text-surface-600 mt-0.5">{{ $notification->message }}</p>
                                <p class="text-[11px] text-surface-400 mt-1.5">{{ $notification->created_at?->diffForHumans() }}</p>
                            </div>

                            <!-- Actions -->
                            <div class="flex items-center gap-2 shrink-0">
                                @if($readRoute && !$notification->wasRecentlyCreated)
                                    <button @click="
                                                if (!isRead) { markAsRead('{{ $readRoute }}').then(() => { isRead = true; marked = true; unreadCount = Math.max(0, unreadCount - 1); }); }
                                            "
                                            class="text-[11px] text-surface-400 hover:text-primary-600 transition-colors"
                                            x-show="!isRead && !marked">
                                        Mark read
                                    </button>
                                @endif
                                @if($url)
                                    <a href="{{ $url }}"
                                       @if($readRoute)
                                           @click.prevent="if (!isRead) { markAsRead('{{ $readRoute }}').then(() => { isRead = true; marked = true; unreadCount = Math.max(0, unreadCount - 1); window.location.href = '{{ $url }}'; }); } else { window.location.href = '{{ $url }}'; }"
                                       @endif
                                       class="inline-flex items-center px-3 py-1.5 bg-surface-100 text-surface-700 text-[11px] font-medium rounded-xl hover:bg-surface-200 transition-colors">
                                        <i data-lucide="external-link" class="w-3 h-3 mr-1"></i>
                                        View
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="px-6 py-16 text-center">
                <div class="w-16 h-16 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="bell-off" class="w-8 h-8 text-surface-400"></i>
                </div>
                <h3 class="text-[15px] font-semibold text-surface-900 mb-1">No notifications</h3>
                <p class="text-surface-500 text-[13px]">You're all caught up! New notifications will appear here.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($notifications->hasPages())
        <div class="card rounded-2xl p-4">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-[11px] text-surface-400">
                    Showing {{ $notifications->firstItem() }} to {{ $notifications->lastItem() }} of {{ $notifications->total() }} notifications
                </p>
                {{ $notifications->links('pagination::tailwind') }}
            </div>
        </div>
    @endif
</div>
@endsection
