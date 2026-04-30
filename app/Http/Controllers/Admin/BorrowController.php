<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrow;

class BorrowController extends Controller
{
    public function index()
    {
        // 🔥 ambil semua data peminjaman + relasi user & buku
        $borrows = Borrow::with(['user', 'book'])
            ->latest()
            ->get();

        return view('admin.borrows.index', compact('borrows'));
    }
}