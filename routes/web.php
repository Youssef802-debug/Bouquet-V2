<?php

use App\Http\Controllers\FlowerBouquetController;
use App\Http\Controllers\FlowerController;
use App\Http\Controllers\ReadyBouquetController;
use App\Http\Controllers\WrapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Welcomepage.welcome');
});

Route::get('/flowers', [FlowerController::class, 'Show'])->name('flowers.show');

Route::post('/wrap', [FlowerController::class, 'SaveFlowers'])->name('wrap');

Route::get('/wrap', [WrapController::class, 'Show'])->name('WrapPage');

Route::post('/wrap/store', [WrapController::class, 'Store'])->name('wrap.store');

Route::get('/bouquet', [FlowerBouquetController::class, 'Show'])->name('FinalStore');

Route::get('/bouquet/share/{shareToken}', [FlowerBouquetController::class, 'ShowShared'])
    ->name('bouquet.share');


route::get("/Ready" , [ReadyBouquetController::class , 'show'])->name('ready.show');