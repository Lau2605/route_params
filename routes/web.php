<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/category/{category}/products', function (string $category ) {
    return view('category_products', ['products'=> $category]);
});