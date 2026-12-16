<?php

use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\ClientController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\dashboardcontroller;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\RoleController;
use App\Http\Controllers\Dashboard\UserController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::prefix(LaravelLocalization::setLocale())->name('dashboard.')->group(function ()
{
    Route::get('/',[dashboardcontroller::class,'index'])->name('index');
    Route::resource('/users',UserController::class)->except('show');
    Route::resource('/roles', RoleController::class)->except('show');
    Route::resource('/categories',CategoryController::class)->except('show');
    Route::resource('/products',ProductController::class)->except('show');
    Route::resource('/clients',ClientController::class)->except('show');
    Route::resource('/clients.orders',OrderController::class)->except('index');
    Route::get('/orders',[OrderController::class,'index'])->name('orders.index');

});

