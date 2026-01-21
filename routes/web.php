<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// 1. Group untuk GUEST (Orang yang BELUM login)
Route::middleware(['isLogin'])->group(function(){
    Route::get('login',[AuthController::class,'login'])->name('login');
    Route::post('login',[AuthController::class,'loginProses'])->name('loginproses');
    // Route upload DIHAPUS dari sini karena karyawan sudah login saat upload
});

// Logout
Route::get('logout',[AuthController::class,'logout'])->name('logout');

// 2. Group untuk AUTH (Orang yang SUDAH login: Admin & Karyawan)
Route::middleware(['checkLogin'])->group(function(){
    
    // Dashboard & Index Tugas bisa diakses keduanya
    Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::get('tugas',[TugasController::class,'index'])->name('tugas');
    Route::get('tugas/pdf',[TugasController::class,'pdf'])->name('tugasPdf');

    // PINDAHKAN Route Upload ke sini agar Karyawan bisa akses
    Route::patch('/tugas/upload/{id}', [TugasController::class, 'uploadBukti'])->name('tugas.upload');

    // 3. Group Khusus ADMIN
    Route::middleware(['isAdmin'])->group(function(){
        
        // Pengelolaan User
        Route::get('user',[UserController::class,'index'])->name('user');
        Route::get('user/create',[UserController::class,'create'])->name('userCreate');
        Route::post('user/store',[UserController::class,'store'])->name('userStore');
        Route::get('user/edit/{id}',[UserController::class,'edit'])->name('userEdit');
        Route::post('user/update/{id}',[UserController::class,'update'])->name('userUpdate');
        Route::delete('user/destroy/{id}',[UserController::class,'destroy'])->name('userDestroy');
        Route::get('user/excel',[UserController::class,'excel'])->name('userExcel');
        Route::get('user/pdf',[UserController::class,'pdf'])->name('userPdf');
        
        // Pengelolaan Tugas (Oleh Admin)
        Route::get('tugas/create',[TugasController::class,'create'])->name('tugasCreate');
        Route::post('tugas/store',[TugasController::class,'store'])->name('tugasStore');
        Route::get('tugas/edit/{id}',[TugasController::class,'edit'])->name('tugasEdit');
        Route::post('tugas/update/{id}',[TugasController::class,'update'])->name('tugasUpdate');
        Route::delete('tugas/destroy/{id}',[TugasController::class,'destroy'])->name('tugasDestroy');
        Route::get('tugas/excel',[TugasController::class,'excel'])->name('tugasExcel');
        Route::patch('/tugas/reject/{id}', [TugasController::class, 'reject'])->name('tugas.reject');
    });
});