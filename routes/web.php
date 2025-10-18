<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('pelanggan.home');
});

Route::get('/produk', function () {
    return view('pelanggan.produk');
});

Route::get('/tentang', function () {
    return view('pelanggan.tentang');
});

Route::get('/login', function () {
    return view('pelanggan.login');
});

Route::get('/pesan/{id}', function ($id) {
    $products = [
        1 => ['nama' => 'Banten Canang', 'harga' => 'Rp 10.000'],
        2 => ['nama' => 'Banten Pejati', 'harga' => 'Rp 75.000'],
        3 => ['nama' => 'Banten Daksina', 'harga' => 'Rp 50.000'],
    ];

    $product = $products[$id] ?? null;

    if (!$product) {
        abort(404);
    }

    return view('pelanggan.pesan', compact('product'));
});