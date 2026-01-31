@extends('frontend.layouts.app')

@section('title', $article->title)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <main class="lg:col-span-2">
            <div class="mb-8">
                <h1 class="text-4xl md:text-5xl font-bold mb-4 font-serif text-brand-secondary">{{ $article->title }}</h1>
                <div class="flex flex-wrap items-center text-gray-600 mb-4">
                    <div class="flex items-center mr-6 mb-2">
                        <img src="{{ $article->user->avatar_url ?? 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($article->user->email))) . '?d=mp' }}" alt="{{ $article->user->name }}" class="w-10 h-10 rounded-full mr-3">
                        <div>
                            <p class="font-bold">{{ $article->user->name }}</p>
                            <p class="text-sm">{{ $article->user->role->name ?? 'Contributor' }}</p>
                        </div>
                    </div>
                    <div class="text-sm mb-2">
                        <p>{{ $article->created_at->format('F j, Y, g:i a') }}</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="font-bold">Share:</span>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . route('frontend.show', $article->slug)) }}" target="_blank" class="text-green-500 hover:text-green-600">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">...</svg>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('frontend.show', $article->slug)) }}" target="_blank" class="text-blue-600 hover:text-blue-700">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">...</svg>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('frontend.show', $article->slug)) }}&text={{ urlencode($article->title) }}" target="_blank" class="text-blue-400 hover:text-blue-500">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">...</svg>
                    </a>
                </div>
            </div>

            @if($article->image_url)
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="rounded-lg shadow-md mb-8 w-full">
            @endif

            <div class="prose lg:prose-xl max-w-none font-sans leading-loose article-content">
                {!! $article->content !!}
            </div>

            <div class="mt-12">
                <h3 class="text-2xl font-bold mb-4 font-serif">Comments</h3>
                @auth
                    <form action="{{ route('comments.store', $article) }}" method="POST" class="mb-8">
                        @csrf
                        <textarea name="content" rows="4" class="w-full border-gray-300 rounded-md shadow-sm focus:border-brand-accent focus:ring focus:ring-brand-accent focus:ring-opacity-50" placeholder="Leave a comment..."></textarea>
                        <button type="submit" class="mt-2 bg-brand-accent text-white font-bold py-2 px-4 rounded hover:bg-opacity-80">Submit</button>
                    </form>
                @else
                    <p class="mb-8"><a href="{{ route('login') }}" class="text-brand-accent hover:underline">Log in</a> to leave a comment.</p>
                @endauth

                @foreach($article->comments->sortByDesc('created_at') as $comment)
                    <div class="mb-4 bg-gray-50 p-4 rounded-lg">
                        <div class="flex items-center mb-2">
                            <img src="{{ $comment->user->avatar_url ?? 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($comment->user->email))) . '?d=mp' }}" alt="{{ $comment->user->name }}" class="w-8 h-8 rounded-full mr-3">
                            <p class="font-bold mr-2">{{ $comment->user->name }}</p>
                            <p class="text-gray-600 text-sm">{{ $comment->created_at->diffForHumans() }}</p>
                        </div>
                        <p class="text-gray-800">{{ $comment->content }}</p>
                    </div>
                @endforeach
            </div>
        </main>

        <aside class="lg:col-span-1">
            @if($relatedArticles->count() > 0)
                <div class="sticky top-24">
                    <h3 class="text-xl font-bold font-serif mb-4 text-brand-secondary">Related Articles</h3>
                    <div class="space-y-6">
                        @foreach($relatedArticles as $relatedArticle)
                            <a href="{{ route('frontend.show', $relatedArticle->slug) }}" class="block group">
                                <div class="relative rounded-lg overflow-hidden">
                                    <img src="{{ $relatedArticle->image_url }}" alt="{{ $relatedArticle->title }}" class="w-full h-48 object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent"></div>
                                    <div class="absolute bottom-0 p-4">
                                        <h4 class="font-bold text-lg text-white leading-tight group-hover:text-brand-accent transition-colors">{{ $relatedArticle->title }}</h4>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
</div>

<style>
    .article-content img {
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        margin-top: 2em;
        margin-bottom: 2em;
    }
    .article-content blockquote {
        border-left-color: #E53E3E; /* brand-accent */
        font-style: italic;
        padding-left: 1.5em;
        margin-left: 0;
        margin-right: 0;
    }
    .article-content ul {
        list-style-type: disc;
        padding-left: 1.5em;
    }
</style>
@endsection