@extends('frontend.layouts.app')

@section('title', $category->name)

@section('content')
<div class="container mx-auto px-4">
    @if($featuredArticle)
        <div class="relative bg-brand-secondary text-white rounded-lg overflow-hidden mb-12">
            <img src="{{ $featuredArticle->image_url }}" alt="{{ $featuredArticle->title }}" class="w-full h-96 object-cover opacity-30">
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center p-8">
                    <h1 class="text-5xl font-bold mb-4 font-serif">{{ $category->name }}</h1>
                    @if($category->description)
                        <p class="text-lg text-gray-300 mb-8">{{ $category->description }}</p>
                    @endif
                    <a href="{{ route('frontend.show', $featuredArticle->slug) }}" class="bg-brand-accent text-white font-bold py-3 px-6 rounded-full hover:bg-opacity-80">
                        Read Featured: {{ $featuredArticle->title }}
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center mb-12 py-16 bg-brand-secondary text-white rounded-lg">
            <h1 class="text-5xl font-bold mb-4 font-serif">{{ $category->name }}</h1>
            @if($category->description)
                <p class="text-lg text-gray-300">{{ $category->description }}</p>
            @endif
        </div>
    @endif

    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-bold font-serif text-brand-secondary">Articles</h2>
        <div class="flex items-center space-x-4">
            <span class="text-sm font-medium">Sort by:</span>
            <a href="{{ route('frontend.category', ['category' => $category->slug, 'sort' => 'latest']) }}" class="{{ $sort === 'latest' ? 'font-bold text-brand-accent' : 'text-gray-600' }} hover:text-brand-accent">Latest</a>
            <a href="{{ route('frontend.category', ['category' => $category->slug, 'sort' => 'popular']) }}" class="{{ $sort === 'popular' ? 'font-bold text-brand-accent' : 'text-gray-600' }} hover:text-brand-accent">Popular</a>
        </div>
    </div>

    <div id="articles-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($articles as $article)
            <x-article-card :article="$article" />
        @endforeach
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

            fetch(`{{ route('frontend.category', ['category' => $category->slug, 'sort' => $sort]) }}?page=${nextPage}`)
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