<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Contracts\Role;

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

// Route::get('/', function () {
//     return view('frontend.ui.index');
// });

Auth::routes();
Route::get('/', [App\Http\Controllers\FrontendController::class, 'index'])->name('home');

Route::get('/index', [App\Http\Controllers\FrontendController::class, 'index'])->name('index');
Route::get('/about', [App\Http\Controllers\FrontendController::class, 'about'])->name('about');
Route::get('/contact', [App\Http\Controllers\FrontendController::class, 'contact'])->name('contact');
Route::get('/cart', [\App\Http\Controllers\FrontendController::class, 'cart'])->name('cartpage');
Route::get('/productspage', [App\Http\Controllers\FrontendController::class, 'productpage'])->name('productspage');
// Route::get('/product/{id}', [App\Http\Controllers\FrontendController::class, 'show'])->name('product.details');
Route::get('/show', [App\Http\Controllers\FrontendController::class, 'show'])->name('product.details');
Route::get('/user' , [App\Http\Controllers\UserController::class, 'index'])->name('user.index');
Route::get('/admin', [App\Http\Controllers\UserController::class, 'admin'])->name('admin.index');
Route::post('/admin/{admin}/role', [App\Http\Controllers\UserController::class, 'updateAdmin'])->name('admin.updateAdmin');
Route::post('/user/{user}/role', [App\Http\Controllers\UserController::class, 'updateRole'])->name('user.updateRole');
Route::get('/stock/low', [App\Http\Controllers\StockController::class, 'lowerStock'])->name('stock.lowerStock');
//Route::post('/orders/discount', [App\Http\Controllers\OrderController::class, 'applyDiscount'])->name('orders.applyDiscount');

Route::get('/home', [App\Http\Controllers\FrontendController::class, 'index'])->name('homepage');
Route::resource('products', App\Http\Controllers\ProductController::class);
Route::resource('categories', App\Http\Controllers\CategoryController::class);
Route::resource('brands', App\Http\Controllers\BrandController::class);
Route::resource('discount_codes', App\Http\Controllers\DiscountCodeController::class);
Route::resource('orders', App\Http\Controllers\OrderController::class);

// Route::resource('users', App\Http\Controllers\UserController::class);
