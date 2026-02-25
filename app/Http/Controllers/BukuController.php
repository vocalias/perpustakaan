<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // 1. TAMPIL DATA BUKU
    public function index()
    {
        $books = Book::all();
        return view('admin.buku.index', compact('books'));
    }

    // 2. FORM TAMBAH BUKU
    public function create()
    {
        return view('admin.buku.create');
    }

    // 3. SIMPAN DATA BUKU (DENGAN VALIDASI UNIQUE)
    public function store(Request $request)
    {
        $request->validate([
            'judul'        => 'required|unique:books,judul', // Tidak boleh sama dengan yang ada di tabel books
            'penulis'      => 'required',
            'penerbit'     => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric',
        ], [
            'judul.required' => 'Judul wajib diisi.',
            'judul.unique'   => 'Gagal! Judul buku ini sudah ada, silakan masukkan judul lain.',
            'tahun_terbit.numeric' => 'Tahun harus berupa angka.',
            'stok.numeric'         => 'Stok harus berupa angka.',
        ]);

        // Simpan data
        Book::create($request->all());

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    // 4. FORM EDIT BUKU
    public function edit(Book $book) 
    {
        return view('admin.buku.edit', compact('book'));
    }

    // 5. UPDATE DATA BUKU
    public function update(Request $request, Book $book) 
    {
        $request->validate([
            // Unique kecuali untuk buku ini sendiri
            'judul'        => 'required|unique:books,judul,' . $book->id,
            'penulis'      => 'required',
            'penerbit'     => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric'
        ], [
            'judul.unique' => 'Judul ini sudah digunakan oleh buku lain!',
        ]);

        $book->update($request->all());

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    // 6. HAPUS DATA BUKU
    public function destroy(Book $book) 
    {
        $book->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}