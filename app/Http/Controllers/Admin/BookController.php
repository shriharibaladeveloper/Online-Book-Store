<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * List all books in the admin panel (with optional search).
     */
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->search($request->input('q'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', [
            'books' => $books,
            'q'     => $request->input('q'),
        ]);
    }

    /**
     * Show the create form.
     */
    public function create()
    {
        return view('admin.books.create', [
            'categories' => Category::orderBy('name')->get(),
            'book'       => new Book(),
        ]);
    }

    /**
     * Persist a new book.
     */
    public function store(Request $request)
    {
        $data = $this->validateBook($request);

        Book::create($data);

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Book added successfully.');
    }

    /**
     * Show the edit form.
     */
    public function edit(Book $book)
    {
        return view('admin.books.edit', [
            'categories' => Category::orderBy('name')->get(),
            'book'       => $book,
        ]);
    }

    /**
     * Update an existing book.
     */
    public function update(Request $request, Book $book)
    {
        $data = $this->validateBook($request);

        $book->update($data);

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Book updated successfully.');
    }

    /**
     * Delete a book.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('admin.books.index')
            ->with('status', 'Book deleted.');
    }

    /**
     * Shared validation rules + checkbox normalisation for store/update.
     *
     * @return array<string, mixed>
     */
    protected function validateBook(Request $request): array
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'author'      => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'isbn'        => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'price'       => ['required', 'numeric', 'min:0'],
            'stock'       => ['required', 'integer', 'min:0'],
            'cover_image' => ['nullable', 'url', 'max:2048'],
        ]);

        // Unchecked checkboxes are absent from the request payload.
        $data['is_available'] = $request->boolean('is_available');

        return $data;
    }
}
