<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::index'); 
$routes->get('/login', 'Login::index');
$routes->post('/login/auth', 'Login::auth');
$routes->get('/logout', 'Login::logout');

//Dashboard
$routes->get('/dashboard_admin', 'AdminDashboard::index');
$routes->get('dashboard_owner', 'DashboardOwner::index');
$routes->post('dashboard_owner/hitung', 'DashboardOwner::hitung');
$routes->get('dashboardowner/kalkulator', 'DashboardOwner::kalkulator');


//pelangganOwner
$routes->get('pelanggan_owner', 'PelangganOwner::index');

//PesananOwner
$routes->get('pesanan_owner', 'PesananOwner::index');

//BahanBaku
$routes->get('/bahan_baku', 'BahanBaku::index');
$routes->post('/bahan_baku/save', 'BahanBaku::save');
$routes->get('/bahan_baku/edit/(:num)', 'BahanBaku::edit/$1');
$routes->get('/bahan_baku/delete/(:num)', 'BahanBaku::delete/$1');
// Menu
$routes->get('menu', 'Menu::index');                     // Tampilkan daftar + form
$routes->post('menu/save', 'Menu::save');               // Simpan data (tambah/update)
$routes->get('menu/edit/(:num)', 'Menu::edit/$1');      // Tampilkan form edit
$routes->get('menu/delete/(:num)', 'Menu::delete/$1');  // Hapus data
//keuangan
$routes->get('keuangan', 'Keuangan::index');
$routes->get('keuangan/create', 'Keuangan::create');
$routes->post('keuangan/store', 'Keuangan::store');
$routes->get('keuangan/edit/(:num)', 'Keuangan::edit/$1');
$routes->post('keuangan/update/(:num)', 'Keuangan::update/$1');
$routes->get('keuangan/delete/(:num)', 'Keuangan::delete/$1');
// Kalkulator pendapatan harian 
$routes->get('dashboardowner/kalkulator', 'DashboardOwner::kalkulatorPendapatan');
//Pelanggan Kasir
$routes->get('pelanggan', 'Pelanggan::index');
$routes->post('pelanggan/save', 'Pelanggan::save');
$routes->get('pelanggan/edit/(:num)', 'Pelanggan::edit/$1');
$routes->get('pelanggan/delete/(:num)', 'Pelanggan::delete/$1');
//Pesanan
$routes->get('/pesanan', 'PesananController::index');
$routes->post('/pesanan/simpan', 'PesananController::simpan');
$routes->get('/pesanan/edit/(:num)', 'PesananController::edit/$1');
$routes->post('/pesanan/update/(:num)', 'PesananController::update/$1');
$routes->get('/pesanan/delete/(:num)', 'PesananController::delete/$1');
/// Menu untuk Owner
$routes->get('menu', 'Menu::index');
$routes->post('menu/save', 'Menu::save');
$routes->get('menu/edit/(:num)', 'Menu::edit/$1');
$routes->get('menu/delete/(:num)', 'Menu::delete/$1');

// Menu untuk Kasir
$routes->get('menuKasir', 'MenuKasir::index');
$routes->post('menuKasir/save', 'MenuKasir::save');
$routes->get('menuKasir/edit/(:num)', 'MenuKasir::edit/$1');
$routes->get('menuKasir/delete/(:num)', 'MenuKasir::delete/$1');
