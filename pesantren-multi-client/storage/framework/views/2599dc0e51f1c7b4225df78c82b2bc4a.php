<?php if (isset($component)) { $__componentOriginalfc77dde55ab1b3cb21b8dca74350553e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'platform::components.layouts.admin','data' => ['title' => 'Verifikasi Pendaftaran']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('platform::layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Verifikasi Pendaftaran']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <div class="space-y-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('success')): ?>
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Antrean Pendaftaran Pesantren</h2>
                <p class="text-sm text-slate-500 mt-0.5">Daftar calon mitra pesantren yang menunggu persetujuan aktivasi masa uji coba 14 hari.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3.5">Nama Pesantren</th>
                            <th class="px-6 py-3.5">Penanggung Jawab</th>
                            <th class="px-6 py-3.5">Lokasi & Santri</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $pendingClients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-6 py-4 align-top">
                                    <div class="font-semibold text-slate-900"><?php echo e($item->name); ?></div>
                                    <div class="text-xs text-slate-400 mt-0.5">/<?php echo e($item->slug); ?></div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->nsp): ?>
                                        <div class="text-xs text-slate-500 mt-0.5">NSP: <?php echo e($item->nsp); ?></div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="font-medium text-slate-800"><?php echo e($item->pic_name); ?></div>
                                    <div class="text-xs text-slate-500"><?php echo e($item->pic_position); ?> ΓÇó <?php echo e($item->pic_phone); ?></div>
                                    <div class="text-xs text-blue-600 mt-0.5"><?php echo e($item->pic_email); ?></div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="text-slate-700"><?php echo e($item->city ?? '-'); ?></div>
                                    <div class="text-xs text-slate-500 mt-0.5"><?php echo e($item->estimated_students ?? 0); ?> Santri</div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wide bg-amber-50 text-amber-700">
                                        Pending
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top text-right">
                                    <div class="flex flex-col items-end gap-2">
                                        <form method="POST" action="<?php echo e(route('admin.clients.approve', $item)); ?>">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 transition">
                                                Terima (Trial 14 Hari)
                                            </button>
                                        </form>

                                        <form method="POST" action="<?php echo e(route('admin.clients.reject', $item)); ?>" class="flex items-center gap-1.5">
                                            <?php echo csrf_field(); ?>
                                            <input type="text" name="rejection_reason" required placeholder="Alasan tolak..." class="w-40 rounded-lg border border-slate-300 px-2.5 py-1 text-xs focus:border-rose-500 focus:outline-none">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold hover:bg-rose-100 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Belum ada pendaftaran pesantren baru yang menunggu verifikasi.
                                </td>
                            </tr>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-100 text-xs text-slate-500">
                Menampilkan <?php echo e($pendingClients->count()); ?> Pengajuan menunggu verifikasi
            </div>
        </div>

        
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Riwayat Tenant Terdaftar</h2>
                <p class="text-sm text-slate-500 mt-0.5">Daftar pesantren yang telah diproses oleh administrator platform.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3.5">Nama Pesantren</th>
                            <th class="px-6 py-3.5">Kontak PIC</th>
                            <th class="px-6 py-3.5">Masa Berlaku</th>
                            <th class="px-6 py-3.5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $processedClients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tenant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900"><?php echo e($tenant->name); ?></div>
                                    <div class="text-xs text-slate-400 mt-0.5">/<?php echo e($tenant->slug); ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-slate-700"><?php echo e($tenant->pic_name ?? '-'); ?></div>
                                    <div class="text-xs text-blue-600 mt-0.5"><?php echo e($tenant->pic_email ?? '-'); ?></div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-600">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($tenant->status === 'trial' && $tenant->trial_ends_at): ?>
                                        Trial s/d <?php echo e(\Illuminate\Support\Carbon::parse($tenant->trial_ends_at)->format('d M Y')); ?>

                                    <?php elseif($tenant->status === 'active'): ?>
                                        <?php echo e($tenant->subscription_ends_at ? 'Aktif s/d ' . \Illuminate\Support\Carbon::parse($tenant->subscription_ends_at)->format('d M Y') : 'Aktif'); ?>

                                    <?php elseif($tenant->status === 'rejected'): ?>
                                        <span class="text-rose-600"><?php echo e($tenant->rejection_reason); ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <?php
                                        $badgeClass = match ($tenant->status) {
                                            'active' => 'bg-emerald-50 text-emerald-700',
                                            'trial' => 'bg-blue-50 text-blue-700',
                                            'rejected', 'expired' => 'bg-rose-50 text-rose-700',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    ?>
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wide <?php echo e($badgeClass); ?>">
                                        <?php echo e($tenant->status); ?>

                                    </span>
                                </td>
                            </tr>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-100 text-xs text-slate-500">
                Menampilkan <?php echo e($processedClients->count()); ?> Riwayat tenant terdaftar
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
<?php /**PATH D:\ServBay\www\pesantren-multi-client\app\Modules\Platform/resources/views/admin/registrations.blade.php ENDPATH**/ ?>