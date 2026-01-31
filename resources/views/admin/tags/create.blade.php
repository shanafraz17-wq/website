@extends('admin.layouts.app')

@section('title', 'Create Tag')

@section('content')
    <div class="container">
        <h1>Create Tag</h1>
        <form action="{{ route('admin.tags.store') }}" method="POST">
            @include('admin.tags._form')
        </form>
    </div>
@endsection