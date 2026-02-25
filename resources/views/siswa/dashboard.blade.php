<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Perpus - Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background-color: #f0fdf4;
        }
    </style>
</head>

<body class="flex h-screen overflow-hidden">

<!-- SIDEBAR -->
<aside class="w-72 bg-[#064e3b] text-white flex flex-col p-6">

    <div class="mb-10">
        <h2 class="text-2xl font-bold tracking-tight border-b border-emerald-800 pb-4 flex items-center gap-2">
                <span class="text-2xl"></span> Siswa Perpus
            </h2>
    </div>

    <nav class="flex-1 space-y-3">

        <a href="{{ route('siswa.dashboard') }}"
           class="flex items-center space-x-3 p-3 rounded-xl bg-[#14532d] shadow-lg border border-emerald-700/50">
            <span class="text-lg">🏠</span>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="{{ route('siswa.peminjaman') }}"
           class="flex items-center space-x-3 p-3 rounded-xl hover:bg-[#065f46] transition duration-200">
            <span class="text-lg">📚</span>
            <span class="font-medium text-emerald-100/80">Peminjaman</span>
        </a>

        <a href="{{ route('siswa.pengembalian') }}"
           class="flex items-center space-x-3 p-3 rounded-xl hover:bg-[#065f46] transition duration-200">
            <span class="text-lg">🔄</span>
            <span class="font-medium text-emerald-100/80">Pengembalian</span>
        </a>

        <a href="{{ route('siswa.history') }}"
           class="flex items-center space-x-3 p-3 rounded-xl hover:bg-[#065f46] transition duration-200">
            <span class="text-lg">📜</span>
            <span class="font-medium text-emerald-100/80">Riwayat</span>
        </a>

    </nav>

    <div class="mt-auto">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="w-full flex items-center space-x-3 p-2 px-5 rounded-lg bg-[#b45309] hover:bg-[#92400e] transition duration-200 text-sm font-semibold">
                <span>🚪</span>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>

<!-- MAIN -->
<main class="flex-1 overflow-y-auto p-12">

<header class="mb-10">

    <h1 class="text-4xl font-bold text-[#064e3b]">
        Halo, {{ auth()->user()->name }} 👋
    </h1>

    <p class="text-gray-500 mt-2 text-lg">
        <span id="realtime-clock"></span>
    </p>

    <p class="text-gray-500 text-lg">
        Selamat datang di perpustakaan sekolah
    </p>

</header>


<!-- CARD INFO -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">

    <div class="bg-white p-10 rounded-3xl shadow-sm border border-emerald-50">
        <h3 class="text-5xl font-extrabold text-[#059669] mb-2">
            {{ $books->count() }}
        </h3>
        <p class="text-gray-400 font-medium tracking-wide">
            Total Judul Buku
        </p>
    </div>

    <div class="bg-white p-10 rounded-3xl shadow-sm border border-emerald-50">
        <h3 class="text-5xl font-extrabold text-[#059669] mb-2">
            {{ $books->where('stok','>',0)->count() }}
        </h3>
        <p class="text-gray-400 font-medium tracking-wide">
            Buku Tersedia
        </p>
    </div>

</div>


<!-- TABEL BUKU -->
<section class="bg-white rounded-3xl shadow-sm border border-emerald-50 overflow-hidden">

<div class="p-8 border-b border-gray-50">
    <h2 class="text-xl font-bold text-[#064e3b]">
        Katalog Koleksi Buku
    </h2>
</div>

<div class="p-8">

<table class="w-full">

<thead>
<tr class="text-left text-sm font-semibold text-gray-400 uppercase tracking-wider">
    <th class="pb-6">Judul Buku</th>
    <th class="pb-6">Penulis</th>
    <th class="pb-6">Penerbit</th>
    <th class="pb-6">Tahun</th>
    <th class="pb-6">Stok</th>
    <th class="pb-6">Status</th>
</tr>
</thead>

<tbody>

@forelse ($books as $book)

<tr class="border-t border-gray-50">
    <td class="py-4 font-semibold text-gray-700">{{ $book->judul }}</td>
    <td class="py-4 text-gray-500">{{ $book->penulis }}</td>
    <td class="py-4 text-gray-500">{{ $book->penerbit }}</td>
    <td class="py-4 text-gray-500 text-center">{{ $book->tahun_terbit }}</td>
    <td class="py-4 text-gray-500 text-center">{{ $book->stok }}</td>

    <td class="py-4">
        @if($book->stok > 0)
            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">
                Tersedia
            </span>
        @else
            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">
                Kosong
            </span>
        @endif
    </td>
</tr>

@empty
<tr>
    <td colspan="6" class="py-16 text-center text-gray-400 italic">
        Belum ada koleksi buku tersedia.
    </td>
</tr>
@endforelse

</tbody>
</table>

</div>
</section>

</main>


<!-- REALTIME CLOCK SCRIPT -->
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

</body>
</html>
