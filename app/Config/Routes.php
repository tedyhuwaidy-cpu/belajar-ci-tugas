<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


$routes->get('/', 'Home::index');
$routes->get('harga', 'Home::harga');


// Rute Ekstra (Bawaan project Anda)
$routes->get('/produk', 'ProdukController::index');
$routes->get('/keranjang', 'TransaksiController::index');

// Rute Pelanggan Bikin Pesanan & Keranjang Belanja (Publik)
$routes->get('pesanan/tambah', 'Pesanan::tambah');
$routes->post('pesanan/simpan', 'Pesanan::simpan');
$routes->get('pesanan/sukses', 'Pesanan::sukses');
$routes->post('pesanan/tambah_keranjang', 'Pesanan::tambah_keranjang');
$routes->get('pesanan/hapus_keranjang/(:num)', 'Pesanan::hapus_keranjang/$1');

// Rute Autentikasi / Login
$routes->get('login', 'Auth::index');
$routes->post('login/proses', 'Auth::proses');
$routes->get('logout', 'Auth::logout');



// 2. RUTE ADMIN (Wajib Login)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    
    // Fitur Kelola Layanan
    $routes->get('layanan', 'Layanan::index');
    $routes->get('layanan/tambah', 'Layanan::tambah');
    $routes->post('layanan/simpan', 'Layanan::simpan');
    $routes->get('layanan/ubah/(:num)', 'Layanan::ubah/$1');
    $routes->post('layanan/update/(:num)', 'Layanan::update/$1');
    $routes->get('layanan/hapus/(:num)', 'Layanan::hapus/$1');
    $routes->get('layanan/cetak_pdf', 'Layanan::cetak_pdf');

    // Fitur Manajemen Data Pesanan (Tabel Admin)
    $routes->get('pesanan', 'Pesanan::index');
    $routes->get('pesanan/ubah/(:num)', 'Pesanan::ubah/$1');
    $routes->post('pesanan/update/(:num)', 'Pesanan::update/$1');
    $routes->get('pesanan/hapus/(:num)', 'Pesanan::hapus/$1');
    
});