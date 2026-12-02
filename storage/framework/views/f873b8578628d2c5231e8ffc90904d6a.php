<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'CrewRot — Rotasi Crew Lapangan'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        obsidian: '#09090B',
                        charcoal: {
                            950: '#111113',
                            900: '#18181B',
                            800: '#27272A',
                            700: '#3F3F46',
                            600: '#52525B',
                        },
                        crimson: {
                            500: '#EF4444',
                            600: '#DC2626',
                            700: '#B91C1C',
                            900: '#7F1D1D',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #09090B;
            color: #FFFFFF;
        }
        .industrial-grid {
            background-image: linear-gradient(to right, rgba(255,255,255,0.03) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 32px 32px;
        }
    </style>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="min-h-screen bg-obsidian text-white font-sans antialiased">
<div class="min-h-screen flex flex-col lg:flex-row">
    
    <aside class="w-full lg:w-72 bg-charcoal-900 border-b lg:border-b-0 lg:border-r border-charcoal-800 flex flex-col justify-between shrink-0">
        <div>
            
            <div class="px-6 py-5 border-b border-charcoal-800 flex items-center justify-between">
                <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-lg bg-crimson-600 flex items-center justify-center shadow-lg shadow-crimson-900/40 border border-crimson-500/40">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-lg font-extrabold tracking-tight text-white">CREW<span class="text-crimson-500">ROT</span></span>
                        <p class="text-[11px] uppercase tracking-widest text-zinc-400">Field Crew System</p>
                    </div>
                </a>
                <span class="px-2 py-0.5 text-[10px] font-mono uppercase rounded bg-charcoal-800 text-zinc-300 border border-charcoal-700">
                    Sprint 1
                </span>
            </div>

            
            <?php if(auth()->guard()->check()): ?>
                <div class="px-6 py-4 border-b border-charcoal-800 bg-charcoal-950/60">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                            <p class="text-xs font-mono text-zinc-400 truncate"><?php echo e(auth()->user()->employee_code ?? auth()->user()->email); ?></p>
                        </div>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <span class="px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-full bg-crimson-600 text-white shadow-sm">
                                ADMIN
                            </span>
                        <?php else: ?>
                            <span class="px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider rounded-full bg-white text-obsidian">
                                KARYAWAN
                            </span>
                        <?php endif; ?>
                    </div>
                    <?php if(auth()->user()->crew_group || auth()->user()->shift_code): ?>
                        <div class="mt-2.5 flex items-center gap-2 text-[11px] font-mono text-zinc-300">
                            <?php if(auth()->user()->crew_group): ?>
                                <span class="px-2 py-0.5 rounded bg-charcoal-800 border border-charcoal-700"><?php echo e(auth()->user()->crew_group); ?></span>
                            <?php endif; ?>
                            <?php if(auth()->user()->shift_code): ?>
                                <span class="px-2 py-0.5 rounded bg-charcoal-800 border border-charcoal-700">
                                    <?php echo e(auth()->user()->shift_code === 'shift_1' ? 'Shift 1 (Pagi)' : 'Shift 2 (Malam)'); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            
            <nav class="p-4 space-y-1.5">
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white'); ?>">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                            </svg>
                            <span>Dashboard Admin</span>
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('karyawan.dashboard')); ?>"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition <?php echo e(request()->routeIs('karyawan.dashboard') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white'); ?>">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>
                        </svg>
                        <span>Persentase ON / OFF (1 Tahun)</span>
                    </a>
                <?php endif; ?>

                <a href="<?php echo e(route('mockup')); ?>"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-semibold transition <?php echo e(request()->routeIs('mockup') ? 'bg-crimson-600 text-white shadow-md shadow-crimson-950/50' : 'text-zinc-300 hover:bg-charcoal-800 hover:text-white'); ?>">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm0 8a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zm12 0a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                    </svg>
                    <span>UI/UX Mockup &amp; Theme</span>
                </a>
            </nav>
        </div>

        
        <div class="p-4 border-t border-charcoal-800 space-y-3">
            <div class="p-3.5 rounded-lg bg-charcoal-950 border border-charcoal-800">
                <p class="text-[11px] font-bold uppercase tracking-wider text-crimson-500 mb-1.5">Standar Rotasi Crew</p>
                <ul class="text-xs text-zinc-300 space-y-1 font-mono">
                    <li class="flex justify-between"><span>Siklus ON:</span><span class="text-white font-semibold">4 Minggu (28h)</span></li>
                    <li class="flex justify-between"><span>Siklus OFF:</span><span class="text-white font-semibold">2 Minggu (14h)</span></li>
                    <li class="flex justify-between"><span>Shift / Hari:</span><span class="text-white font-semibold">2 Shift</span></li>
                    <li class="flex justify-between"><span>Crew / Shift:</span><span class="text-white font-semibold">3 Orang</span></li>
                </ul>
            </div>

            <?php if(auth()->guard()->check()): ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-charcoal-800 hover:bg-crimson-600 text-zinc-200 hover:text-white border border-charcoal-700 hover:border-crimson-500 text-sm font-semibold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </aside>

    
    <div class="flex-1 flex flex-col min-w-0 industrial-grid">
        <header class="px-6 py-4 bg-charcoal-900/80 backdrop-blur border-b border-charcoal-800 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight"><?php echo $__env->yieldContent('page_title', 'Dashboard'); ?></h1>
                <p class="text-xs text-zinc-400"><?php echo $__env->yieldContent('page_subtitle', 'Monitoring rotasi crew pekerja lapangan'); ?></p>
            </div>
            <div class="flex items-center gap-3">
                <?php echo $__env->yieldContent('header_actions'); ?>
            </div>
        </header>

        <main class="flex-1 p-6 space-y-6">
            <?php if(session('status')): ?>
                <div class="px-4 py-3 rounded-lg bg-charcoal-900 border-l-4 border-crimson-600 text-sm text-white flex items-center justify-between shadow-lg">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-crimson-500"></span>
                        <span><?php echo e(session('status')); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Project2\project-1\resources\views/layouts/app.blade.php ENDPATH**/ ?>