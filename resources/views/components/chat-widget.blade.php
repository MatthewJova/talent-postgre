@if(auth()->check())
    <!-- Chat Popup -->
    <div x-show="isOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90 -translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90 -translate-y-2"
         @click.away="if(!isMobile && !justToggled) isOpen = false"
         class="bg-white shadow-2xl border border-gray-200/60 flex flex-col"
         :style="isMobile
             ? 'position:fixed;top:64px;left:0;right:0;bottom:0;width:100%;z-index:99999;border-radius:0;border-width:0'
             : 'position:fixed;top:80px;right:20px;width:min(380px,calc(100vw - 32px));height:min(560px,calc(100dvh - 96px));z-index:99999;border-radius:1rem;overflow:hidden'">

        <!-- Header -->
        <div class="px-4 py-3 bg-gradient-to-r from-primary-500 to-primary-700 text-white flex items-center justify-between flex-shrink-0">
            <template x-if="!activeConversation">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-white/15 rounded-lg flex items-center justify-center backdrop-blur-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold">Chat</h3>
                        <p class="text-[10px] text-white/60" x-text="conversations.length + ' percakapan'"></p>
                    </div>
                </div>
            </template>
            <template x-if="activeConversation">
                <div class="flex items-center gap-3">
                    <button @click="goBack()" class="p-1.5 rounded-lg hover:bg-white/15 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    </button>
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center"
                         :class="getRoleBgColor(activeConversation.user.role)">
                        <span class="text-white font-bold text-xs" x-text="activeConversation.user.name.charAt(0)"></span>
                    </div>
                    <div>
                        <p class="text-sm font-semibold" x-text="activeConversation.user.name"></p>
                        <p class="text-[10px] text-white/60" x-text="activeConversation.user.role"></p>
                    </div>
                </div>
            </template>
            <div class="flex items-center gap-1">
                <template x-if="!activeConversation">
                    <button @click="showNewChat = !showNewChat"
                            class="p-2 rounded-lg hover:bg-white/15 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                    </button>
                </template>
                <button @click="isOpen = false"
                        class="p-2 rounded-lg hover:bg-white/15 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- New Chat Search -->
        <div x-show="showNewChat" x-cloak class="px-4 py-3 border-b border-gray-100 bg-surface-50/80 flex-shrink-0">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-surface-400"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" x-model="searchQuery" @input.debounce.300ms="searchUsers()"
                       placeholder="Cari nama atau kode..."
                       class="w-full pl-9 pr-4 py-2.5 text-[13px] bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500/30 focus:border-primary-400 transition-all">
            </div>
            <div x-show="searchResults.length > 0" class="mt-2 max-h-40 overflow-y-auto border border-gray-200/60 rounded-xl">
                <template x-for="user in searchResults" :key="user.id">
                    <button @click="startConversation(user)"
                            class="w-full flex items-center gap-3 px-3 py-2.5 hover:bg-white transition-colors border-b border-gray-50 last:border-0">
                        <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                             :class="getRoleBgColor(user.role)">
                            <span class="text-white font-bold text-xs" x-text="user.name.charAt(0)"></span>
                        </div>
                        <div class="text-left min-w-0">
                            <p class="text-[13px] font-medium text-surface-800 truncate" x-text="user.name"></p>
                            <p class="text-[11px] text-surface-500" x-text="user.role"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        <!-- Conversation List -->
        <div x-show="!activeConversation" class="flex-1 min-h-0 overflow-y-auto">
            <template x-if="loadingConversations">
                <div class="p-8 text-center">
                    <div class="animate-spin w-6 h-6 border-2 border-primary-500 border-t-transparent rounded-full mx-auto"></div>
                </div>
            </template>
            <template x-if="!loadingConversations && conversations.length === 0 && !showNewChat">
                <div class="p-8 text-center">
                    <div class="w-14 h-14 bg-surface-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-7 h-7 text-surface-300"><path d="m3 21 1.9-5.7a8.5 8.5 0 1 1 3.8 3.8z"/></svg>
                    </div>
                    <p class="text-[13px] text-surface-500 font-medium">Belum ada percakapan</p>
                    <button @click="showNewChat = true" class="mt-2 text-[11px] text-primary-600 hover:text-primary-800 font-semibold transition-colors">
                        Mulai chat baru
                    </button>
                </div>
            </template>
            <template x-for="conv in conversations" :key="conv.id">
                <button @click="openConversation(conv)"
                        class="w-full flex items-center gap-3 px-4 py-3 hover:bg-surface-50/80 transition-colors border-b border-surface-50 last:border-0"
                        :class="activeConversation?.id === conv.id && 'bg-primary-50/30'">
                    <div class="relative flex-shrink-0">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-sm"
                             :class="getRoleBgColor(conv.user.role)">
                            <span class="text-white font-bold text-sm" x-text="conv.user.name.charAt(0)"></span>
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-emerald-400 rounded-full border-2 border-white"></div>
                    </div>
                    <div class="flex-1 min-w-0 text-left">
                        <div class="flex items-center justify-between">
                            <p class="text-[13px] font-semibold text-surface-800 truncate" x-text="conv.user.name"></p>
                            <span class="text-[10px] text-surface-400 flex-shrink-0 ml-2" x-text="conv.last_message_time"></span>
                        </div>
                        <div class="flex items-center justify-between mt-0.5">
                            <p class="text-[11px] text-surface-500 truncate" x-text="conv.last_message || 'Mulai percakapan...'"></p>
                            <template x-if="conv.unread_count > 0">
                                <span class="ml-2 flex-shrink-0 w-5 h-5 bg-primary-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center"
                                      x-text="conv.unread_count > 9 ? '9+' : conv.unread_count"></span>
                            </template>
                        </div>
                    </div>
                </button>
            </template>
        </div>

        <!-- Messages View -->
        <div x-show="activeConversation" class="flex-1 min-h-0 flex flex-col overflow-hidden">
            <div class="flex-1 min-h-0 overflow-y-auto px-4 py-3" x-ref="messagesContainer"
                 @scroll="handleScroll($event)">
                <template x-if="loadingMessages">
                    <div class="text-center py-6">
                        <div class="animate-spin w-5 h-5 border-2 border-primary-500 border-t-transparent rounded-full mx-auto"></div>
                    </div>
                </template>
                <template x-if="!loadingMessages && messages.length === 0">
                    <div class="text-center py-6">
                        <p class="text-[11px] text-surface-400">Belum ada pesan</p>
                    </div>
                </template>
                <div x-show="!loadingMessages && messages.length > 0" class="space-y-0.5">
                    <template x-for="(msg, index) in messages" :key="msg.id">
                        <div>
                            <!-- Date separator -->
                            <template x-if="index === 0 || formatDate(msg.created_at) !== formatDate(messages[index - 1]?.created_at)">
                                <div class="flex items-center justify-center my-3">
                                    <div class="bg-surface-100 rounded-full px-3 py-1">
                                        <p class="text-[10px] text-surface-500 font-medium" x-text="formatDate(msg.created_at)"></p>
                                    </div>
                                </div>
                            </template>
                            <!-- Message bubble -->
                            <div class="flex group mb-0.5"
                                 :class="msg.user_id === currentUserId ? 'justify-end' : 'justify-start'"
                                 :style="(index > 0 && messages[index-1]?.user_id === msg.user_id && formatDate(messages[index-1]?.created_at) === formatDate(msg.created_at)) ? 'margin-top: 2px' : 'margin-top: 10px'">
                                <!-- Avatar (only show for first message in a group) -->
                                <template x-if="msg.user_id !== currentUserId">
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 mr-2 mt-1 shadow-sm"
                                         :class="[
                                             getRoleBgColor(msg.user?.role || 'Siswa'),
                                             (index > 0 && messages[index-1]?.user_id === msg.user_id && formatDate(messages[index-1]?.created_at) === formatDate(msg.created_at)) ? 'invisible' : ''
                                         ]">
                                        <span class="text-white font-bold text-[10px]" x-text="(msg.user?.name || '?').charAt(0)"></span>
                                    </div>
                                </template>
                                <div class="max-w-[75%]">
                                    <!-- Sender name (only show for first message in a group) -->
                                    <template x-if="msg.user_id !== currentUserId">
                                        <p class="text-[10px] text-surface-500 mb-1 font-medium"
                                           x-show="index === 0 || messages[index-1]?.user_id !== msg.user_id || formatDate(messages[index-1]?.created_at) !== formatDate(msg.created_at)"
                                           x-text="msg.user?.name"></p>
                                    </template>
                                    <div class="rounded-2xl px-3 py-2"
                                         :class="msg.user_id === currentUserId
                                             ? 'bg-primary-600 text-white rounded-br-sm shadow-sm'
                                             : 'bg-surface-100 text-surface-800 rounded-bl-sm'">
                                        <template x-if="msg.message_type === 'image' && msg.attachment_path">
                                            <div>
                                                <a :href="'{{ url('chat/messages') }}/' + msg.id + '/attachment'"
                                                   target="_blank" class="block">
                                                    <img :src="'{{ url('storage') }}/' + msg.attachment_path"
                                                         alt="Image"
                                                         class="rounded-lg max-w-full max-h-40 object-cover cursor-pointer hover:opacity-90 transition-opacity">
                                                </a>
                                            </div>
                                        </template>
                                        <template x-if="msg.body">
                                            <p class="text-[13px] whitespace-pre-wrap break-words leading-relaxed" x-text="msg.body"></p>
                                        </template>
                                    </div>
                                    <!-- Timestamp (only show for last message in a group) -->
                                    <div class="flex items-center gap-1 mt-0.5"
                                         x-show="index === messages.length - 1 || messages[index+1]?.user_id !== msg.user_id || formatDate(messages[index+1]?.created_at) !== formatDate(msg.created_at)"
                                         :class="msg.user_id === currentUserId ? 'justify-end' : 'justify-start'">
                                        <p class="text-[10px] text-surface-400" x-text="formatTime(msg.created_at)"></p>
                                        <template x-if="msg.user_id === currentUserId">
                                            <button @click="deleteMessage(msg)"
                                                    class="p-0.5 rounded hover:bg-surface-200 transition-colors opacity-0 group-hover:opacity-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-3 h-3 text-surface-400 hover:text-red-500"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <!-- Spacer to ensure scroll works -->
                <div class="h-1"></div>
            </div>

            <!-- New messages indicator -->
            <div x-show="newMessageCount > 0" class="px-4 py-1.5 text-center">
                <button @click="scrollToBottom()"
                        class="text-[11px] text-primary-600 hover:text-primary-800 font-semibold bg-primary-50 px-3 py-1 rounded-full transition-colors">
                    <span x-text="newMessageCount + ' pesan baru'"></span>
                </button>
            </div>

            <!-- Image Preview -->
            <div x-show="imagePreview" x-cloak class="px-4 py-2 border-t border-gray-100 bg-surface-50/80">
                <div class="relative inline-block">
                    <img :src="imagePreview" class="h-16 rounded-xl object-cover border border-gray-200">
                    <button @click="removeImage()"
                            class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs hover:bg-red-600 transition-colors shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Message Input -->
            <div class="px-3 py-3 border-t border-gray-100 bg-white flex-shrink-0">
                <div class="flex items-end gap-2">
                    <label class="p-2 rounded-xl hover:bg-surface-100 transition-colors cursor-pointer text-surface-400 hover:text-primary-600 flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        <input type="file" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.xls,.xlsx,.zip,.rar" class="hidden" @change="handleImageSelect($event)">
                    </label>
                    <div class="flex-1 relative">
                        <textarea x-model="messageText"
                                  @keydown.enter.prevent="if(!$event.shiftKey) sendMessage()"
                                  placeholder="Ketik pesan..."
                                  rows="1"
                                  class="w-full px-3 py-2 text-[13px] bg-surface-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500/30 focus:border-primary-400 resize-none transition-all"
                                  x-ref="messageInput"
                                  @input="autoResize($event.target)"></textarea>
                    </div>
                    <button @click="sendMessage()"
                            :disabled="(!messageText.trim() && !imagePreview) || sending"
                            class="p-2 rounded-xl bg-primary-600 text-white hover:bg-primary-700 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed flex-shrink-0 shadow-sm hover:shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endif
