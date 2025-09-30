<?php

use App\Http\Controllers\auth\socialitecontroller;
use App\Http\Controllers\authcontroller;
use App\Http\Controllers\dashboardcontroller;
use App\Http\Controllers\familycardcontroller;
use App\Http\Controllers\profilecontroller;
use App\Http\Controllers\testcontroller;
use App\Http\Middleware\islogin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::get('/', function () {
    return view('welcome');
});

Route::get('dashboard', [dashboardcontroller::class, 'index']);
Route::get('dashboard1', [dashboardcontroller::class, 'index1']);

Route::get('registrasi', [authcontroller::class, 'registerview']);
Route::get('/registrasi/submit', [authcontroller::class, 'registrationSubmit']);
Route::post('registrasi/store', [authcontroller::class, 'registerstore']);
Route::post('/send-otp', [authcontroller::class, 'sendOtp'])->name('send.otp');
Route::get('/verify-otp', [authcontroller::class, 'showVerifyOtpForm'])->name('verify.otp.form');
Route::post('/verify-otp', [authcontroller::class, 'verifyOtp'])->name('verify.otp');

Route::get('login', [authcontroller::class, 'loginview']);
Route::post('login', [authcontroller::class, 'login']);
Route::get('logout', [authcontroller::class, 'logout']);

Route::middleware('guest')->group(function() {
    Route::get('/forgot-password', [authcontroller::class, 'forget_pass'])->name('password.request');
    Route::post('/forgot-password', [authcontroller::class, 'handle_forget'])->name('password.email');
    Route::get('/reset-password/{token}', [authcontroller::class, 'reset_pass'])->name('password.reset');
    Route::post('/reset-password', [authcontroller::class, 'handle_reset'])->name('password.update');
});
    
Route::get('/auth/redirect', [socialitecontroller::class, 'redirect']); 
Route::get('/auth/google/callback', [socialitecontroller::class, 'callback']);

Route::middleware([islogin::class])->group(function () {
    Route::get('profile', [profilecontroller::class, 'index']);
    Route::get('profile/settings', [profilecontroller::class, 'settings']);
    Route::post('profile/store', [profilecontroller::class, 'store']);

    Route::get('profile/users', [profilecontroller::class, 'users']);
    Route::get('edit_user/{id}', [profilecontroller::class, 'edit']);
    Route::post('update_user/{id}', [profilecontroller::class, 'update']);
    Route::delete('hapus_user/{id}', [profilecontroller::class, 'destroy']);

    Route::post('/kk/import', [familycardcontroller::class, 'importExcel']);
    Route::get('/kk/export', [familycardcontroller::class, 'exportExcel']);
    Route::get('kk/DataTable', [familycardcontroller::class, 'serversidetable']);
    Route::get('/kk/home', [familycardcontroller::class, 'index'])->name('data.index');
    Route::get('/kk/show/{id}', [familycardcontroller::class, 'show'])->name('data.show');
    Route::get('/kk/create', [familycardcontroller::class, 'create'])->name('data.create');
    Route::get('/kk/create_m/{id}', [familycardcontroller::class, 'create_m'])->name('data_m.create');
    Route::post('/kk/store', [familycardcontroller::class, 'store'])->name('data.store');
    Route::post('/kk/store_m', [familycardcontroller::class, 'store_m'])->name('data_m.store');
    Route::get('/kk/edit/{id}', [familycardcontroller::class, 'edit'])->name('data.edit');
    Route::put('/kk/{id}', [familycardcontroller::class, 'update'])->name('data.update');
    Route::delete('/kk/delete/{id}', [familycardcontroller::class, 'destroy'])->name('data.delete');
    Route::get('/kk/edit_m/{id}', [familycardcontroller::class, 'edit_m'])->name('data_m.edit');
    Route::put('/kk/m-up/{id}', [familycardcontroller::class, 'update_m'])->name('data_m.update');
    Route::delete('/kk/m-del/{id}', [familycardcontroller::class, 'delete'])->name('data_m.delete');
    Route::get('kk/pdf/{id}', [familycardcontroller::class, 'pdf']);
    Route::get('kk/download/pdf/{id}', [familycardcontroller::class, 'dowmload_pdf']);

});
