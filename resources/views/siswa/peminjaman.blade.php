@extends('layouts.siswa')

@section('content')

<h2 class="text-3xl font-bold mb-8 text-[#064e3b] flex items-center gap-2">
    📚 Peminjaman Buku
</h2>

{{-- ALERT --}}
@if(session('success'))
<div class="bg-emerald-100 border border-emerald-200 text-emerald-700 p-4 rounded-xl mb-6 shadow-sm">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-100 border border-red-200 text-red-700 p-4 rounded-xl mb-6 shadow-sm">
    {{ session('error') }}
</div>
@endif


<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

@foreach($books as $book)

<div class="bg-white rounded-2xl shadow-sm border border-emerald-50 p-6 
            hover:shadow-lg hover:-translate-y-1 transition duration-300">

    {{-- JUDUL --}}
    <h3 class="font-bold text-xl text-[#064e3b] mb-3">
        {{ $book->judul }}
    </h3>

    {{-- INFO --}}
    <div class="space-y-1 text-sm text-gray-600 mb-4">
        <p>✍️ Penulis : <span class="font-medium">{{ $book->penulis }}</span></p>
        <p>🏢 Penerbit : <span class="font-medium">{{ $book->penerbit }}</span></p>
    </div>

    {{-- STOK BADGE --}}
    <div class="mb-4">
        @if($book->stok > 0)
            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-bold">
                Stok : {{ $book->stok }} tersedia
            </span>
        @else
            <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">
                Stok Habis
            </span>
        @endif
    </div>


    {{-- BUTTON --}}
    @if($book->stok > 0)
    <form action="{{ route('siswa.peminjaman') }}" method="POST">
        @csrf
        <input type="hidden" name="buku_id" value="{{ $book->id }}">

        <button class="w-full bg-gradient-to-r from-emerald-600 to-green-500 
                       hover:from-emerald-700 hover:to-green-600
                       text-white py-2.5 rounded-xl font-semibold 
                       shadow-md transition duration-300">
            Pinjam Buku
        </button>
    </form>
    @else
        <button disabled
            class="w-full bg-gray-200 text-gray-400 py-2.5 rounded-xl font-semibold cursor-not-allowed">
            Tidak Tersedia
        </button>
    @endif

</div>

@endforeach

</div>

@endsection
