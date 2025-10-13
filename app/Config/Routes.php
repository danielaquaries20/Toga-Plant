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


$routes->group('admin', ['filter' => 'auth', 'namespace' => 'App\Controllers\Admin'], function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    $routes->group('plants', function($routes) {
        $routes->get('/', 'AdminPlantController::managePlants');

        $routes->get('create', 'AdminPlantController::createPlant');   // Tampilkan form create
        $routes->post('store', 'AdminPlantController::storePlant');     // Simpan data baru

        $routes->get('edit/(:num)', 'AdminPlantController::editPlant/$1'); // Tampilkan form edit
        $routes->post('update/(:num)', 'AdminPlantController::updatePlant/$1'); // Proses update

        $routes->post('delete/(:num)', 'AdminPlantController::deletePlant/$1'); // Hapus data
    });
    $routes->group('contribute', function($routes) {
        $routes->get('/', 'AdminContributeController::manageContributes');
        $routes->get('create', 'AdminContributeController::createContribute');
        $routes->post('store', 'AdminContributeController::storeContribute');
        $routes->get('edit/(:num)', 'AdminContributeController::editContribute/$1');
        $routes->post('update/(:num)', 'AdminContributeController::updateContribute/$1');
        $routes->post('delete/(:num)', 'AdminContributeController::deleteContribute/$1');
    });

    $routes->get('users', 'DashboardController::manageUsers');



});