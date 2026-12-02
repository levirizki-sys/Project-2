<?php $__env->startSection('title', 'Dashboard Admin — CrewRot'); ?>
<?php $__env->startSection('page_title', 'Dashboard Admin & Persentase ON/OFF Tahunan'); ?>
<?php $__env->startSection('page_subtitle', "Monitoring rotasi crew lapangan (4 Minggu ON / 2 Minggu OFF • 2 Shift × 3 Orang) — Tahun {$year}"); ?>

<?php $__env->startSection('header_actions'); ?>
    <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2">
        <select name="year" onchange="this.form.submit()"
                class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs font-mono text-white focus:outline-none focus:border-crimson-500">
            <?php $__currentLoopData = [now()->year - 1, now()->year, now()->year + 1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($y); ?>" <?php echo e($year === $y ? 'selected' : ''); ?>>Tahun <?php echo e($y); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>

    <form method="POST" action="<?php echo e(route('admin.schedules.generate')); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="year" value="<?php echo e($year); ?>">
        <button type="submit"
                class="px-3.5 py-2 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white shadow-md shadow-crimson-950/50 transition">
            Generate Jadwal <?php echo e($year); ?>

        </button>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono uppercase tracking-wider text-zinc-400">Total Crew Lapangan</span>
                <span class="px-2 py-0.5 rounded bg-charcoal-800 text-[10px] font-mono text-zinc-300">AKTIF</span>
            </div>
            <p class="mt-2 text-3xl font-extrabold text-white"><?php echo e($kpis['total_crew']); ?> <span class="text-sm font-medium text-zinc-400">Orang</span></p>
            <p class="mt-1.5 text-xs text-zinc-400">Standar: 3 Grup Rotasi (A, B, C)</p>
        </div>

        <div class="p-5 rounded-2xl bg-charcoal-900 border border-crimson-600/50">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono uppercase tracking-wider text-crimson-500">Crew ON Hari Ini</span>
                <span class="w-2.5 h-2.5 rounded-full bg-crimson-500 animate-pulse"></span>
            </div>
            <p class="mt-2 text-3xl font-extrabold text-white"><?php echo e($kpis['on_today']); ?> <span class="text-sm font-medium text-zinc-400">Orang</span></p>
            <p class="mt-1.5 text-xs font-mono text-zinc-300">
                Shift 1: <strong class="text-white"><?php echo e($kpis['shift1_today']); ?></strong> • Shift 2: <strong class="text-white"><?php echo e($kpis['shift2_today']); ?></strong>
            </p>
        </div>

        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono uppercase tracking-wider text-zinc-400">Crew OFF Hari Ini</span>
                <span class="px-2 py-0.5 rounded bg-charcoal-800 text-[10px] font-mono text-zinc-400">REST</span>
            </div>
            <p class="mt-2 text-3xl font-extrabold text-white"><?php echo e($kpis['off_today']); ?> <span class="text-sm font-medium text-zinc-400">Orang</span></p>
            <p class="mt-1.5 text-xs text-zinc-400">Masa istirahat 2 minggu</p>
        </div>

        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <div class="flex items-center justify-between">
                <span class="text-xs font-mono uppercase tracking-wider text-zinc-400">Rata-rata ON / OFF (<?php echo e($year); ?>)</span>
                <span class="px-2 py-0.5 rounded bg-white text-obsidian text-[10px] font-bold">1 TAHUN</span>
            </div>
            <p class="mt-2 text-3xl font-extrabold text-white">
                <span class="text-crimson-500"><?php echo e($kpis['avg_on_percent']); ?>%</span>
                <span class="text-lg text-zinc-500">/</span>
                <span><?php echo e($kpis['avg_off_percent']); ?>%</span>
            </p>
            <p class="mt-1.5 text-xs text-zinc-400">Target siklus 4W ON / 2W OFF: 66.7% / 33.3%</p>
        </div>
    </div>

    
    <div class="grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-white">Distribusi Hari ON vs OFF Bulanan (<?php echo e($year); ?>)</h2>
                    <p class="text-xs text-zinc-400">Akumulasi seluruh hari kerja ON (Merah) dan hari istirahat OFF (Charcoal) per bulan</p>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-crimson-600"></span> Hari ON</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-charcoal-700 border border-zinc-500"></span> Hari OFF</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="adminMonthlyChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800 flex flex-col justify-between space-y-4">
            <div>
                <span class="text-xs font-mono uppercase tracking-widest text-crimson-500 font-semibold">Kapasitas Operasional</span>
                <h2 class="text-lg font-bold text-white mt-1">Aturan Rotasi Crew</h2>
                <p class="text-xs text-zinc-400 mt-1">Skema baku operasional harian agar 2 shift tetap terisi penuh 3 personel.</p>
            </div>

            <div class="space-y-3 text-xs">
                <div class="p-3.5 rounded-xl bg-obsidian border border-charcoal-800 flex items-center justify-between">
                    <span class="text-zinc-300">Durasi ON (Lapangan)</span>
                    <span class="font-mono font-bold text-crimson-500">4 Minggu (28 Hari)</span>
                </div>
                <div class="p-3.5 rounded-xl bg-obsidian border border-charcoal-800 flex items-center justify-between">
                    <span class="text-zinc-300">Durasi OFF (Istirahat)</span>
                    <span class="font-mono font-bold text-white">2 Minggu (14 Hari)</span>
                </div>
                <div class="p-3.5 rounded-xl bg-obsidian border border-charcoal-800 flex items-center justify-between">
                    <span class="text-zinc-300">Shift per Hari</span>
                    <span class="font-mono font-bold text-white">2 Shift (12 Jam/Shift)</span>
                </div>
                <div class="p-3.5 rounded-xl bg-obsidian border border-charcoal-800 flex items-center justify-between">
                    <span class="text-zinc-300">Kebutuhan per Shift</span>
                    <span class="font-mono font-bold text-white">3 Orang / Shift</span>
                </div>
            </div>

            <a href="<?php echo e(route('mockup')); ?>" class="block text-center py-2.5 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white transition">
                Buka Blueprint Matriks Rotasi
            </a>
        </div>
    </div>

    
    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 overflow-hidden">
        <div class="p-6 border-b border-charcoal-800 flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-white">Persentase ON &amp; OFF Setiap Karyawan — Tahun <?php echo e($year); ?></h2>
                <p class="text-xs text-zinc-400 mt-0.5">Klik "Detail Jadwal" untuk melihat kalender 365 hari ON/OFF masing-masing karyawan.</p>
            </div>

            <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="flex flex-wrap items-center gap-2.5">
                <input type="hidden" name="year" value="<?php echo e($year); ?>">
                <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Cari nama / kode / grup..."
                       class="px-3.5 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white placeholder-zinc-500 focus:outline-none focus:border-crimson-500">
                <select name="shift"
                        class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs text-white focus:outline-none focus:border-crimson-500">
                    <option value="">Semua Shift</option>
                    <option value="shift_1" <?php echo e($shift === 'shift_1' ? 'selected' : ''); ?>>Shift 1 (Pagi)</option>
                    <option value="shift_2" <?php echo e($shift === 'shift_2' ? 'selected' : ''); ?>>Shift 2 (Malam)</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-xs font-bold text-white transition">
                    Filter
                </button>
                <?php if($search || $shift): ?>
                    <a href="<?php echo e(route('admin.dashboard', ['year' => $year])); ?>" class="px-3 py-2 rounded-lg bg-charcoal-800 text-xs text-zinc-300 hover:text-white">
                        Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-charcoal-950 text-[11px] font-mono uppercase tracking-wider text-zinc-400 border-b border-charcoal-800">
                        <th class="px-6 py-3.5">Karyawan</th>
                        <th class="px-4 py-3.5">Grup &amp; Shift</th>
                        <th class="px-4 py-3.5">Status Hari Ini</th>
                        <th class="px-4 py-3.5">Hari ON / OFF</th>
                        <th class="px-4 py-3.5 min-w-[220px]">Rasio ON vs OFF (1 Tahun)</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-charcoal-800 text-sm">
                    <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php $emp = $row['user']; ?>
                        <tr class="hover:bg-charcoal-950/60 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="px-2 py-1 rounded bg-charcoal-800 border border-charcoal-700 text-[11px] font-mono font-bold text-white">
                                        <?php echo e($emp->employee_code ?? 'CRW'); ?>

                                    </span>
                                    <div>
                                        <p class="font-semibold text-white"><?php echo e($emp->name); ?></p>
                                        <p class="text-xs text-zinc-400"><?php echo e($emp->position ?? 'Crew Lapangan'); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 font-mono text-xs text-zinc-300">
                                <span class="text-white font-semibold"><?php echo e($emp->crew_group ?? '-'); ?></span>
                                <span class="block text-zinc-400"><?php echo e($emp->shift_code === 'shift_2' ? 'Shift 2 (Malam)' : 'Shift 1 (Pagi)'); ?></span>
                            </td>
                            <td class="px-4 py-4">
                                <?php if($row['today_status'] === 'ON'): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-crimson-600/20 border border-crimson-500/50 text-crimson-500 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-crimson-500"></span>
                                        ON (Shift <?php echo e($row['today_shift']); ?>)
                                    </span>
                                <?php elseif($row['today_status'] === 'OFF'): ?>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-charcoal-800 border border-charcoal-700 text-zinc-300 text-xs font-semibold">
                                        OFF (Rest)
                                    </span>
                                <?php else: ?>
                                    <span class="text-xs text-zinc-500">Belum ada jadwal</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-4 font-mono text-xs">
                                <span class="text-crimson-500 font-bold"><?php echo e($row['on_days']); ?>h ON</span>
                                <span class="text-zinc-500"> / </span>
                                <span class="text-white"><?php echo e($row['off_days']); ?>h OFF</span>
                                <span class="block text-[11px] text-zinc-500">Total <?php echo e($row['total_days']); ?> hari</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-between text-xs font-mono mb-1.5">
                                    <span class="text-crimson-500 font-bold"><?php echo e($row['on_percent']); ?>% ON</span>
                                    <span class="text-zinc-300"><?php echo e($row['off_percent']); ?>% OFF</span>
                                </div>
                                <div class="w-full h-2.5 rounded-full bg-charcoal-800 overflow-hidden flex border border-charcoal-700">
                                    <div class="bg-crimson-600 h-full" style="width: <?php echo e($row['on_percent']); ?>%"></div>
                                    <div class="bg-white/80 h-full" style="width: <?php echo e($row['off_percent']); ?>%"></div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="<?php echo e(route('admin.employees.schedule', ['user' => $emp->id, 'year' => $year])); ?>"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-charcoal-800 hover:bg-crimson-600 border border-charcoal-700 hover:border-crimson-500 text-xs font-semibold text-white transition">
                                    Detail Jadwal
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-zinc-400">
                                Tidak ada data karyawan yang sesuai filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const monthlyData = <?php echo json_encode($monthlyBreakdown, 15, 512) ?>;
    const ctx = document.getElementById('adminMonthlyChart');
    if (ctx && typeof Chart !== 'undefined') {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: monthlyData.map(m => m.label),
                datasets: [
                    {
                        label: 'Hari ON',
                        data: monthlyData.map(m => m.on_days),
                        backgroundColor: '#DC2626',
                        borderRadius: 6,
                    },
                    {
                        label: 'Hari OFF',
                        data: monthlyData.map(m => m.off_days),
                        backgroundColor: '#3F3F46',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255,255,255,0.05)' },
                        ticks: { color: '#A1A1AA', font: { family: 'JetBrains Mono', size: 11 } }
                    },
                    y: {
                        grid: { color: 'rgba(255,255,255,0.06)' },
                        ticks: { color: '#A1A1AA', font: { family: 'JetBrains Mono', size: 11 } }
                    }
                }
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project2\project-1\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>