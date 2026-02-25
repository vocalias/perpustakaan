<?php

namespace App\Http\Controllers;
use App\Models\Transaction;

use App\Models\Book; // Tambahkan ini agar bisa menghitung buku
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Menghitung total buku dari tabel books
        $totalBuku = Book::count();

         // 🔥 Riwayat transaksi terakhir (ambil 5)
        $latestTransactions = Transaction::with(['user', 'book'])
            ->latest()
            ->take(2)
            ->get();

        // Mengirim angka hasil hitungan ke tampilan
        return view('admin.dashboard', compact('totalBuku', 'latestTransactions'));
    }
}