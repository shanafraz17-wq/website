@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')
<div class="container mx-auto py-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-2">
            @if($articles->count() > 0)
                <div class="grid grid-cols-1 gap-8">
                    @foreach($articles as $article)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                            <div class="p-6">
                                <h2 class="text-2xl font-bold text-brand-primary mb-2">{{ $article->title }}</h2>
                                <p class="text-brand-text-light mb-4">{{ $article->created_at->format('M d, Y') }} by {{ $article->user->name }} in <a href="#" class="text-brand-primary">{{ $article->category->name }}</a></p>
                                <p class="text-brand-text-light">{{ Str::limit($article->content, 150) }}</p>
                                <a href="{{ route('frontend.show', $article->slug) }}" class="text-brand-primary font-bold mt-4 inline-block">Read More</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6">
                        <h2 class="text-2xl font-bold text-brand-primary mb-2">No articles found</h2>
                        <p class="text-brand-text-light">There are no articles to display at the moment. Please check back later.</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-brand-primary mb-4">Categories</h3>
                <ul>
                    <li class="mb-2"><a href="#" class="text-brand-text-light">Technology</a></li>
                    <li class="mb-2"><a href="#" class="text-brand-text-light">Politics</a></li>
                    <li class="mb-2"><a href="#" class="text-brand-text-light">Sports</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection