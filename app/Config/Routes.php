<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

$routes->get('/', static function () {
    return redirect()->to(base_url('auth/login'));
});

// Auth routes
$routes->group('auth', static function ($routes) {
    $routes->get('login',               'Auth::login');
    $routes->post('do-login',           'Auth::doLogin');
    $routes->get('register',            'Auth::register');
    $routes->post('do-register',        'Auth::doRegister');
    $routes->get('forgot-password',     'Auth::forgotPassword');
    $routes->post('do-forgot-password', 'Auth::doForgotPassword');
    $routes->get('logout',              'Auth::logout');
});

// Protected routes — semua wajib login
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    // Halaman HTML
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('charts',    'Dashboard::charts');
    $routes->get('tables',    'Dashboard::tables');

    // AJAX endpoint — return JSON, bukan HTML
    // Dipanggil oleh fetch() di browser: GET /api/table-data?page=1&per_page=10
    $routes->get('api/table-data', 'Dashboard::tableData');

    // Layout example pages
    $routes->get('pages/layout-static',        'Pages::layoutStatic');
    $routes->get('pages/layout-sidenav-light', 'Pages::layoutSidenavLight');
});
