<?php

use App\Http\Controllers\TiketController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProfileController;
use App\Models\Tiket;
use App\Models\Katalog;
use Illuminate\Support\Facades\Route;

// --- HALAMAN UTAMA ---
Route::get('/', function () {
    return view('welcome');
});

// --- DASHBOARD: MONITORING CROWD CONTROL REAL-TIME ---
Route::get('/dashboard', function () {
    // Menghitung statistik untuk Crowd Control
    $totalTiket = Tiket::count(); // Total seluruh pendaftar
    
    // Variabel ini harus bernama $totalDalamAcara agar sesuai dengan file blade kamu
    $totalDalamAcara = Tiket::where('status', 'Dalam Acara')->count(); 
    
    $totalPending = Tiket::where('status', 'Belum Scan')->count(); // Pengunjung belum hadir
    $totalMotor = Katalog::count(); // Total karya builder
    
    // Batas maksimal pengunjung di Tritan Point Bandung
    $kapasitasMaksimal = 500; 

    return view('dashboard', compact(
        'totalTiket', 
        'totalDalamAcara', 
        'totalPending', 
        'totalMotor', 
        'kapasitasMaksimal'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

// --- GRUP AKSES ADMIN (TUGAS AKHIR) ---
Route::middleware('auth')->group(function () {
    
    // Manajemen Profil Master Admin
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Manajemen Katalog Motor Custom
    Route::resource('katalog', KatalogController::class);
    
    // Manajemen Tiket & Status Scanner
    Route::resource('tiket', TiketController::class);
});

require __DIR__.'/auth.php';