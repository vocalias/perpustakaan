@extends('layouts.admin')

@section('content')
<div class="p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold flex items-center gap-2 text-gray-800">
            📊 Manajemen Transaksi Peminjaman
        </h2>
    </div>

    {{-- Alert Notifikasi --}}
    @if(session('success'))
        <div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg mb-4 text-xs font-bold border border-emerald-200 shadow-sm animate-pulse">
            ✅ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-100 text-rose-700 p-3 rounded-lg mb-4 text-xs font-bold border border-rose-200 shadow-sm">
            ❌ {{ session('error') }}
        </div>
    @endif

    {{-- Tabel Transaksi --}}
    <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">
        <table class="w-full border-collapse">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="p-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Siswa</th>
                    <th class="p-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Buku</th>
                    <th class="p-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Status & Keterangan</th>
                    <th class="p-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi Cepat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($transactions as $trx)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    {{-- Kolom Siswa --}}
                    <td class="p-4 align-middle">
                        <div class="font-semibold text-gray-900">{{ $trx->user->name }}</div>
                    </td>

                    {{-- Kolom Buku --}}
                    <td class="p-4 align-middle text-gray-600 italic text-sm">
                        {{ $trx->book->judul }}
                    </td>
                    
                    {{-- Kolom Status & Alasan Reject --}}
                    <td class="p-4 align-middle text-center">
                        @php
                            $statusClasses = [
                                'pending' => 'bg-amber-100 text-amber-700 border-amber-200',
                                'approved' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-rose-100 text-rose-700 border-rose-200',
                                'returned' => 'bg-sky-100 text-sky-700 border-sky-200',
                            ];
                            $class = $statusClasses[$trx->status] ?? 'bg-gray-100 text-gray-700 border-gray-200';
                        @endphp
                        
                        <span class="{{ $class }} px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest border">
                            {{ $trx->status == 'approved' ? 'Dipinjam' : ($trx->status == 'returned' ? 'Kembali' : $trx->status) }}
                        </span>

                        {{-- Menampilkan Alasan Jika Ditolak --}}
                        @if($trx->status == 'rejected' && $trx->rejected_reason)
                            <div class="text-[9px] text-rose-400 mt-1 italic font-semibold leading-tight">
                                ⚠️ {{ $trx->rejected_reason }}
                            </div>
                        @endif
                    </td>

                    {{-- Kolom Aksi --}}
                    <td class="p-4 align-middle text-right">
                        <div class="flex items-center justify-end gap-3">
                            @if($trx->status == 'pending')
                                {{-- Tombol Approve Langsung --}}
                                <form action="{{ route('admin.transaction.updateStatus', $trx->id) }}" method="POST" class="inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-md text-[10px] font-bold uppercase shadow-sm transition-all active:scale-95">
                                        Approve
                                    </button>
                                </form>

                                {{-- Form Reject dengan Dropdown 1, 2, 3 --}}
                                <form action="{{ route('admin.transaction.updateStatus', $trx->id) }}" method="POST" class="flex items-center gap-1 bg-rose-50 p-1 rounded-lg border border-rose-100">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="rejected">
                                    
                                    <select name="reason" required class="bg-transparent border-none text-[10px] font-bold text-rose-600 focus:ring-0 cursor-pointer pr-4 uppercase appearance-none">
                                        <option value="" disabled selected>TOLAK?</option>
                                        <option value="1">1. Rusak</option>
                                        <option value="2">2. Ada Pinjaman</option>
                                        <option value="3">3. Stok Habis</option>
                                    </select>

                                    <button type="submit" class="bg-rose-500 hover:bg-rose-600 text-white px-2 py-1 rounded text-[9px] font-black uppercase transition-all active:scale-90">
                                        OK
                                    </button>
                                </form>
                            @else
                                {{-- Jika Sudah Diproses --}}
                                <div class="flex flex-col items-end pr-2">
                                    <span class="text-[10px] text-gray-400 font-bold uppercase italic tracking-tighter font-mono">
                                        PROSES SELESAI
                                    </span>
                                    <span class="text-[8px] text-gray-300">
                                        {{ $trx->updated_at->diffForHumans() }}
                                    </span>
                                </div>
                            @endif

                            {{-- Tombol Tambahan: Edit & Delete --}}
                            <div class="flex items-center border-l border-gray-100 ml-2 pl-2 gap-1">
                                <a href="{{ route('admin.transaction.edit', $trx->id) }}" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-md transition-all" title="Edit Detail">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <form action="{{ route('admin.transaction.destroy', $trx->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data transaksi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-300 hover:text-rose-600 p-1.5 transition-all rounded-md hover:bg-rose-50">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-10 text-center text-gray-400 italic text-sm">
                        Belum ada pengajuan transaksi baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection