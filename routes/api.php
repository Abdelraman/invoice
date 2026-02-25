<?php

Route::post('/login', 'AuthController@login');
Route::post('/register', 'AuthController@register');

Route::middleware('auth:sanctum')->group(function () {

    //user route
    Route::get('/user', 'AuthController@user');

    //contract routes
    Route::prefix('contracts/{contract}')->group(function () {
        Route::get('/summary', 'ContractController@summary');
    });

    //contract invoice routes
    Route::prefix('contracts/{contract}')->group(function () {
        Route::post('/invoices', 'InvoiceController@store');
        Route::get('/invoices', 'InvoiceController@index');
    });

    //invoice routes
    Route::prefix('invoices/{invoice}')->group(function () {
        Route::get('/', 'InvoiceController@show');
        Route::post('/payments', 'InvoiceController@storePayment');
    });
});