@extends('layouts.admin')

@section('content')
<div class="space-y-8">
    
    <div class="flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-4xl font-extrabold text-[#064e3b] tracking-tight">Kelola Koleksi Buku</h1>
            <p class="text-gray-500 mt-2 text-lg font-medium">Manajemen data buku perpustakaan kamu di sini.</p>
        </div>
        <a href="{{ route('admin.buku.create') }}" 
           class="bg-[#059669] hover:bg-[#047857] text-white px-6 py-3 rounded-2xl font-bold shadow-lg shadow-emerald-900/10 transition-all flex items-center gap-2 hover:-translate-y-1">
            <span class="text-xl">+</span> Tambah Koleksi
        </a>
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl flex items-center gap-3 animate-bounce">
            <span>✅</span>
            <span class="font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-emerald-50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-emerald-50/50 text-left border-b border-emerald-50">
                        <th class="p-6 text-[#064e3b] font-bold uppercase text-xs tracking-widest w-16 text-center">No</th>
                        <th class="p-6 text-[#064e3b] font-bold uppercase text-xs tracking-widest">Judul Buku</th>
                        {{-- Kolom Penulis dan Penerbit dipisah --}}
                        <th class="p-6 text-[#064e3b] font-bold uppercase text-xs tracking-widest">Penulis</th>
                        <th class="p-6 text-[#064e3b] font-bold uppercase text-xs tracking-widest">Penerbit</th>
                        <th class="p-6 text-[#064e3b] font-bold uppercase text-xs tracking-widest text-center">Tahun</th>
                        <th class="p-6 text-[#064e3b] font-bold uppercase text-xs tracking-widest text-center">Stok</th>
                        <th class="p-6 text-[#064e3b] font-bold uppercase text-xs tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($books as $index => $item)
                    <tr class="hover:bg-emerald-50/20 transition-colors duration-200">
                        <td class="p-6 text-center font-medium text-gray-400">{{ $index + 1 }}</td>
                        
                        {{-- Judul Buku --}}
                        <td class="p-6">
                            <div class="font-bold text-[#064e3b] text-lg">{{ $item->judul }}</div>
                        </td>

                        {{-- Penulis --}}
                        <td class="p-6">
                            <div class="text-sm text-gray-600 font-semibold">{{ $item->penulis }}</div>
                        </td>

                        {{-- Penerbit --}}
                        <td class="p-6">
                            <div class="text-sm text-gray-500 italic">{{ $item->penerbit }}</div>
                        </td>

                        {{-- Tahun Terbit --}}
                        <td class="p-6 text-center font-bold text-gray-500">
                            {{ $item->tahun_terbit }}
                        </td>

                        {{-- Stok --}}
                        <td class="p-6 text-center">
                            @if($item->stok > 0)
                                <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-xs font-extrabold whitespace-nowrap">
                                    📦 {{ $item->stok }} Buku
                                </span>
                            @else
                                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-xs font-extrabold whitespace-nowrap">
                                    ❌ Habis
                                </span>
                            @endif
                        </td>

                        {{-- Aksi --}}
                        <td class="p-6">
                            <div class="flex justify-center items-center gap-3">
                                <a href="{{ route('admin.buku.edit', $item->id) }}"
                                   class="text-amber-600 hover:text-white hover:bg-amber-500 font-bold text-xs bg-amber-50 px-4 py-2 rounded-xl transition-all">
                                    Edit
                                </a>

                                <form action="{{ route('admin.buku.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE') {{-- Penting agar Laravel mengenali method DELETE --}}
                                    <button type="submit"
                                            class="text-red-600 hover:text-white hover:bg-red-500 font-bold text-xs bg-red-50 px-4 py-2 rounded-xl transition-all">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-20 text-center"> {{-- Colspan jadi 7 karena kolom bertambah --}}
                            <div class="flex flex-col items-center">
                                <span class="text-6xl mb-4">📚</span>
                                <p class="text-emerald-900/40 font-bold text-xl italic">Belum ada koleksi buku di rak.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection