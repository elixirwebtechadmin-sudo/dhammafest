<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->match(['GET', 'POST'], 'install', 'Install::index');

$routes->match(['GET', 'POST'], 'admin/login', 'Admin\Auth::login');
$routes->post('admin/logout', 'Admin\Auth::logout');

$routes->group('admin', ['filter' => 'admin', 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->match(['GET', 'POST'], 'account', 'Account::index');

    $routes->get('pages', 'Pages::index');
    $routes->post('pages/new', 'Pages::create');
    $routes->get('pages/(:num)', 'Pages::builder/$1');
    $routes->get('pages/(:num)/canvas', 'Pages::canvas/$1');
    $routes->post('pages/render', 'Pages::render');
    $routes->post('pages/(:num)/save', 'Pages::save/$1');
    $routes->post('pages/(:num)/discard', 'Pages::discard/$1');
    $routes->post('pages/(:num)/copy', 'Pages::copy/$1');
    $routes->post('pages/(:num)/unpublish', 'Pages::unpublish/$1');
    $routes->post('pages/(:num)/delete', 'Pages::delete/$1');
    $routes->get('revisions/(:num)', 'Pages::revision/$1');

    $routes->get('media', 'Media::index');
    $routes->get('media/list', 'Media::list');
    $routes->post('media/upload', 'Media::upload');
    $routes->post('media/(:num)/delete', 'Media::delete/$1');

    $routes->get('content/(:segment)', 'Entries::index/$1');
    $routes->match(['GET', 'POST'], 'content/(:segment)/new', 'Entries::edit/$1');
    $routes->match(['GET', 'POST'], 'content/(:segment)/(:num)', 'Entries::edit/$1/$2');
    $routes->post('content/(:segment)/(:num)/delete', 'Entries::delete/$1/$2');
    $routes->post('content/(:segment)/order', 'Entries::order/$1');

    $routes->get('messages', 'Messages::index');
    $routes->get('messages/export', 'Messages::export');
    $routes->get('messages/(:num)', 'Messages::show/$1');
    $routes->post('messages/(:num)/delete', 'Messages::delete/$1');
});
$routes->group('admin', ['filter' => 'admin:admin', 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes) {
    $routes->match(['GET', 'POST'], 'settings', 'Settings::index');
    $routes->match(['GET', 'POST'], 'menu', 'Settings::menu');
    $routes->get('users', 'Users::index');
    $routes->post('users/save', 'Users::save');
    $routes->post('users/(:num)/delete', 'Users::delete/$1');
});

$routes->post('form', 'Forms::send');
$routes->get('sitemap.xml', 'Site::sitemap');
$routes->get('robots.txt', 'Site::robots');
$routes->get('/', 'Site::page');
$routes->get('programmes/(:segment)', 'Site::entry/programme/$1');
$routes->get('reports/(:segment)', 'Site::entry/report/$1');
$routes->get('news/(:segment)', 'Site::entry/post/$1');
$routes->get('gallery/(:segment)', 'Site::entry/album/$1');
$routes->get('(:segment)', 'Site::page/$1');
$routes->set404Override('App\Controllers\Site::missing');
