<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Katalog;
use App\Models\Tiket;
use App\Http\Controllers\AuthController;

// Route Login
Route::post('/login', [AuthController::class, 'login']);

// Ambil data katalog
Route::get('/katalog', function () {
    return response()->json(Katalog::all());
});

// Proses scan tiket
Route::post('/scan-tiket', function (Request $request) {
    $kode = $request->kode_tiket;
    $tiket = Tiket::where('qr_code', $kode)->first();

    if ($tiket) {
        if ($tiket->status == 'Dalam Acara') {
            return response()->json(['success' => false, 'message' => 'Tiket sudah masuk!']);
        }
        $tiket->status = 'Dalam Acara';
        $tiket->save();
        return response()->json(['success' => true, 'message' => 'Selamat Datang!']);
    }
    return response()->json(['success' => false, 'message' => 'Tiket tidak valid!'], 404);
});

// Ambil status kepadatan Crowd Control real-time
Route::get('/crowd-status', function () {
    $totalDalamAcara = Tiket::where('status', 'Dalam Acara')->count();
    $kapasitasMaksimal = 500;
    
    $persentase = ($totalDalamAcara / $kapasitasMaksimal) * 100;
    $status = 'Area Aman & Kondusif';
    $color = 'hijau';
    
    if ($persentase >= 85) {
        $status = 'Area Sangat Padat';
        $color = 'merah';
    } elseif ($persentase >= 50) {
        $status = 'Area Cukup Padat';
        $color = 'kuning';
    }
    
    return response()->json([
        'total_dalam_acara' => $totalDalamAcara,
        'kapasitas_maksimal' => $kapasitasMaksimal,
        'persentase' => round($persentase, 1),
        'status_kepadatan' => $status,
        'color_code' => $color
    ]);
});