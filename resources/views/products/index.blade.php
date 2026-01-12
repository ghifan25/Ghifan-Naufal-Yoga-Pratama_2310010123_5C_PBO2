@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="flex justify-between items-center mb-6 flex-col md:flex-row gap-4">
        <!-- Judul -->
        <h1 class="text-3xl font-bold">Katalog Speedshop25</h1>

        <!-- Tombol tambah produk  -->
        <a href="{{ route('products.create') }}" 
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition shadow">
            + Tambah Produk
        </a>
    </div>

    <!-- Hasil search -->
    @if(request('search'))
    <div class="bg-yellow-100 text-yellow-800 p-3 rounded mb-4">
        Hasil pencarian untuk: <span class="font-semibold">{{ request('search') }}</span>
    </div>
    @endif

    <!-- Notifikasi sukses  -->
    @if(session('success'))
    <div class="bg-green-500 text-white p-3 mb-4 rounded">
        {{ session('success') }}
    </div>
    @endif

    <!-- Grid produk -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @forelse($products as $product)
        <div class="bg-white shadow-lg rounded-xl p-4 flex flex-col">
            <!-- Gambar produk -->
            @if($product->gambar)
                <img src="{{ asset('storage/' . $product->gambar) }}" alt="Gambar Produk"
                     class="w-full h-40 object-cover rounded-md mb-3">
            @else
                <div class="w-full h-40 bg-gray-300 rounded-md flex items-center justify-center mb-3">
                    <span class="text-gray-600">No Image</span>
                </div>
            @endif

            <!-- Nama & harga -->
            <h2 class="text-xl font-semibold">{{ $product->nama }}</h2>
            <p class="text-gray-700 font-bold mb-3">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>

            <!-- Action buttons -->
            <div class="mt-auto flex justify-between gap-2">
                <a href="{{ route('products.edit', $product->id) }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded-md transition">
                   Edit
                </a>

                <form action="{{ route('products.destroy', $product->id) }}" method="POST" 
                      onsubmit="return confirm('Yakin hapus produk?')">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-md transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <p class="text-gray-600 col-span-full">Belum ada produk ditambahkan.</p>
        @endforelse

    </div>
</div>
@endsection
