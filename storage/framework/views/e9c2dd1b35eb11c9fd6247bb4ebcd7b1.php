<?php $__env->startSection('title', 'Registrasi Akun — CrewRot'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-charcoal-900 border border-charcoal-800 rounded-2xl p-8 shadow-2xl">
    <div class="mb-6">
        <span class="text-xs font-mono uppercase tracking-widest text-crimson-500 font-semibold">Pendaftaran Baru</span>
        <h1 class="mt-1 text-2xl font-extrabold text-white tracking-tight">Buat Akun CrewRot</h1>
        <p class="mt-1 text-sm text-zinc-400">Pilih role <strong class="text-white">Admin</strong> atau <strong class="text-white">Karyawan</strong> dan jadwal rotasi otomatis disiapkan.</p>
    </div>

    <?php if($errors->any()): ?>
        <div class="mb-5 p-3.5 rounded-lg bg-crimson-600/15 border border-crimson-600/50 text-xs text-red-200 space-y-1">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p>• <?php echo e($error); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('register.store')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?>

        
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">Pilih Role Akun</label>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="karyawan" class="peer sr-only" <?php echo e(old('role', 'karyawan') === 'karyawan' ? 'checked' : ''); ?> onchange="toggleCrewFields()">
                    <div class="p-3 rounded-xl bg-obsidian border border-charcoal-700 peer-checked:border-crimson-500 peer-checked:bg-crimson-600/10 transition">
                        <span class="block text-xs font-bold text-white uppercase">Karyawan</span>
                        <span class="block text-[11px] text-zinc-400 mt-0.5">Cek jadwal &amp; % ON/OFF</span>
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="admin" class="peer sr-only" <?php echo e(old('role') === 'admin' ? 'checked' : ''); ?> onchange="toggleCrewFields()">
                    <div class="p-3 rounded-xl bg-obsidian border border-charcoal-700 peer-checked:border-crimson-500 peer-checked:bg-crimson-600/10 transition">
                        <span class="block text-xs font-bold text-crimson-500 uppercase">Admin</span>
                        <span class="block text-[11px] text-zinc-400 mt-0.5">Kelola &amp; pantau crew</span>
                    </div>
                </label>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3.5">
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" required
                       placeholder="Budi Santoso"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 transition">
            </div>
            <div>
                <label for="employee_code" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Kode ID <span class="text-zinc-500 font-normal">(Opsional)</span></label>
                <input id="employee_code" type="text" name="employee_code" value="<?php echo e(old('employee_code')); ?>"
                       placeholder="Otomatis jika kosong"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm font-mono focus:outline-none focus:border-crimson-500 transition">
            </div>
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" required
                   placeholder="budi@crewrot.id"
                   class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 transition">
        </div>

        <div id="crewFields" class="grid sm:grid-cols-2 gap-3.5">
            <div>
                <label for="crew_group" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Grup Rotasi</label>
                <select id="crew_group" name="crew_group"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500 transition">
                    <option value="Group A" <?php echo e(old('crew_group') === 'Group A' ? 'selected' : ''); ?>>Group A (Mulai 1 Jan)</option>
                    <option value="Group B" <?php echo e(old('crew_group') === 'Group B' ? 'selected' : ''); ?>>Group B (Mulai 15 Jan)</option>
                    <option value="Group C" <?php echo e(old('crew_group') === 'Group C' ? 'selected' : ''); ?>>Group C (Mulai 29 Jan)</option>
                </select>
            </div>
            <div>
                <label for="shift_code" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Shift Penugasan</label>
                <select id="shift_code" name="shift_code"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white text-sm focus:outline-none focus:border-crimson-500 transition">
                    <option value="shift_1" <?php echo e(old('shift_code') === 'shift_1' ? 'selected' : ''); ?>>Shift 1 (07:00 - 19:00)</option>
                    <option value="shift_2" <?php echo e(old('shift_code') === 'shift_2' ? 'selected' : ''); ?>>Shift 2 (19:00 - 07:00)</option>
                </select>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3.5">
            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Password</label>
                <input id="password" type="password" name="password" required minlength="8"
                       placeholder="Min. 8 karakter"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 transition">
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">Konfirmasi</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8"
                       placeholder="Ulangi password"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-obsidian border border-charcoal-700 text-white placeholder-zinc-500 text-sm focus:outline-none focus:border-crimson-500 transition">
            </div>
        </div>

        <button type="submit"
                class="w-full py-3 px-4 rounded-lg bg-crimson-600 hover:bg-crimson-700 text-white font-bold text-sm tracking-wide shadow-lg shadow-crimson-600/25 transition">
            Daftar &amp; Masuk Dashboard
        </button>

        <p class="text-center text-xs text-zinc-400 pt-1">
            Sudah punya akun?
            <a href="<?php echo e(route('login')); ?>" class="font-semibold text-crimson-500 hover:text-red-400">Masuk di sini</a>
        </p>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function toggleCrewFields() {
        const selected = document.querySelector('input[name="role"]:checked')?.value;
        const crewFields = document.getElementById('crewFields');
        crewFields.style.display = selected === 'admin' ? 'none' : 'grid';
    }
    toggleCrewFields();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Project2\project-1\resources\views/auth/register.blade.php ENDPATH**/ ?>