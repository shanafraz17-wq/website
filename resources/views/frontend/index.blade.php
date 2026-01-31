@extends('frontend.layouts.app')

@section('title', 'Coming Soon')

@section('content')
<div class="flex flex-col items-center justify-center text-center" style="min-height: calc(100vh - 20rem);">
    <div>
        <h1 class="text-6xl font-bold text-brand-secondary font-serif">Coming Soon</h1>
        <p class="mt-4 text-lg text-brand-text-light">We are working hard to bring you something amazing. Stay tuned!</p>
    </div>
    <div class="mt-8">
        <img src="https://i.giphy.com/media/sIIhZliB2McAo/giphy.gif" alt="Coming Soon" class="mx-auto rounded-lg shadow-lg" style="max-width: 400px;">
    </div>
</div>
@endsection