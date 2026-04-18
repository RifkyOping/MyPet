<?php

use App\Http\Controllers\PeliharaanController;
use App\Http\Controllers\ProfileController;
use App\Models\Peliharaan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalPeliharaan = Peliharaan::where('user_id', Auth::id())->count();

    return view('dashboard', compact('totalPeliharaan'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.update.photo');

});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/peliharaan', [PeliharaanController::class, 'index'])->name('peliharaan');
    Route::get('/peliharaan/create', [PeliharaanController::class, 'create'])->name('peliharaan.create');
    Route::post('/peliharaan', [PeliharaanController::class, 'store'])->name('peliharaan.store');
    Route::get('/peliharaan/{peliharaan}/edit', [PeliharaanController::class, 'edit'])->name('peliharaan.edit');
    Route::put('/peliharaan/{peliharaan}', [PeliharaanController::class, 'update'])->name('peliharaan.update');
    Route::delete('/peliharaan/{peliharaan}', [PeliharaanController::class, 'destroy'])->name('peliharaan.destroy');
    Route::get('/peliharaan/detail', [PeliharaanController::class, 'show'])->name('peliharaan.show');
});

require __DIR__.'/auth.php';
