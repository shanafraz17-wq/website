@extends('admin.layouts.app')

@section('title', 'Roles')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Roles</h1>
    </div>

    <div class="row">
        <div class="col-md-4">
            @if(isset($role))
                <h5>Edit Role</h5>
                <form action="{{ route('admin.roles.update', $role) }}" method="POST">
                    @method('PUT')
            @else
                <h5>Add New Role</h5>
                <form action="{{ route('admin.roles.store') }}" method="POST">
            @endif
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Role Name</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $role->name ?? '') }}" required>
                </div>
                <button type="submit" class="btn btn-primary">{{ isset($role) ? 'Update' : 'Add' }} Role</button>
                @if(isset($role))
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Cancel</a>
                @endif
            </form>
        </div>
        <div class="col-md-8">
            <h5>All Roles</h5>
            <div class="table-responsive">
                <table class="table table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $r)
                            <tr>
                                <td>{{ $r->id }}</td>
                                <td>{{ $r->name }}</td>
                                <td>
                                    <a href="{{ route('admin.roles.edit', $r) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.roles.destroy', $r) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection