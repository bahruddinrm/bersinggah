<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/login', 'Auth::login');
$routes->post('/auth/doLogin', 'Auth::doLogin');
$routes->get('/logout', 'Auth::logout');
$routes->get('/auth/register', 'Auth::register');
$routes->post('/auth/doRegister', 'Auth::doRegister');

$routes->group('', ['filter' => 'auth'], function ($routes) {
    // $routes->get('/', 'pelanggan::index');

    //Admin
    $routes->get('/admin', 'admin::index');
    $routes->get('/admin/dashboard', 'admin::dashboard');
    $routes->get('/admin/barang', 'admin::barang');
    $routes->get('/admin/hapusBarang/(:num)', 'Admin::hapusBarang/$1');

    $routes->post('/admin/simpanBarang', 'admin::simpanBarang');
    $routes->post('/admin/updateBarang', 'admin::updateBarang');

    $routes->get('/daftarmenu/keranjang', 'daftarmenu::keranjang');
    $routes->post('/daftarmenu/tambahKeranjang', 'daftarmenu::tambahKeranjang');
    
    $routes->get('/', 'daftarmenu::index');
    $routes->get('/daftarmenu', 'daftarmenu::index');
    $routes->get('/daftarmenu/kategori/(:any)', 'daftarmenu::kategori/$1');
});
//Pelanggan

$routes->get('/login3', 'Auth::login3');
