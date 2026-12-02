<?php $__env->startSection('title', 'Persentase ON & OFF 1 Tahun — CrewRot'); ?>
<?php $__env->startSection('page_title', 'Dashboard Persentase ON & OFF (1 Tahun)'); ?>
<?php $__env->startSection('page_subtitle', "Ringkasan jadwal rotasi pribadi & seluruh karyawan tahun {$year}"); ?>

<?php $__env->startSection('header_actions'); ?>
    <form method="GET" action="<?php echo e(route('karyawan.dashboard')); ?>" class="flex items-center gap-2">
        <select name="year" onchange="this.form.submit()"
                class="px-3 py-2 rounded-lg bg-obsidian border border-charcoal-700 text-xs font-mono text-white focus:outline-none focus:border-crimson-500">
            <?php $__currentLoopData = [now()->year - 1, now()->year, now()->year + 1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($y); ?>" <?php echo e($year === $y ? 'selected' : ''); ?>>Tahun <?php echo e($y); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </form>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    
    <div class="grid lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800 flex flex-col items-center justify-center text-center">
            <span class="text-xs font-mono uppercase tracking-widest text-crimson-500 font-semibold">Persentase Pribadi <?php echo e($year); ?></span>
            <h2 class="text-lg font-bold text-white mt-1"><?php echo e(auth()->user()->name); ?></h2>

            <div class="my-6 relative w-44 h-44">
                <canvas id="personalDonutChart"></canvas>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-3xl font-extrabold text-white"><?php echo e($mySummary['on_percent']); ?>%</span>
                    <span class="text-[11px] font-mono uppercase text-crimson-500 font-bold">ON / Tahun</span>
                </div>
            </div>

            <div class="w-full grid grid-cols-2 gap-3 text-left">
                <div class="p-3 rounded-xl bg-obsidian border border-crimson-600/40">
                    <span class="text-[11px] font-mono text-crimson-500 uppercase">Total ON</span>
                    <p class="text-lg font-extrabold text-white"><?php echo e($mySummary['on_days']); ?> <span class="text-xs font-normal text-zinc-400">Hari</span></p>
                    <p class="text-[11px] font-mono text-zinc-400"><?php echo e($mySummary['on_percent']); ?>%</p>
                </div>
                <div class="p-3 rounded-xl bg-obsidian border border-charcoal-800">
                    <span class="text-[11px] font-mono text-zinc-400 uppercase">Total OFF</span>
                    <p class="text-lg font-extrabold text-white"><?php echo e($mySummary['off_days']); ?> <span class="text-xs font-normal text-zinc-400">Hari</span></p>
                    <p class="text-[11px] font-mono text-zinc-400"><?php echo e($mySummary['off_percent']); ?>%</p>
                </div>
            </div>

            <div class="mt-4 w-full p-3 rounded-xl bg-charcoal-950 border border-charcoal-800 flex items-center justify-between text-xs">
                <span class="text-zinc-400">Status Hari Ini:</span>
                <?php if($mySummary['today_status'] === 'ON'): ?>
                    <span class="font-bold text-crimson-500">ON (Shift <?php echo e($mySummary['today_shift']); ?> • Minggu <?php echo e($mySummary['today_cycle_week']); ?>)</span>
                <?php elseif($mySummary['today_status'] === 'OFF'): ?>
                    <span class="font-bold text-white">OFF (Istirahat • Minggu <?php echo e($mySummary['today_cycle_week']); ?>)</span>
                <?php else: ?>
                    <span class="text-zinc-400">Admin / Non-Shift</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="lg:col-span-8 p-6 rounded-2xl bg-charcoal-900 border border-charcoal-800 flex flex-col justify-between">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-white">Grafik Hari ON vs OFF per Bulan (<?php echo e($year); ?>)</h2>
                    <p class="text-xs text-zinc-400">Pola rotasi 4 minggu ON (28 hari) dan 2 minggu OFF (14 hari) sepanjang tahun</p>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-crimson-600"></span> Hari ON</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-charcoal-700 border border-zinc-500"></span> Hari OFF</span>
                </div>
            </div>
            <div class="h-64">
                <canvas id="karyawanMonthlyChart"></canvas>
            </div>
            <div class="mt-4 pt-4 border-t border-charcoal-800 grid sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-lg bg-obsidian border border-charcoal-800">
                    <span class="text-zinc-400 block">Grup Rotasi</span>
                    <strong class="text-white font-mono"><?php echo e(auth()->user()->crew_group ?? 'N/A (Admin)'); ?></strong>
                </div>
                <div class="p-3 rounded-lg bg-obsidian border border-charcoal-800">
                    <span class="text-zinc-400 block">Shift Penugasan</span>
                    <strong class="text-white font-mono">
                        <?php echo e(auth()->user()->shift_code === 'shift_2' ? 'Shift 2 (19:00–07:00)' : (auth()->user()->shift_code === 'shift_1' ? 'Shift 1 (07:00–19:00)' : 'Non-Shift')); ?>

                    </strong>
                </div>
                <div class="p-3 rounded-lg bg-obsidian border border-charcoal-800">
                    <span class="text-zinc-400 block">Total Hari Tahun <?php echo e($year); ?></span>
                    <strong class="text-white font-mono"><?php echo e($mySummary['total_days']); ?> Hari Terjadwal</strong>
                </div>
            </div>
        </div>
    </div>

    
    <?php if(collect($myCalendar)->sum('on_days') + collect($myCalendar)->sum('off_days') > 0): ?>
        <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 p-6 space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-white">Kalender Jadwal ON &amp; OFF Saya (<?php echo e($year); ?>)</h2>
                    <p class="text-xs text-zinc-400">Periksa tanggal kerja ON (Merah) dan tanggal libur OFF (Charcoal) selama 1 tahun.</p>
                </div>
                <div class="flex items-center gap-4 text-xs">
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-crimson-600"></span> ON (Kerja)</span>
                    <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-charcoal-800 border border-charcoal-600"></span> OFF (Istirahat)</span>
                </div>
            </div>

            <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
                <?php $__currentLoopData = $myCalendar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="p-4 rounded-xl bg-obsidian border border-charcoal-800">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-bold text-white"><?php echo e($month['name']); ?></h3>
                            <span class="text-[11px] font-mono text-zinc-400">
                                <span class="text-crimson-500 font-bold"><?php echo e($month['on_days']); ?> ON</span> / <?php echo e($month['off_days']); ?> OFF
                            </span>
                        </div>
                        <div class="grid grid-cols-7 gap-1">
                            <?php $__currentLoopData = $month['days']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div title="<?php echo e($day['date']); ?> — <?php echo e($day['status']); ?> <?php echo e($day['shift_number'] ? '(Shift '.$day['shift_number'].')' : ''); ?>"
                                     class="h-7 rounded text-[11px] font-mono flex items-center justify-center <?php echo e($day['status'] === 'ON' ? 'bg-crimson-600 text-white font-bold' : 'bg-charcoal-800 text-zinc-400'); ?>">
                                    <?php echo e($day['day']); ?>

                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 overflow-hidden">
        <div class="p-6 border-b border-charcoal-800 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-white">Persentase ON &amp; OFF Setiap Karyawan dalam 1 Tahun (<?php echo e($year); ?>)</h2>
                <p class="text-xs text-zinc-400">Transparansi rasio kerja ON vs istirahat OFF seluruh crew lapangan.</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-charcoal-800 border border-charcoal-700 text-xs font-mono text-zinc-300">
                <?php echo e($allEmployees->count()); ?> Karyawan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-charcoal-950 text-[11px] font-mono uppercase tracking-wider text-zinc-400 border-b border-charcoal-800">
                        <th class="px-6 py-3">Kode &amp; Nama</th>
                        <th class="px-4 py-3">Grup / Shift</th>
                        <th class="px-4 py-3">Status Hari Ini</th>
                        <th class="px-4 py-3">Hari ON / OFF</th>
                        <th class="px-6 py-3 min-w-[240px]">Persentase 1 Tahun</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-charcoal-800 text-sm">
                    <?php $__currentLoopData = $allEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $emp = $row['user']; ?>
                        <tr class="<?php echo e($emp->id === auth()->id() ? 'bg-crimson-600/10' : 'hover:bg-charcoal-950/60'); ?> transition">
                            <td class="px-6 py-3.5">
                                <span class="font-mono text-xs text-crimson-500 font-bold mr-2"><?php echo e($emp->employee_code); ?></span>
                                <span class="font-semibold text-white"><?php echo e($emp->name); ?></span>
                                <?php if($emp->id === auth()->id()): ?>
                                    <span class="ml-2 px-2 py-0.5 rounded bg-white text-obsidian text-[10px] font-bold uppercase">Anda</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs text-zinc-300">
                                <?php echo e($emp->crew_group ?? '-'); ?> • <?php echo e($emp->shift_code === 'shift_2' ? 'Shift 2' : 'Shift 1'); ?>

                            </td>
                            <td class="px-4 py-3.5">
                                <?php if($row['today_status'] === 'ON'): ?>
                                    <span class="px-2.5 py-0.5 rounded-full bg-crimson-600/20 border border-crimson-500/50 text-crimson-500 text-xs font-bold">
                                        ON (S<?php echo e($row['today_shift']); ?>)
                                    </span>
                                <?php else: ?>
                                    <span class="px-2.5 py-0.5 rounded-full bg-charcoal-800 border border-charcoal-700 text-zinc-300 text-xs font-semibold">
                                        OFF
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-xs">
                                <span class="text-crimson-500 font-bold"><?php echo e($row['on_days']); ?>h</span> /
                                <span class="text-white"><?php echo e($row['off_days']); ?>h</span>
                            </td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center justify-between text-xs font-mono mb-1">
                                    <span class="text-crimson-500 font-bold"><?php echo e($row['on_percent']); ?>% ON</span>
                                    <span class="text-zinc-300"><?php echo e($row['off_percent']); ?>% OFF</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-charcoal-800 overflow-hidden flex">
                                    <div class="bg-crimson-600 h-full" style="width: <?php echo e($row['on_percent']); ?>%"></div>
                                    <div class="bg-white/80 h-full" style="width: <?php echo e($row['off_percent']); ?>%"></div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    const myOn = <?php echo e($mySummary['on_days']); ?>;
    const myOff = <?php echo e($mySummary['off_days']); ?>;
    const donutCtx = document.getElementById('personalDonutChart');
    if (donutCtx && typeof Chart !== 'undefined') {
        new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Hari ON', 'Hari OFF'],
                datasets: [{
                    data: (myOn + myOff) > 0 ? [myOn, myOff] : [66.7, 33.3],
                    backgroundColor: ['#DC2626', '#27272A'],
                    borderColor: ['#EF4444', '#3F3F46'],
                    borderWidth: 2,
                    cutout: '74%',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { legend: { display: false } }
            }
        });
    }

    const monthlyData = <?php echo json_encode($myMonthlyBreakdown, 15, 512) ?>;
    const barCtx = document.getElementById('karyawanMonthlyChart');
    if (barCtx && typeof Chart !== 'undefined') {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: monthlyData.map(m => m.label),
                datasets: [
                    { label: 'Hari ON', data: monthlyData.map(m => m.on_days), backgroundColor: '#DC2626', borderRadius: 6 },
                    { label: 'Hari OFF', data: monthlyData.map(m => m.off_days), backgroundColor: '#3F3F46', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#A1A1AA', font: { family: 'JetBrains Mono', size: 11 } } },
                    y: { grid: { color: 'rgba(255,255,255,0.06)' }, ticks: { color: '#A1A1AA', font: { family: 'JetBrains Mono', size: 11 } } }
                }
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project2\project-1\resources\views/karyawan/dashboard.blade.php ENDPATH**/ ?>