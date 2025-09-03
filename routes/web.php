<?php

use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
/* ------------------------------------- CRUD ------------------------------ */
Route::get('record/create', [RecordController::class, 'create'])->name('record.create')->middleware('auth');
Route::post('record', [RecordController::class, 'store'])->name('record.store')->middleware('auth');
Route::get('record', [RecordController::class, 'index'])->name('record.index')->middleware('auth');
Route::get('record/{id}/edit', [RecordController::class, 'edit'])->name('record.edit')->middleware('auth');
Route::patch('record/{id}/', [RecordController::class, 'update'])->name('record.update')->middleware('auth');
Route::delete('record/{id}/', [RecordController::class, 'destroy'])->name('record.destroy')->middleware('auth');

/* ------------------------------------- Auth ------------------------------ */
Route::get('register', [RegisteredUserController::class, 'create'])->name('register')->middleware('guest');
Route::post('register', [RegisteredUserController::class, 'store'])->middleware('guest');

Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login')->middleware('guest');
Route::post('login', [AuthenticatedSessionController::class, 'store'])->middleware('guest');
Route::delete('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
