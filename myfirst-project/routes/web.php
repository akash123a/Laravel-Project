<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminAuthController;


Route::get('/', function () {
    return view('welcome');
});
 

Route::get('/', function () {
    return view('home');
});



  Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::middleware('adminauth')->group(function () {
    Route::get('/admin/dashboard', function () {
        return "Welcome Admin Dashboard";
    });

    Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});