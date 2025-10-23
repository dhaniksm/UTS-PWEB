@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="text-center py-10">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Selamat Datang, {{ $username ?? 'Pengunjung' }}!</h1>
    <p class="text-gray-500 mb-6">Jelajahi koleksi produk kami dengan tampilan baru yang lebih keren.</p>

    <div class="flex justify-center gap-4 flex-wrap">
        <a href="/pengelolaan" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">Lihat Produk</a>
        <a href="/profile?username={{ $username }}" class="bg-gray-700 hover:bg-gray-800 text-white px-6 py-3 rounded-lg">Profil Saya</a>
    </div>
</div>
@endsection