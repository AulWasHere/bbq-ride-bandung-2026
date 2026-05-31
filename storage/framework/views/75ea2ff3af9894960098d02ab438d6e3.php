<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-bold text-2xl" style="color: #1E3A8A; text-transform: uppercase; letter-spacing: 1px;">
            <?php echo e(__('Pengaturan Akun Admin')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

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
                    
                    <?php echo $__env->make('profile.partials.update-profile-information-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

            <div class="p-8 card-bbq">
                <div class="max-w-xl">
                    <h3 class="section-title text-xl">🔑 Keamanan Akun</h3>
                    <p class="text-sm text-gray-600 mb-6 font-bold">Pastikan akun Anda menggunakan kata sandi yang panjang dan acak agar tetap aman.</p>

                    <?php echo $__env->make('profile.partials.update-password-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

            <div class="p-8 card-bbq" style="border-color: #D32F2F; box-shadow: 8px 8px 0px #D32F2F;">
                <div class="max-w-xl">
                    <h3 class="section-title text-xl" style="color: #D32F2F; border-bottom-color: #1E3A8A;">⚠️ Area Berbahaya</h3>
                    <p class="text-sm text-gray-600 mb-6 font-bold">Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.</p>

                    <?php echo $__env->make('profile.partials.delete-user-form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/profile/edit.blade.php ENDPATH**/ ?>