{{-- Expects: $book (App\Models\Book) --}}
<div class="card h-100">
    @if($book->cover_image)
        <img src="{{ $book->cover_image }}" class="card-img-top" alt="{{ $book->title }}" style="height:200px;object-fit:cover;">
    @endif
    <div class="card-body d-flex flex-column">
        <h6 class="card-title">{{ $book->title }}</h6>
        <p class="card-text text-muted small mb-2">{{ $book->author }}</p>
        <p class="mb-2 fw-bold">${{ number_format($book->price, 2) }}</p>
        @if($book->in_stock)
            <span class="badge bg-success mb-2">In stock</span>
        @else
            <span class="badge bg-secondary mb-2">Unavailable</span>
        @endif
        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary mt-auto">View details</a>
    </div>
</div>
