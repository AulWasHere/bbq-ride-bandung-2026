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
        <h2 class="font-syne font-black text-xl md:text-2xl tracking-tight text-white uppercase">
            <?php echo e(__('Manajemen Tiket')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <!-- QRCode JS Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <div class="py-10 bg-[#0A0A0B]" style="min-height: 100vh;">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            
            <!-- Success Toast Banner -->
            <?php if(session('success')): ?>
                <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-medium text-sm flex items-center gap-2.5 shadow-[0_0_15px_rgba(16,185,129,0.05)]" data-aos="fade-down">
                    <span>✅</span> <span><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <div class="rounded-3xl bg-zinc-950 border border-zinc-900 shadow-[0_15px_40px_rgba(0,0,0,0.5)] overflow-hidden p-8" data-aos="fade-up">
                
                <!-- Table Header Panel -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8 pb-6 border-b border-zinc-900">
                    <div>
                        <h3 class="font-syne font-black text-lg uppercase text-white tracking-wide">Daftar Tiket & QR Generator</h3>
                        <p class="text-[10px] text-zinc-500 font-bold tracking-widest uppercase">BBQ Ride '26 Crowd Access Controller Database</p>
                    </div>
                    
                    <a href="<?php echo e(route('tiket.create')); ?>" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-xs font-bold uppercase tracking-widest text-black bg-amber-500 hover:bg-amber-400 shadow-[0_4px_15px_rgba(245,158,11,0.2)] hover:shadow-[0_4px_25px_rgba(245,158,11,0.3)] transition-all duration-300 transform hover:-translate-y-0.5">
                        + TAMBAH TIKET BARU
                    </a>
                </div>

                <!-- Custom Table Grid -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-900">
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest text-center w-16">No</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Nama Pengunjung</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest text-center w-48">QR Code Sistem</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest text-center w-40">Status Scanner</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest text-center w-36">Aksi Kelola</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-900">
                            <?php $__empty_1 = true; $__currentLoopData = $tikets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tiket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="group hover:bg-zinc-900/20 transition-all duration-300">
                                    <td class="py-5 text-center text-sm font-bold text-zinc-500 font-syne"><?php echo e($loop->iteration); ?></td>
                                    
                                    <td class="py-5">
                                        <div>
                                            <p class="text-sm font-bold text-zinc-100 group-hover:text-amber-400 transition-colors duration-300">
                                                <?php echo e($tiket->nama_pengunjung ?? $tiket->nama ?? 'Guest'); ?>

                                            </p>
                                            <p class="text-[9px] text-zinc-600 font-bold uppercase tracking-widest mt-0.5">DB-ID: #<?php echo e($tiket->id); ?></p>
                                        </div>
                                    </td>
                                    
                                    <td class="py-5">
                                        <div class="flex flex-col items-center justify-center gap-2.5">
                                            <!-- Elegant ticket style QR Wrapper -->
                                            <div class="p-2.5 bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.4)] border border-zinc-800 flex items-center justify-center relative group-hover:scale-105 transition-transform duration-300" id="qrcode-<?php echo e($tiket->id); ?>"></div>
                                            <script>
                                                new QRCode(document.getElementById("qrcode-<?php echo e($tiket->id); ?>"), {
                                                    text: "<?php echo e($tiket->qr_code); ?>",
                                                    width: 80,
                                                    height: 80,
                                                    colorDark : "#0A0A0B",
                                                    colorLight : "#ffffff",
                                                    correctLevel : QRCode.CorrectLevel.H
                                                });
                                            </script>
                                            <span class="text-[10px] text-amber-500 font-extrabold tracking-widest uppercase font-syne"><?php echo e($tiket->qr_code); ?></span>
                                        </div>
                                    </td>

                                    <td class="py-5 text-center">
                                        <?php if($tiket->status == 'Dalam Acara' || $tiket->status == 'Sudah Scan'): ?>
                                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-500/10 text-emerald-400 text-[10px] font-bold tracking-widest uppercase border border-emerald-500/20 shadow-[0_0_8px_rgba(16,185,129,0.1)]">
                                                <span class="w-1 h-1 rounded-full bg-emerald-400 animate-pulse"></span>
                                                DI DALAM
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-amber-500/10 text-amber-400 text-[10px] font-bold tracking-widest uppercase border border-amber-500/20 shadow-[0_0_8px_rgba(245,158,11,0.1)]">
                                                <span class="w-1 h-1 rounded-full bg-amber-400 animate-pulse"></span>
                                                BELUM SCAN
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td class="py-5 text-center">
                                        <form action="<?php echo e(route('tiket.destroy', $tiket->id)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest text-rose-500 bg-rose-500/5 border border-rose-500/10 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition-all duration-300" onclick="return confirm('Hapus tiket untuk <?php echo e($tiket->nama ?? 'pengunjung ini'); ?>?')">
                                                HAPUS
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="py-24 text-center">
                                        <div class="max-w-md mx-auto space-y-4">
                                            <div class="text-5xl animate-bounce">🎫</div>
                                            <h4 class="font-syne font-black text-base uppercase text-zinc-400 tracking-wider">Belum Ada Tiket Terdaftar</h4>
                                            <p class="text-xs text-zinc-600 leading-relaxed">
                                                Database akses kosong. Silakan daftarkan tiket baru dengan mengeklik tombol **+ TAMBAH TIKET BARU** untuk membuat akses kode masuk pengunjung secara otomatis.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/tiket/index.blade.php ENDPATH**/ ?>