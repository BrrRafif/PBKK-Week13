<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
}); 

Route::get('/halo', function () {
    return '<body style="margin:0;height:100vh;display:flex;justify-content:center;align-items:center;font-size:48px;">Hello, World!</body>'; 
});