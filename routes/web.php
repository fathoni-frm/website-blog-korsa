<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\KategoriController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'showHome'])->name('home');
Route::get('/artikel', [HomeController::class, 'showArtikel'])->name('homeArtikel');
Route::get('/artikel/{slug}', [HomeController::class, 'showDetail'])->name('homeDetail');
Route::get('/artikel/{kategori}', [HomeController::class, 'showArtikelKategori'])->name('homeArtikelKategori');

Route::get('/login', [LoginController::class, 'index'])->name('login.index')->middleware('guest');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.auth')->middleware('guest');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/admin/dashboard', [Controller::class, 'showDashboard'])->name('dashboard')->middleware('auth');
Route::resource('/admin/artikel', ArtikelController::class)->middleware('auth');
Route::resource('/admin/kategori', KategoriController::class)->middleware('admin');
Route::resource('/admin/editor', UserController::class)->middleware('admin');