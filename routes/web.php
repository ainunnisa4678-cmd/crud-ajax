<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('barangs.index');
});

Route::get('/barangs', function () {
    return view('barangs.index');
});
