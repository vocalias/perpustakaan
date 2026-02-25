@extends('layouts.siswa')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Pengembalian Buku</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-4 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-4 border border-red-200">
            {{ session('error') }}
        </div>
    @endif

    {{-- Cek Transaksi --}}
    @if($transactions->isEmpty())
        <div class="bg-yellow-50 text-yellow-700 p-6 rounded-2xl border border-yellow-100 text-center">
            <p class="font-medium">Anda tidak memiliki buku yang perlu dikembalikan saat ini.</p>
        </div>
    @else
        <div class="grid gap-4">
            @foreach($transactions as $trx)
                <div class="bg-white shadow-sm border border-gray-100 rounded-2xl p-6 flex justify-between items-center hover:shadow-md transition-all">
                    <div>
                        <h3 class="font-bold text-lg text-gray-900 mb-2">
                            {{ $trx->book->judul }}
                        </h3>

                        <div class="space-y-1">
                            {{-- Format Tanggal Pinjam --}}
                            <p class="text-sm text-gray-500 flex items-center gap-1">
                                <span class="font-medium text-gray-600">Tanggal Pinjam :</span> 
                                {{ $trx->borrowed_at ? date('d-m-Y', strtotime($trx->borrowed_at)) : '-' }}
                            </p>

                            {{-- Format Due Date --}}
                            <p class="text-sm text-red-500 flex items-center gap-1">
                                <span class="font-medium">Due Date :</span> 
                                {{ $trx->due_date ? date('d-m-Y', strtotime($trx->due_date)) : '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <form action="{{ route('siswa.return', $trx->id) }}" method="POST" onsubmit="return confirm('Sudah selesai membaca buku ini?')">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2.5 rounded-xl font-bold transition-colors shadow-sm active:scale-95">
                            Kembalikan
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection