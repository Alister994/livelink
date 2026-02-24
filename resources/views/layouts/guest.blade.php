<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ dark: $persist(false) }" x-bind:class="dark ? 'dark' : ''">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'LiveLink') }} @hasSection('title') – @yield('title') @endif</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 dark:bg-zinc-900 text-gray-900 dark:text-gray-100 font-sans antialiased">
    <nav class="border-b border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-900">
        <div class="max-w-5xl mx-auto px-4 h-14 flex items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600 dark:text-indigo-400">LiveLink</a>
        </div>
    </nav>
    <main class="max-w-5xl mx-auto px-4 py-8">
        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 px-4 py-3">
                <ul class="list-disc list-inside text-sm">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
