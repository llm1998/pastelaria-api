<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

/** Customer Routes */
$router->group(['prefix' => 'customers'], function() use ($router) {
    $router->get('/', 'CustomerController@index');
    $router->post('/', 'CustomerController@store');
    $router->get('/{customer}', 'CustomerController@show');
    $router->put('/{id}', 'CustomerController@update');
    $router->delete('/{customer}', 'CustomerController@destroy');
});

/** Product Routes */
$router->group(['prefix' => 'products'], function() use ($router) {
    $router->get('/', 'ProductController@index');
    $router->post('/', 'ProductController@store');
    $router->get('/{product}', 'ProductController@show');
    $router->put('/{product}', 'ProductController@update');
    $router->delete('/{product}', 'ProductController@destroy');
});

/** Storage Routes */
$router->get('/storage/{path:.*}', 'StorageController@serve');

/** Purchase Order Routes */
$router->group(['prefix' => 'purchase-orders'], function() use ($router) {
    $router->get('/', 'PurchaseOrderController@index');
    $router->post('/', 'PurchaseOrderController@store');
    $router->get('/{id}', 'PurchaseOrderController@show');
    $router->put('/{id}', 'PurchaseOrderController@update');
    $router->delete('/{id}', 'PurchaseOrderController@destroy');
});
