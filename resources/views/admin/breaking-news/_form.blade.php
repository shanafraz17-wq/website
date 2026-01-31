@csrf
<div class="form-group">
    <label for="title">Title</label>
    <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $breakingNews->title ?? '') }}" required>
</div>
<div class="form-group">
    <label for="link">Link</label>
    <input type="text" name="link" id="link" class="form-control" value="{{ old('link', $breakingNews->link ?? '') }}">
</div>
<div class="form-group">
    <label for="status">Status</label>
    <select name="status" id="status" class="form-control">
        <option value="1" {{ (isset($breakingNews) && $breakingNews->status) ? 'selected' : '' }}>Active</option>
        <option value="0" {{ (isset($breakingNews) && !$breakingNews->status) ? 'selected' : '' }}>Inactive</option>
    </select>
</div>
<button type="submit" class="btn btn-primary">Submit</button>