@extends('admin.layouts.app')

@section('title', 'Upload New Media')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Upload New Media</h1>
        </div>

        <form action="{{ route('admin.media-library.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="file" class="form-label">File</label>
                <input type="file" class="form-control" id="file" name="file" required>
            </div>
            <div class="mb-3">
                <label for="alt_text" class="form-label">Alt Text</label>
                <input type="text" class="form-control" id="alt_text" name="alt_text">
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>
@endsection