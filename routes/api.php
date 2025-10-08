<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\{AuthController, ShopController, StaffController, ProductController, OrderController, ShoppingController, CartController};
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::group(['prefix' => 'auth', 'controller' => AuthController::class], function () {
    Route::post('register', 'register')->name('api-register');
    Route::post('login', 'login')->name('api-login');
    Route::get('logout', 'logout')->name('api-logout');
});

Route::group(['prefix' => 'shop', 'controller' => ShopController::class], function () {
    Route::post('create-or-update', 'createOrUpdate')->name('api-shop-create-or-update');
    Route::get('index', 'index')->name('api-shop-index');
});

Route::group(['prefix' => 'staff', 'controller' => StaffController::class], function () {
    Route::post('create', 'create')->name('api-staff-create');
    Route::get('index', 'index')->name('api-staff-index');
    Route::get('show/{id}', 'show')->name('api-staff-show');
    Route::post('update/{id?}', 'update')->name('api-staff-update');
    Route::post('delete/{id?}', 'delete')->name('api-staff-delete');
});

Route::group(['prefix' => 'product', 'controller' => ProductController::class], function () {
    Route::post('create', 'create')->name('api-product-create');
    Route::get('index', 'index')->name('api-product-index');
    Route::get('show/{id}', 'show')->name('api-product-show');
    Route::post('update/{id?}', 'update')->name('api-product-update');
    Route::post('delete/{id?}', 'delete')->name('api-product-delete');
});

Route::group(['prefix' => 'order', 'controller' => OrderController::class], function () {
    Route::post('create', 'create')->name('api-order-create');
    Route::get('index', 'index')->name('api-order-index');
    Route::get('show/{id}', 'show')->name('api-order-show');
});

Route::group(['prefix' => 'shopping', 'controller' => ShoppingController::class], function () {
    Route::get('index', 'index')->name('api-shopping-index');
    Route::get('create', 'placeOrder')->name('api-shopping-create');
});

Route::group(['prefix' => 'cart', 'controller' => CartController::class], function () {
    Route::post('/add', [CartController::class, 'addToCart']);
    Route::get('/', [CartController::class, 'getCart']);
    Route::post('/update', [CartController::class, 'updateCartItem']);
    Route::post('/remove', [CartController::class, 'removeCartItem']);
    Route::get("is-add-to-cart", [CartController::class, 'isAddToCart']);
});
