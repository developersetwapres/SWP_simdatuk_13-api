<?php

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // dd(Hash::make('KMZzaid01%'));
    return view('welcome');
});


Route::get('/test-application', function () {
    return 'This is a test application.';
});
