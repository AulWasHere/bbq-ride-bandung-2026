<nav x-data="{ open: false }" class="border-b border-neutral-900 sticky top-0 z-50 backdrop-blur-md bg-[#0A0A0B]/85 transition-all duration-300 shadow-[0_4px_30px_rgba(0,0,0,0.4)]">
    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="flex justify-between h-20"> 
            
            <div class="flex items-center gap-8">
                <!-- Logo & Branding -->
                <div class="shrink-0 flex items-center">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3.5 group">
                        <div class="transition-all duration-500 group-hover:scale-105 group-hover:rotate-2 filter drop-shadow-[0_0_8px_rgba(245,158,11,0.2)]">
                            <img src="<?php echo e(asset('images/logo-bbq.png')); ?>" alt="Logo BBQ Ride" class="max-h-[50px] w-auto block brightness-0 invert" style="filter: brightness(0) invert(1);">
                        </div>
                        <div class="hidden md:flex flex-col border-l border-zinc-800 pl-3.5">
                            <span class="text-white font-syne font-black text-xl tracking-tighter uppercase italic group-hover:text-amber-400 transition-colors duration-300">BBQ RIDE</span>
                            <span class="text-amber-500 font-extrabold text-[9px] tracking-[0.35em] -mt-1">KUSTOM CULT</span>
                        </div>
                    </a>
                </div>

                <!-- Nav Links -->
                <div class="hidden space-x-1 sm:-my-px sm:ml-6 sm:flex h-full py-4.5">
                    <?php
                        $baseStyle = "inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold uppercase tracking-widest transition-all duration-300 border";
                        $linkStyle = $baseStyle . " text-zinc-400 border-transparent hover:text-white hover:bg-zinc-900/50";
                        $activeStyle = $baseStyle . " bg-amber-500/10 text-amber-400 border-amber-500/20 shadow-[0_0_15px_rgba(245,158,11,0.05)]";
                    ?>

                    <a href="<?php echo e(route('dashboard')); ?>" class="<?php echo e(request()->routeIs('dashboard') ? $activeStyle : $linkStyle); ?>">
                        <span class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full <?php echo e(request()->routeIs('dashboard') ? 'bg-amber-400 shadow-[0_0_8px_rgba(245,158,11,0.8)]' : 'bg-zinc-600'); ?>"></span>
                            DASHBOARD
                        </span>
                    </a>
                    <a href="<?php echo e(route('katalog.index')); ?>" class="<?php echo e(request()->routeIs('katalog.*') ? $activeStyle : $linkStyle); ?>">
                        <span class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full <?php echo e(request()->routeIs('katalog.*') ? 'bg-amber-400 shadow-[0_0_8px_rgba(245,158,11,0.8)]' : 'bg-zinc-600'); ?>"></span>
                            KATALOG MOTOR
                        </span>
                    </a>
                    <a href="<?php echo e(route('tiket.index')); ?>" class="<?php echo e(request()->routeIs('tiket.*') ? $activeStyle : $linkStyle); ?>">
                        <span class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full <?php echo e(request()->routeIs('tiket.*') ? 'bg-amber-400 shadow-[0_0_8px_rgba(245,158,11,0.8)]' : 'bg-zinc-600'); ?>"></span>
                            MANAJEMEN TIKET
                        </span>
                    </a>
                </div>
            </div>

            <!-- Right Profile Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <?php if (isset($component)) { $__componentOriginaldf8083d4a852c446488d8d384bbc7cbe = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown','data' => ['align' => 'right','width' => '48']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['align' => 'right','width' => '48']); ?>
                     <?php $__env->slot('trigger', null, []); ?> 
                        <button class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-zinc-900/40 border border-zinc-800/80 hover:bg-zinc-900 hover:border-zinc-700/80 group transition-all duration-300 focus:outline-none">
                            <div class="text-right">
                                <p class="text-xs font-bold uppercase tracking-widest text-zinc-100 group-hover:text-amber-400 transition-colors duration-300"><?php echo e(Auth::user()->name); ?></p>
                                <p class="text-[9px] font-black text-amber-500 uppercase italic tracking-widest">Admin Event</p>
                            </div>
                            <div class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400 font-syne text-sm font-bold shadow-[0_0_10px_rgba(245,158,11,0.1)]">
                                <?php echo e(strtoupper(substr(Auth::user()->name, 0, 2))); ?>

                            </div>
                        </button>
                     <?php $__env->endSlot(); ?>

                     <?php $__env->slot('content', null, []); ?> 
                        <div class="bg-zinc-950 border border-zinc-800 rounded-xl overflow-hidden shadow-2xl mt-2 w-48 py-1.5">
                            <?php if (isset($component)) { $__componentOriginal68cb1971a2b92c9735f83359058f7108 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal68cb1971a2b92c9735f83359058f7108 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown-link','data' => ['href' => route('profile.edit'),'class' => 'block py-2.5 px-4 font-bold text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors uppercase text-[10px] tracking-wider']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('profile.edit')),'class' => 'block py-2.5 px-4 font-bold text-zinc-400 hover:text-white hover:bg-zinc-900 transition-colors uppercase text-[10px] tracking-wider']); ?>
                                ⚙️ PENGATURAN PROFIL
                             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $attributes = $__attributesOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__attributesOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $component = $__componentOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__componentOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>

                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <?php if (isset($component)) { $__componentOriginal68cb1971a2b92c9735f83359058f7108 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal68cb1971a2b92c9735f83359058f7108 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dropdown-link','data' => ['href' => route('logout'),'onclick' => 'event.preventDefault(); this.closest(\'form\').submit();','class' => 'block py-2.5 px-4 font-bold text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors uppercase text-[10px] tracking-wider border-t border-zinc-900']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dropdown-link'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['href' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('logout')),'onclick' => 'event.preventDefault(); this.closest(\'form\').submit();','class' => 'block py-2.5 px-4 font-bold text-red-400 hover:text-red-300 hover:bg-red-500/10 transition-colors uppercase text-[10px] tracking-wider border-t border-zinc-900']); ?>
                                    🚪 KELUAR SISTEM
                                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $attributes = $__attributesOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__attributesOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal68cb1971a2b92c9735f83359058f7108)): ?>
