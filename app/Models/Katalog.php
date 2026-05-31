<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Katalog extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar data bisa disimpan
    protected $fillable = [
        'nama_pembuat', 
        'jenis_kendaraan', 
        'deskripsi_karya', 
        'gambar_kendaraan',
        'user_id',
        'category_id'
    ];
}