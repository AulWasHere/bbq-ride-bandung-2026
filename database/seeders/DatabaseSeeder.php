<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Tiket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat Akun Admin (Role: admin)
        // Akun ini yang nantinya bisa mengakses Scanner di Flutter
        User::factory()->create([
            'name' => 'Admin BBQ Ride',
            'email' => 'admin@bbqride.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // 2. Membuat Akun Pengunjung Test (Role: user)
        // Akun ini hanya bisa melihat katalog di Flutter
        User::factory()->create([
            'name' => 'Pengunjung Test',
            'email' => 'user@example.com',
            'password' => bcrypt('user123'),
            'role' => 'user',
        ]);

        // 3. Simulasi Data Tiket untuk Status "OVERLOAD" (Merah)
        // Membuat 425 data pengunjung yang sudah berada di dalam area
        $this->command->info('Membuat 425 data pengunjung di dalam area...');
        for ($i = 1; $i <= 425; $i++) {
            Tiket::create([
                'nama_pengunjung' => 'Pengunjung ' . $i,
                'qr_code' => 'BBQ26-' . Str::upper(Str::random(6)),
                'status' => 'Dalam Acara',
            ]);
        }

        // 4. Membuat 75 data tiket yang belum melakukan scan (Antrian)
        for ($j = 1; $j <= 75; $j++) {
            Tiket::create([
                'nama_pengunjung' => 'Antrian ' . $j,
                'qr_code' => 'BBQ26-' . Str::upper(Str::random(6)),
                'status' => 'Belum Scan',
            ]);
        }

        $this->command->info('Berhasil menjalankan seeder: 2 User dan 500 Tiket dibuat.');
    }
}