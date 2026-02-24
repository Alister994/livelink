@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-6 mb-8">
        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-full object-cover border-4 border-indigo-100 dark:border-indigo-900">
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
            <p class="text-gray-500 dark:text-gray-400">@{{ $user->username() }}</p>
            @if($user->profile?->bio)
                <p class="mt-2 text-gray-700 dark:text-gray-300">{{ $user->profile->bio }}</p>
            @endif
            <div class="mt-4 flex gap-4 text-sm">
                <span class="text-gray-500"><strong class="text-gray-900 dark:text-white">{{ $user->posts->count() }}</strong> posts</span>
                <span class="text-gray-500"><strong class="text-gray-900 dark:text-white">{{ $user->followers_count ?? $user->followers->count() }}</strong> followers</span>
                <span class="text-gray-500"><strong class="text-gray-900 dark:text-white">{{ $user->following_count ?? $user->following->count() }}</strong> following</span>
            </div>
            @auth
                @if(auth()->id() !== $user->id)
                    @if($isFollowing)
                        <form method="POST" action="{{ route('unfollow', $user) }}" class="inline mt-4">@method('DELETE')@csrf
                            <button type="submit" class="px-4 py-2 rounded-lg font-medium border-2 border-gray-300 dark:border-zinc-600 text-gray-700 dark:text-gray-300 hover:border-red-500 hover:text-red-600">Unfollow</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('follow', $user) }}" class="inline mt-4">@csrf
                            <button type="submit" class="px-4 py-2 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700">Follow</button>
                        </form>
                    @endif
                @endif
            @endauth
        </div>
    </div>
    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Posts</h2>
    <div class="space-y-4">
        @forelse($user->posts as $post)
            <div class="rounded-xl border border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-4">
                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $post->body }}</p>
                @if($post->images->isNotEmpty())
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach($post->images as $img)
                            <img src="{{ $img->url() }}" alt="" class="max-h-40 rounded-lg object-cover">
                        @endforeach
                    </div>
                @endif
                <p class="mt-2 text-sm text-gray-500">{{ $post->likes_count }} likes · {{ $post->comments_count }} comments</p>
            </div>
        @empty
            <p class="text-gray-500">No posts yet.</p>
        @endforelse
    </div>
</div>
@endsection
