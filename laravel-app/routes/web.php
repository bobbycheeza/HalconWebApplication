<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'PublicController@index')->name('home');

Route::get('/login', 'AuthController@showLogin')->name('login');
Route::post('/login', 'AuthController@login')->name('login.submit');

Route::post('/logout', 'AuthController@logout')
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth','can:staff'])->group(function () {

    Route::get('/dashboard', 'DashboardController@index')
        ->name('dashboard');

    Route::resource('users', 'UserController')
        ->except(['show', 'destroy'])
        ->middleware('can:manage-users');

    Route::get('/orders/archived', 'OrderController@archived')
        ->name('orders.archived');

    Route::post('/orders/archived/{id}/restore', 'OrderController@restore')
        ->name('orders.restore');

    Route::get('/orders/archived/{id}/edit', 'OrderController@editArchived')->name('orders.archived.edit');
    Route::put('/orders/archived/{id}', 'OrderController@updateArchived')->name('orders.archived.update');
    Route::resource('orders','OrderController')->only(['create','store'])->middleware('can:create-orders');
    Route::resource('orders','OrderController')->only(['destroy'])->middleware('can:edit-orders');
    Route::resource('orders','OrderController')->only(['edit','update']);
    Route::resource('orders','OrderController')->only(['index','show']);
});
