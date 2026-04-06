<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', static function () {
    return redirect()->to(base_url('auth/login'));
});


// ── Auth routes (guest only — redirect ke dashboard jika sudah login) ──
$routes->group('auth', static function ($routes) {
    $routes->get('login',              'Auth::login');
    $routes->post('do-login',          'Auth::doLogin');
    $routes->get('register',           'Auth::register');
    $routes->post('do-register',       'Auth::doRegister');
});

// ── Protected routes (wajib login via AuthFilter) ───────
$routes->group('', ['filter' => 'auth'], static function ($routes) {

    $routes->get('auth/forgot-password',    'Auth::forgotPassword');
    $routes->post('auth/do-forgot-password','Auth::doForgotPassword');
    $routes->get('auth/logout',             'Auth::logout');

    // Dashboard
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('charts',    'Dashboard::charts');
    $routes->get('tables',    'Dashboard::tables');

    // Layout example pages
    $routes->get('pages/layout-static',        'Pages::layoutStatic');
    $routes->get('pages/layout-sidenav-light', 'Pages::layoutSidenavLight');
});