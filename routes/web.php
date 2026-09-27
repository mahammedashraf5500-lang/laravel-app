<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;
use App\Http\Middleware\AdminAuth;


use App\Http\Controllers\Emartcontroller;
use App\Http\Controllers\MassageController;



Route::get('/', [Emartcontroller::class, 'index'])->name('index');
Route::get('/index2', [Emartcontroller::class, 'index2'])->name('index2');
Route::get('/contact', [Emartcontroller::class, 'contact'])->name('contact');
Route::get('/details/{id}', [Emartcontroller::class, 'details'])->name('details');
Route::post('ms_store', [Emartcontroller::class, 'massage_store'])->name('ms_store');
Route::get('login', [Emartcontroller::class, 'login_form'])->name('login');
Route::post('login', [Emartcontroller::class, 'login_check'])->name('login.check');
Route::get('register', [Emartcontroller::class, 'register_form'])->name('register');
Route::post('register', [Emartcontroller::class, 'register_store'])->name('register.store');
Route::post('logout', [Emartcontroller::class, 'logout'])->name('logout');

Route::post('add/cart', [Emartcontroller::class, 'add_to_cart'])->name('add.to.cart');

//dashboard
Route::middleware(AdminAuth::class)->prefix('dashboard')->group(function(){
Route::get('/', function () {
    return view('dashboard.pages.index');
}) ->name('dashboard.index');

Route::resource('admin', AdminController::class);
Route::resource('cat', CatController::class);
Route::resource('product', ProductController::class);
Route::resource('massage', MassageController::class)->only(['index', 'destroy']);
Route::post('massage/{id}/mark-read', [MassageController::class, 'markAsRead'])->name('massage.markRead');

Route::post('logout/admin', [AdminAuthController::class, 'logout'])->name('admin.logout');



});

Route::get('login/admin', [AdminAuthController::class, 'login_form'])->name('admin.login.form')->prefix('dashboard');
Route::post('login/admin/check', [AdminAuthController::class, 'login_check'])->name('admin.login.check')->prefix('dashboard');
