<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tiket; // Pastikan nama Model kamu Tiket
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung statistik crowd control secara real-time
        $totalTiket = Tiket::count();
        $totalDalamAcara = Tiket::where('status', 'Dalam Acara')->count();
        $totalPending = Tiket::where('status', 'Belum Scan')->count();

        // Mengirim data ke view dashboard
        return view('dashboard', compact('totalTiket', 'totalDalamAcara', 'totalPending'));
    }
}