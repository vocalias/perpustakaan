@extends('layouts.admin')

@section('content')
<div class="p-6 max-w-2xl mx-auto">
    {{-- Header & Back Button --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('admin.transaksi.index') }}" class="p-2 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all shadow-sm group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 group-hover:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Edit Transaksi</h2>
            <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">ID Transaksi: #TRX-{{ $transaction->id }}</p>
        </div>
    </div>

    {{-- Notifikasi Error --}}
    @if(session('error'))
        <div class="bg-rose-100 text-rose-700 p-4 rounded-xl mb-6 text-sm font-bold border border-rose-200">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
        <form action="{{ route('admin.transaction.updateStatus', $transaction->id) }}" method="POST" class="p-8 space-y-6">
            @csrf 
            @method('PUT')

            {{-- Informasi Siswa & Buku (Read Only) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Nama Siswa</label>
                    <div class="p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm text-gray-600 font-semibold italic">
                        {{ $transaction->user->name }}
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Judul Buku</label>
                    <div class="p-3 bg-gray-50 border border-gray-100 rounded-xl text-sm text-gray-600 font-semibold italic">
                        {{ $transaction->book->judul }}
                    </div>
                </div>
            </div>

            <hr class="border-gray-50">

            {{-- Pengaturan Tanggal --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tanggal Pinjam</label>
                    <input type="date" name="borrowed_at" 
                           value="{{ $transaction->borrowed_at ? \Carbon\Carbon::parse($transaction->borrowed_at)->format('Y-m-d') : date('Y-m-d') }}" 
                           class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all font-medium text-gray-700">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Tenggat Kembali</label>
                    <input type="date" name="due_date" 
                           value="{{ $transaction->due_date ? \Carbon\Carbon::parse($transaction->due_date)->format('Y-m-d') : '' }}" 
                           required
                           class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all font-medium text-gray-700">
                </div>
            </div>

            {{-- Status --}}
            <div>
                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2">Status Transaksi</label>
                <select name="status" class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all font-bold text-gray-700 appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%20fill%3D%22none%22%20stroke%3D%22%23cccccc%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E')] bg-[length:20px] bg-[right_1rem_center] bg-no-repeat">
                    <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>🟡 PENDING (Menunggu)</option>
                    <option value="approved" {{ $transaction->status == 'approved' ? 'selected' : '' }}>🟢 APPROVED (Sedang Dipinjam)</option>
                    <option value="rejected" {{ $transaction->status == 'rejected' ? 'selected' : '' }}>🔴 REJECTED (Ditolak)</option>
                    <option value="returned" {{ $transaction->status == 'returned' ? 'selected' : '' }}>🔵 RETURNED (Sudah Kembali)</option>
                </select>
            </div>

            {{-- Submit Button --}}
            <div class="pt-4">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-black py-4 rounded-xl text-xs uppercase tracking-[0.2em] transition-all shadow-lg shadow-emerald-200 active:scale-[0.98]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection