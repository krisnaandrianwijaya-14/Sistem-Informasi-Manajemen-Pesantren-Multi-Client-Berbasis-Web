<?php if (isset($component)) { $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.admin','data' => ['title' => 'Dashboard Akademik & Santri']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard Akademik & Santri']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug
            ?? $clientParam
            ?? auth()->user()?->defaultClientSlug()
            ?? 'demo';
        $clientName = $clientParam?->name ?? 'Al-Hikmah';

        $studentCount = \Illuminate\Support\Facades\Schema::hasTable('students')
            ? \App\Models\Student::count()
            : 1250;
        $teacherCount = \Illuminate\Support\Facades\Schema::hasTable('teachers')
            ? \App\Models\Teacher::count()
            : 42;
        $classCount = \Illuminate\Support\Facades\Schema::hasTable('classes')
            ? \App\Models\SchoolClass::count()
            : 12;
        $scheduleCount = \Illuminate\Support\Facades\Schema::hasTable('schedules')
            ? \App\Models\Schedule::count()
            : 28;

        $weeklyActivity = [
            ['day' => 'Senin',  'pct' => 60, 'grad' => 'from-[#065F46] via-[#059669] to-[#10B981]'],
            ['day' => 'Selasa', 'pct' => 80, 'grad' => 'from-[#065F46] via-[#059669] to-[#34D399]'],
            ['day' => 'Rabu',   'pct' => 50, 'grad' => 'from-[#047857] via-[#10B981] to-[#6EE7B7]'],
            ['day' => 'Kamis',  'pct' => 90, 'grad' => 'from-[#065F46] via-[#047857] to-[#10B981]'],
            ['day' => 'Jumat',  'pct' => 70, 'grad' => 'from-[#065F46] via-[#059669] to-[#2DD4BF]'],
            ['day' => 'Sabtu',  'pct' => 45, 'grad' => 'from-amber-600 via-amber-500 to-amber-300'],
        ];
    ?>

    <div class="space-y-6">
        <!-- Header Banner -->
        <div class="relative overflow-hidden flex flex-col lg:flex-row justify-between items-start lg:items-center bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] shadow-xs p-6 rounded-xl shadow-xs border border-emerald-200/70">
            <div class="pointer-events-none absolute -right-12 -top-12 w-44 h-44 rounded-full bg-emerald-400/15 blur-2xl"></div>

            <div class="relative space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#D1FAE5] text-[#065F46] border border-emerald-200/80">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#059669] animate-pulse"></span>
                        Panel Akademik Pesantren
                    </span>
                    <span class="text-xs text-emerald-100"><?php echo e(now()->translatedFormat('l, d F Y')); ?></span>
                    <span class="text-xs text-gray-300">&bull;</span>
                    <span class="text-xs font-semibold text-[#065F46]"><?php echo e($classCount); ?> Kelas &bull; <?php echo e($scheduleCount); ?> Jadwal</span>
                </div>
                <h2 class="text-xl font-bold text-white tracking-tight">Assalamu'alaikum, Admin <?php echo e($clientName); ?></h2>
                <p class="text-sm text-emerald-50/95">Berikut ringkasan statistik harian pesantren Anda. Semoga modul akademik dan syariah diridhoi.</p>
            </div>

            <div class="relative mt-4 lg:mt-0 flex flex-wrap items-center gap-2.5">
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl shadow-xs border border-gray-200/80 border-t-4 border-t-[#065F46] hover:-translate-y-0.5 hover:shadow-sm transition hover:shadow-sm transition-shadow">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Santri</p>
                        <h3 class="text-3xl font-bold text-white"><?php echo e(number_format($studentCount)); ?></h3>
                        <p class="text-xs text-[#059669] font-medium mt-1">Anak terdaftar</p>
                    </div>
                    <div class="p-2.5 bg-[#ECFDF5] rounded-lg text-[#065F46]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-xs border border-gray-200/80 border-t-4 border-t-amber-500 hover:-translate-y-0.5 hover:shadow-sm transition hover:shadow-sm transition-shadow">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Ustadz &amp; Guru</p>
                        <h3 class="text-3xl font-bold text-white"><?php echo e(number_format($teacherCount)); ?></h3>
                        <p class="text-xs text-amber-600 font-medium mt-1">Pengajar aktif</p>
                    </div>
                    <div class="p-2.5 bg-amber-50 rounded-lg text-amber-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-xs border border-gray-200/80 border-t-4 border-t-sky-500 hover:-translate-y-0.5 hover:shadow-sm transition hover:shadow-sm transition-shadow">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Kehadiran Hari Ini</p>
                        <h3 class="text-3xl font-bold text-white">98.2%</h3>
                        <p class="text-xs text-sky-600 font-medium mt-1">Ahmad Fauzan &amp; 1,220 Lainnya</p>
                    </div>
                    <div class="p-2.5 bg-sky-50 rounded-lg text-sky-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-xs border border-gray-200/80 border-t-4 border-t-teal-500 hover:-translate-y-0.5 hover:shadow-sm transition hover:shadow-sm transition-shadow">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Pembayaran Sya'riah</p>
                        <h3 class="text-3xl font-bold text-white">82%</h3>
                        <p class="text-xs text-teal-600 font-medium mt-1">Lunas Bulan Ini</p>
                    </div>
                    <div class="p-2.5 bg-teal-50 rounded-lg text-teal-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-xs border border-emerald-100/90 hover:border-emerald-200 transition">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-sm font-bold text-gray-800">Aktivitas Akademik Harian</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/70">Peforma Mingguan</span>
                </div>

                <div class="flex items-end justify-around gap-2 h-56 pb-4 border-b border-gray-100">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $weeklyActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="group relative h-full flex flex-col items-center justify-end flex-1">
                            <span class="pointer-events-none opacity-0 group-hover:opacity-100 -translate-y-1 group-hover:-translate-y-2 transition-all duration-150 mb-1.5 px-2 py-0.5 rounded-md bg-[#065F46] text-white text-[10px] font-bold shadow-xs whitespace-nowrap">
                                <?php echo e($bar['pct']); ?>%
                            </span>
                            <div class="w-10 sm:w-12 bg-gradient-to-t <?php echo e($bar['grad']); ?> rounded-t-lg shadow-2xs group-hover:shadow-md group-hover:-translate-y-1 group-hover:brightness-105 transition-all duration-200"
                                 style="height: <?php echo e($bar['pct']); ?>%;"></div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <div class="flex justify-around text-xs font-medium text-gray-500 mt-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $weeklyActivity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <span class="hover:text-[#065F46] transition-colors"><?php echo e($bar['day']); ?></span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-xs border border-gray-200/80">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Menu Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="<?php echo e(client_route('client.admin.students.create', ['client' => $clientSlug])); ?>"
                       class="flex items-center justify-between p-3.5 rounded-lg bg-[#ECFDF5] text-[#065F46] hover:bg-[#D1FAE5] hover:shadow-2xs transition-all group">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white rounded-md shadow-2xs group-hover:scale-105 transition-transform">
                                <svg class="w-5 h-5 text-[#065F46]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            </div>
                            <span class="text-sm font-semibold">Daftarkan Santri Baru</span>
                        </div>
                        <span class="text-[#065F46] font-bold group-hover:translate-x-1 transition-transform">&rsaquo;</span>
                    </a>

                    <a href="<?php echo e(client_route('client.admin.classes.index', ['client' => $clientSlug])); ?>"
                       class="flex items-center justify-between p-3.5 rounded-lg bg-sky-50 text-sky-800 hover:bg-sky-100 hover:shadow-2xs transition-all group">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white rounded-md shadow-2xs group-hover:scale-105 transition-transform">
                                <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                            <span class="text-sm font-semibold">Kelola Kelas &amp; Jadwal</span>
                        </div>
                        <span class="text-sky-700 font-bold group-hover:translate-x-1 transition-transform">&rsaquo;</span>
                    </a>

                    <a href="<?php echo e(client_route('client.admin.attendance.recap', ['client' => $clientSlug])); ?>"
                       class="flex items-center justify-between p-3.5 rounded-lg bg-amber-50 text-amber-800 hover:bg-amber-100 hover:shadow-2xs transition-all group">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white rounded-md shadow-2xs group-hover:scale-105 transition-transform">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            </div>
                            <span class="text-sm font-semibold">Lihat Rekap Absensi</span>
                        </div>
                        <span class="text-amber-700 font-bold group-hover:translate-x-1 transition-transform">&rsaquo;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $attributes = $__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__attributesOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3)): ?>
<?php $component = $__componentOriginalc8c9fd5d7827a77a31381de67195f0c3; ?>
<?php unset($__componentOriginalc8c9fd5d7827a77a31381de67195f0c3); ?>
<?php endif; ?><?php /**PATH D:\ServBay\www\pesantren-multi-client\resources\views/client/admin/dashboard.blade.php ENDPATH**/ ?>