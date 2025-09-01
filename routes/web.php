<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Front\ProductController as FrontProductController;
use App\Http\Controllers\Back\ProductController as BackProductController;
use App\Http\Controllers\Sidebar\SidebarController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);

// Frontend Products
Route::get('/frontend/products', [FrontProductController::class, 'index'])->name('front.index');

// Backend Products
Route::get('/backend', [BackProductController::class, 'index'])->name("productlist.index");
Route::get('/backend/products/create', [BackProductController::class, 'create'])->name("productlist.create");
Route::post('/backend/products/store', [BackProductController::class, 'store'])->name("productlist.store");
Route::get('/backend/products/{product}', [BackProductController::class, 'show'])->name("productlist.show");
Route::get('/backend/products/{product}/edit', [BackProductController::class, 'edit'])->name("productlist.edit");
Route::put('/backend/products/{product}', [BackProductController::class, 'update'])->name("productlist.update");
Route::delete('/backend/products/{product}', [BackProductController::class, 'destroy'])->name("productlist.destroy");

//Admin Sidebar
Route::get('/sidebar',[SidebarController::class,'index'])->name('sidebar.index');