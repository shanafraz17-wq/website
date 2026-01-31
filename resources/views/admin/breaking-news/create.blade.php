@extends('admin.layouts.app')

@section('title', 'Create Breaking News')

@section('content')
    <div class="container">
        <h1>Create Breaking News</h1>
        <form action="{{ route('admin.breaking-news.store') }}" method="POST">
            @include('admin.breaking-news._form')
        </form>
    </div>
@endsection