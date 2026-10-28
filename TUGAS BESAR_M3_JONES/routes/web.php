<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaketRentalController;

Route::resource('paket-rental', PaketRentalController::class)
    ->except(['show']);

Route::get('/', function () {
    return redirect()->route('paket-rental.index');
});
