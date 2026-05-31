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
            <?php echo e(__('Tambah Tiket Pengunjung')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-[#0A0A0B]" style="min-height: 100vh;">
        <div class="max-w-4xl mx-auto px-6 sm:px-8 lg:px-10">
            
            <div class="rounded-3xl bg-zinc-950 border border-zinc-900 shadow-[0_15px_40px_rgba(0,0,0,0.5)] overflow-hidden p-8" data-aos="fade-up">
                
                <h3 class="font-syne font-black text-xl uppercase text-white tracking-wide border-b border-zinc-900 pb-5 mb-8 flex items-center gap-3">
                    <span class="text-amber-500">🎫</span> Tambah Tiket Baru
                </h3>

                <!-- Form -->
                <form action="<?php echo e(route('tiket.store')); ?>" method="POST" class="space-y-6">
                    <?php echo csrf_field(); ?>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-zinc-500 uppercase tracking-widest mb-2.5">NAMA PENGUNJUNG</label>
                        <input type="text" name="nama_pengunjung" class="w-full bg-zinc-900/60 border border-zinc-800 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-white rounded-xl py-4 px-4 outline-none transition-all duration-300 font-medium text-sm" placeholder="Masukkan nama lengkap pengunjung..." required>
                        <p class="text-[10px] text-zinc-500 font-bold uppercase tracking-wider mt-3">
                            *Sistem akan otomatis meng-generate QR Code & Ticket ID unik secara otomatis setelah disimpan.
                        </p>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-zinc-900">
                        <a href="<?php echo e(route('tiket.index')); ?>" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-xs font-bold uppercase tracking-widest text-zinc-400 bg-zinc-950 border border-zinc-800 hover:bg-zinc-900 hover:text-white transition-all duration-300">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl text-xs font-bold uppercase tracking-widest text-black bg-amber-500 hover:bg-amber-400 shadow-[0_4px_15px_rgba(245,158,11,0.2)] hover:shadow-[0_4px_25px_rgba(245,158,11,0.3)] transition-all duration-300 transform hover:-translate-y-0.5">
                            Simpan & Generate Tiket
                        </button>
                    </div>
                </form>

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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/tiket/create.blade.php ENDPATH**/ ?>