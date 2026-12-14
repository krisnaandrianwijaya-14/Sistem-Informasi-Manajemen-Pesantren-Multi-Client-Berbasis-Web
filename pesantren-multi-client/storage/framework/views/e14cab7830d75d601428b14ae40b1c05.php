<?php if (isset($component)) { $__componentOriginalfc77dde55ab1b3cb21b8dca74350553e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'platform::components.layouts.admin','data' => ['title' => 'Riwayat Transaksi Langganan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('platform::layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Riwayat Transaksi Langganan']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pemasukan Lunas</div>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-2xl font-bold text-slate-900">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">Paid</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Transaksi Berhasil</div>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-2xl font-bold text-slate-900"><?php echo e($paidCount); ?></span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700">Invoice</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Pembayaran</div>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-2xl font-bold text-slate-900"><?php echo e($pendingCount); ?></span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700">Pending</span>
                </div>
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Log Pembayaran Sewa Portal</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Seluruh riwayat transaksi paket berlangganan dari semua pesantren terdaftar.</p>
                </div>

                <form method="GET" action="<?php echo e(route('admin.transactions.index')); ?>" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="q" value="<?php echo e($search); ?>" placeholder="Cari invoice / pesantren..."
                        class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs focus:border-emerald-600 focus:outline-none">

                    <select name="status" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-700 focus:border-emerald-600 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="paid" <?php if($currentStatus === 'paid'): echo 'selected'; endif; ?>>Paid (Lunas)</option>
                        <option value="pending" <?php if($currentStatus === 'pending'): echo 'selected'; endif; ?>>Pending</option>
                        <option value="expired" <?php if($currentStatus === 'expired'): echo 'selected'; endif; ?>>Expired</option>
                        <option value="failed" <?php if($currentStatus === 'failed'): echo 'selected'; endif; ?>>Failed</option>
                    </select>

                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 transition">
                        Filter
                    </button>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search !== '' || $currentStatus): ?>
                        <a href="<?php echo e(route('admin.transactions.index')); ?>" class="px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3.5">No. Invoice</th>
                            <th class="px-6 py-3.5">Pesantren</th>
                            <th class="px-6 py-3.5">Paket Langganan</th>
                            <th class="px-6 py-3.5">Nominal</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $payment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-6 py-4 align-top">
                                    <div class="font-mono text-xs font-semibold text-slate-900"><?php echo e($payment->invoice_number); ?></div>
                                    <div class="text-[11px] text-slate-400 uppercase mt-0.5">
                                        <?php echo e($payment->payment_gateway ?? 'xendit'); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payment->payment_method): ?>
                                            ΓÇó <?php echo e($payment->payment_method); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="font-semibold text-slate-900"><?php echo e($payment->client?->name ?? 'Tenant Dihapus'); ?></div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payment->client): ?>
                                        <div class="text-xs text-slate-400 mt-0.5">/<?php echo e($payment->client->slug); ?></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="text-slate-800"><?php echo e($payment->plan?->name ?? '-'); ?></div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payment->plan): ?>
                                        <div class="text-xs text-slate-500 mt-0.5"><?php echo e($payment->plan->duration_days); ?> hari</div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-6 py-4 align-top font-semibold text-slate-900">
                                    Rp <?php echo e(number_format($payment->amount, 0, ',', '.')); ?>

                                </td>
                                <td class="px-6 py-4 align-top">
                                    <?php
                                        $badgeClass = match ($payment->status) {
                                            'paid' => 'bg-emerald-50 text-emerald-700',
                                            'pending' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-rose-50 text-rose-700',
                                        };
                                    ?>
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wide <?php echo e($badgeClass); ?>">
                                        <?php echo e($payment->status); ?>

                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top text-right text-xs text-slate-600">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($payment->status === 'paid' && $payment->paid_at): ?>
                                        <div class="font-medium text-emerald-700">Lunas</div>
                                        <div><?php echo e($payment->paid_at->format('d M Y, H:i')); ?></div>
                                    <?php else: ?>
                                        <div class="text-slate-400">Dibuat</div>
                                        <div><?php echo e($payment->created_at?->format('d M Y, H:i')); ?></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Belum ada data transaksi langganan yang tercatat.
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                <span>Menampilkan <?php echo e($payments->count()); ?> dari <?php echo e($payments->total()); ?> transaksi langganan</span>
                <div><?php echo e($payments->links()); ?></div>
            </div>
        </div>
    </div>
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
<?php /**PATH D:\ServBay\www\pesantren-multi-client\app\Modules\Platform/resources/views/admin/transactions.blade.php ENDPATH**/ ?>