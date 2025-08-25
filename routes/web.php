<?php

use App\Http\Controllers\RecordController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/record/create', [RecordController::class, 'create'])->name('record.create');
Route::post('/record', [RecordController::class, 'store'])->name('record.store');
Route::get('/record', [RecordController::class, 'index'])->name('record.index');
