<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <title>BBQ RIDE 2026 - Admin Panel</title>

        <!-- Google Fonts: Syne & Outfit -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Syne:wght@700;800&display=swap" rel="stylesheet">

        <!-- AOS Animations -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

        <!-- Scripts & Tailwind CSS -->
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

        <style>
            body {
                font-family: 'Outfit', sans-serif;
                background-color: #0A0A0B;
                color: #F4F4F5;
            }
            h1, h2, h3, h4, .font-syne {
                font-family: 'Syne', sans-serif;
            }
            /* Smooth custom dark scrollbar */
            ::-webkit-scrollbar {
                width: 8px;
            }
            ::-webkit-scrollbar-track {
                background: #0E0E10;
            }
            ::-webkit-scrollbar-thumb {
                background: #27272A;
                border-radius: 4px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #EAB308;
            }
        </style>
    </head>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true,
            });
        });
    </script>
    <body class="antialiased selection:bg-yellow-500 selection:text-black">
        <div class="min-h-screen bg-[#0A0A0B] bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-zinc-900/50 via-[#0A0A0B] to-[#0A0A0B] flex flex-col">
            <?php echo $__env->make('layouts.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Page Heading -->
            <?php if(isset($header)): ?>
                <header class="border-b border-neutral-900 bg-neutral-950/40 backdrop-blur-md">
                    <div class="max-w-7xl mx-auto py-6 px-6 sm:px-8 lg:px-10 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-2.5 h-6 bg-amber-500 rounded-full inline-block shadow-[0_0_12px_rgba(245,158,11,0.5)]"></span>
                            <?php echo e($header); ?>

                        </div>
                        <div class="text-[10px] tracking-widest text-zinc-500 uppercase font-bold hidden sm:block">
                            BBQ RIDE // BANDUNG KUSTOM CULT
                        </div>
                    </div>
                </header>
            <?php endif; ?>

            <!-- Page Content -->
            <main class="flex-1">
                <?php echo e($slot); ?>

            </main>
        </div>
    </body>
</html>
<?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/layouts/app.blade.php ENDPATH**/ ?>