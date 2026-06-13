<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Public book listing with search + category filtering and pagination.
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $books = Book::with('category')
            ->search($request->input('q'))
            ->inCategory($request->input('category'))
            ->orderBy('title')
            ->paginate(9)
            ->withQueryString();

        return view('books.index', [
            'books'      => $books,
            'categories' => $categories,
            'q'          => $request->input('q'),
            'categoryId' => $request->input('category'),
        ]);
    }

    /**
     * Public book details page.
     */
    public function show(Book $book)
    {
        $book->load('category');

        return view('books.show', compact('book'));
    }
}
