@extends('admin.layouts.app')

@section('title', 'Edit Role')

@section('content')
    @include('admin.roles.index', ['roles' => $roles, 'role' => $role])
@endsection