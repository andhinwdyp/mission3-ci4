<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Auth::login');

$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('logout', 'Auth::logout');

$routes->get('no-access', function(){
    echo view('layout/header');
    echo view('partials/nav');
    echo view('no_access');
    echo view('layout/footer');
});

// Admin group (filter auth:admin)
$routes->group('admin', ['filter' => 'auth:admin'], function($routes){
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('courses', 'Admin\CourseController::index');
    $routes->get('courses/create', 'Admin\CourseController::create');
    $routes->post('courses/store', 'Admin\CourseController::store');
    $routes->get('courses/edit/(:num)', 'Admin\CourseController::edit/$1');
    $routes->post('courses/update/(:num)', 'Admin\CourseController::update/$1');
    $routes->get('courses/delete/(:num)', 'Admin\CourseController::delete/$1');

    $routes->get('students', 'Admin\StudentController::index');
    $routes->get('students/create', 'Admin\StudentController::create');
    $routes->post('students/store', 'Admin\StudentController::store');
    $routes->get('students/edit/(:num)', 'Admin\StudentController::edit/$1');
    $routes->post('students/update/(:num)', 'Admin\StudentController::update/$1');
    $routes->get('students/delete/(:num)', 'Admin\StudentController::delete/$1');
});

// Student group (filter auth:student)
$routes->group('student', ['filter' => 'auth:student'], function($routes){
    $routes->get('dashboard', 'Student\Dashboard::index');
    $routes->get('courses', 'Student\CourseController::index');
    $routes->post('courses/enroll/(:num)', 'Student\CourseController::enroll/$1');
});