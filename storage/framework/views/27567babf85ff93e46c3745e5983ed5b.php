<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>BBQ RIDE 2026 - Vintage & Kustom Motorcycle Show</title>

        <!-- Fonts: Syne & Outfit -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Syne:wght@700;800;900&display=swap" rel="stylesheet">

        <!-- Tailwind CSS & JS -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <style>
            body {
                font-family: 'Outfit', sans-serif;
                background-color: #050506;
                background-image: 
                    radial-gradient(at 0% 0%, rgba(245, 158, 11, 0.08) 0px, transparent 50%),
                    radial-gradient(at 100% 0%, rgba(220, 38, 38, 0.05) 0px, transparent 50%),
                    radial-gradient(at 50% 100%, rgba(245, 158, 11, 0.03) 0px, transparent 50%);
            }
            .font-syne {
                font-family: 'Syne', sans-serif;
            }
            .neon-border::before {
                content: '';
                position: absolute;
                inset: 0;
                border-radius: inherit;
                padding: 1px;
                background: linear-gradient(to bottom, rgba(245, 158, 11, 0.3), rgba(220, 38, 38, 0.1));
                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                pointer-events: none;
            }
        </style>
    </head>
    <body class="antialiased text-zinc-100 min-h-screen flex flex-col justify-between selection:bg-amber-500 selection:text-black">
        
        <!-- Top Navbar -->
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between z-10">
            <div class="flex items-center gap-3.5">
                <img src="<?php echo e(asset('images/logo-bbq.png')); ?>" alt="Logo BBQ Ride" class="h-12 w-auto filter drop-shadow-[0_0_8px_rgba(245,158,11,0.3)] brightness-0 invert" style="filter: brightness(0) invert(1);">
                <div class="flex flex-col border-l border-zinc-800 pl-3">
                    <span class="text-white font-syne font-black text-lg tracking-tighter uppercase italic">BBQ RIDE</span>
                    <span class="text-amber-500 font-extrabold text-[8px] tracking-[0.35em] -mt-1">BANDUNG</span>
                </div>
            </div>

            <nav class="flex items-center gap-4">
                <?php if(Route::has('login')): ?>
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest text-black bg-amber-500 hover:bg-amber-400 shadow-[0_4px_20px_rgba(245,158,11,0.25)] transition-all duration-300 transform hover:-translate-y-0.5">
                            Admin Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest text-zinc-300 hover:text-white transition-colors duration-300">
                            Log In
                        </a>
                        <?php if(Route::has('register')): ?>
                            <a href="<?php echo e(route('register')); ?>" class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest text-white bg-zinc-900 border border-zinc-800 hover:bg-zinc-800 transition-all duration-300">
                                Register
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>
        </header>

        <!-- Main Hero Section -->
        <main class="w-full max-w-6xl mx-auto px-6 py-12 flex-1 flex flex-col lg:flex-row items-center gap-12 lg:gap-16 z-10">
            <!-- Left Side: Event Statement & Admin Access -->
            <div class="flex-1 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 text-xs font-bold tracking-widest uppercase mb-6 border border-amber-500/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Vintage Kustom Motorcycle Show
                </span>
                
                <h1 class="font-syne font-black text-4xl sm:text-5xl lg:text-6xl tracking-tight leading-none uppercase text-white mb-6">
                    RIDE WITH <br class="hidden lg:block">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-500 to-red-600 filter drop-shadow-[0_2px_10px_rgba(245,158,11,0.15)]">PRIDE.</span>
                </h1>
                
                <p class="text-zinc-400 text-base sm:text-lg leading-relaxed mb-8 max-w-md mx-auto lg:mx-0">
                    Sistem pemantauan kepadatan area pameran kustom secara real-time dan manajemen builder motor di pameran BBQ RIDE 2026.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(url('/dashboard')); ?>" class="w-full sm:w-auto px-8 py-4 rounded-xl text-sm font-bold uppercase tracking-wider text-black bg-amber-500 hover:bg-amber-400 shadow-[0_10px_25px_rgba(245,158,11,0.3)] transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center gap-2.5">
                            ⚡ KONTROL PANEL UTAMA
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="w-full sm:w-auto px-8 py-4 rounded-xl text-sm font-bold uppercase tracking-wider text-black bg-amber-500 hover:bg-amber-400 shadow-[0_10px_25px_rgba(245,158,11,0.3)] transition-all duration-300 transform hover:-translate-y-0.5 flex items-center justify-center gap-2.5">
                            🏍️ MASUK KE DASHBOARD
                        </a>
                    <?php endif; ?>
                    
                    <a href="#dokumentasi-sistem" class="w-full sm:w-auto px-8 py-4 rounded-xl text-sm font-bold uppercase tracking-wider text-zinc-300 bg-zinc-950/60 border border-zinc-800 hover:bg-zinc-900 hover:text-white transition-all duration-300 flex items-center justify-center gap-2">
                        📖 Dokumentasi Sistem
                    </a>
                </div>
            </div>

            <!-- Right Side: Redesigned Cool Graphic Frame -->
            <div class="flex-1 w-full max-w-md lg:max-w-none relative flex justify-center">
                <div class="w-full aspect-[4/5] bg-zinc-900/30 backdrop-blur-md rounded-3xl p-6 relative overflow-hidden neon-border flex flex-col justify-between border border-zinc-800/50 shadow-[0_20px_50px_rgba(0,0,0,0.5)]">
                    
                    <!-- Decorative glowing elements -->
                    <div class="absolute -top-24 -right-24 w-48 h-48 rounded-full bg-amber-500/10 blur-[80px]"></div>
                    <div class="absolute -bottom-24 -left-24 w-48 h-48 rounded-full bg-red-600/10 blur-[80px]"></div>

                    <!-- Inner Card Header -->
                    <div class="flex items-center justify-between border-b border-zinc-800/80 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-yellow-500"></span>
                            <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                        </div>
                        <span class="text-[10px] tracking-widest text-zinc-500 font-bold uppercase">CROWD SCANNER V2.6</span>
                    </div>

                    <!-- Visual System Showcase -->
                    <div class="my-6 flex-1 flex flex-col justify-center gap-6">
                        <!-- Stats card 1 -->
                        <div class="p-4 rounded-2xl bg-zinc-950/50 border border-zinc-800/60 flex items-center justify-between">
                            <div>
                                <h4 class="text-zinc-500 text-[10px] tracking-wider uppercase font-bold">SMART CROWD STATUS</h4>
                                <p class="text-white font-syne text-xl font-bold uppercase tracking-wide mt-0.5 text-green-400">SAFE MODE</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-green-500/10 border border-green-500/20 flex items-center justify-center text-green-400 text-lg font-bold">
                                ✓
                            </div>
                        </div>

                        <!-- Stats card 2 -->
                        <div class="p-4 rounded-2xl bg-zinc-950/50 border border-zinc-800/60 flex items-center justify-between">
                            <div>
                                <h4 class="text-zinc-500 text-[10px] tracking-wider uppercase font-bold">REGISTERED BUILDERS</h4>
                                <p class="text-white font-syne text-xl font-bold uppercase tracking-wide mt-0.5">EXHIBITION READY</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 font-syne text-sm font-bold">
                                🏍
                            </div>
                        </div>
                    </div>

                    <!-- Inner Card Footer -->
                    <div class="pt-4 border-t border-zinc-800/80 flex items-center justify-between text-xs text-zinc-500">
                        <span>BBQ Ride Bandung © 2026</span>
                    </div>
                </div>
            </div>
        </main>

        <!-- System Documentation Section -->
        <section id="dokumentasi-sistem" class="w-full max-w-6xl mx-auto px-6 py-16 border-t border-zinc-900/60 z-10" data-aos="fade-up">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-500/10 text-amber-400 text-xs font-bold tracking-widest uppercase mb-4 border border-amber-500/20">
                    📂 Panduan Penggunaan
                </span>
                <h2 class="font-syne font-black text-2xl sm:text-3xl lg:text-4xl tracking-tight uppercase text-white">
                    Dokumentasi Fitur BBQ Ride '26
                </h2>
                <p class="text-zinc-400 text-sm mt-3">
                    Pelajari cara kerja dan integrasi fitur utama administrator untuk menyukseskan gelaran Vintage & Kustom Motorcycle Show.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="p-6 rounded-2xl bg-zinc-900/20 border border-zinc-900 hover:border-zinc-800 transition-all duration-300 flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -top-10 -right-10 w-24 h-24 rounded-full bg-red-600/5 blur-2xl group-hover:bg-red-600/10 transition-colors duration-500"></div>
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-red-600/10 border border-red-600/20 flex items-center justify-center text-red-500 text-xl font-bold mb-5">
                            📡
                        </div>
                        <h3 class="font-syne font-bold text-lg text-white uppercase tracking-wide">Smart Crowd Control</h3>
                        <p class="text-zinc-400 text-xs mt-3 leading-relaxed">
                            Sistem monitoring kepadatan area event secara real-time yang mengambil data aktif dari database tiket pengunjung.
                        </p>
                        <ul class="text-[10px] text-zinc-500 font-bold uppercase tracking-widest mt-6 space-y-2.5">
                            <li class="flex items-center gap-2 text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-ping"></span>
                                AMAN: Di bawah 40% kapasitas
                            </li>
                            <li class="flex items-center gap-2 text-amber-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                                PADAT: 40% - 80% kapasitas
                            </li>
                            <li class="flex items-center gap-2 text-rose-500 animate-pulse">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                OVERLOAD: Di atas 80% kapasitas
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="p-6 rounded-2xl bg-zinc-900/20 border border-zinc-900 hover:border-zinc-800 transition-all duration-300 flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -top-10 -right-10 w-24 h-24 rounded-full bg-amber-500/5 blur-2xl group-hover:bg-amber-500/10 transition-colors duration-500"></div>
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-500 text-xl font-bold mb-5">
                            🏍️
                        </div>
                        <h3 class="font-syne font-bold text-lg text-white uppercase tracking-wide">Katalog Motor Custom</h3>
                        <p class="text-zinc-400 text-xs mt-3 leading-relaxed">
                            Manajemen database builder dan karya modifikasi motor kustom yang dipamerkan dalam acara utama BBQ Ride 2026.
                        </p>
                        <ul class="text-[11px] text-zinc-500 font-medium space-y-2 mt-6">
                            <li class="flex items-center gap-2">✓ Integrasi CRUD (Create, Read, Update, Delete)</li>
                            <li class="flex items-center gap-2">✓ Drag & Drop image upload dengan Live Preview</li>
                            <li class="flex items-center gap-2">✓ Penyimpanan aman relasional di database MySQL</li>
                        </ul>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="p-6 rounded-2xl bg-zinc-900/20 border border-zinc-900 hover:border-zinc-800 transition-all duration-300 flex flex-col justify-between relative overflow-hidden group">
                    <div class="absolute -top-10 -right-10 w-24 h-24 rounded-full bg-zinc-500/5 blur-2xl group-hover:bg-zinc-500/10 transition-colors duration-500"></div>
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-400 text-xl font-bold mb-5">
                            🎟️
                        </div>
                        <h3 class="font-syne font-bold text-lg text-white uppercase tracking-wide">Manajemen Tiket</h3>
                        <p class="text-zinc-400 text-xs mt-3 leading-relaxed">
                            Sistem registrasi pengunjung, pencetakan kartu tiket vintage, dan scanning kehadiran untuk crowd control yang presisi.
                        </p>
                        <ul class="text-[11px] text-zinc-500 font-medium space-y-2 mt-6">
                            <li class="flex items-center gap-2">✓ Tiket dengan desain retro eksklusif & QR Code unik</li>
                            <li class="flex items-center gap-2">✓ Update realtime status "Dalam Acara" via scan</li>
                            <li class="flex items-center gap-2">✓ Panel kontrol filter pencarian & pencatatan data</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bottom Footer -->
        <footer class="w-full max-w-7xl mx-auto px-6 py-6 border-t border-zinc-900/60 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500 z-10">
            <p>Sistem ini dirancang khusus untuk memonitor kepadatan pengunjung dan database karya modifikasi motor kustom secara realtime.</p>
            <div class="flex items-center gap-6">
                <span class="text-amber-500 font-bold uppercase italic tracking-widest">Bandung Cult</span>
            </div>
        </footer>

    </body>
</html>
<?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/welcome.blade.php ENDPATH**/ ?>