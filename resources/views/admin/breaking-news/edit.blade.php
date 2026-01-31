@extends('admin.layouts.app')

@section('title', 'Edit Breaking News')

@section('content')
    @include('admin.breaking-news.index', ['newsItem' => $breakingNews, 'breakingNews' => $allBreakingNews])
@endsection

<div class="container">
    <h1>Edit Breaking News</h1>
    <form action="{{ route('admin.breaking-news.update', $breakingNews->id) }}" method="POST">
        @method('PUT')
        @include('admin.breaking-news._form', ['breakingNews' => $breakingNews])
    </form>
</div>