@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-10">

    <h1 class="text-4xl font-bold text-center mb-8">Contact Kami</h1>
    <p class="text-center text-gray-600 mb-12">
        Hubungi kami melalui Instagram atau WhatsApp untuk pembelian, pertanyaan dan informasi lebih lanjut.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
        
        <!-- Card Instagram  -->
        <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center hover:shadow-2xl transition cursor-pointer">
            <img src="{{asset('image\instagram.jpg')}}" alt="Instagram" class="mb-4 w-24 h-24 object-contain">
            <h2 class="text-2xl font-semibold mb-2">Instagram</h2>
            <p class="text-gray-600">@speedshop_25</p>
        </div>

        <!-- Card WhatsApp -->
        <div class="bg-white rounded-lg shadow-lg p-6 flex flex-col items-center hover:shadow-2xl transition cursor-pointer">
            <img src="{{asset('image\wa.jpg')}}" alt="WhatsApp" class="mb-4 w-24 h-24 object-contain">
            <h2 class="text-2xl font-semibold mb-2">WhatsApp</h2>
            <p class="text-gray-600">+62 812-3456-7890</p>
        </div>

    </div>
</div>
@endsection
