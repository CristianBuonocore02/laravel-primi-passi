<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name("home");

Route::get('/AboutUs', function () {
    return view('AboutUs');
})->name("AboutUs");

Route::get('/contacts', function () {
    return view('contacts');
})->name("contacs");
