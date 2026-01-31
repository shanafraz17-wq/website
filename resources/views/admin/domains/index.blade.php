@extends('admin.layouts.app')

@section('title', 'Domains')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Domains</h1>
            <div class="btn-toolbar mb-2 mb-md-0">
                <a href="{{ route('admin.domains.create') }}" class="btn btn-sm btn-outline-secondary">
                    Add New Domain
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Domain Name</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($domains as $domain)
                        <tr>
                            <td>{{ $domain->id }}</td>
                            <td>{{ $domain->domain_name }}</td>
                            <td>{{ $domain->is_active ? 'Active' : 'Inactive' }}</td>
                            <td>
                                <a href="{{ route('admin.domains.edit', $domain->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('admin.domains.destroy', $domain->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this domain?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection