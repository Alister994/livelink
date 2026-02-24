@extends('layouts.guest')

@section('title', 'Register')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6">Create your LiveLink account</h1>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password</label>
            <input type="password" name="password" id="password" required
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                   class="w-full rounded-lg border border-gray-300 dark:border-zinc-600 dark:bg-zinc-800 px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
        </div>
        <button type="submit" class="w-full py-2.5 px-4 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700">Register</button>
    </form>
    <p class="mt-4 text-center text-sm text-gray-600 dark:text-gray-400">
        <a href="{{ route('login') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Already have an account?</a>
        &middot;
        <a href="{{ route('google.redirect') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Sign up with Google</a>
    </p>
</div>
@endsection
