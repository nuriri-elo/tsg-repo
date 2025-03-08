<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/fg-ministries', function () {
    return view('fg-ministries');
})->name('fg-ministries');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');