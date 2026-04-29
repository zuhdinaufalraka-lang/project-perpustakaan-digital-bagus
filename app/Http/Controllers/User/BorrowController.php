<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrow;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
{
    public function index()
    {
        $borrows = Auth::user()->borrows()
            ->with('book')
            ->latest()
            ->paginate(10);
        return view('user.borrows.index', compact('borrows'));
    }

    public function store(Book $book)
    {
        if ($book->stock <= 0) {
            return back()->with('error', '❌ Buku tidak tersedia!');
        }

        // Cek apakah sudah dipinjam
        $activeBorrow = Borrow::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->where('status', 'borrowed')
            ->first();

        if ($activeBorrow) {
            return back()->with('error', '❌ Anda sudah meminjam buku ini!');
        }

        Borrow::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'borrowed'
        ]);

        $book->decrement('stock');
        $book->update(['status' => 'borrowed']);

        return redirect()->route('user.borrows.index')
            ->with('success', '✅ Buku berhasil dipinjam! Tgl kembali: ' . now()->addDays(7)->format('d/m/Y'));
    }

    public function return(Book $book)
    {
        $borrow = Borrow::where('book_id', $book->id)
            ->where('user_id', Auth::id())
            ->where('status', 'borrowed')
            ->latest()
            ->first();

        if ($borrow) {
            $status = now()->gt($borrow->due_date) ? 'overdue' : 'returned';
            $borrow->update([
                'return_date' => now(),
                'status' => $status
            ]);

            $book->increment('stock');
            $book->update(['status' => 'available']);
            
            $message = $status === 'overdue' 
                ? '✅ Buku dikembalikan (TERLAMBAT)' 
                : '✅ Buku berhasil dikembalikan!';
        }

        return redirect()->route('user.borrows.index')->with('success', $message);
    }
}