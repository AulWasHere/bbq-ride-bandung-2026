<?php

namespace App\Http\Controllers;
use App\Models\Tiket;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data dari tabel tikets
    $tikets = Tiket::all(); 

    // Mengirim variabel $tikets ke halaman index tiket
    return view('tiket.index', compact('tikets'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tiket.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi nama harus diisi
    $request->validate([
        'nama_pengunjung' => 'required',
    ]);

    // 2. Generate kode acak unik (Contoh: BBQ-A1B2C3D4)
    // Str::random(8) akan membuat 8 karakter acak (huruf & angka)
    $kodeUnik = 'BBQ-' . strtoupper(Str::random(8));

    // 3. Simpan ke database
    Tiket::create([
        'nama_pengunjung' => $request->nama_pengunjung,
        'qr_code' => $kodeUnik,
        'status' => 'Belum Digunakan', // Status default
    ]);

    // 4. Kembali ke halaman tabel
    return redirect()->route('tiket.index')->with('success', 'Tiket baru berhasil digenerate!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // 1. Cari data tiketnya
    $tiket = \App\Models\Tiket::findOrFail($id);

    // 2. Hapus datanya
    $tiket->delete();

    // 3. REDIRECT: Ini bagian paling penting supaya tidak putih kosong
    // Kita paksa balik ke halaman daftar tiket
    return redirect()->route('tiket.index')->with('success', 'Tiket berhasil dihapus dari sistem!');
    }
}
