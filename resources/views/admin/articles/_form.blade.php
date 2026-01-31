@csrf
<div class="row">
    {{-- Main Content --}}
    <div class="col-md-9">
        <div class="card">
            <div class="card-body">
                <div class="mb-3">
                    <label for="title" class="form-label">Title (Tamil)</label>
                    <input type="text" name="title" id="title" class="form-control form-control-lg" value="{{ old('title', $article->title ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $article->slug ?? '') }}" readonly>
                    <small class="form-text text-muted">The slug is automatically generated from the title.</small>
                </div>
                <div class="mb-3">
                    <label for="content" class="form-label">Content</label>
                    <textarea name="content" id="content" class="form-control" rows="15">{{ old('content', $article->content ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">SEO Meta</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="meta_title" class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ old('meta_title', $article->meta_title ?? '') }}">
                </div>
                <div class="mb-3">
                    <label for="meta_description" class="form-label">Meta Description</label>
                    <textarea name="meta_description" id="meta_description" class="form-control" rows="3">{{ old('meta_description', $article->meta_description ?? '') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Right Sidebar --}}
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Publish</h5>
            </div>
            <div class="card-body">
                @can('publish-articles')
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="draft" {{ (old('status', $article->status ?? 'draft') == 'draft') ? 'selected' : '' }}>Draft</option>
                        <option value="in-review" {{ (old('status', $article->status ?? '') == 'in-review') ? 'selected' : '' }}>In Review</option>
                        <option value="approved" {{ (old('status', $article->status ?? '') == 'approved') ? 'selected' : '' }}>Approved</option>
                        <option value="published" {{ (old('status', $article->status ?? '') == 'published') ? 'selected' : '' }}>Published</option>
                        <option value="scheduled" {{ (old('status', $article->status ?? '') == 'scheduled') ? 'selected' : '' }}>Scheduled</option>
                    </select>
                </div>
                <div class="mb-3" id="schedule-date-group" style="display: {{ (old('status', $article->status ?? '') == 'scheduled') ? 'block' : 'none' }};">
                    <label for="scheduled_at" class="form-label">Schedule Date/Time</label>
                    <input type="datetime-local" name="scheduled_at" id="scheduled_at" class="form-control" value="{{ old('scheduled_at', isset($article->scheduled_at) ? \Carbon\Carbon::parse($article->scheduled_at)->format('Y-m-d\TH:i') : '') }}">
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_breaking" id="is_breaking" value="1" {{ old('is_breaking', $article->is_breaking ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_breaking">
                        Breaking News
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_editors_pick" id="is_editors_pick" value="1" {{ old('is_editors_pick', $article->is_editors_pick ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_editors_pick">
                        Editor's Pick
                    </label>
                </div>
                </div>
                <div class="mb-3">
                    <label for="homepage_priority" class="form-label">Homepage Priority</label>
                    <input type="range" name="homepage_priority" id="homepage_priority" class="form-range" min="1" max="10" value="{{ old('homepage_priority', $article->homepage_priority ?? 5) }}">
                </div>
                @else
                <p>Your article will be saved as a draft and submitted for review.</p>
                @endcan
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary w-100">
                    {{ isset($article) ? 'Update Article' : 'Save Draft' }}
                </button>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Details</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="category_id" class="form-label">Category</label>
                    <select name="category_id" id="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (isset($article) && $article->category_id == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tags" class="form-label">Tags</label>
                    <select name="tags[]" id="tags" class="form-select" multiple>
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ (isset($article) && $article->tags->contains($tag->id)) ? 'selected' : '' }}>
                                {{ $tag->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Featured Image</h5>
            </div>
            <div class="card-body">
                <input type="file" name="image" id="image" class="form-control">
                @if(isset($article) && $article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid mt-2">
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/5/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#content',
        plugins: 'advlist autolink lists link image charmap print preview hr anchor pagebreak',
        toolbar_mode: 'floating',
    });

    // Slug generation
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    titleInput.addEventListener('keyup', function() {
        slugInput.value = this.value.toLowerCase().trim()
            .replace(/[^\w\s-]/g, '') // remove non-word [a-z0-9_], non-whitespace, non-hyphen chars
            .replace(/[\s_-]+/g, '-') // swap any length of whitespace, underscore, hyphen characters with a single -
            .replace(/^-+|-+$/g, ''); // remove leading, trailing hyphens
    });

    // Show/hide schedule field
    const statusSelect = document.getElementById('status');
    const scheduleContainer = document.getElementById('schedule-date-group');

    function toggleSchedule() {
        if (statusSelect.value === 'scheduled') {
            scheduleContainer.style.display = 'block';
        } else {
            scheduleContainer.style.display = 'none';
        }
    }
    if(statusSelect) {
        toggleSchedule();
        statusSelect.addEventListener('change', toggleSchedule);
    }
</script>
@endpush