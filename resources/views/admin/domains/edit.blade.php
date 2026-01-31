@extends('admin.layouts.app')

@section('title', 'Edit Domain')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Edit Domain</h1>
        </div>

        <form action="{{ route('admin.domains.update', $domain->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.domains._form', ['domain' => $domain])
        </form>
    </div>
@endsection