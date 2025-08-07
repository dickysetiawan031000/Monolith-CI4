<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$routes->get('/test-db', function () {
    try {
        $db = \Config\Database::connect();
        echo "Koneksi ke DB berhasil: " . $db->getDatabase();
    } catch (\Throwable $e) {
        echo "Gagal konek: " . $e->getMessage();
    }
});

$routes->group('categories', function ($routes) {
    $routes->get('/', 'CategoryController::index');
    $routes->get('list', 'CategoryController::list');
    $routes->post('store', 'CategoryController::store');
    $routes->get('edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('update/(:num)', 'CategoryController::update/$1');
    $routes->delete('delete/(:num)', 'CategoryController::delete/$1');
});

$routes->group('products', function ($routes) {
    $routes->get('/', 'ProductController::index');
    $routes->get('list', 'ProductController::list'); // jika perlu datatable ajax
    $routes->get('create', 'ProductController::create');
    $routes->post('store', 'ProductController::store');
    $routes->get('edit/(:num)', 'ProductController::edit/$1');
    $routes->post('update/(:num)', 'ProductController::update/$1');
    $routes->delete('delete/(:num)', 'ProductController::delete/$1');
    $routes->get('products/list', 'ProductController::list');
});




