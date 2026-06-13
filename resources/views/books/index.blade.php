@extends('layouts.app')

@section('title', 'Books')

@section('content')
    <h3 class="mb-3">Books</h3>

    {{-- Search + category filter --}}
    <form class="row g-2 mb-4" method="GET" action="{{ route('books.index') }}">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control" value="{{ $q }}" placeholder="Search by title, author or ISBN">
        </div>
        <div class="col-md-4">
            <select name="category" class="form-select">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary" type="submit">Search</button>
        </div>
    </form>

    @if($books->isEmpty())
        <p class="text-muted">No books found. <a href="{{ route('books.index') }}">Clear filters</a></p>
    @else
        <div class="row row-cols-2 row-cols-md-3 g-3">
            @foreach($books as $book)
                <div class="col">@include('partials.book-card', ['book' => $book])</div>
            @endforeach
        </div>
        <div class="mt-4">{{ $books->links() }}</div>
    @endif
@endsection
