<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Perpus - Data Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; background-color: #f0fdf4; }</style>
</head>
<body class="flex h-screen overflow-hidden">

    <aside class="w-72 bg-[#064e3b] text-white flex flex-col p-6">
        <div class="mb-10"><h2 class="text-xl font-bold border-b border-emerald-800 pb-4">Admin Perpus</h2></div>
        <nav class="flex-1 space-y-3">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-[#065f46]">🏠 <span>Dashboard</span></a>
            <a href="#" class="flex items-center space-x-3 p-3 rounded-xl bg-[#14532d] shadow-lg">👥 <span>Data Siswa</span></a>
        </nav>
    </aside>

    <main class="flex-1 overflow-y-auto p-12">
        <header class="mb-10 flex justify-between items-center">
            <div>
                <h1 class="text-4xl font-bold text-[#064e3b]">Kelola Anggota</h1>
                <p class="text-gray-500 mt-2">Daftar siswa yang terdaftar di perpustakaan</p>
            </div>
            </header>

        <section class="bg-white p-8 rounded-3xl shadow-sm border border-emerald-50 mb-10">
            <h2 class="text-lg font-bold text-[#064e3b] mb-4">Tambah Anggota Baru</h2>
            <form action="{{ route('admin.siswa.store') }}" method="POST" class="grid grid-cols-3 gap-4">
                @csrf
                <input type="text" name="name" placeholder="Nama Lengkap" class="p-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none" required>
                <input type="email" name="email" placeholder="Email" class="p-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none" required>
                <input type="password" name="password" placeholder="Password" class="p-3 border rounded-xl focus:ring-2 focus:ring-emerald-500 outline-none" required>
                <button type="submit" class="bg-emerald-600 text-white font-bold rounded-xl hover:bg-emerald-700 transition px-6 py-3">Simpan Anggota</button>
            </form>
        </section>

        <section class="bg-white rounded-3xl shadow-sm border border-emerald-50 overflow-hidden">
            <div class="p-8"><table class="w-full text-left">
                <thead>
                    <tr class="text-sm font-semibold text-gray-400 uppercase tracking-wider">
                        <th class="pb-6">Nama</th>
                        <th class="pb-6">Email</th>
                        <th class="pb-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($siswas as $siswa)
                    <tr>
                        <td class="py-4 font-medium text-gray-700">{{ $siswa->name }}</td>
                        <td class="py-4 text-gray-500">{{ $siswa->email }}</td>
                        <td class="py-4 text-center">
                            <form action="{{ route('admin.siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Hapus siswa ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 font-bold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table></div>
        </section>
    </main>
</body>
</html>