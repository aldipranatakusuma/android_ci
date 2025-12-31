<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', function($routes) {
    // CURAH HUJAN
    $routes->get('curah-hujan', 'CurahHujan::index');
    $routes->post('curah-hujan', 'CurahHujan::create');
    // DEBIT
    $routes->get('debit', 'Debit::index');
    $routes->post('debit', 'Debit::create');
    // TMA
    $routes->get('tma', 'Tma::index');
    $routes->post('tma', 'Tma::create');
    // KLIMATOLOGI
    $routes->get('klimatologi', 'Klimatologi::index');
    $routes->post('klimatologi', 'Klimatologi::create');
});

