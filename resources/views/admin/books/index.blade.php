@extends('layouts.admin')

@section('title', 'Books')
@section('heading', 'Manage Books')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <form method="GET" action="{{ route('admin.books.index') }}" class="d-flex" style="max-width:320px;">
            <input type="text" name="q" class="form-control me-2" value="{{ $q }}" placeholder="Search books">
            <button class="btn btn-outline-secondary">Search</button>
        </form>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">+ Add book</a>
    </div>

    <table class="table table-bordered bg-white align-middle">
        <thead>
            <tr><th>Title</th><th>Author</th><th>Category</th><th>Price</th><th>Stock</th><th>Available</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>${{ number_format($book->price, 2) }}</td>
                    <td>{{ $book->stock }}</td>
                    <td>{!! $book->is_available ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>' !!}</td>
                    <td>
                        <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Delete this book?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">No books found.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $books->links() }}
@endsection
