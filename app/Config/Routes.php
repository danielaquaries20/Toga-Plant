<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->match(['get', 'post'], '/login', 'Home::auth');
$routes->match(['get', 'post'],'/register', 'Home::register');
$routes->get('/logout', 'Home::logout');

$routes->group('dashboard', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'PostController::index');
});


$routes->get('/list-plant', 'Plant::listPlant');

$routes->get('/detail-plant/(:segment)', 'Plant::detail/$1');
