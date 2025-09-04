<?php
// routes/web.php
use App\Http\Controllers\RumahSakitController;
use App\Http\Controllers\PasienController;

Route::get('/', function () { return redirect('login'); });

Auth::routes();

Route::middleware('auth')->group(function() {
    Route::resource('rumahsakit', RumahSakitController::class);
    Route::resource('pasien', PasienController::class);
});
