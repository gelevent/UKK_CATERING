<?php

use App\Http\Controllers\PaketWisataController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\ReservationController;
use App\Models\PaketWisata;
use App\Models\Reservasi;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $paketWisata = PaketWisata::all();
    return view('welcome', compact('paketWisata'));
});

Route::get('/dashboard', function () {
    $userId = Auth::id();
    $reservasi = Reservasi::with('paketWisata')
        ->where('id_pelanggan', $userId)
        ->latest()
        ->get();
    return view('dashboard', compact('reservasi'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/dashboard/paket-wisata', PaketWisataController::class);
    Route::resource('/dashboard/reservasi', ReservationController::class);

});


// GET route for create form
Route::get('reservasi/create/{paket_id}', [ReservasiController::class, 'create'])
    ->name('reservasi.create')
    ->middleware(['auth', 'verified']);

// POST route for storing new reservation
Route::post('reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store')
    ->middleware(['auth', 'verified']);

// POST route for uploading payment
Route::post('/reservasi/{id}/upload', [ReservasiController::class, 'uploadPayment'])
    ->name('reservasi.upload')
    ->middleware(['auth', 'verified']);

require __DIR__ . '/auth.php';
