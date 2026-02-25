<?php

namespace App\Http\Controllers;

use App\Models\Book; // Diubah dari Buku ke Book
use App\Models\Transaction; // Tetap Transaction sesuai model kamu
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    /**
     * Tampilan Utama / Dashboard Siswa
     */
    public function dashboard()
    {
        // Menggunakan Book::count()
        $totalBooks = Book::count(); 
        $booksAvailable = Book::where('stok', '>', 0)->count();
        $books = Book::all();

        return view('siswa.dashboard', compact('books', 'totalBooks', 'booksAvailable'));
    }
}