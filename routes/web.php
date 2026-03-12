<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BorrowRecordController;

Route::get('/', [BorrowRecordController::class, 'index']);
Route::resource('borrow', BorrowRecordController::class);