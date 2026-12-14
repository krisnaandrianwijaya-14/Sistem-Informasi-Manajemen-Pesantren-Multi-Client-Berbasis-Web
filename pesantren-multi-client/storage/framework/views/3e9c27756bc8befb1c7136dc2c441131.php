<?php if (isset($component)) { $__componentOriginalfc77dde55ab1b3cb21b8dca74350553e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'platform::components.layouts.admin','data' => ['title' => 'Ringkasan Sistem']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('platform::layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Ringkasan Sistem']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>


    <?php
        // Mengambil data langsung dari database (tanpa 'use' statement)
        $totalClients = \App\Models\Client::count();
                // --- TAMBAHKAN KODE INI UNTUK GRAFIK REAL ---
        $chartLabels = [];
        $chartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            // Label bulan (contoh: Jan, Feb, Mar)
            $chartLabels[] = $month->translatedFormat('M');

            // Hitung jumlah pesantren yang dibuat pada bulan tersebut
            $chartData[] = \App\Models\Client::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }
        // --------------------------------------------
        $activeClients = \App\Models\Client::where('status', 'active')->count();
        $inactiveClients = \App\Models\Client::where('status', 'inactive')->count();
        $pendingClients = \App\Models\Client::where('status', 'pending')->count();
    ?>

    <!-- Sapaan -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Assalamu'alaikum, <?php echo e(auth()->user()->name); ?></h2>
        <p class="text-gray-500 mt-1">Semua sistem cloud berjalan optimal. Berikut adalah ringkasan platform Anda hari ini.</p>
    </div>

    <!-- Kartu Statistik (Sekarang Dinamis) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Pesantren -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Total Pesantren</p>
            <div class="flex items-end justify-between mt-2">
                <h3 class="text-4xl font-extrabold text-gray-900"><?php echo e($totalClients); ?></h3>
                <span class="text-sm font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md">Data Asli</span>
            </div>
        </div>

        <!-- Pesantren Aktif -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Pesantren Aktif</p>
            <div class="flex items-end justify-between mt-2">
                <h3 class="text-4xl font-extrabold text-gray-900"><?php echo e($activeClients); ?></h3>
                <span class="text-sm font-bold text-green-600 bg-green-50 px-2 py-1 rounded-md">Data Asli</span>
            </div>
        </div>

        <!-- Menunggu Aktivasi -->
<a href="<?php echo e(route('admin.registrations.index')); ?>" class="block bg-white rounded-2xl border border-slate-200 p-6 hover:border-emerald-400 transition">
    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Aktivasi</div>
    <div class="mt-3 flex items-center justify-between">
        <span class="text-3xl font-bold text-slate-900"><?php echo e(\App\Models\Client::where('status', 'pending')->count()); ?></span>
        <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700">Lihat Antrean ΓåÆ</span>
    </div>
</a>

        <!-- Nonaktif -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Nonaktif</p>
            <div class="flex items-end justify-between mt-2">
                <h3 class="text-4xl font-extrabold text-gray-900"><?php echo e($inactiveClients); ?></h3>
                <span class="text-sm font-bold text-red-600 bg-red-50 px-2 py-1 rounded-md">Data Asli</span>
            </div>
        </div>
    </div>

    <!-- Bagian Bawah (Tetap Sama) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6 min-h-[300px] flex flex-col">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Bulanan & Pertumbuhan</h3>
<div class="flex-1 w-full relative min-h-[250px]">
    <canvas id="growthChart"></canvas>
</div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Log Platform</h3>
            <ul class="space-y-4">
                <li class="flex gap-3">
                    <div class="w-2 h-2 mt-2 rounded-full bg-green-500 shrink-0"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Aktivasi Pesantren Al-Hikmah</p>
                        <p class="text-xs text-gray-500">Oleh Super Admin ΓÇó 10 menit yang lalu</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <div class="w-2 h-2 mt-2 rounded-full bg-blue-500 shrink-0"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Konfigurasi Modul Diperbarui</p>
                        <p class="text-xs text-gray-500">Pondok Modern Darussalam ΓÇó 1 jam yang lalu</p>
                    </div>
                </li>
                <li class="flex gap-3">
                    <div class="w-2 h-2 mt-2 rounded-full bg-red-500 shrink-0"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Gagal Login Terdeteksi</p>
                        <p class="text-xs text-gray-500">IP 192.168.1.14 ΓÇó 4 jam yang lalu</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>

        <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('growthChart').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($chartLabels); ?>,
                    datasets: [{
                        label: 'Pendaftaran Pesantren',
                        data: <?php echo json_encode($chartData); ?>,
                        borderColor: '#065f46',
                        backgroundColor: 'rgba(6, 95, 70, 0.1)',
                        borderWidth: 2,
                        pointBackgroundColor: '#065f46',
                        pointRadius: 4,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { borderDash: [2, 4] } },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e)): ?>
<?php $attributes = $__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e; ?>
<?php unset($__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfc77dde55ab1b3cb21b8dca74350553e)): ?>
<?php $component = $__componentOriginalfc77dde55ab1b3cb21b8dca74350553e; ?>
<?php unset($__componentOriginalfc77dde55ab1b3cb21b8dca74350553e); ?>
<?php endif; ?>
<?php /**PATH D:\ServBay\www\pesantren-multi-client\app\Modules\Platform/resources/views/dashboard.blade.php ENDPATH**/ ?>