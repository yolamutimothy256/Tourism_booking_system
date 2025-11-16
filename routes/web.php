<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


// ROUTE TO DISPLAY 
Route::get('/', [OrderController::class, 'home'])->name('home');

// ROUTE TO STORE 
Route::post('/save', [OrderController::class, 'store'])->name('store');

// ROUTE TO DISPLAY 
Route::get('/order', [OrderController::class, 'order'])->name('order');

// ROUTE FOR EDIT 
Route::get('/admin/{id}', [OrderController::class, 'admin'])->name('admin');

// ROUTE FOR UPDATE 
Route::patch('/update/{id}', [OrderController::class, 'update'])->name('account');

// ROUTE FOR DELETE 
Route::delete('/delete/{id}', [OrderController::class, 'destroy'])->name('account');


