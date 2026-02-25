<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // 1. Tampilkan buku yang bisa dipinjam siswa
    public function index()
    {
        $books = Book::all();
        return view('siswa.peminjaman', compact('books'));
    }

    // 2. PROSES SAAT TOMBOL DIKLIK (Ini intinya!)
    public function store(Request $request)
{
    // Cari bukunya
    $book = Book::findOrFail($request->buku_id);

    // Cek stok (boleh tetap ada)
    if ($book->stok < 1) {
        return back()->with('error', 'Stok sudah habis!');
    }

    // SIMPAN KE TABEL TRANSAKSI (STATUS PENDING)
    Transaction::create([
        'user_id'        => Auth::id(),
        'book_id'        => $book->id,
        'receipt_number' => 'REQ-' . strtoupper(Str::random(8)),
        'status'         => 'pending',
        'borrowed_at'    => now(),
    ]);


    return back()->with('success', 'Permintaan peminjaman dikirim, menunggu persetujuan admin.');
}
public function pengembalian()
{
    $transactions = Transaction::with('book')
        ->where('user_id', auth()->id())
        ->where('status', 'approved')
        ->get();

    return view('siswa.pengembalian', compact('transactions'));
}

public function returnBook($id)
{
    $trx = Transaction::with('book')->findOrFail($id);

    // Pastikan milik user login
    if ($trx->user_id != auth()->id()) {
        abort(403);
    }

    // Hanya boleh return jika approved
    if ($trx->status != 'approved') {
        return back()->with('error','Buku tidak bisa dikembalikan');
    }

    // Update transaksi
    $trx->status = 'returned';
    $trx->returned_at = now();
    $trx->save();

    // Update stok buku
    $book = $trx->book;
    $book->stok += 1;
    $book->save();

    return back()->with('success','Buku berhasil dikembalikan');
}

public function history()
{
    $transactions = Transaction::with('book')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('siswa.history', compact('transactions'));
}

}