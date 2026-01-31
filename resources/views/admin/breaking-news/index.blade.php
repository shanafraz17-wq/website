@extends('admin.layouts.app')

@section('title', 'Breaking News')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">{{ isset($newsItem) ? 'Edit Breaking News' : 'Add Breaking News' }}</h5>
                </div>
                <div class="card-body">
                    @if(isset($newsItem))
                        <form action="{{ route('admin.breaking-news.update', $newsItem->id) }}" method="POST">
                        @method('PUT')
                    @else
                        <form action="{{ route('admin.breaking-news.store') }}" method="POST">
                    @endif
                        @csrf
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $newsItem->title ?? '') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="link">Link</label>
                            <input type="text" name="link" id="link" class="form-control" value="{{ old('link', $newsItem->link ?? '') }}">
                        </div>
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1" {{ (isset($newsItem) && $newsItem->status) ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ (isset($newsItem) && !$newsItem->status) ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">{{ isset($newsItem) ? 'Update' : 'Add Breaking News' }}</button>
                        @if(isset($newsItem))
                            <a href="{{ route('admin.breaking-news.index') }}" class="btn btn-secondary mt-3">Cancel</a>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Breaking News List</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($breakingNews as $news)
                                <tr>
                                    <td>
                                        {{ $news->title }}
                                        @if($news->link)
                                            <a href="{{ $news->link }}" target="_blank" class="text-muted"><i class="fas fa-external-link-alt fa-xs"></i></a>
                                        @endif
                                    </td>
                                    <td>
                                        @if($news->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.breaking-news.edit', $news->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('admin.breaking-news.destroy', $news->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">No breaking news found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection