<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;

class DashboardController extends Controller
{
    /**
     * Admin dashboard with at-a-glance stats.
     */
    public function index()
    {
        $stats = [
            'books'        => Book::count(),
            'available'    => Book::where('is_available', true)->count(),
            'out_of_stock' => Book::where('stock', 0)->count(),
            'categories'   => Category::count(),
        ];

        $recentBooks = Book::with('category')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBooks'));
    }
}
