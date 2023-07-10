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
    return redirect()->route('login');
    return view('welcome');
});

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function() {

    Route::prefix('apartments')->controller(App\Http\Controllers\ApartmentsController::class)->group(function(){
        Route::get('/', 'index')->name('apartments');
        Route::get('/view/{id}', 'show')->name('apartment.view');
    });
    Route::prefix('rents')->controller(App\Http\Controllers\RentsController::class)->group(function(){
        Route::get('/generate', 'generate')->name('rents.generate');
        Route::post('/generate', 'generate')->name('rents.generate.post');
    });
    Route::prefix('bills')->controller(App\Http\Controllers\BillController::class)->group(function(){
        Route::get('/generation', 'generation')->name('bills.generation');
        Route::get('/relation/{year?}/{month?}', 'relation')->name('bills.relation');
        Route::post('/send', 'send')->name('bills.send');
        Route::post('/generate', 'generate')->name('bills.generate');
        Route::get('/view/{id}', 'view')->name('bills.view');
    });
    Route::prefix('users')->controller(App\Http\Controllers\UsersController::class)->group(function(){
        Route::get('/', 'index')->name('users');
        Route::get('/view/{id}', 'show')->name('user.view');
    });

});
