<?php

namespace App\Http\Controllers;
use App\Models\Katalog;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $katalogs = Katalog::all(); 
        return view('katalog.index', compact('katalogs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('katalog.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi inputan form dari admin
        $request->validate([
            'nama_pembuat' => 'required',
            'jenis_kendaraan' => 'required',
            'deskripsi_karya' => 'required',
            'gambar_kendaraan' => 'image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);

        $input = $request->all();

        // Atur default user_id dan category_id karena tidak ada inputnya di form
        $input['user_id'] = auth()->id() ?? 1; // Default ke ID admin/user yang sedang login
        $input['category_id'] = 1; // Default ke kategori ID 1 (Umum)

        // 2. Logika upload foto dan sinkronisasi path untuk Flutter
        if ($image = $request->file('gambar_kendaraan')) {
            $destinationPath = 'images/katalog/'; // Folder di dalam public
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(public_path($destinationPath), $profileImage);
            
            // PERBAIKAN: Simpan nama folder + nama file ke database agar Flutter tidak nyasar
            $input['gambar_kendaraan'] = $destinationPath . $profileImage;
        }

        // 3. Simpan ke database
        Katalog::create($input);

        // 4. Balik ke halaman tabel bawa pesan sukses
        return redirect()->route('katalog.index')->with('success', 'Data motor berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Kosongkan saja jika tidak pakai halaman detail khusus di website
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $katalog = Katalog::findOrFail($id);
        return view('katalog.edit', compact('katalog'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pembuat' => 'required',
            'jenis_kendaraan' => 'required',
            'deskripsi_karya' => 'required',
            'gambar_kendaraan' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $katalog = Katalog::findOrFail($id);
        $input = $request->all();

        // Jika admin memilih upload foto baru
        if ($image = $request->file('gambar_kendaraan')) {
            $destinationPath = 'images/katalog/';
            
            // Hapus foto lama di folder public agar hardisk tidak bengkak
            if ($katalog->gambar_kendaraan && file_exists(public_path($katalog->gambar_kendaraan))) {
                unlink(public_path($katalog->gambar_kendaraan));
            }

            // Simpan foto baru
            $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
            $image->move(public_path($destinationPath), $profileImage);
            
            // Update path baru ke database
            $input['gambar_kendaraan'] = $destinationPath . $profileImage;
        } else {
            // Jika tidak ada foto baru yang diupload, hapus array gambar agar foto lama tidak tertimpa kosong
            unset($input['gambar_kendaraan']);
        }

        $katalog->update($input);

        return redirect()->route('katalog.index')->with('success', 'Data motor berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $katalog = Katalog::findOrFail($id);

        // Hapus file fisik foto dari folder public
        if ($katalog->gambar_kendaraan && file_exists(public_path($katalog->gambar_kendaraan))) {
            unlink(public_path($katalog->gambar_kendaraan));
        }

        // Hapus baris data di database
        $katalog->delete();

        return redirect()->route('katalog.index')->with('success', 'Data motor berhasil dihapus!');
    }
}