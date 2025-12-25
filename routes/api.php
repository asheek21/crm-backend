<?php

use App\Http\Controllers\BillToController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ShipToController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', LoginController::class)->name('login');

// Route::middleware('auth:sanctum')->group(function() {
  Route::apiResource('bill-to', BillToController::class);  
  Route::apiResource('ship-to', ShipToController::class);
  Route::resource('invoice', InvoiceController::class);
// });