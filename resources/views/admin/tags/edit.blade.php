@extends('admin.layouts.app')

@section('title', 'Edit Tag')

@section('content')
    @include('admin.tags.index', ['tag' => $tag, 'tags' => $tags])
@endsection