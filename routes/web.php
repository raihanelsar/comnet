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

Route::get('/', 'App\Http\Controllers\HomepageController@index');
Route::get('/about', 'App\Http\Controllers\HomepageController@about');
Route::get('/layanan', 'App\Http\Controllers\HomepageController@layanan');
Route::get('/layanan/{slug}', 'App\Http\Controllers\HomepageController@pelangganperlayanan');
Route::get('/pelanggan', 'App\Http\Controllers\HomepageController@pelanggan');
Route::get('/pelanggan/{slug}', 'App\Http\Controllers\HomepageController@layananpelanggan');

Route::group(['prefix' => 'admin'], function() {
    Route::get('/', 'App\Http\Controllers\DashboardController@index');
    // route layanan 
    Route::resource('layanan', 'App\Http\Controllers\LayananController');
    // route pelanggan
    Route::resource('pelanggan', 'App\Http\Controllers\PelangganController');
    // route teknisi
    Route::resource('teknisi', 'App\Http\Controllers\TeknisiController');
    // router server
    Route::resource('server', 'App\Http\Controllers\ServerController');
  });
