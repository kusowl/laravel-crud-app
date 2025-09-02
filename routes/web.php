<?php

use App\Http\Controllers\RecordController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
/* ------------------------------------- CRUD ------------------------------ */
Route::get('/record/create', [RecordController::class, 'create'])->name('record.create');
Route::post('/record', [RecordController::class, 'store'])->name('record.store');
Route::get('/record', [RecordController::class, 'index'])->name('record.index');
Route::get('/record/{id}/edit', [RecordController::class, 'edit'])->name('record.edit');
Route::patch('/record/{id}/', [RecordController::class, 'update'])->name('record.update');
Route::delete('/record/{id}/', [RecordController::class, 'destroy'])->name('record.destroy');

/* ------------------------------------- Auth ------------------------------ */
Route::get('/register', [\App\Http\Controllers\RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [\App\Http\Controllers\RegisteredUserController::class, 'store']);

Route::get('/login', [\App\Http\Controllers\AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthenticatedSessionController::class, 'store']);
