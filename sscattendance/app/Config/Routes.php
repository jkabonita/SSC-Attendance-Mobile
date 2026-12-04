<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setAutoRoute(false);
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->post('logout', 'Auth::logout');
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('dashboard/getAttendanceStatus', 'Dashboard::getAttendanceStatus');
    $routes->get('dashboard/recordAttendance', 'Dashboard::recordAttendance');
    $routes->get('dashboard/viewAttendance', 'Dashboard::viewAttendance');
    $routes->post('dashboard/viewAttendance', 'Dashboard::viewAttendance');
    $routes->post('dashboard/updateAttendance', 'Dashboard::updateAttendance');
    $routes->post('dashboard/clearAttendance', 'Dashboard::clearAttendance');
    $routes->post('dashboard/deleteOfficer/(:num)', 'Officer::delete/$1');
    $routes->get('officer', 'Officer::index');
    $routes->match(['get', 'post'], 'officer/add', 'Officer::add');
    $routes->match(['get', 'post'], 'officer/edit/(:num)', 'Officer::edit/$1');
    $routes->post('officer/delete/(:num)', 'Officer::delete/$1');
    $routes->get('settings', 'Settings::index');
    $routes->post('settings/update', 'Settings::update');
    $routes->post('settings/verify', 'Settings::verify');
    $routes->get('print', 'PrintController::index');
    $routes->get('print/history', 'PrintController::history');
    $routes->post('print/attendance', 'PrintController::printAttendance');
});
$routes->options('api/(:any)', static fn () => service('response')->setStatusCode(204));
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->post('login', 'Auth::login');
    $routes->get('settings', 'Dashboard::settings');
    $routes->group('', ['filter' => 'api-auth'], static function ($routes) {
        $routes->get('me', 'Auth::me');
        $routes->post('logout', 'Auth::logout');
        $routes->get('dashboard', 'Dashboard::index');
        $routes->post('attendance/record', 'Dashboard::recordAttendance');
        $routes->get('attendance/view', 'Dashboard::viewAttendance');
        $routes->post('attendance/clear', 'Dashboard::clearAttendance');
        $routes->get('officers', 'Dashboard::getOfficers');
        $routes->get('officers/(:num)', 'Dashboard::getOfficer/$1');
        $routes->post('officers', 'Dashboard::addOfficer');
        $routes->put('officers/(:num)', 'Dashboard::editOfficer/$1');
        $routes->delete('officers/(:num)', 'Dashboard::deleteOfficer/$1');
        $routes->post('upload', 'Dashboard::upload');
        $routes->post('settings/system-name', 'Settings::updateSystemName');
    });
});
