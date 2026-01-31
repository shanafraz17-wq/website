@extends('admin.layouts.app')

@section('title', 'Create New Article')

@section('content')
<form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
    @include('admin.articles._form', ['article' => null])
</form>
@endsection

@push('scripts')
@include('admin.articles._editor-scripts')
@endpush