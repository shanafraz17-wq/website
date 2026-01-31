@csrf
<div class="form-group">
    <label for="name">Name</label>
    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $tag->name ?? '') }}" required>
</div>
<div class="form-group">
    <label for="slug">Slug</label>
    <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $tag->slug ?? '') }}" required>
</div>
<div class="form-group">
    <label for="meta_title">Meta Title</label>
    <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ old('meta_title', $tag->meta_title ?? '') }}">
</div>
<div class="form-group">
    <label for="meta_description">Meta Description</label>
    <textarea name="meta_description" id="meta_description" class="form-control">{{ old('meta_description', $tag->meta_description ?? '') }}</textarea>
</div>
<button type="submit" class="btn btn-primary">Submit</button>