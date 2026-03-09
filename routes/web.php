<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<h1>WORKING!</h1><p>Connected ang Laravel.</p>';
});

Route::get('/about', function () {
    return '<h1>About Page</h1><p>Test lang.</p>';
});

Route::get('/contact', function () {
    return '<h1>Contact Page</h1><p>Test lang.</p>';
});