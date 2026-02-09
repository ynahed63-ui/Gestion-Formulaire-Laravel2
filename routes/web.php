<?php

use Illuminate\Support\Facades\Route;
/*Route::get('/', function () {
    return view('welcome');
});*/
use App\Http\Controllers\ProductController;

Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);





