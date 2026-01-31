<header class="bg-white shadow-md">
    <!-- Top bar -->
    <div class="bg-brand-secondary text-white">
        <div class="container mx-auto px-4 flex justify-between items-center text-sm py-1">
            <div>
                <span>திங்கள், 26 ஜனவரி, 2026</span>
                <span class="mx-2">|</span>
                <span>சென்னை: 30°C</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="hover:text-brand-accent">English</a>
            </div>
        </div>
    </div>

    <!-- Main header -->
    <div class="border-b">
        <div class="container mx-auto px-4 flex justify-between items-center py-4">
            <div class="flex items-center space-x-4">
                <div class="text-4xl font-bold font-serif text-brand-secondary">
                    <a href="{{ route('frontend.index') }}">சிகரம் News</a>
                </div>
                <a href="#" class="bg-red-600 text-white px-3 py-1 text-sm font-bold rounded-md flex items-center space-x-2 animate-pulse">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
                    </span>
                    <span>LIVE</span>
                </a>
            </div>
            <div class="flex items-center space-x-4">
                <button @click="searchOpen = !searchOpen" class="text-gray-600 hover:text-brand-accent">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
                @guest
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-700 hover:text-brand-accent">Login</a>
                @else
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button @click="open = !open" class="flex items-center space-x-2 text-sm font-semibold text-gray-700 hover:text-brand-accent">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                            <a href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                                @csrf
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="bg-white border-b">
        <div class="container mx-auto px-4">
            <div class="hidden md:flex justify-center items-center space-x-8 py-2">
                <a href="{{ route('frontend.tamil-nadu') }}" class="font-semibold text-gray-700 hover:text-brand-accent">தமிழ்நாடு</a>
                <a href="{{ route('frontend.india') }}" class="font-semibold text-gray-700 hover:text-brand-accent">இந்தியா</a>
                <a href="{{ route('frontend.world') }}" class="font-semibold text-gray-700 hover:text-brand-accent">உலகம்</a>
                <a href="{{ route('frontend.politics') }}" class="font-semibold text-gray-700 hover:text-brand-accent">அரசியல்</a>
                <a href="{{ route('frontend.cinema') }}" class="font-semibold text-gray-700 hover:text-brand-accent">சினிமா</a>
                <a href="{{ route('frontend.sports') }}" class="font-semibold text-gray-700 hover:text-brand-accent">விளையாட்டு</a>
                <a href="{{ route('frontend.technology') }}" class="font-semibold text-gray-700 hover:text-brand-accent">தொழில்நுட்பம்</a>
            </div>
        </div>
    </nav>

    <!-- Breaking News -->
    @if(isset($breakingNews) && $breakingNews->count() > 0)
        <div class="bg-red-600 text-white">
            <div class="container mx-auto px-4 py-2 flex items-center">
                <span class="font-bold text-sm mr-4 flex-shrink-0">BREAKING</span>
                <div class="overflow-hidden flex-grow">
                    <div class="marquee-container whitespace-nowrap">
                        @foreach($breakingNews as $news)
                            <a href="{{ $news->link }}" class="hover:underline mx-4 text-sm">{{ $news->title }}</a>
                        @endforeach
                    </div>
                </div>
                <div class="flex space-x-2">
                    <button class="text-white">&lt;</button>
                    <button class="text-white">&gt;</button>
                </div>
            </div>
        </div>
    @endif
</header>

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