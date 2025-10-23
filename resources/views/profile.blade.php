@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="flex justify-center items-center min-h-[60vh]">
    <div class="bg-white rounded-xl shadow-md p-8 w-full max-w-md text-center">
        <div class="w-24 h-24 mx-auto bg-linier-to-br from-blue-500 to-blue-700 rounded-full flex items-center justify-center text-white text-3xl font-bold mb-4">
            {{ strtoupper(substr($username ?? 'U', 0, 1)) }}
        </div>

        <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $username ?? 'Pengguna Tidak Dikenal' }}</h3>
        <p class="text-gray-500 mb-6">{{ strtolower($username ?? 'user') }}@example.com</p>

        <div class="text-left mb-6">
            <p class="text-gray-600 text-sm"><strong>Status:</strong> Aktif</p>
            <p class="text-gray-600 text-sm"><strong>Bergabung:</strong> Januari 2025</p>
            <p class="text-gray-600 text-sm"><strong>Role:</strong> Pengguna</p>
        </div>

        <a href="/dashboard?username={{ $username }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection