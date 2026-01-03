<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('main');
});
Route::get('/bus-trip', function () {
    return view('busList');
});
 
Route::get('/bus-seats', function () {
    return view('seats');
});
