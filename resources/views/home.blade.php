@extends('layouts.app')

@section('title', 'Home - Online Book Store')

@section('content')
    <div class="p-4 mb-4 bg-light rounded text-center">
        <h1>Welcome to the Online Book Store</h1>
        <p class="text-muted">Browse and discover books from our collection.</p>
        <a href="{{ route('books.index') }}" class="btn btn-primary">Browse Books</a>
    </div>

    {{-- Featured books from our database --}}
    <h4 class="mb-3">Featured Books</h4>
    @if($featuredBooks->isEmpty())
        <p class="text-muted">No books available yet.</p>
    @else
        <div class="row row-cols-2 row-cols-md-4 g-3 mb-5">
            @foreach($featuredBooks as $book)
                <div class="col">@include('partials.book-card', ['book' => $book])</div>
            @endforeach
        </div>
    @endif

    {{-- API integration: Open Library (live book metadata) --}}
    <h4 class="mb-1">Discover from Open Library</h4>
    <p class="text-muted small">Live results fetched from the public Open Library API.</p>
    <form class="row g-2 mb-3" method="GET" action="{{ route('home') }}">
        <div class="col-9 col-md-10">
            <input type="text" name="discover" class="form-control" value="{{ $discoverQuery }}" placeholder="Search Open Library...">
        </div>
        <div class="col-3 col-md-2 d-grid">
            <button class="btn btn-dark" type="submit">Search</button>
        </div>
    </form>

    @if(empty($apiResults))
        <p class="text-muted">No results from Open Library right now.</p>
    @else
        <ul class="list-group mb-4">
            @foreach($apiResults as $item)
                <li class="list-group-item d-flex align-items-center">
                    @if($item['thumbnail'])
                        <img src="{{ $item['thumbnail'] }}" alt="" width="40" class="me-3">
                    @endif
                    <div class="flex-grow-1">
                        <strong>{{ $item['title'] }}</strong> — {{ $item['authors'] }}
                        @if($item['published'])
                            <span class="text-muted small">({{ $item['published'] }})</span>
                        @endif
                    </div>
                    @if($item['info_link'])
                        <a href="{{ $item['info_link'] }}" target="_blank">More info</a>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
@endsection
