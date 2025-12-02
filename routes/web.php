<?php

use App\Http\Controllers\CostumerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('costumers', [CostumerController::class, 'index'])->name('costumers.index');
Route::get('costumers/create', [CostumerController::class,'create'])->name('costumers.create');
Route::post('costumers', [CostumerController::class, 'store'])->name('costumers.store');
Route::delete('/costumers/{costumer}', [CostumerController::class,'destroy'])->name('costumers.destroy');
