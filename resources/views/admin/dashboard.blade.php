@extends('layouts.admin')

@section('title','Dashboard')

@section('content')

<header class="mb-10">
    <h1 class="text-4xl font-bold text-[#064e3b] flex items-center gap-2">
        Halo, admin 👋
    </h1>

    <p class="text-gray-500 mt-2 text-lg">
        Selamat datang di panel kontrol perpustakaan
    </p>

    <p class="text-gray-500 mt-2 text-lg">
        <span id="realtime-clock"></span>
    </p>
</header>


<!-- CARD TOTAL BUKU -->
<div class="bg-white p-8 rounded-[2.5rem] shadow-xl border border-emerald-50 mb-8">
    <div class="flex items-center gap-4">
        <div class="p-4 bg-emerald-100 rounded-2xl text-emerald-600 text-2xl">
            📚
        </div>

        <div>
            <div class="text-4xl font-extrabold text-[#064e3b]">
                {{ $totalBuku }}
            </div>

            <div class="text-gray-500 font-bold uppercase text-xs">
                Total Judul Buku
            </div>
        </div>
    </div>
</div>


<!-- RIWAYAT TRANSAKSI -->
<section class="bg-white rounded-3xl shadow-sm border border-emerald-50 overflow-hidden">
    <div class="p-8 border-b border-gray-50">
        <h2 class="text-xl font-bold text-[#064e3b]">
            Riwayat Transaksi Terakhir
        </h2>
    </div>

    <div class="p-8">
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-left text-sm font-semibold text-gray-400 uppercase border-b">
                    <th class="pb-6">Siswa</th>
                    <th class="pb-6">Buku</th>
                    <th class="pb-6">Tanggal</th>
                    <th class="pb-6 text-center">Status</th>
                </tr>
            </thead>

            <tbody>
            @forelse($latestTransactions as $trx)
                <tr class="border-b hover:bg-emerald-50/40 transition">

                    <td class="py-4 font-semibold text-[#064e3b]">
                        {{ $trx->user->name ?? '-' }}
                    </td>

                    <td class="py-4 text-gray-600">
                        {{ $trx->book->judul ?? '-' }}
                    </td>

                    <td class="py-4 text-gray-500">
                        {{ $trx->created_at->format('d M Y') }}
                    </td>

                    <td class="py-4 text-center">
                        @if($trx->status == 'approved')
                            <span class="px-4 py-1 rounded-full bg-emerald-100 text-emerald-700 text-sm font-semibold">
                                Dipinjam
                            </span>

                        @elseif($trx->status == 'pending')
                            <span class="px-4 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">
                                Pending
                            </span>

                        @elseif($trx->status == 'rejected')
                            <span class="px-4 py-1 rounded-full bg-red-100 text-red-700 text-sm font-semibold">
                                Ditolak
                            </span>

                        @elseif($trx->status == 'returned')
                            <span class="px-4 py-1 rounded-full bg-blue-100 text-blue-700 text-sm font-semibold">
                                Dikembalikan
                            </span>
                        @endif
                    </td>

                </tr>

            @empty
                <tr>
                    <td colspan="4" class="py-16 text-center">
                        Belum ada transaksi hari ini
                    </td>
                </tr>
            @endforelse
            </tbody>

        </table>
    </div>
</section>


<!-- REALTIME CLOCK -->
<script>
function updateClock() {
    const now = new Date();

    const date = now.toLocaleDateString('id-ID', {
        day:'2-digit',
        month:'short',
        year:'numeric'
    });

    const time = now.toLocaleTimeString('id-ID');

    document.getElementById('realtime-clock').innerHTML =
        date + ' | ' + time;
}

setInterval(updateClock, 1000);
updateClock();
</script>

@endsection
