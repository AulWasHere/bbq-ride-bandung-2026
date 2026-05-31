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
            <?php echo e(__('Katalog Motor Custom')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-[#0A0A0B]" style="min-height: 100vh;">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            
            <div class="rounded-3xl bg-zinc-950 border border-zinc-900 shadow-[0_15px_40px_rgba(0,0,0,0.5)] overflow-hidden p-8" data-aos="fade-up">
                
                <!-- Table Header Panel -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 mb-8 pb-6 border-b border-zinc-900">
                    <div>
                        <h3 class="font-syne font-black text-lg uppercase text-white tracking-wide">List Karya Builder</h3>
                        <p class="text-[10px] text-zinc-500 font-bold tracking-widest uppercase">BBQ Ride '26 Custom Exhibition Database</p>
                    </div>
                    
                    <a href="<?php echo e(route('katalog.create')); ?>" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-xs font-bold uppercase tracking-widest text-black bg-amber-500 hover:bg-amber-400 shadow-[0_4px_15px_rgba(245,158,11,0.2)] hover:shadow-[0_4px_25px_rgba(245,158,11,0.3)] transition-all duration-300 transform hover:-translate-y-0.5">
                        + TAMBAH DATA MOTOR
                    </a>
                </div>

                <!-- Custom Table Grid -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-900">
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest text-center w-16">No</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Nama Builder</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Jenis Kendaraan / Style</th>
                                <th class="pb-4 text-[10px] font-bold text-zinc-500 uppercase tracking-widest text-center w-48">Opsi Sistem</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-900">
                            <?php $__empty_1 = true; $__currentLoopData = $katalogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="group hover:bg-zinc-900/20 transition-all duration-300">
                                    <td class="py-5 text-center text-sm font-bold text-zinc-500 font-syne"><?php echo e($loop->iteration); ?></td>
                                    
                                    <td class="py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-amber-500/5 border border-amber-500/20 flex items-center justify-center text-amber-400 font-syne text-sm font-bold group-hover:bg-amber-500/10 group-hover:border-amber-500/30 transition-all duration-300">
                                                <?php echo e(strtoupper(substr($item->nama_pembuat, 0, 2))); ?>

                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-zinc-100 group-hover:text-amber-400 transition-colors duration-300"><?php echo e($item->nama_pembuat); ?></p>
                                                <p class="text-[9px] text-zinc-600 font-bold uppercase tracking-widest mt-0.5">Verified Builder</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="py-5">
                                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-red-500/10 text-red-400 text-xs font-bold tracking-wide uppercase border border-red-500/20 group-hover:bg-red-500/20 group-hover:text-red-300 transition-all duration-300">
                                            🏍 <?php echo e($item->jenis_kendaraan); ?>

                                        </div>
                                    </td>
                                    
                                    <td class="py-5 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="<?php echo e(route('katalog.edit', $item->id)); ?>" class="inline-flex items-center justify-center px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest text-amber-400 bg-amber-500/5 border border-amber-500/10 hover:bg-amber-500 hover:text-black hover:border-amber-500 transition-all duration-300">
                                                EDIT
                                            </a>
                                            
                                            <form action="<?php echo e(route('katalog.destroy', $item->id)); ?>" method="POST" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-lg text-[10px] font-bold uppercase tracking-widest text-rose-500 bg-rose-500/5 border border-rose-500/10 hover:bg-rose-600 hover:text-white hover:border-rose-600 transition-all duration-300" onclick="return confirm('Hapus data <?php echo e($item->nama_pembuat); ?>?')">
                                                    HAPUS
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="py-20 text-center">
                                        <div class="max-w-md mx-auto space-y-3">
                                            <span class="text-4xl inline-block animate-bounce">🏍️</span>
                                            <h4 class="font-syne font-black text-base uppercase text-zinc-400 tracking-wider">Belum Ada Karya Motor</h4>
                                            <p class="text-xs text-zinc-600">Database pameran kosong. Silakan tambah data motor builder baru dengan mengeklik tombol di kanan atas.</p>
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/katalog/index.blade.php ENDPATH**/ ?>