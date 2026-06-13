{{-- Expects: $book, $categories, and the surrounding <form> --}}
@csrf

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label class="form-label">Title *</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Author *</label>
        <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select">
            <option value="">- None -</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Price *</label>
        <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', $book->price) }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Stock *</label>
        <input type="number" min="0" name="stock" class="form-control" value="{{ old('stock', $book->stock ?? 0) }}" required>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Cover image URL</label>
    <input type="url" name="cover_image" class="form-control" value="{{ old('cover_image', $book->cover_image) }}">
</div>

<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $book->description) }}</textarea>
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_available" value="1" class="form-check-input" id="is_available"
           @checked(old('is_available', $book->is_available ?? true))>
    <label class="form-check-label" for="is_available">Available for sale</label>
</div>

<button type="submit" class="btn btn-primary">Save</button>
<a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Cancel</a>
