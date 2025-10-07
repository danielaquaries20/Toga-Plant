<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Plant::listPlant');
$routes->get('/list-plant', 'Plant::listPlant');

$routes->get('/detail-plant/(:segment)', 'Plant::detail/$1');
