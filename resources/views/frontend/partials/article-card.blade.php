@forelse($articles as $article)
    <div class="bg-white rounded-lg shadow-md overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
        <a href="{{ route('frontend.show', $article->slug) }}">
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
        </a>
        <div class="p-6">
            <h3 class="font-bold text-xl mb-2 font-serif">
                <a href="{{ route('frontend.show', $article->slug) }}" class="hover:text-brand-accent">{{ $article->title }}</a>
            </h3>
            <p class="text-brand-text mb-4">{{ Str::limit($article->excerpt, 100) }}</p>
            <div class="flex items-center justify-between text-sm text-gray-600">
                <span>By {{ $article->user->name }}</span>
                <span>{{ $article->created_at->format('M d, Y') }}</span>
            </div>
        </div>
    </div>
@empty
    <div class="col-span-3">
        <p class="text-center text-gray-500 py-16">No articles to display at the moment.</p>
    </div>
@endforelse