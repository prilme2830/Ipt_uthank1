<?php

use App\Http\Controllers\DebtorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::resource('debtors', DebtorController::class)->only(['index', 'show']);

Route::get('/', [DebtorController::class, 'index'])->name('debtors.index');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');

Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');

Route::get('/reports/overdue', [ReportController::class, 'overdue'])->name('reports.overdue');

Route::get('/reports/daily-collection', [ReportController::class, 'overdue'])->name('reports.daily-collection');
