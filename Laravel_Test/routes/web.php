<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\DonorAuthController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DonorSearchController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\DonorController;
use App\Http\Controllers\Admin\AdminDashboardController;

Route::get('/', function () {
    return view('home');
});

Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::get('/login', fn() => view('auth.login'));

Route::get('/register-donor', fn() => view('auth.donor-register'));
Route::post('/register-donor', function(){
});
Route::post('/register-donor', [DonorAuthController::class, 'store']);

Route::get('/donor/dashboard', function () {
    return view('donor.dashboard');
})->middleware('auth');


Route::get('/login', [LoginController::class, 'loginView'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->middleware('auth');

Route::get('/search-donor', [DonorSearchController::class, 'index']);
Route::post('/search-donor', [DonorSearchController::class, 'search']);

Route::get('/donor/profile', fn() => view('donor.profile'))->middleware('auth');
Route::put('/donor/profile/update', [\App\Http\Controllers\DonorProfileController::class, 'update'])->middleware('auth');

Route::get('/admin/login', function () {
    return view('admin.login');
});

Route::get('/admin/login', [AdminAuthController::class, 'loginView'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::get('/admin/logout', [AdminAuthController::class, 'logout'])->middleware('auth');

Route::get('/admin/dashboard', function(){
    return view('admin.dashboard');
})->middleware('auth');

Route::get('/admin/donors',[DonorController::class,'index'])->middleware('auth');
Route::get('/admin/donors/block/{id}',[DonorController::class,'block'])->middleware('auth');
Route::get('/admin/donors/delete/{id}',[DonorController::class,'delete'])->middleware('auth');

Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
      ->middleware('auth')
      ->name('admin.dashboard');

