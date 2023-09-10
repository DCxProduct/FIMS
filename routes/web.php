<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', ['uses' => 'App\Http\Controllers\ManageaccessController@index']);

Route::any('/{controller}/{id?}/{method?}', ['uses' => 'App\Http\Controllers\ManageaccessController@index'])
    ->where(['id' => '[0-9]+', 'controller' => '[0-9a-z]+', 'method' => '[_a-z]+'])->name('route.front');
