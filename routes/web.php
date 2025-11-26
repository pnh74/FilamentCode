<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{code}', [App\Http\Controllers\QrCodeController::class, 'redirect']);
