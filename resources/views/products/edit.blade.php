@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow mt-10">
    <h2 class="text-2xl font-bold mb-6 text-center">Edit Produk Variasi Motor</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-1">Nama Produk</label>
            <input type="text" name="nama" value="{{ $product->nama }}" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Harga</label>
            <input type="number" name="harga" value="{{ $product->harga }}" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>

        <div>
            <label class="block font-semibold mb-2">Gambar Produk</label>
            @if ($product->gambar)
                <img src="{{ asset('storage/'.$product->gambar) }}" class="w-full h-48 object-cover rounded mb-3 border" alt="gambar">
            @endif
            <input type="file" name="gambar" class="w-full border p-2 rounded">
        </div>

        <div class="flex justify-between items-center">
            <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                Update
            </button>
            <a href="{{ route('products.index') }}" class="text-gray-600 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection
