<?php

use App\Http\Controllers\WarehouseController;
use Illuminate\Support\Facades\Route;

Route::get('/check-data', function () {
    return \App\Models\Product::with('stocks')->get();
});

Route::get('/warehouses/{id}/report', [WarehouseController::class, 'report']);