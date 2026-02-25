<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'receipt_number',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
    ];

    protected $casts = [
        'borrowed_at' => 'date:d-m-Y',
        'due_date'    => 'date:d-m-Y',
        'returned_at' => 'date:d-m-Y',
    ];

    // ===== RELASI =====
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ===== HELPER STATUS LABEL =====
    public function statusLabel()
    {
        return match($this->status) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Sedang Dipinjam',
            'rejected' => 'Ditolak',
            'returned' => 'Sudah Dikembalikan',
            default => 'Unknown'
        };
    }
}
