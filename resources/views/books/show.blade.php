@extends('layouts.app')

@section('title', $book->title)

@section('content')
    <a href="{{ route('books.index') }}" class="btn btn-link px-0 mb-3">&larr; Back to books</a>

    <div class="row">
        <div class="col-md-4">
            @if($book->cover_image)
                <img src="{{ $book->cover_image }}" class="img-fluid rounded" alt="{{ $book->title }}">
            @else
                <div class="bg-light rounded text-center text-muted py-5">No cover</div>
            @endif
        </div>
        <div class="col-md-8">
            <h3>{{ $book->title }}</h3>
            <p class="text-muted">by {{ $book->author }}</p>
            @if($book->category)
                <p><span class="badge bg-secondary">{{ $book->category->name }}</span></p>
            @endif
            <h4 class="text-primary">${{ number_format($book->price, 2) }}</h4>
            @if($book->in_stock)
                <p><span class="badge bg-success">In stock ({{ $book->stock }} available)</span></p>
            @else
                <p><span class="badge bg-danger">Currently unavailable</span></p>
            @endif
            @if($book->isbn)
                <p class="small text-muted">ISBN: {{ $book->isbn }}</p>
            @endif
            <hr>
            <h6>Description</h6>
            <p>{{ $book->description ?: 'No description available.' }}</p>
        </div>
    </div>
@endsection
