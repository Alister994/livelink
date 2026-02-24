@extends('layouts.guest')

@section('title', 'Log in')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6">Log in to LiveLink</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
            <input type="password" name="password" id="password" required
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div class="flex items-center">
            <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            <label for="remember" class="ml-2 text-sm text-gray-600 dark:text-gray-400">Remember me</label>
        </div>
        <button type="submit" class="w-full py-2.5 px-4 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700">Log in</button>
    </form>
    <p class="mt-4 text-center text-sm text-gray-600 dark:text-gray-400">
        <a href="{{ route('register') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Create an account</a>
        &middot;
        <a href="{{ route('google.redirect') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Log in with Google</a>
    </p>
</div>
@endsection
