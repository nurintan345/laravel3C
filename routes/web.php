<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

//bisa post, dll. di ' ' perlu dikasih nama. jalur products mau diarahin kemana
Route::resource('/products', \App\Http\Controllers\ProductController::class); //cara liat jalan gaknya di terminal lwt php artisan route:list