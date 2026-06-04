<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [CustomerController::class, 'index'])->name('customers.index');

Route::get('/customers/trash', [CustomerController::class, 'trash'])->name('customers.trash');
Route::post('/customers/restore/{id}', [CustomerController::class, 'restore'])->name('customers.restore');

Route::delete('/customers/delete/{id}', [CustomerController::class, 'forceDelete'])->name('customers.forceDelete');

Route::resource('customers', CustomerController::class);
