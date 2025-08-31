<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Routes untuk Hello controller
$routes->get('/hello', 'HelloController::index');

// Routes untuk Mahasiswa CRUD
$routes->get('/mahasiswa/list', 'MahasiswaController::list');
$routes->get('/mahasiswa/detail/(:segment)', 'MahasiswaController::detail/$1');
$routes->get('/mahasiswa/create', 'MahasiswaController::create');
$routes->post('/mahasiswa/store', 'MahasiswaController::store');
$routes->get('/mahasiswa/edit/(:segment)', 'MahasiswaController::edit/$1');
$routes->post('/mahasiswa/update/(:segment)', 'MahasiswaController::update/$1');
$routes->get('/mahasiswa/delete/(:segment)', 'MahasiswaController::delete/$1');
$routes->get('/mahasiswa/search', 'MahasiswaController::search');