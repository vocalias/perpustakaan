@extends('layouts.siswa')

@section('content')
<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Riwayat Transaksi</h2>

    <div class="bg-white shadow-sm border border-gray-100 rounded-2xl overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Buku</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider text-center">Status</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Tanggal Pinjam</th>
                    <th class="px-6 py-4 text-sm font-bold text-gray-600 uppercase tracking-wider">Tanggal Kembali</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($transactions as $trx)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $trx->book->judul }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        {{-- Badge Status --}}
                        @if($trx->status == 'approved')
                            <span class="bg-blue-100 text-blue-600 text-[10px] px-2.5 py-1 rounded-full font-black uppercase">Approved</span>
                        @elseif($trx->status == 'returned')
                            <span class="bg-emerald-100 text-emerald-600 text-[10px] px-2.5 py-1 rounded-full font-black uppercase">Returned</span>
                        @elseif($trx->status == 'rejected')
                            <span class="bg-rose-100 text-rose-600 text-[10px] px-2.5 py-1 rounded-full font-black uppercase">Rejected</span>
                        @else
                            <span class="bg-amber-100 text-amber-600 text-[10px] px-2.5 py-1 rounded-full font-black uppercase">Pending</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{-- Hilangkan Jam di Tanggal Pinjam --}}
                        {{ $trx->borrowed_at ? date('d-m-Y', strtotime($trx->borrowed_at)) : '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{-- Hilangkan Jam di Tanggal Kembali --}}
                        {{ $trx->returned_at ? date('d-m-Y', strtotime($trx->returned_at)) : '-' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($transactions->isEmpty())
            <div class="p-10 text-center text-gray-400">
                Belum ada data riwayat transaksi.
            </div>
        @endif
    </div>
</div>
@endsection