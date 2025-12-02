<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KostController;

Route::get('/', function () {
    return redirect()->route('kost.rekomendasi');
});

Route::get('/kost', [KostController::class, 'index'])->name('kost.index');
Route::get('/kost/create', [KostController::class, 'create'])->name('kost.create');
Route::post('/kost', [KostController::class, 'store'])->name('kost.store');
Route::get('/kost/{id}/edit', [KostController::class, 'edit'])->name('kost.edit');
Route::put('/kost/{id}', [KostController::class, 'update'])->name('kost.update');
Route::delete('/kost/{id}', [KostController::class, 'destroy'])->name('kost.destroy');
Route::get('/rekomendasi', [KostController::class, 'rekomendasi'])->name('kost.rekomendasi');
