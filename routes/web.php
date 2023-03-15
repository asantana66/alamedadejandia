<?php

use Illuminate\Support\Facades\Auth;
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

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/rents/generate', [App\Http\Controllers\RentsController::class, 'generate'])->name('rents.generate');
Route::post('/rents/generate', [App\Http\Controllers\RentsController::class, 'generate'])->name('rents.generate');
Route::get('/rents/generateFactura', [App\Http\Controllers\RentsController::class, 'generateFactura'])->name('rents.generate.factura');
