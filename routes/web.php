<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect('/reporte/ventas-por-producto');
});

Route::get('/reporte/ventas-por-producto', [ReportController::class, 'ventasPorProducto']);
