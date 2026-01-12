@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow mt-10">
    <h1 class="text-2xl font-bold mb-6 text-center">Tambah Produk</h1>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold mb-1">Nama Produk</label>
            <input type="text" name="nama" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Harga</label>
            <input type="number" name="harga" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-yellow-500" required>
        </div>

        <div>
            <label class="block font-semibold mb-1">Upload Gambar Produk</label>
            <input type="file" name="gambar" class="w-full border p-2 rounded">
        </div>

        <div class="flex justify-between items-center">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold transition">
                Simpan
            </button>
            <a href="{{ route('products.index') }}" class="text-gray-600 hover:underline">Kembali</a>
        </div>
    </form>
</div>
@endsection
