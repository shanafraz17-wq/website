<!DOCTYPE html>
<html lang="ta">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sigaram News')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-brand-background font-sans antialiased">
    <div id="app" class="flex flex-col min-h-screen">
        @include('frontend.layouts.header')

        <main class="flex-grow py-8">
            @yield('content')
        </main>

        @include('frontend.layouts.footer')
    </div>

    <!-- Search Overlay -->
    <div x-show="searchOpen" @keydown.escape.window="searchOpen = false" class="fixed inset-0 bg-black bg-opacity-75 z-50 flex items-start justify-center pt-16" x-cloak>
        <div class="relative bg-white rounded-lg w-full max-w-3xl p-8" @click.away="searchOpen = false">
            <h2 class="text-2xl font-bold mb-6 font-serif text-brand-secondary">Search News</h2>
            <form action="{{ route('frontend.search') }}" method="GET">
                <div class="flex items-center border-b-2 border-brand-accent pb-2">
                    <input type="text" name="query" class="w-full text-xl border-none focus:ring-0" placeholder="Type your search in Tamil or English..." autofocus>
                    <button type="submit" class="text-brand-accent">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>
            </form>
            <p class="text-sm text-gray-500 mt-2">Press Esc to close</p>
        </div>
    </div>
    @stack('scripts')
</body>
</html>