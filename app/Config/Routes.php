<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
// $routes->match(['get', 'post'], '/login', 'Home::auth');
// $routes->match(['get', 'post'], '/register', 'Home::register');

// Rute ini hanya untuk yang BELUM LOGIN
$routes->match(['get', 'post'], '/login', 'Home::auth', ['filter' => 'guest']);
$routes->match(['get', 'post'], '/register', 'Home::register', ['filter' => 'guest']);

$routes->get('/logout', 'Home::logout');


$routes->group('dashboard', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'PostController::index');
    // Rute untuk List Tanaman dan Detail Tanaman di sisi User
    $routes->get('plants', 'Plant::index');
    $routes->get('plants/(:segment)', 'Plant::detail/$1');
    // $routes->get('tanaman', 'Plant::index');
    // $routes->get('tanaman/(:segment)', 'Plant::detail/$1');
    // TAMBAHKAN RUTE-RUTE BARU INI
    $routes->get('search', 'DashboardController::search');
    $routes->get('favorite', 'DashboardController::favorite');
    $routes->get('add-post', 'DashboardController::addPost');
    $routes->get('profile', 'DashboardController::profile');
    $routes->get('settings', 'DashboardController::settings');
});


// $routes->get('/list-plant', 'Plant::listPlant');
// $routes->get('/detail-plant/(:segment)', 'Plant::detail/$1');


$routes->group('admin', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    $routes->get('plants', 'Admin\DashboardController::managePlants');

    $routes->get('plants/create', 'Admin\DashboardController::createPlant'); // Menampilkan form
    $routes->post('plants/store', 'Admin\DashboardController::storePlant'); // Menyimpan data

    // TAMBAHKAN DUA RUTE INI
    $routes->get('plants/edit/(:num)', 'Admin\DashboardController::editPlant/$1'); // Menampilkan form edit
    $routes->post('plants/update/(:num)', 'Admin\DashboardController::updatePlant/$1'); // Memproses update

    // TAMBAHKAN RUTE INI
    $routes->post('plants/delete/(:num)', 'Admin\DashboardController::deletePlant/$1');


    $routes->get('users', 'Admin\DashboardController::manageUsers');



});