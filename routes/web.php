<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesController;

Route::get('/', [SalesController::class, 'index'])->name('dashboard');
Route::get('/export/excel', [SalesController::class, 'exportExcel'])->name('export.excel');
Route::get('/export/pdf', [SalesController::class, 'exportPdf'])->name('export.pdf');
