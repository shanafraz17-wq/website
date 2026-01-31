@extends('admin.layouts.app')

@section('title', 'Media Library')

@section('styles')
<style>
    #drop-zone {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 50px;
        text-align: center;
        color: #ccc;
        cursor: pointer;
    }
    #drop-zone.dragover {
        background-color: #f0f0f0;
    }
    .media-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
    .media-item {
        position: relative;
        overflow: hidden;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .media-item img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        display: block;
    }
    .media-item .overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.6);
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.3s;
        padding: 10px;
        font-size: 12px;
    }
    .media-item:hover .overlay {
        opacity: 1;
    }
    .media-item .overlay .file-name {
        font-weight: bold;
        margin-bottom: 5px;
        word-break: break-all;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Media Library</h1>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5 class="card-title">Upload New Media</h5>
        </div>
        <div class="card-body">
            <div id="drop-zone">
                <p>Drag & Drop files here or click to select files</p>
                <input type="file" id="file-input" multiple style="display: none;">
            </div>
            <div id="upload-progress" class="mt-3"></div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title">Gallery</h5>
        </div>
        <div class="card-body">
            <div class="media-gallery">
                @forelse($mediaItems as $media)
                    <div class="media-item">
                        <img src="{{ asset('storage/' . $media->file_path) }}" alt="{{ $media->alt_text }}">
                        <div class="overlay">
                            <div class="file-name">{{ $media->file_name }}</div>
                            <form action="{{ route('admin.media-library.destroy', $media->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p>No media items found.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropZone = document.getElementById('drop-zone');
    const fileInput = document.getElementById('file-input');
    const uploadProgress = document.getElementById('upload-progress');

    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        const files = e.dataTransfer.files;
        handleFiles(files);
    });

    fileInput.addEventListener('change', () => {
        const files = fileInput.files;
        handleFiles(files);
    });

    function handleFiles(files) {
        for (const file of files) {
            uploadFile(file);
        }
    }

    function uploadFile(file) {
        const formData = new FormData();
        formData.append('file', file);
        formData.append('_token', '{{ csrf_token() }}');

        const progressId = 'progress-' + Math.random().toString(36).substr(2, 9);
        const progressHtml = `
            <div id="${progressId}" class="mb-2">
                <div>${file.name}</div>
                <div class="progress">
                    <div class="progress-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
                </div>
            </div>
        `;
        uploadProgress.innerHTML += progressHtml;

        axios.post('{{ route('admin.media-library.store') }}', formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            },
            onUploadProgress: function (progressEvent) {
                const percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total);
                const progressBar = document.querySelector(`#${progressId} .progress-bar`);
                progressBar.style.width = percentCompleted + '%';
                progressBar.textContent = percentCompleted + '%';
            }
        }).then(response => {
            if(response.data.success) {
                location.reload();
            }
        }).catch(error => {
            console.error('Upload failed:', error);
            const progressElement = document.getElementById(progressId);
            progressElement.innerHTML += '<div class="text-danger">Upload failed.</div>';
        });
    }
});
</script>
@endpush