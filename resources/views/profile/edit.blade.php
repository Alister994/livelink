@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6">Edit profile</h1>
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="flex items-center gap-4">
            <img id="avatar-preview" src="{{ $user->avatarUrl() }}" alt="" class="w-20 h-20 rounded-full object-cover border-2 border-gray-200 dark:border-zinc-600">
            <div>
                <label for="avatar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Avatar</label>
                <input type="file" name="avatar" id="avatar" accept="image/*" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900/30 dark:file:text-indigo-300">
            </div>
        </div>
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Username</label>
            <input type="text" name="username" id="username" value="{{ old('username', $user->profile?->username) }}" required
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label for="bio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Bio</label>
            <textarea name="bio" id="bio" rows="3" class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">{{ old('bio', $user->profile?->bio) }}</textarea>
        </div>
        <div>
            <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Website</label>
            <input type="url" name="website" id="website" value="{{ old('website', $user->profile?->website) }}"
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Location</label>
            <input type="text" name="location" id="location" value="{{ old('location', $user->profile?->location) }}"
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <button type="submit" class="w-full py-2.5 px-4 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700">Save</button>
    </form>
</div>
@endsection
