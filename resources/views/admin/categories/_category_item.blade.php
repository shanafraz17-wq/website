<li class="dd-item" data-id="{{ $category->id }}">
    <div class="dd-handle">
        {{ $category->name }}
        <div class="float-end">
            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-primary">Edit</a>
            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
            </form>
        </div>
    </div>
    @if ($category->children->count() > 0)
        <ol class="dd-list">
            @foreach ($category->children as $child)
                @include('admin.categories._category_item', ['category' => $child])
            @endforeach
        </ol>
    @endif
</li>