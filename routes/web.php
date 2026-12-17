<?php

use App\Http\Controllers\ReadyGoController;
use Illuminate\Support\Facades\Route;

// Halaman Publik & Autentikasi
Route::get('/', [ReadyGoController::class, 'landing'])->name('rg.landing');
Route::get('/login', [ReadyGoController::class, 'login'])->name('login');
Route::post('/login', [ReadyGoController::class, 'doLogin'])->name('rg.login.submit');
Route::post('/register', [ReadyGoController::class, 'doRegister'])->name('rg.register.submit');
Route::post('/demo-login', [ReadyGoController::class, 'demoLogin'])->name('rg.demo.login');
Route::post('/logout', [ReadyGoController::class, 'logout'])->name('rg.logout');

// Dashboard & CRUD Kategori
Route::get('/home', [ReadyGoController::class, 'home'])->name('rg.home');
Route::post('/categories', [ReadyGoController::class, 'storeCategory'])->name('rg.category.store');
Route::put('/categories/{slug}', [ReadyGoController::class, 'updateCategory'])->name('rg.category.update');
Route::delete('/categories/{slug}', [ReadyGoController::class, 'destroyCategory'])->name('rg.category.destroy');

// Halaman Checklist & CRUD Barang
Route::get('/checklist/{slug}', [ReadyGoController::class, 'checklist'])->name('rg.checklist');
Route::post('/checklist/{slug}/departure', [ReadyGoController::class, 'updateDeparture'])->name('rg.checklist.departure');
Route::post('/checklist/{slug}/toggle/{item}', [ReadyGoController::class, 'toggleItem'])->name('rg.item.toggle');
Route::post('/checklist/{slug}/essential/{item}', [ReadyGoController::class, 'toggleEssential'])->name('rg.item.essential');
Route::post('/checklist/{slug}/items', [ReadyGoController::class, 'storeItem'])->name('rg.item.store');
Route::patch('/checklist/{slug}/items/{item}', [ReadyGoController::class, 'updateItem'])->name('rg.item.update');
Route::post('/checklist/{slug}/bundle', [ReadyGoController::class, 'addBundle'])->name('rg.item.bundle');
Route::delete('/checklist/{slug}/items/{item}', [ReadyGoController::class, 'destroyItem'])->name('rg.item.destroy');
Route::post('/checklist/{slug}/reset', [ReadyGoController::class, 'resetChecklist'])->name('rg.checklist.reset');
Route::post('/checklist/{slug}/complete', [ReadyGoController::class, 'completeChecklist'])->name('rg.checklist.complete');
Route::get('/success/{history}', [ReadyGoController::class, 'success'])->name('rg.success');

// Pencarian, Riwayat & Profil
Route::get('/search', [ReadyGoController::class, 'search'])->name('rg.search');
Route::delete('/search/logs/{id?}', [ReadyGoController::class, 'deleteSearchLog'])->name('rg.search.delete');
Route::get('/history', [ReadyGoController::class, 'history'])->name('rg.history');
Route::post('/history/{history}/reuse', [ReadyGoController::class, 'reuseHistory'])->name('rg.history.reuse');
Route::delete('/history/{history}', [ReadyGoController::class, 'destroyHistory'])->name('rg.history.destroy');
Route::get('/profile', [ReadyGoController::class, 'profile'])->name('rg.profile');
Route::put('/profile', [ReadyGoController::class, 'updateProfile'])->name('rg.profile.update');