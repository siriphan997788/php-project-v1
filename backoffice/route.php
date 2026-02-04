<?php
/**
 * Route Configuration
 * กำหนด routes ทั้งหมดของ application
 * 
 * รูปแบบ: Router::method('path', 'Controller@action')
 */

// หน้าแรก
Router::get('/', 'HomeController@index');
Router::get('/home', 'HomeController@index');

// Dashboard
Router::get('/dashboard', 'DashboardController@index');

// Products CRUD
Router::get('/products', 'ProductController@index');
Router::get('/products/create', 'ProductController@create');
Router::post('/products/store', 'ProductController@store');
Router::get('/products/{id}', 'ProductController@show');
Router::get('/products/{id}/edit', 'ProductController@edit');
Router::post('/products/{id}/update', 'ProductController@update');
Router::post('/products/{id}/delete', 'ProductController@delete');

// ตัวอย่างหน้าเปล่า
Router::get('/example', 'ExampleController@index');

// UI Components
Router::get('/components', 'ComponentsController@index');

// Authentication
Router::get('/login', 'AuthController@loginForm');
Router::post('/login', 'AuthController@login');
Router::get('/logout', 'AuthController@logout');
