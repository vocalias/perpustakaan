<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $guarded = [];

    // Menghubungkan ke tabel User (Siswa)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Pastikan nama kolom di DB adalah user_id
    }

    // Menghubungkan ke tabel Buku
    public function buku()
    {
        return $this->belongsTo(Book::class, 'buku_id'); // Pastikan nama kolom di DB adalah buku_id
    }
}
