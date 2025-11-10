<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/form', function () {
    return view('pages.form');
});

Route::get('/table', function () {
    return view('pages.table');
});