<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Perpus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background-color: #f0fdf4; 
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="w-72 bg-[#064e3b] text-white flex flex-col p-6 shadow-xl shrink-0">
        <div class="mb-10">
            <h2 class="text-xl font-bold tracking-wide border-b border-emerald-800 pb-4">Admin Perpus</h2>
        </div>

        <nav class="flex-1 space-y-3">
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center space-x-3 p-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-[#14532d] shadow-lg border border-emerald-700/50' : 'hover:bg-[#065f46]' }} transition">
                <span class="text-lg">🏠</span>
                <span class="font-medium">Dashboard</span>
            </a>
            
            <a href="{{ route('admin.buku.index') }}" 
               class="flex items-center space-x-3 p-3 rounded-xl {{ request()->routeIs('admin.buku.*') ? 'bg-[#14532d] shadow-lg border border-emerald-700/50' : 'hover:bg-[#065f46]' }} transition">
                <span class="text-lg">📚</span>
                <span class="font-medium">Kelola Buku</span>
            </a>

            <a href="#" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-[#065f46] transition">
                <span class="text-lg">👥</span>
                <span class="font-medium text-emerald-100/80">Data Siswa</span>
            </a>

            <a href="{{ route('admin.transaksi.index') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-[#065f46] transition">
                <span class="text-lg">🕒</span>
                <span class="font-medium text-emerald-100/80">Transaksi</span>
            </a>
        </nav>

        <div class="mt-auto pt-4 border-t border-emerald-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 p-2 px-5 rounded-lg bg-[#b45309] hover:bg-[#92400e] transition text-sm font-semibold">
                    <span class="text-base">🚪</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 overflow-y-auto p-12">
        @yield('content')
    </main>

</body>
</html>