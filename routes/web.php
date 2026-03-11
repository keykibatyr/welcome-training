<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home/home');
});

Route::get('/home2', function () {
    return view('home/home2');
});

Route::get('/home3', function () {
    return view('home/home3');
});


Route::get('/login', function(){
    return view('admin/auth/login');
}) -> name('login');

Route::post('/login', function(){
    return view('admin/auth/login');
}) -> name('login');

Route::get('/register', function(){
    return view('admin/auth/login');
}) -> name('register');