<?php $component = $__componentOriginal68cb1971a2b92c9735f83359058f7108; ?>
<?php unset($__componentOriginal68cb1971a2b92c9735f83359058f7108); ?>
<?php endif; ?>
                            </form>
                        </div>
                     <?php $__env->endSlot(); ?>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe)): ?>
<?php $attributes = $__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe; ?>
<?php unset($__attributesOriginaldf8083d4a852c446488d8d384bbc7cbe); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldf8083d4a852c446488d8d384bbc7cbe)): ?>
<?php $component = $__componentOriginaldf8083d4a852c446488d8d384bbc7cbe; ?>
<?php unset($__componentOriginaldf8083d4a852c446488d8d384bbc7cbe); ?>
<?php endif; ?>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2.5 rounded-xl bg-zinc-900 border border-zinc-800 text-amber-400 focus:outline-none transition-colors hover:bg-zinc-800">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-zinc-950 border-t border-zinc-900">
        <div class="pt-2 pb-6 space-y-2.5 px-4">
            <a href="<?php echo e(route('dashboard')); ?>" class="block px-6 py-3 rounded-xl font-bold uppercase text-center tracking-widest transition-all <?php echo e(request()->routeIs('dashboard') ? 'bg-amber-500 text-black font-extrabold' : 'text-zinc-300 bg-zinc-900/60 border border-zinc-800'); ?>">Dashboard</a>
            <a href="<?php echo e(route('katalog.index')); ?>" class="block px-6 py-3 rounded-xl font-bold uppercase text-center tracking-widest transition-all <?php echo e(request()->routeIs('katalog.*') ? 'bg-amber-500 text-black font-extrabold' : 'text-zinc-300 bg-zinc-900/60 border border-zinc-800'); ?>">Katalog Motor</a>
            <a href="<?php echo e(route('tiket.index')); ?>" class="block px-6 py-3 rounded-xl font-bold uppercase text-center tracking-widest transition-all <?php echo e(request()->routeIs('tiket.*') ? 'bg-amber-500 text-black font-extrabold' : 'text-zinc-300 bg-zinc-900/60 border border-zinc-800'); ?>">Manajemen Tiket</a>
        </div>
    </div>
</nav><?php /**PATH C:\xampp\htdocs\backend-bbqride\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>