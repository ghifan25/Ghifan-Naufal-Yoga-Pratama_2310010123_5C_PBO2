@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-[70vh] text-center px-4 bg-gradient-to-b from-gray-100 to-gray-200">

    <!-- Judul -->
    <h1 class="text-5xl md:text-6xl font-extrabold mb-6 text-gray-800">
        Selamat Datang di Katalog Speedshop25!
    </h1>

    <!-- Deskripsi -->
    <p class="text-xl md:text-2xl text-gray-600 mb-10 max-w-3xl">
        Speedshop25, solusi tepat untuk upgrade motor kesayanganmu. 
        Upgrade motormu mulai dari baut titanium, pengereman, hingga velg.
        Semua ready di sini boskuu!
    </p>

    <!-- Tombol Lihat Katalog -->
    <a href="{{ route('products.index') }}" 
       class="bg-yellow-500 text-white px-12 py-5 md:px-16 md:py-6 text-xl md:text-2xl rounded-lg font-bold 
              hover:bg-yellow-600 transition transform hover:scale-105 motion-safe:animate-pulse shadow-xl hover:shadow-2xl">
       Cek Katalog
    </a>

</div>
@endsection
