<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Siswa Perpus')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background-color: #f0fdf4; 
        }
        /* Mengatur transisi halus untuk hover */
        .nav-link { transition: all 0.2s ease-in-out; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="w-72 bg-[#064e3b] text-white flex flex-col p-6 shadow-2xl relative z-10">
        <div class="mb-10 px-2">
            <h2 class="text-2xl font-bold tracking-tight border-b border-emerald-800 pb-4 flex items-center gap-2">
                <span class="text-2xl"></span> Siswa Perpus
            </h2>
        </div>

        <nav class="flex-1 space-y-3">
            {{-- Navigasi Dashboard --}}
            <a href="{{ route('siswa.dashboard') }}" 
               class="nav-link flex items-center space-x-3 p-4 rounded-2xl {{ request()->routeIs('siswa.dashboard') ? 'bg-[#14532d] shadow-lg border border-emerald-700/50' : 'hover:bg-emerald-800/50 text-emerald-100/80 hover:text-white' }}">
                <span class="text-lg text-white">🏠</span>
                <span class="font-semibold">Dashboard</span>
            </a>
            
            {{-- Navigasi Peminjaman --}}
            <a href="{{ route('siswa.peminjaman') }}" 
               class="nav-link flex items-center space-x-3 p-4 rounded-2xl {{ request()->routeIs('siswa.peminjaman') ? 'bg-[#14532d] shadow-lg border border-emerald-700/50' : 'hover:bg-emerald-800/50 text-emerald-100/80 hover:text-white' }}">
                <span class="text-lg text-white">📚</span>
                <span class="font-semibold">Peminjaman</span>
            </a>

            {{-- Navigasi Pengembalian --}}
            <a href="{{ route('siswa.pengembalian') }}" 
               class="nav-link flex items-center space-x-3 p-4 rounded-2xl {{ request()->routeIs('siswa.dipinjam') ? 'bg-[#14532d] shadow-lg border border-emerald-700/50' : 'hover:bg-emerald-800/50 text-emerald-100/80 hover:text-white' }}">
                <span class="text-lg text-white">🔄</span>
                <span class="font-semibold">Pengembalian</span>
            </a>
            {{-- Navigasi History --}}
            <a href="{{ route('siswa.history') }}" 
               class="nav-link flex items-center space-x-3 p-4 rounded-2xl {{ request()->routeIs('siswa.dipinjam') ? 'bg-[#14532d] shadow-lg border border-emerald-700/50' : 'hover:bg-emerald-800/50 text-emerald-100/80 hover:text-white' }}">
                <span class="text-lg text-white">📜</span>
                <span class="font-semibold">Riwayat</span>
            </a>
        </nav>

        {{-- Logout --}}
        <div class="mt-auto pt-6">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 p-2 px-5 rounded-lg bg-[#b45309] hover:bg-[#92400e] transition duration-200 text-sm font-semibold">
                    <span class="text-base">🚪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-12">
        <header class="flex justify-between items-start mb-10">
            <div>
                <h1 class="text-4xl font-extrabold text-[#064e3b] tracking-tight">
                    @yield('header')
                </h1>
                <p class="text-emerald-700/60 mt-1 text-lg font-medium italic">
                    @yield('subtitle')
                </p>
            </div>
            
            <div class="hidden md:block bg-white px-6 py-3 rounded-2xl shadow-sm border border-emerald-50 text-emerald-800 font-bold">
                {{ date('d F Y') }}
            </div>
        </header>

        <div class="animate-fadeIn">
            @yield('content')
        </div>
    </main>

</body>
</html>