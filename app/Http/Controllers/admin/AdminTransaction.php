<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Book;
use Illuminate\Http\Request;

class AdminTransaction extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'book'])
            ->latest()
            ->get();

        return view('admin.transaksi.index', compact('transactions'));
    }

    public function edit($id)
    {
        $transaction = Transaction::with(['user', 'book'])->findOrFail($id);
        return view('admin.transaksi.edit', compact('transaction'));
    }

    public function updateStatus(Request $request, $id)
    {
        $trx = Transaction::with('book')->findOrFail($id);

        // Proteksi agar tidak memproses ulang transaksi yang sudah berstatus selain pending
        if ($trx->status !== 'pending') {
            return back()->with('error', 'Transaksi sudah diproses.');
        }

        if ($request->status == 'approved') {
            // Validasi stok
            if ($trx->book->stok < 1) {
                return back()->with('error', 'Stok buku habis!');
            }

            // OTOMATISASI: Set tanggal pinjam hari ini & kembali 7 hari lagi
            $trx->borrowed_at = now();
            $trx->due_date = now()->addDays(7); 
            $trx->status = 'approved';

            // Kurangi stok buku
            $trx->book->decrement('stok');

            $message = 'Peminjaman disetujui (Batas kembali: ' . $trx->due_date->format('d/m/Y') . ')';
        } 
        elseif ($request->status == 'rejected') {
            $trx->status = 'rejected';

            // LOGIKA BARU: Mapping angka 1, 2, 3 dari Blade ke kalimat alasan
            $reasons = [
                '1' => 'Buku sedang rusak/sedang diperbaiki.',
                '2' => 'Siswa masih memiliki tanggungan buku lain.',
                '3' => 'Stok buku fisik tidak tersedia.'
            ];

            // Simpan ke kolom rejected_reason (Pastikan sudah menjalankan migrasi di database)
            $trx->rejected_reason = $reasons[$request->reason] ?? 'Alasan tidak ditentukan.';
            $message = 'Peminjaman ditolak: ' . $trx->rejected_reason;
        }

        $trx->save();
        return back()->with('success', $message);
    }

    public function destroy($id)
    {
        $trx = Transaction::with('book')->findOrFail($id);
        
        if ($trx->status === 'approved') {
            $trx->book->increment('stok');
        }

        $trx->delete();
        return back()->with('success', 'Data transaksi berhasil dihapus.');
    }
}