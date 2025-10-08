<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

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

Route::get('/', [PageController::class, 'login'])->name('login');
Route::get('/register', [PageController::class, 'register'])->name('register');

Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard')->middleware('login');
Route::get('/shop', [PageController::class, 'shop'])->name('shop')->middleware('login');
Route::get('/staff', [PageController::class, 'staff'])->name('staff')->middleware('login');
Route::get('/staff-create', [PageController::class, 'staffCreate'])->name('staff-create')->middleware('login');
Route::get('/staff-edit/{id}', [PageController::class, 'staffEdit'])->name('staff-edit')->middleware('login');
Route::get('/product', [PageController::class, 'product'])->name('product')->middleware('login');
Route::get('/product-create', [PageController::class, 'productCreate'])->name('product-create')->middleware('login');
Route::get('/product-edit/{id}', [PageController::class, 'productEdit'])->name('product-edit')->middleware('login');

Route::get('/shopping', [PageController::class, 'shopping'])->name('shopping')->middleware('login');

