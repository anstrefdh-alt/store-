<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// Front Page Routes (واجهة الزبائن)
Route::get('/', [FrontController::class, 'index']);

// Dashboard Routes (لوحة التحكم)
Route::get('/admin', function () {
    return view('layouts.admin');
});

// راوتات المنتجات (Products)
Route::get('/admin/products', [ProductController::class, 'index']);
Route::get('/admin/products/create', [ProductController::class, 'create']);
Route::post('/admin/products/store', [ProductController::class, 'store']);
Route::get('/admin/products/edit/{id}', [ProductController::class, 'edit']);
Route::post('/admin/products/update/{id}', [ProductController::class, 'update']);
Route::get('/admin/products/delete/{id}', [ProductController::class, 'destroy']);

// راوتات الأصناف (Categories)
Route::get('/admin/categories', [CategoryController::class, 'index']);
Route::get('/admin/categories/create', [CategoryController::class, 'create']);
Route::post('/admin/categories/store', [CategoryController::class, 'store']);
Route::get('/admin/categories/edit/{id}', [CategoryController::class, 'edit']);
Route::post('/admin/categories/update/{id}', [CategoryController::class, 'update']);
Route::get('/admin/categories/delete/{id}', [CategoryController::class, 'destroy']);