@extends('layouts.app')

@section('title', 'Pengelolaan Produk')

@section('content')
<h2 class="text-2xl font-semibold text-center mb-6">Daftar Produk</h2>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($produk as $item)
    <div class="bg-white rounded-xl shadow-card p-5 hover:-translate-y-1 transition-transform">
        <div class="text-center">
            <img src="{{ asset($item['gambar']) }}" alt="{{ $item['nama'] }}"
                 class="w-full h-64 object-cover rounded-lg mb-4">
            
            <h3 class="font-semibold text-lg mb-2">{{ $item['nama'] }}</h3>
            <p class="text-gray-500 mb-1">Kategori: {{ $item['kategori'] }}</p>
            <p class="text-gray-700 mb-1">Harga: Rp{{ number_format($item['harga'], 0, ',', '.') }}</p>
            <p class="text-gray-500">Stok: {{ $item['stok'] }}</p>
            <button class="mt-3 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm">Lihat Detail</button>
        </div>
    </div>
    @endforeach
</div>
@endsection