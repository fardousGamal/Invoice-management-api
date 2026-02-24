<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/contracts/{contract}/invoices', [InvoiceController::class, 'store']);
    Route::get('/contracts/{contract}/invoices', [InvoiceController::class, 'index']);
    Route::get('/contracts/{contract}/summary', [InvoiceController::class, 'summary']);

    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show']);
    Route::post('/invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment']);

});
