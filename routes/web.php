<?php

use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TransactionController::class, 'dashboard']);

Route::resource('transactions', TransactionController::class);

Route::get('/monthly', [TransactionController::class, 'monthly']);
