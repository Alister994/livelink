@extends('layouts.app')

@section('title', 'Feed')

@section('content')
<div class="lg:grid lg:grid-cols-3 lg:gap-8">
    <div class="lg:col-span-2">
        <div class="mb-6 rounded-xl border border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-4" x-data="createPostForm()">
            <form @submit.prevent="submit" class="space-y-3">
                <textarea x-model="body" name="body" rows="3" placeholder="What's on your mind?"
                          class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                          :disabled="loading"></textarea>
                <div class="flex items-center justify-between">
                    <label class="cursor-pointer text-sm text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400">
                        <input type="file" name="images[]" multiple accept="image/*" class="hidden" @change="files = $event.target.files">
                        Add image(s)
                    </label>
                    <button type="submit" class="px-4 py-2 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700 disabled:opacity-50" :disabled="loading || !body.trim()">
                        <span x-show="!loading">Post</span>
                        <span x-show="loading" x-cloak>Posting...</span>
                    </button>
                </div>
            </form>
        </div>

        <div id="feed" x-data="feed()" x-init="init()">
            <template x-for="post in posts" :key="post.id">
                @include('components.post-card')
            </template>
            <div x-show="loading" class="text-center py-8 text-gray-500">Loading...</div>
            <div x-show="!loading && hasMore" class="text-center py-6">
                <button type="button" @click="loadMore()" class="text-indigo-600 dark:text-indigo-400 hover:underline">Load more</button>
            </div>
            <div x-show="!loading && !hasMore && posts.length > 0" class="text-center py-6 text-sm text-gray-500">You're all caught up.</div>
        </div>
    </div>

    <aside class="mt-8 lg:mt-0">
        <div class="sticky top-24 rounded-xl border border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-4">
            <h2 class="font-semibold text-gray-900 dark:text-white mb-3">Trending</h2>
            <ul class="space-y-2" id="trending-list">
                @foreach($trending as $post)
                    <li class="flex items-center gap-2 text-sm">
                        <a href="{{ route('profile.user', $post->user->username()) }}" class="flex-shrink-0">
                            <img src="{{ $post->user->avatarUrl() }}" alt="" class="w-8 h-8 rounded-full object-cover">
                        </a>
                        <a href="#post-{{ $post->id }}" class="flex-1 min-w-0 truncate text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">
                            {{ Str::limit($post->body, 40) }}
                        </a>
                        <span class="text-gray-500 text-xs">{{ $post->likes_count }} likes</span>
                    </li>
                @endforeach
            </ul>
            @if($trending->isEmpty())
                <p class="text-sm text-gray-500">No trending posts yet.</p>
            @endif
        </div>
    </aside>
</div>

@push('scripts')
<script>
function postCard(initialPost) {
    const postId = initialPost.id;
    return {
        post: initialPost,
        liked: false,
        likesCount: initialPost.likes_count ?? 0,
        commentsCount: initialPost.comments_count ?? 0,
        commentOpen: false,
        commentBody: '',
        commentLoading: false,
        formatDate(iso) {
            if (!iso) return '';
            const d = new Date(iso);
            const now = new Date();
            const diff = (now - d) / 1000;
            if (diff < 60) return 'Just now';
            if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
            if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
            return d.toLocaleDateString();
        },
        async toggleLike() {
            const r = await fetch('/posts/' + postId + '/like', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
            const data = await r.json();
            this.liked = data.liked;
            this.likesCount = data.likes_count ?? this.likesCount;
        },
        updateCommentsCount(count) { this.commentsCount = count; },
        addComment(comment) { this.commentsCount = (this.commentsCount || 0) + 1; },
        async submitComment() {
            if (!this.commentBody.trim() || this.commentLoading) return;
            this.commentLoading = true;
            const r = await fetch('/posts/' + postId + '/comments', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }, body: JSON.stringify({ body: this.commentBody }) });
            const data = await r.json();
            if (data.comments_count !== undefined) this.commentsCount = data.comments_count;
            this.commentBody = ''; this.commentOpen = false;
            this.commentLoading = false;
        },
        init() {
            const self = this;
            if (typeof Echo !== 'undefined') {
                Echo.private('post.' + postId).listen('.like.updated', (e) => { self.likesCount = e.likes_count ?? self.likesCount; });
                Echo.private('post.' + postId).listen('.comment.created', (e) => { if (e.comments_count !== undefined) self.commentsCount = e.comments_count; });
            }
        }
    };
}
function createPostForm() {
    return {
        body: '',
        files: null,
        loading: false,
        async submit() {
            if (!this.body.trim() || this.loading) return;
            this.loading = true;
            const formData = new FormData();
            formData.append('body', this.body);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            if (this.files) for (let i = 0; i < this.files.length; i++) formData.append('images[]', this.files[i]);
            try {
                const r = await fetch('{{ route("posts.store") }}', { method: 'POST', body: formData, headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
                const data = await r.json();
                if (data.post && window.feedComponent) window.feedComponent.prependPost(data.post);
                this.body = ''; this.files = null; document.querySelector('input[name="images[]"]').value = '';
            } catch (e) { alert('Failed to post'); }
            this.loading = false;
        }
    };
}
function feed() {
    return {
        posts: @json($postsJson),
        nextPageUrl: '{{ $nextPageUrl }}',
        loading: false,
        hasMore: !!'{{ $nextPageUrl }}',
        feedComponent: null,
        init() {
            this.feedComponent = this;
            window.feedComponent = this;
            this.subscribeEcho();
        },
        prependPost(post) {
            this.posts.unshift(post);
        },
        async loadMore() {
            if (!this.nextPageUrl || this.loading) return;
            this.loading = true;
            const r = await fetch(this.nextPageUrl, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } });
            const data = await r.json();
            this.posts.push(...(data.posts || []));
            this.nextPageUrl = data.next_page_url || null;
            this.hasMore = !!this.nextPageUrl;
            this.loading = false;
        },
        subscribeEcho() {
            if (typeof Echo === 'undefined') return;
            Echo.private('user.{{ auth()->id() }}').listen('.post.created', (e) => {
                if (e.post && !this.posts.find(p => p.id === e.post.id)) this.posts.unshift(e.post);
            });
        }
    };
}
</script>
@endpush
@endsection
