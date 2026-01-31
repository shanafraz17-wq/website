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
    <div id="app" x-data="{ searchOpen: false }" class="flex flex-col min-h-screen">
        @include('frontend.layouts.header')

        <main class="flex-grow py-8">
            @yield('content')
        </main>

        @include('frontend.layouts.footer')
    </div>

    @stack('scripts')
</body>
</html>