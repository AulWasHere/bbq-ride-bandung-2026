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
            <?php echo e(__('Edit Data Builder')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-[#0A0A0B]" style="min-height: 100vh;">
        <div class="max-w-4xl mx-auto px-6 sm:px-8 lg:px-10">
            
            <div class="rounded-3xl bg-zinc-950 border border-zinc-900 shadow-[0_15px_40px_rgba(0,0,0,0.5)] overflow-hidden p-8" data-aos="fade-up">
                
                <h3 class="font-syne font-black text-xl uppercase text-white tracking-wide border-b border-zinc-900 pb-5 mb-8 flex items-center gap-3">
                    <span class="text-amber-500">⚙️</span> Form Update Karya Kustom
                </h3>

                <!-- Error Messages -->
                <?php if($errors->any()): ?>
                    <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 font-medium text-sm">
                        <ul class="space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-center gap-2">⚠️ <span><?php echo e($error); ?></span></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <form action="<?php echo e(route('katalog.update', $katalog->id)); ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div>
                        <label class="block text-[10px] font-bold text-zinc-500 uppercase tracking-widest mb-2.5">NAMA BUILDER / PEMBUAT</label>
                        <input type="text" name="nama_pembuat" class="w-full bg-zinc-900/60 border border-zinc-800 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-white rounded-xl py-3.5 px-4 outline-none transition-all duration-300 font-medium text-sm" value="<?php echo e($katalog->nama_pembuat); ?>" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-zinc-500 uppercase tracking-widest mb-2.5">JENIS KENDARAAN (STYLE)</label>
                        <input type="text" name="jenis_kendaraan" class="w-full bg-zinc-900/60 border border-zinc-800 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-white rounded-xl py-3.5 px-4 outline-none transition-all duration-300 font-medium text-sm" value="<?php echo e($katalog->jenis_kendaraan); ?>" required>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-zinc-500 uppercase tracking-widest mb-2.5">DESKRIPSI KARYA</label>
                        <textarea name="deskripsi_karya" class="w-full bg-zinc-900/60 border border-zinc-800 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-white rounded-xl py-3.5 px-4 outline-none transition-all duration-300 font-medium text-sm" rows="5" required><?php echo e($katalog->deskripsi_karya); ?></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                        <!-- Current Photo Column -->
                        <div class="space-y-2.5">
                            <label class="block text-[10px] font-bold text-zinc-500 uppercase tracking-widest">FOTO SAAT INI</label>
                            <div class="p-3 bg-zinc-900/30 border border-zinc-800 rounded-2xl inline-block overflow-hidden max-w-[200px] shadow-md">
                                <?php if($katalog->gambar_kendaraan): ?>
                                    <img src="<?php echo e(asset($katalog->gambar_kendaraan)); ?>" alt="Foto Lama" class="rounded-xl border border-zinc-800 max-h-40 w-auto">
                                <?php else: ?>
                                    <span class="text-rose-500 font-bold text-xs uppercase block py-4 text-center">Belum ada foto.</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Upload Photo Column -->
                        <div class="space-y-2.5">
                            <label class="block text-[10px] font-bold text-zinc-500 uppercase tracking-widest">GANTI FOTO BARU</label>
                            <div class="p-5 border-2 border-dashed border-zinc-800 rounded-2xl bg-zinc-900/10 text-center hover:border-amber-500/50 transition-colors duration-300 relative group min-h-[160px] flex flex-col justify-center items-center">
                                <input type="file" name="gambar_kendaraan" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" id="photoInput">
                                <div class="space-y-1.5" id="previewContainer">
                                    <span class="text-2xl block group-hover:scale-110 transition-transform duration-300">📷</span>
                                    <p class="text-xs font-semibold text-zinc-300">Klik untuk Ganti Foto Baru</p>
                                    <p class="text-[9px] text-zinc-600 font-bold uppercase tracking-wider">Kosongkan jika tidak ingin ganti</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-4 pt-6 border-t border-zinc-900">
                        <a href="<?php echo e(route('katalog.index')); ?>" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-xs font-bold uppercase tracking-widest text-zinc-400 bg-zinc-950 border border-zinc-800 hover:bg-zinc-900 hover:text-white transition-all duration-300">
                            BATAL
                        </a>
                        <button type="submit" class="inline-flex items-center justify-center px-7 py-3.5 rounded-xl text-xs font-bold uppercase tracking-widest text-black bg-amber-500 hover:bg-amber-400 shadow-[0_4px_15px_rgba(245,158,11,0.2)] hover:shadow-[0_4px_25px_rgba(245,158,11,0.3)] transition-all duration-300 transform hover:-translate-y-0.5">
                            UPDATE DATA KARYA
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- JS Image Preview Helper -->
    <script>
        document.getElementById('photoInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('previewContainer');
                    preview.innerHTML = `
                        <img src="${event.target.result}" class="max-h-28 mx-auto rounded-xl border border-zinc-800 shadow-md">
                        <p class="text-[10px] font-semibold text-amber-500 mt-2">Terpilih: ${file.name.substring(0, 15)}...</p>
                    `;
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/katalog/edit.blade.php ENDPATH**/ ?>