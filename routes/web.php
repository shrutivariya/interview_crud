<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login-view', [AuthController::class, 'login'])->name('login-view');
Route::get('register-view', [AuthController::class, 'register'])->name('register-view');
Route::post('register', [AuthController::class, 'storeRegister'])->name('register');
Route::post('login', [AuthController::class, 'storeLogin'])->name('login');
Route::get('logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function() {
    Route::get('dashboard', [ProductController::class, 'index'])->name('dashboard')->middleware('permission:read product');
    Route::get('add-product', [ProductController::class, 'addProduct'])->name('add-product')->middleware('permission:create product');
    Route::post('store-product', [ProductController::class, 'storeProduct'])->name('store-product')->middleware('permission:create product');
    Route::get('edit-product/{id}', [ProductController::class, 'editProduct'])->name('edit-product')->middleware('permission:edit product');
    Route::post('update-product/{id}', [ProductController::class, 'updateProduct'])->name('update-product')->middleware('permission:update product');
    Route::get('delete-product/{id}', [ProductController::class, 'deleteProduct'])->name('delete-product')->middleware('permission:delete product');
});
