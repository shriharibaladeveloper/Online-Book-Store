@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card text-center"><div class="card-body">
                <div class="h4">{{ $stats['books'] }}</div><div class="text-muted small">Total books</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center"><div class="card-body">
                <div class="h4">{{ $stats['available'] }}</div><div class="text-muted small">Available</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center"><div class="card-body">
                <div class="h4">{{ $stats['out_of_stock'] }}</div><div class="text-muted small">Out of stock</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center"><div class="card-body">
                <div class="h4">{{ $stats['categories'] }}</div><div class="text-muted small">Categories</div>
            </div></div>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 class="mb-0">Recently added</h5>
        <a href="{{ route('admin.books.create') }}" class="btn btn-sm btn-primary">+ Add book</a>
    </div>
    <table class="table table-bordered bg-white">
        <thead><tr><th>Title</th><th>Author</th><th>Category</th><th>Price</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($recentBooks as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>${{ number_format($book->price, 2) }}</td>
                    <td>{!! $book->in_stock ? '<span class="badge bg-success">In stock</span>' : '<span class="badge bg-secondary">Unavailable</span>' !!}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">No books yet.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
