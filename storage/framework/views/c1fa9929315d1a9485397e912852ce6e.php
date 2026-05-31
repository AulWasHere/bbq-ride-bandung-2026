<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Account - BBQ Ride '26</title>
    
    <!-- Google Fonts: Syne & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Syne:wght@700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: 
                linear-gradient(rgba(5, 5, 6, 0.8), rgba(5, 5, 6, 0.85)),
                url('<?php echo e(asset("images/bg-login.jpg")); ?>') no-repeat center center fixed;
            background-size: cover;
        }
        .font-syne {
            font-family: 'Syne', sans-serif;
        }
        .glass-panel {
            background: rgba(9, 9, 11, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        .input-glow:focus {
            box-shadow: 0 0 15px rgba(245, 158, 11, 0.15);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-center items-center p-6 selection:bg-amber-500 selection:text-black">
    
    <div class="w-full max-w-md my-8" data-aos="fade-up">
        
        <!-- Header Brand Logo above card -->
        <div class="flex flex-col items-center justify-center mb-8 space-y-3">
            <img src="<?php echo e(asset('images/logo-bbq.png')); ?>" alt="Logo BBQ Ride" class="h-20 w-auto filter drop-shadow-[0_0_15px_rgba(245,158,11,0.4)] brightness-0 invert" style="filter: brightness(0) invert(1);">
            <div class="text-center">
                <span class="text-white font-syne font-black text-2xl tracking-tighter uppercase italic">BBQ RIDE '26</span>
                <p class="text-amber-500 font-extrabold text-[10px] tracking-[0.4em] uppercase -mt-1">Bandung Cult</p>
            </div>
        </div>

        <!-- Register Card Panel -->
        <div class="glass-panel rounded-3xl shadow-[0_25px_60px_rgba(0,0,0,0.85)] p-8 border border-zinc-800/80">
            <div class="text-center mb-8">
                <h2 class="font-syne font-black text-xl text-white uppercase tracking-wider">CREATE AN ACCOUNT</h2>
                <p class="text-xs text-zinc-400 mt-1">Daftarkan Kredensial Baru Untuk Mengakses Sistem</p>
            </div>

            <!-- Laravel validation errors (if any) -->
            <?php if($errors->any()): ?>
                <div class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 font-medium text-xs">
                    <ul class="space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-center gap-1.5">⚠️ <span><?php echo e($error); ?></span></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <!-- Form -->
            <form method="POST" action="<?php echo e(route('register')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>
                
                <!-- Name -->
                <div>
                    <label class="block text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-2">Full Name</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-500 text-sm">👤</span>
                        <input type="text" name="name" class="w-full bg-zinc-950/60 border border-zinc-800 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-white rounded-xl py-3.5 pl-10 pr-4 outline-none transition-all duration-300 font-medium text-sm input-glow" placeholder="John Doe" value="<?php echo e(old('name')); ?>" required autofocus autocomplete="name">
                    </div>
                </div>

                <!-- Email Address -->
                <div>
                    <label class="block text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-2">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-500 text-sm">✉️</span>
                        <input type="email" name="email" class="w-full bg-zinc-950/60 border border-zinc-800 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-white rounded-xl py-3.5 pl-10 pr-4 outline-none transition-all duration-300 font-medium text-sm input-glow" placeholder="name@domain.com" value="<?php echo e(old('email')); ?>" required autocomplete="username">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-500 text-sm">🔑</span>
                        <input type="password" name="password" class="w-full bg-zinc-950/60 border border-zinc-800 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-white rounded-xl py-3.5 pl-10 pr-4 outline-none transition-all duration-300 font-medium text-sm input-glow" placeholder="••••••••" required autocomplete="new-password">
                    </div>
                </div>

                <!-- Confirm Password -->
                <div>
                    <label class="block text-[10px] font-bold text-zinc-400 uppercase tracking-widest mb-2">Confirm Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-zinc-500 text-sm">🔒</span>
                        <input type="password" name="password_confirmation" class="w-full bg-zinc-950/60 border border-zinc-800 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/10 text-white rounded-xl py-3.5 pl-10 pr-4 outline-none transition-all duration-300 font-medium text-sm input-glow" placeholder="••••••••" required autocomplete="new-password">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full inline-flex items-center justify-center px-7 py-4 rounded-xl text-sm font-bold uppercase tracking-wider text-black bg-amber-500 hover:bg-amber-400 shadow-[0_8px_20px_rgba(245,158,11,0.25)] hover:shadow-[0_8px_30px_rgba(245,158,11,0.4)] transition-all duration-300 transform hover:-translate-y-0.5 font-syne">
                        REGISTER ACCOUNT
                    </button>
                </div>
            </form>
            
            <div class="mt-6 pt-5 border-t border-zinc-800/80 text-center">
                <span class="text-xs text-zinc-400">Sudah memiliki akun?</span>
                <a href="<?php echo e(route('login')); ?>" class="text-xs text-amber-500 hover:text-amber-400 font-bold ml-1 transition-colors tracking-wide">
                    Login di Sini
                </a>
            </div>
        </div>

        <!-- Back to Home Link -->
        <div class="text-center mt-6">
            <a href="<?php echo e(url('/')); ?>" class="text-xs text-zinc-500 hover:text-amber-500 transition-colors uppercase tracking-widest font-bold">
                ← Kembali ke Landing Page
            </a>
        </div>

    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/auth/register.blade.php ENDPATH**/ ?>