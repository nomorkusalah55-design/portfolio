<?php

use Illuminate\Support\Facades\Route;
use App\Models\Trade;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\TradeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\FundedAccountController;
use App\Models\Listing;
use App\Models\Photo;

Route::get('/', function () {
    return view('beranda', [
        'jumlahTrade' => Trade::count(),
        'totalHasil' => round(Trade::sum('hasil'), 2),
        'akunTersedia' => Listing::where('status', 'tersedia')->count(),
        'jumlahFoto' => Photo::count(),
    ]);
});

Route::view('/tentang', 'tentang');
Route::view('/proyek', 'proyek');

Route::get('/jurnal', [TradeController::class, 'publik']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/admin', function () {
    return view('admin');
})->middleware('auth');

Route::get('/galeri', [PhotoController::class, 'index']);

Route::middleware('auth')->group(function () {
    Route::get('/admin/galeri', [PhotoController::class, 'create']);
    Route::post('/admin/galeri', [PhotoController::class, 'store']);
    Route::delete('/admin/galeri/{photo}', [PhotoController::class, 'destroy']);
});

Route::middleware('auth')->group(function () {
    Route::get('/admin/galeri', [PhotoController::class, 'create']);
    Route::post('/admin/galeri', [PhotoController::class, 'store']);
    Route::delete('/admin/galeri/{photo}', [PhotoController::class, 'destroy']);

    Route::get('/admin/jurnal', [TradeController::class, 'create']);
    Route::post('/admin/jurnal', [TradeController::class, 'store']);
    Route::delete('/admin/jurnal/{trade}', [TradeController::class, 'destroy']);
});

Route::get('/akun', [ListingController::class, 'index']);

Route::middleware('auth')->group(function () {
    // ... route galeri dan jurnal yang sudah ada tetap di sini ...

    Route::get('/admin/akun', [ListingController::class, 'create']);
    Route::post('/admin/akun', [ListingController::class, 'store']);
    Route::patch('/admin/akun/{listing}/status', [ListingController::class, 'toggle']);
    Route::delete('/admin/akun/{listing}', [ListingController::class, 'destroy']);
    Route::get('/admin/sertifikat', [CertificateController::class, 'create']);
    Route::post('/admin/sertifikat', [CertificateController::class, 'store']);
    Route::get('/admin/sertifikat/{certificate}/edit', [CertificateController::class, 'edit']);
    Route::put('/admin/sertifikat/{certificate}', [CertificateController::class, 'update']);
    Route::delete('/admin/sertifikat/{certificate}', [CertificateController::class, 'destroy']);
    Route::get('/admin/funded', [FundedAccountController::class, 'create']);
    Route::post('/admin/funded', [FundedAccountController::class, 'store']);
    Route::get('/admin/funded/{fundedAccount}/edit', [FundedAccountController::class, 'edit']);
    Route::put('/admin/funded/{fundedAccount}', [FundedAccountController::class, 'update']);
    Route::delete('/admin/funded/{fundedAccount}', [FundedAccountController::class, 'destroy']);
});

Route::get('/admin/jurnal/{trade}/edit', [TradeController::class, 'edit']);
Route::put('/admin/jurnal/{trade}', [TradeController::class, 'update']);

Route::get('/admin/akun/{listing}/edit', [ListingController::class, 'edit']);
Route::put('/admin/akun/{listing}', [ListingController::class, 'update']);

Route::get('/sertifikat', [CertificateController::class, 'index']);