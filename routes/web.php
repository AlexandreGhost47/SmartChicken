<?php

use Illuminate\Support\Facades\Route;//importe les classes Route pour pouvoir ecrire Route::get(...)

Route::get('/', function () {
    return view('welcome');
});

