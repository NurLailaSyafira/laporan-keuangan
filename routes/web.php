<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanKeuanganController;

Route::get('/', [LaporanKeuanganController::class, 'index']);
