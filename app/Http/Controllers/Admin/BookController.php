<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::withCount('borrows')->latest()->paginate(10);
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books',
            'description' => 'required',
            'publish_date' => 'required|date',
            'category' => 'required|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'file_path' => 'nullable|mimes:pdf|max:10240',
            'stock' => 'required|integer|min:1'
        ]);

        $data = $request->only([
            'title', 'author', 'isbn', 'description',
            'publish_date', 'category', 'stock'
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        if ($request->hasFile('file_path')) {
            $data['file_path'] = $request->file('file_path')
                ->store('books', 'public');
        }

        Book::create($data);

        return redirect()->route('admin.books.index')
            ->with('success', '✅ Buku berhasil ditambahkan!');
    }

    public function show(Book $book)
    {
        return view('admin.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'description' => 'required',
            'publish_date' => 'required|date',
            'category' => 'required|string',
            'stock' => 'required|integer|min:1'
        ]);

        $data = $request->only([
            'title', 'author', 'isbn', 'description',
            'publish_date', 'category', 'stock'
        ]);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }

            $data['cover_image'] = $request->file('cover_image')
                ->store('covers', 'public');
        }

        if ($request->hasFile('file_path')) {
            if ($book->file_path) {
                Storage::disk('public')->delete($book->file_path);
            }

            $data['file_path'] = $request->file('file_path')
                ->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.books.index')
            ->with('success', '✅ Buku berhasil diupdate!');
    }

    public function destroy(Book $book)
    {
        // hapus file cover
        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        // hapus file pdf
        if ($book->file_path) {
            Storage::disk('public')->delete($book->file_path);
        }

        $book->delete();

        return redirect()->route('admin.books.index')
            ->with('success', '✅ Buku berhasil dihapus!');
    }
}