@extends('admin.layouts.app')

@section('title', 'Add Domain')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Add Domain</h1>
        </div>

        <form action="{{ route('admin.domains.store') }}" method="POST">
            @csrf
            @include('admin.domains._form')
        </form>
    </div>
@endsection