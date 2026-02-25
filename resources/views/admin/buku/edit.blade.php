@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-10 text-center md:text-left">
        <h2 class="text-4xl font-extrabold text-[#064e3b] tracking-tight">Edit Buku</h2>
        <p class="text-gray-500 mt-2 text-lg font-medium">Perbarui data buku koleksi perpustakaan Anda.</p>
    </div>

    <div class="bg-white p-10 rounded-[2.5rem] shadow-xl shadow-emerald-900/5 border border-emerald-50 transition-all duration-300">
        <form action="{{ route('admin.buku.update', $book->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Judul Buku --}}
            <div class="space-y-2">
                <label class="block text-sm font-bold text-[#064e3b] uppercase tracking-widest ml-1">Judul Buku</label>
                <input type="text" name="judul" value="{{ $book->judul }}" 
                    class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition-all outline-none font-medium"
                    placeholder="Masukkan judul buku..." required>
                @error('judul')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Tahun Terbit --}}
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-[#064e3b] uppercase tracking-widest ml-1">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit }}" 
                        class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition-all outline-none font-medium"
                        placeholder="Contoh: 2024" required>
                    @error('tahun_terbit')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Stok --}}
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-[#064e3b] uppercase tracking-widest ml-1">Stok Buku</label>
                    <input type="number" name="stok" value="{{ $book->stok }}" 
                        class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition-all outline-none font-medium"
                        placeholder="Jumlah stok..." required>
                    @error('stok')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
                
            {{-- Penulis --}}
            <div class="space-y-2">
                <label class="block text-sm font-bold text-[#064e3b] uppercase tracking-widest ml-1">Penulis</label>
                <input type="text" name="penulis" value="{{ $book->penulis }}"
                    class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition-all outline-none font-medium"
                    placeholder="Nama penulis..." required>
                @error('penulis')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Penerbit --}}
            <div class="space-y-2">
                <label class="block text-sm font-bold text-[#064e3b] uppercase tracking-widest ml-1">Penerbit</label>
                <input type="text" name="penerbit" value="{{ $book->penerbit }}"
                    class="w-full px-5 py-4 rounded-2xl border border-gray-100 bg-gray-50 focus:bg-white focus:ring-4 focus:ring-emerald-100 focus:border-emerald-500 transition-all outline-none font-medium"
                    placeholder="Nama penerbit..." required>
                @error('penerbit')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Button Group --}}
            <div class="flex items-center justify-end gap-4 pt-6">
                <a href="{{ route('admin.buku.index') }}" 
                    class="px-8 py-4 rounded-2xl bg-gray-100 text-gray-500 font-bold hover:bg-gray-200 transition-all duration-200">
                    Batal
                </a>
                <button type="submit" 
                    class="px-8 py-4 rounded-2xl bg-emerald-600 text-white font-bold shadow-lg shadow-emerald-200 hover:bg-emerald-700 hover:-translate-y-1 transition-all duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection