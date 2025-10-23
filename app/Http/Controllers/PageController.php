<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login() {
        return view('login');
    }

    public function processLogin(Request $request) {
        $username = $request->input('username');
        $password = $request->input('password');
        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request) {
        $username = $request->query('username');
        return view('dashboard', compact('username'));
    }

    public function profile(Request $request) {
        $username = $request->query('username');
        return view('profile', compact('username'));
    }

    public function pengelolaan() {
        $produk = [
            [
                'nama' => 'Jaket Hoodie',
                'harga' => 199000,
                'kategori' => 'Jaket',
                'stok' => 7,
                'gambar' => 'images/produk/hoodie.jpeg'
            ],
            [
                'nama' => 'Kaos Oversize',
                'harga' => 79000,
                'kategori' => 'Fashion',
                'stok' => 12,
                'gambar' => 'images/produk/kaos.jpeg'
            ],
            [
                'nama' => 'Celana Cargo',
                'harga' => 129000,
                'kategori' => 'Fashion',
                'stok' => 8,
                'gambar' => 'images/produk/cargo.jpeg'
            ],
            [
                'nama' => 'Sneakers Street',
                'harga' => 249000,
                'kategori' => 'Sepatu',
                'stok' => 5,
                'gambar' => 'images/produk/sneakers.jpeg'
            ],
            [
                'nama' => 'Topi Denim',
                'harga' => 59000,
                'kategori' => 'Aksesoris',
                'stok' => 15,
                'gambar' => 'images/produk/topi.jpeg'
            ]
        ];
        return view('pengelolaan', compact('produk'));
    }
}