<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Home::index');

$routes->group('api', function ($routes) {

    // ================= CURAH HUJAN (CRUD LENGKAP) =================
    $routes->get('curah_hujan', 'CurahHujan::index');          // READ ALL
    $routes->get('curah_hujan/(:num)', 'CurahHujan::show/$1'); // READ ONE
    $routes->post('curah_hujan', 'CurahHujan::create');        // CREATE
    $routes->put('curah_hujan/(:num)', 'CurahHujan::update/$1'); // UPDATE
    $routes->delete('curah_hujan/(:num)', 'CurahHujan::delete/$1'); // DELETE

    // ================= DEBIT =======================
    $routes->get('debit', 'Debit::index');
    $routes->post('debit', 'Debit::create');
    $routes->put('debit/(:num)', 'Debit::update/$1');
    $routes->delete('debit/(:num)', 'Debit::delete/$1');

    // ================= TMA =========================
    $routes->get('tma', 'Tma::index');
    $routes->post('tma', 'Tma::create');
    $routes->put('tma/(:num)', 'Tma::update/$1');
    $routes->delete('tma/(:num)', 'Tma::delete/$1');

    // ================= KLIMATOLOGI =================
    $routes->get('klimatologi', 'Klimatologi::index');
    $routes->post('klimatologi', 'Klimatologi::create');
    $routes->put('klimatologi/(:num)', 'Klimatologi::update/$1');
    $routes->delete('klimatologi/(:num)', 'Klimatologi::delete/$1');

    // ================= UPLOAD CSV ==================
    $routes->get('upload-test', 'UploadCsv::test');
    $routes->post('upload-csv/(:segment)', 'UploadCsv::upload/$1');
});

