<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl" style="color: #1E3A8A; text-transform: uppercase; letter-spacing: 1px;">
            {{ __('Pengaturan Akun Admin') }}
        </h2>
    </x-slot>

    <style>
        /* Desain Kontainer Utama Ala BBQ Ride */
        .card-bbq { border: 3px solid #1E3A8A; box-shadow: 8px 8px 0px #1E3A8A; background: white; border-radius: 8px; }
        
        /* Gaya Input & Label Bengkel */
        .label-bbq { color: #1E3A8A; font-weight: 900; text-transform: uppercase; font-size: 14px; letter-spacing: 0.5px; }
        .input-bbq { width: 100%; border: 2px solid #1E3A8A; border-radius: 6px; padding: 10px; margin-top: 5px; font-weight: bold; }
        .input-bbq:focus { border-color: #FFC500; outline: none; box-shadow: 0 0 5px rgba(255, 197, 0, 0.5); }

        /* Tombol Sakti */
        .btn-simpan { background-color: #1E3A8A; color: #FFC500; padding: 10px 25px; border-radius: 6px; font-weight: 900; border: 2px solid #FFC500; cursor: pointer; transition: 0.3s; text-transform: uppercase; }
        .btn-simpan:hover { background-color: #FFC500; color: #1E3A8A; border-color: #1E3A8A; }
        
        .btn-bahaya { background-color: #D32F2F; color: white; padding: 10px 25px; border-radius: 6px; font-weight: 900; border: 2px solid #8B0000; cursor: pointer; text-transform: uppercase; }
        
        .section-title { color: #1E3A8A; font-weight: 900; border-bottom: 3px solid #FFC500; padding-bottom: 8px; margin-bottom: 20px; display: inline-block; }
    </style>

    <div class="py-12" style="background-color: #f3f4f6;">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="p-8 card-bbq">
                <div class="max-w-xl">
                    <h3 class="section-title text-xl">🛡️ Informasi Identitas</h3>
                    <p class="text-sm text-gray-600 mb-6 font-bold">Perbarui nama pengguna dan alamat email akun admin Anda.</p>
                    
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-8 card-bbq">
                <div class="max-w-xl">
                    <h3 class="section-title text-xl">🔑 Keamanan Akun</h3>
                    <p class="text-sm text-gray-600 mb-6 font-bold">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>

                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-8 card-bbq" style="border-color: #D32F2F; box-shadow: 8px 8px 0px #D32F2F;">
                <div class="max-w-xl">
                    <h3 class="section-title text-xl" style="color: #D32F2F; border-bottom-color: #1E3A8A;">⚠️ Area Berbahaya</h3>
                    <p class="text-sm text-gray-600 mb-6 font-bold">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>

                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>