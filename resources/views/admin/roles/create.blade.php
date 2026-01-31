@extends('admin.layouts.app')

@section('title', 'Create Role')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Create Role</h1>
    </div>

    <form action="{{ route('admin.roles.store') }}" method="POST">
        @csrf
        @include('admin.roles._form')
        <button type="submit" class="btn btn-primary">Create</button>
    </form>
@endsection