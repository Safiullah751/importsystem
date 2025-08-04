<?php

use Illuminate\Support\Facades\Route;
use App\Models\RetailSell;
use Barryvdh\DomPDF\Facade\Pdf;
Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\RetailSellPrintController;
use App\Http\Controllers\WholeSaleController;

// Route::get('/retail-sell/export/{id}', [RetailSellPrintController::class, 'export'])->name('retail-sell.export');
// Route::get('/wholesale-sell/export/{id}', [WholeSaleController::class, 'export'])->name('whole-sell.export');




