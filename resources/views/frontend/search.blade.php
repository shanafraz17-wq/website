@extends('frontend.layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-gray-50 p-8 rounded-lg mb-12">
        <h1 class="text-3xl font-bold mb-2 font-serif">Search Results</h1>
        <p class="text-gray-600 mb-6">Showing results for: <span class="font-bold text-brand-secondary">"{{ $query }}"</span></p>
        
        <form action="{{ route('frontend.search') }}" method="GET">
            <input type="hidden" name="query" value="{{ $query }}">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select name="category" id="category" class="w-full form-select rounded-md shadow-sm border-gray-300 focus:border-brand-accent focus:ring-brand-accent">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="date_range" class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                    <select name="date_range" id="date_range" class="w-full form-select rounded-md shadow-sm border-gray-300 focus:border-brand-accent focus:ring-brand-accent">
                        <option value="">Anytime</option>
                        <option value="today" {{ $dateRange == 'today' ? 'selected' : '' }}>Today</option>
                        <option value="this_week" {{ $dateRange == 'this_week' ? 'selected' : '' }}>This Week</option>
                        <option value="this_month" {{ $dateRange == 'this_month' ? 'selected' : '' }}>This Month</option>
                    </select>
                </div>
                <div class="self-end">
                    <button type="submit" class="w-full bg-brand-accent text-white font-bold py-2 px-4 rounded-md hover:bg-opacity-80">Filter Results</button>
                </div>
            </div>
        </form>
    </div>

    <div id="articles-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <div class="col-span-3">
                <div class="text-center py-16">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m-9 4h12M3 7h18M5 12h.01M19 12h.01M6 7V5a2 2 0 012-2h8a2 2 0 012 2v2m-4 14v-2" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No articles found</h3>
                    <p class="mt-1 text-sm text-gray-500">No articles matched your search criteria.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div id="load-more-container" class="text-center mt-12">
        @if($articles->hasMorePages())
            <button id="load-more-button" class="bg-brand-accent text-white font-bold py-3 px-6 rounded-full hover:bg-opacity-80">Load More</button>
        @endif
    </div>
</div>

@push('scripts')
<script>
    let nextPage = 2;
    let hasMorePages = {{ $articles->hasMorePages() ? 'true' : 'false' }};

    const loadMoreButton = document.getElementById('load-more-button');
    const articlesGrid = document.getElementById('articles-grid');
    const loadMoreContainer = document.getElementById('load-more-container');

    if (loadMoreButton) {
        loadMoreButton.addEventListener('click', () => {
            if (!hasMorePages) return;

            let url = new URL(window.location.href);
            url.searchParams.set('page', nextPage);

            fetch(url)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newArticles = doc.getElementById('articles-grid').innerHTML;
                    articlesGrid.insertAdjacentHTML('beforeend', newArticles);

                    nextPage++;
                    hasMorePages = doc.getElementById('load-more-button') !== null;

                    if (!hasMorePages) {
                        loadMoreContainer.remove();
                    }
                });
        });
    }
</script>
@endpush
@endsection