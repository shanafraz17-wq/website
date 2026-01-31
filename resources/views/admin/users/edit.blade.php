@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
    @include('admin.users.index', ['users' => $users, 'roles' => $roles, 'user' => $user])
@endsection