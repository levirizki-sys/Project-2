<?php $__env->startSection('title', "Jadwal {$employee->name} — CrewRot"); ?>
<?php $__env->startSection('page_title', "Jadwal & Persentase 1 Tahun: {$employee->name}"); ?>
<?php $__env->startSection('page_subtitle', "{$employee->employee_code} • {$employee->crew_group} • " . ($employee->shift_code === 'shift_2' ? 'Shift 2 (Malam)' : 'Shift 1 (Pagi)') . " • Tahun {$year}"); ?>

<?php $__env->startSection('header_actions'); ?>
    <a href="<?php echo e(route('admin.dashboard', ['year' => $year])); ?>"
       class="px-3.5 py-2 rounded-lg bg-charcoal-800 hover:bg-charcoal-700 border border-charcoal-700 text-xs font-semibold text-white transition">
        ← Kembali ke Dashboard Admin
    </a>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid sm:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-crimson-600/50">
            <p class="text-xs font-mono uppercase text-crimson-500">Persentase ON (<?php echo e($year); ?>)</p>
            <p class="mt-2 text-3xl font-extrabold text-white"><?php echo e($summary['on_percent']); ?>%</p>
            <p class="mt-1 text-xs text-zinc-400"><?php echo e($summary['on_days']); ?> Hari Kerja Lapangan</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Persentase OFF (<?php echo e($year); ?>)</p>
            <p class="mt-2 text-3xl font-extrabold text-white"><?php echo e($summary['off_percent']); ?>%</p>
            <p class="mt-1 text-xs text-zinc-400"><?php echo e($summary['off_days']); ?> Hari Istirahat</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Total Hari Terjadwal</p>
            <p class="mt-2 text-3xl font-extrabold text-white"><?php echo e($summary['total_days']); ?></p>
            <p class="mt-1 text-xs text-zinc-400">Siklus 42 Hari (4W ON / 2W OFF)</p>
        </div>
        <div class="p-5 rounded-2xl bg-charcoal-900 border border-charcoal-800">
            <p class="text-xs font-mono uppercase text-zinc-400">Status Hari Ini</p>
            <p class="mt-2 text-2xl font-extrabold <?php echo e($summary['today_status'] === 'ON' ? 'text-crimson-500' : 'text-white'); ?>">
                <?php echo e($summary['today_status']); ?>

            </p>
            <p class="mt-1 text-xs text-zinc-400">
                <?php echo e($summary['today_cycle_week'] ? "Minggu ke-{$summary['today_cycle_week']} dalam siklus" : 'Tidak terjadwal'); ?>

            </p>
        </div>
    </div>

    <div class="rounded-2xl bg-charcoal-900 border border-charcoal-800 p-6 space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-white">Kalender Rotasi ON &amp; OFF 12 Bulan (<?php echo e($year); ?>)</h2>
                <p class="text-xs text-zinc-400">Merah = Hari ON (Shift Lapangan) • Charcoal = Hari OFF (Istirahat)</p>
            </div>
            <div class="flex items-center gap-4 text-xs">
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-crimson-600"></span> ON</span>
                <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-charcoal-800 border border-charcoal-600"></span> OFF</span>
            </div>
        </div>

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
            <?php $__currentLoopData = $calendar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project2\project-1\resources\views/admin/employee-schedule.blade.php ENDPATH**/ ?>