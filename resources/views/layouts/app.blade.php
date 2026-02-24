<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ dark: $persist(false) }" x-bind:class="dark ? 'dark' : ''">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LiveLink') }} @hasSection('title') – @yield('title') @endif</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet" />
    <script>
        @php
            $broadcast = config('broadcasting.default') === 'reverb'
                ? config('broadcasting.connections.reverb')
                : config('broadcasting.connections.pusher');
            $opts = $broadcast['options'] ?? [];
        @endphp
        window.LIVELINK_ECHO = {
            key: '{{ $broadcast["key"] ?? "" }}',
            cluster: '{{ $opts["cluster"] ?? "mt1" }}',
            wsHost: '{{ $opts["host"] ?? "127.0.0.1" }}',
            wsPort: {{ $opts["port"] ?? 8080 }},
            wssPort: {{ $opts["port"] ?? 8080 }},
            forceTLS: {{ ($opts["scheme"] ?? "http") === "https" ? "true" : "false" }},
            authEndpoint: '{{ url("/broadcasting/auth") }}'
        };
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 dark:bg-zinc-900 text-gray-900 dark:text-gray-100 font-sans antialiased">
    <div class="min-h-screen">
        <nav class="sticky top-0 z-40 border-b border-gray-200 dark:border-zinc-700 bg-white/80 dark:bg-zinc-900/80 backdrop-blur">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-14 items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl font-bold text-indigo-600 dark:text-indigo-400">LiveLink</a>
                    <div class="flex items-center gap-2 sm:gap-4">
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">Feed</a>
                        <a href="{{ route('profile.show') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">Profile</a>

                        <div x-data="notificationDropdown()" class="relative">
                            <button @click="open = !open; open && fetchNotifications()" type="button" class="relative p-2 rounded-full text-gray-500 hover:bg-gray-100 dark:hover:bg-zinc-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                                <template x-if="unreadCount > 0">
                                    <span class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] font-medium text-white" x-text="unreadCount"></span>
                                </template>
                            </button>
                            <div x-show="open" x-transition @click.outside="open = false"
                                 class="absolute right-0 mt-2 w-80 rounded-lg border border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 shadow-lg py-1 max-h-96 overflow-auto">
                                <template x-if="loading"><div class="p-4 text-center text-sm text-gray-500">Loading...</div></template>
                                <template x-if="!loading && notifications.length === 0"><div class="p-4 text-center text-sm text-gray-500">No notifications</div></template>
                                <template x-for="n in notifications" :key="n.id">
                                    <a :href="notificationLink(n)" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-zinc-700 border-b border-gray-100 dark:border-zinc-700 last:border-0" :class="!n.read_at ? 'bg-indigo-50/50 dark:bg-indigo-900/20' : ''">
                                        <div class="flex gap-3">
                                            <img :src="n.data?.liker_avatar || n.data?.commenter_avatar || n.data?.follower_avatar || '#'" class="w-9 h-9 rounded-full object-cover" alt="">
                                            <div class="flex-1 min-w-0 text-sm">
                                                <p x-text="notificationText(n)"></p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5" x-text="formatTime(n.created_at)"></p>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                                <div class="p-2 border-t border-gray-100 dark:border-zinc-700">
                                    <button type="button" @click="markAllRead()" class="w-full text-center text-xs text-indigo-600 dark:text-indigo-400 hover:underline">Mark all as read</button>
                                </div>
                            </div>
                        </div>

                        <button type="button" @click="dark = !dark" class="p-2 rounded-full text-gray-500 hover:bg-gray-100 dark:hover:bg-zinc-800" aria-label="Toggle dark mode">
                            <span x-show="!dark"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg></span>
                            <span x-show="dark" x-cloak><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg></span>
                        </button>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-red-600 dark:hover:text-red-400">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 px-4 py-3" role="alert">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 px-4 py-3">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    <script>
        function notificationDropdown() {
            return {
                open: false,
                notifications: [],
                loading: false,
                unreadCount: {{ auth()->user()?->unreadNotifications()->count() ?? 0 }},
                fetchNotifications() {
                    this.loading = true;
                    fetch('{{ route("notifications.index") }}', { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                        .then(r => r.json())
                        .then(data => { this.notifications = data.notifications || []; this.loading = false; });
                },
                notificationText(n) {
                    const d = n.data || {};
                    if (d.type === 'post_liked') return (d.liker_name || 'Someone') + ' liked your post';
                    if (d.type === 'comment_created') return (d.commenter_name || 'Someone') + ' commented on your post';
                    if (d.type === 'user_followed') return (d.follower_name || 'Someone') + ' started following you';
                    return 'New notification';
                },
                notificationLink(n) {
                    const d = n.data || {};
                    if (d.post_id) return '{{ url("/feed") }}#post-' + d.post_id;
                    if (d.follower_id) return '{{ url("/u") }}/' + (d.follower_username || '');
                    return '{{ route("notifications.index") }}';
                },
                formatTime(dateStr) {
                    const d = new Date(dateStr);
                    const now = new Date();
                    const diff = (now - d) / 1000;
                    if (diff < 60) return 'Just now';
                    if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
                    if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
                    return d.toLocaleDateString();
                },
                markAllRead() {
                    fetch('{{ route("notifications.readAll") }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json' } })
                        .then(() => { this.unreadCount = 0; this.notifications.forEach(n => n.read_at = new Date().toISOString()); });
                }
            };
        }
    </script>
    @stack('scripts')
@stack('scripts-bottom')
</body>
</html>
