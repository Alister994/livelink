<div class="mb-6 rounded-xl border border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 overflow-hidden"
     :id="'post-' + post.id"
     x-data="postCard(post)"
     x-ref="postCard">
    <div class="p-4">
        <div class="flex items-center gap-3 mb-3">
            <a :href="'/u/' + (post.user?.username || (post.user?.name || '').replace(/\s/g, '_'))" class="flex-shrink-0">
                <img :src="post.user?.avatar_url" :alt="post.user?.name" class="w-10 h-10 rounded-full object-cover">
            </a>
            <div class="flex-1 min-w-0">
                <a :href="'/u/' + (post.user?.username || (post.user?.name || '').replace(/\s/g, '_'))" class="font-medium text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400" x-text="post.user?.name"></a>
                <p class="text-xs text-gray-500" x-text="formatDate(post.created_at)"></p>
            </div>
        </div>
        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap break-words" x-text="post.body"></p>
        <template x-if="post.images && post.images.length">
            <div class="mt-3 flex flex-wrap gap-2">
                <template x-for="img in post.images" :key="img.id">
                    <img :src="img.url" alt="" class="max-h-64 rounded-lg object-cover">
                </template>
            </div>
        </template>
        <div class="mt-4 flex items-center gap-6">
            <button type="button" @click="toggleLike()" class="flex items-center gap-1.5 text-sm" :class="liked ? 'text-red-500' : 'text-gray-500 hover:text-red-500'">
                <svg class="w-5 h-5" :class="liked ? 'fill-current' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" /></svg>
                <span x-text="likesCount"></span>
            </button>
            <span class="flex items-center gap-1.5 text-sm text-gray-500">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                <span x-text="commentsCount"></span> comments
            </span>
        </div>
    </div>
    <div class="border-t border-gray-100 dark:border-zinc-700 px-4 py-3 bg-gray-50 dark:bg-zinc-800/50">
        <button type="button" @click="commentOpen = !commentOpen" class="text-sm text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400">Add a comment</button>
        <form x-show="commentOpen" x-transition @submit.prevent="submitComment()" class="mt-2 flex gap-2">
            <input type="text" x-model="commentBody" placeholder="Write a comment..." class="flex-1 rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-3 py-2 text-sm" :disabled="commentLoading">
            <button type="submit" class="px-3 py-2 rounded-lg bg-indigo-600 text-white text-sm hover:bg-indigo-700" :disabled="!commentBody.trim() || commentLoading">Reply</button>
        </form>
    </div>
</div>
