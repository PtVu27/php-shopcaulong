<?php
/**
 * Routes Configuration
 */

// Home routes
$router->get('/', 'HomeController@index');
$router->get('/about', 'HomeController@about');
$router->get('/contact', 'HomeController@contact');

// Product routes
$router->get('/products', 'ProductController@index');
$router->get('/product/{slug}', 'ProductController@show');
$router->get('/search', 'ProductController@search');
$router->get('/api/search', 'ProductController@searchAjax');

// Category routes
$router->get('/categories', 'CategoryController@index');
$router->get('/category/{slug}', 'CategoryController@show');

// Auth routes
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login');
$router->get('/register', 'AuthController@registerForm');
$router->post('/register', 'AuthController@register');
$router->get('/logout', 'AuthController@logout');

// Cart routes
$router->get('/cart', 'CartController@index');
$router->post('/cart/add', 'CartController@add');
$router->post('/cart/update', 'CartController@update');
$router->post('/cart/remove', 'CartController@remove');
$router->get('/checkout', 'CartController@checkout');
$router->post('/checkout', 'CartController@placeOrder');

// Profile routes
$router->get('/profile', 'ProfileController@index');
$router->post('/profile/update', 'ProfileController@update');
