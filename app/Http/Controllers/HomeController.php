<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Services\OpenLibraryService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Landing page: featured local books, categories, and a live
     * "Discover" section powered by the Open Library API.
     */
    public function index(Request $request, OpenLibraryService $openLibrary)
    {
        $featuredBooks = Book::with('category')
            ->where('is_available', true)
            ->latest()
            ->take(8)
            ->get();

        $categories = Category::withCount('books')->orderBy('name')->get();

        // API integration — defaults to a popular topic, but the visitor can
        // type their own query in the "Discover" search box on the home page.
        $discoverQuery = $request->query('discover', 'bestselling fiction');
        $apiResults = $openLibrary->search($discoverQuery, 6);

        return view('home', compact(
            'featuredBooks',
            'categories',
            'apiResults',
            'discoverQuery'
        ));
    }
}
