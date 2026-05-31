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
            <?php echo e(__('Dashboard Pemantauan')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-[#0A0A0B]" style="min-height: 100vh;">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 space-y-10">

            <!-- WELCOME & CALL-TO-ACTION CARD -->
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-zinc-950 via-zinc-950 to-neutral-900 border border-zinc-800 shadow-[0_15px_40px_rgba(0,0,0,0.5)]" data-aos="fade-up">
                <!-- Glowing corner details -->
                <div class="absolute -top-32 -right-32 w-64 h-64 rounded-full bg-amber-500/5 blur-[80px]"></div>
                <div class="absolute -bottom-32 -left-32 w-64 h-64 rounded-full bg-red-600/5 blur-[80px]"></div>

                <div class="p-8 md:p-10 flex flex-col md:flex-row items-center justify-between gap-8 relative z-10 border-b border-zinc-900">
                    <div class="text-center md:text-left space-y-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 text-[10px] font-bold tracking-widest uppercase border border-amber-500/20">
                            Administrator Panel Active
                        </span>
                        <h1 class="text-2xl md:text-3xl font-syne font-black uppercase tracking-tight text-white">
                            Selamat Datang Kembali
                        </h1>
                        <p class="text-sm font-medium text-zinc-400 max-w-xl">
                            <span class="text-amber-500 font-bold">BBQ RIDE 2026</span> — Vintage Kustom Motorcycle Show. Kelola pameran kustom, monitoring crowd control, dan database pengunjung secara realtime.
                        </p>
                    </div>
                    
                    <div class="shrink-0 w-full md:w-auto">
                        <a href="<?php echo e(url('/katalog')); ?>" class="w-full md:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-xl text-sm font-bold uppercase tracking-wider text-black bg-amber-500 hover:bg-amber-400 shadow-[0_10px_20px_rgba(245,158,11,0.2)] transition-all duration-300 transform hover:-translate-y-0.5 font-syne">
                            <span>🏍️</span> Kelola Katalog Motor
                        </a>
                    </div>
                </div>
            </div>

            <!-- SMART CROWD CONTROL PANEL -->
            <div class="rounded-3xl bg-zinc-950 border border-zinc-900 shadow-[0_15px_40px_rgba(0,0,0,0.5)] overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <!-- Header Monitor Panel -->
                <div class="px-8 py-6 bg-zinc-900/30 border-b border-zinc-900 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                        <div>
                            <h3 class="font-syne font-black text-lg uppercase text-white tracking-wide">📡 Smart Crowd Control</h3>
                            <p class="text-[10px] text-zinc-500 font-bold tracking-widest uppercase">Realtime Venue Density Monitor</p>
                        </div>
                    </div>
                    
                    <span class="px-3.5 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 text-[10px] font-bold text-zinc-400 uppercase tracking-widest">
                        Tritan Point Bandung
                    </span>
                </div>

                <!-- Content Stats Grid -->
                <div class="p-8 space-y-10">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <!-- CARD 1: TOTAL PENGUNJUNG -->
                        <div class="p-6 rounded-2xl bg-zinc-900/20 border border-zinc-900 flex flex-col justify-between min-h-[160px] relative group hover:border-zinc-800/80 transition-all duration-300">
                            <div>
                                <span class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Pengunjung Saat Ini</span>
                                <h4 class="text-sm font-semibold text-zinc-300 mt-1">Total Massa Area</h4>
                            </div>
                            <div class="flex items-baseline gap-2 mt-4">
                                <span class="text-4xl sm:text-5xl font-syne font-black text-white" id="visitorValue">
                                    <?php echo e($totalDalamAcara); ?>

                                </span>
                                <span class="text-xs text-zinc-500 font-bold uppercase">Orang</span>
                            </div>
                            <div class="absolute top-4 right-4 w-8 h-8 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-400 text-sm font-bold">
                                👥
                            </div>
                        </div>

                        <!-- CARD 2: STATUS KEPADATAN -->
                        <div id="statusCard" class="p-6 rounded-2xl bg-zinc-900/20 border border-zinc-900 flex flex-col justify-between min-h-[160px] relative transition-all duration-500 shadow-sm">
                            <div>
                                <span class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Status Kepadatan</span>
                                <h4 class="text-sm font-semibold text-zinc-300 mt-1">Monitoring Keamanan</h4>
                            </div>
                            <div class="mt-4">
                                <span id="statusArea" class="text-3xl sm:text-4xl font-syne font-black tracking-wide uppercase transition-colors duration-500">
                                    Checking...
                                </span>
                            </div>
                            <div class="absolute top-4 right-4 w-8 h-8 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-400 text-sm font-bold">
                                🚦
                            </div>
                        </div>

                        <!-- CARD 3: KAPASITAS MAKSIMAL -->
                        <div class="p-6 rounded-2xl bg-zinc-900/20 border border-zinc-900 flex flex-col justify-between min-h-[160px] relative group hover:border-zinc-800/80 transition-all duration-300">
                            <div>
                                <span class="text-[10px] font-bold text-zinc-500 uppercase tracking-widest">Batas Maksimal</span>
                                <h4 class="text-sm font-semibold text-zinc-300 mt-1">Limit Kapasitas Venue</h4>
                            </div>
                            <div class="flex items-baseline gap-2 mt-4">
                                <span class="text-4xl sm:text-5xl font-syne font-black text-white">
                                    <?php echo e($kapasitasMaksimal); ?>

                                </span>
                                <span class="text-xs text-zinc-500 font-bold uppercase">Orang</span>
                            </div>
                            <div class="absolute top-4 right-4 w-8 h-8 rounded-lg bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-400 text-sm font-bold">
                                🛑
                            </div>
                        </div>

                    </div>

                    <!-- PROGRESS METER -->
                    <div class="pt-4 border-t border-zinc-900/60">
                        <div class="flex items-center justify-between mb-3.5">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>
                                <h4 class="font-syne font-black text-xs sm:text-sm uppercase text-white tracking-wider">Visualisasi Kepadatan</h4>
                            </div>
                            <span id="percentageText" class="font-syne font-black text-sm text-amber-500">
                                0%
                            </span>
                        </div>

                        <!-- Sleek glowing progress track -->
                        <div class="w-full bg-zinc-900 rounded-full h-4 p-0.5 border border-zinc-800 overflow-hidden shadow-[inset_0_2px_4px_rgba(0,0,0,0.6)]">
                            <div id="crowdBar" class="h-full rounded-full transition-all duration-1000 ease-out shadow-[0_0_10px_rgba(245,158,11,0.3)]" style="width: 0%;"></div>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mt-4 text-[10px] text-zinc-500 font-bold uppercase tracking-widest">
                            <p>*Data diperbarui otomatis dari database secara realtime.</p>
                            <p class="text-amber-500/80">Interval: 5 DETIK // AUTO-RELOAD</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Crowd Control Logic & Auto Refresh -->
    <script>
        const currentVisitor = <?php echo e($totalDalamAcara); ?>;
        const maxCapacity = <?php echo e($kapasitasMaksimal); ?>;

        function updateCrowdControl() {
            const crowdBar = document.getElementById('crowdBar');
            const statusArea = document.getElementById('statusArea');
            const percentageText = document.getElementById('percentageText');
            const statusCard = document.getElementById('statusCard');

            let percentage = (currentVisitor / maxCapacity) * 100;
            if (percentage > 100) percentage = 100;

            crowdBar.style.width = percentage + "%";
            percentageText.innerText = Math.round(percentage) + "%";

            // Determine status and style dynamically
            if (currentVisitor < (maxCapacity * 0.4)) {
                statusArea.innerText = "AMAN";
                statusArea.className = "text-2xl sm:text-3xl font-syne font-black tracking-wider uppercase text-emerald-400 filter drop-shadow-[0_0_8px_rgba(52,211,153,0.4)]";
                crowdBar.className = "h-full rounded-full transition-all duration-1000 ease-out bg-emerald-500 shadow-[0_0_12px_rgba(16,185,129,0.5)]";
                statusCard.className = "p-6 rounded-2xl bg-emerald-500/5 border border-emerald-500/20 flex flex-col justify-between min-h-[160px] relative transition-all duration-500 shadow-[0_0_20px_rgba(16,185,129,0.03)]";
            } 
            else if (currentVisitor >= (maxCapacity * 0.4) && currentVisitor < (maxCapacity * 0.8)) {
                statusArea.innerText = "PADAT";
                statusArea.className = "text-2xl sm:text-3xl font-syne font-black tracking-wider uppercase text-amber-400 filter drop-shadow-[0_0_8px_rgba(251,191,36,0.4)]";
                crowdBar.className = "h-full rounded-full transition-all duration-1000 ease-out bg-amber-500 shadow-[0_0_12px_rgba(245,158,11,0.5)]";
                statusCard.className = "p-6 rounded-2xl bg-amber-500/5 border border-amber-500/20 flex flex-col justify-between min-h-[160px] relative transition-all duration-500 shadow-[0_0_20px_rgba(245,158,11,0.03)]";
            } 
            else {
                statusArea.innerText = "OVERLOAD";
                statusArea.className = "text-2xl sm:text-3xl font-syne font-black tracking-wider uppercase text-rose-500 filter drop-shadow-[0_0_10px_rgba(244,63,94,0.6)] animate-pulse";
                crowdBar.className = "h-full rounded-full transition-all duration-1000 ease-out bg-rose-600 shadow-[0_0_15px_rgba(225,29,72,0.6)]";
                statusCard.className = "p-6 rounded-2xl bg-rose-600/5 border border-rose-500/30 flex flex-col justify-between min-h-[160px] relative transition-all duration-500 shadow-[0_0_25px_rgba(225,29,72,0.05)]";
            }
        }

        // Auto Refresh every 5 seconds
        setTimeout(function () {
            window.location.reload();
        }, 5000);

        document.addEventListener('DOMContentLoaded', updateCrowdControl);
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
<?php endif; ?><?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/dashboard.blade.php ENDPATH**/ ?>