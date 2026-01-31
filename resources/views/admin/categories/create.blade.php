@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
    <div class="container">
        <h1>Create Category</h1>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @include('admin.categories._form')
        </form>
    </div>
@endsection