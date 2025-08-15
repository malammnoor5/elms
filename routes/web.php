<?php

use App\Http\Controllers\AdminDashboardControlle;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
//Login releted route
Route::get('login', [AuthController::class, 'login'])
    ->name('login');

Route::post('login/post', [AuthController::class, 'loginPost'])
    ->name('auth.login.post');

Route::prefix('admin')->middleware(['auth', 'roles:admin'])->group(function(){
    Route::get('dashboard', [AdminDashboardControlle::class, 'adminDashboard'])->name('admin.dasboard');
});