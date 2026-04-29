<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of available books
     */
    public function index(Request $request)
    {
        $query = Book::where('status', 'available');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $books = $query->paginate(12);
        $books->appends($request->query());

        return view('books.index', compact('books'));
    }

    /**
     * Display book detail
     */
    public function show(Book $book)
    {
        // Load related borrows for borrow history
        $book->loadCount('borrows');
        
        return view('books.show', compact('book'));
    }
}