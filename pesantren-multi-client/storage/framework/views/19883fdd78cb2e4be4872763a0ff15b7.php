<?php # [BlazeFolded]:{flux::toast}:{D:\ServBay\www\pesantren-multi-client\vendor\livewire\flux\src/../stubs/resources/views/flux/toast/index.blade.php}:{1790568892} ?>
<?php # [BlazeFolded]:{flux::toast.group}:{D:\ServBay\www\pesantren-multi-client\vendor\livewire\flux\src/../stubs/resources/views/flux/toast/group.blade.php}:{1790568892} ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title ?? 'Dashboard Admin'); ?> - SiSantri</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>localStorage.setItem('flux.appearance', 'light')</script>
    <?php echo app('flux')->fluxAppearance(); ?>

    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#F5F5F5] [background-image:radial-gradient(#065F4614_1px,transparent_1px)] [background-size:18px_18px] text-gray-800 flex h-screen overflow-hidden antialiased">
    <?php
        $clientParam = request()->route('client');
        $clientSlug = is_object($clientParam)
            ? ($clientParam->slug ?? 'demo')
            : ($clientParam ?? auth()->user()?->defaultClientSlug() ?? 'demo');
        $clientName = is_object($clientParam)
            ? ($clientParam->name ?? 'Pesantren')
            : (\App\Models\Client::where('slug', $clientSlug)->value('name') ?? 'Pesantren');
        $profUrl = \Illuminate\Support\Facades\Route::has('client.admin.profile.edit')
            ? route('client.admin.profile.edit', ['client' => $clientSlug])
            : url('/client/' . $clientSlug . '/admin/profile/edit');
    ?>

    <!-- Sidebar Kiri Terpadu -->
    <aside class="w-64 shrink-0 bg-white border-r border-emerald-100 flex flex-col h-full z-20">
        <div class="h-16 flex items-center px-6 border-b border-gray-100 bg-gradient-to-r from-white via-[#F7FCF9] to-[#ECFDF5]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#065F46] to-[#047857] text-white flex items-center justify-center font-bold text-lg shadow-xs shrink-0 select-none">S</div>
                <div class="leading-tight">
                    <span class="text-lg font-bold tracking-tight text-gray-900 block">SiSantri</span>
                    <span class="text-[10px] font-semibold text-[#059669]">Sistem Pesantren</span>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto py-5 px-3.5 space-y-1">
            <p class="px-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">Akademik & Kesiswaan</p>

            <a href="<?php echo e(route('client.dashboard', ['client' => $clientSlug])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*dashboard*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('*dashboard*') ? 'bg-emerald-300' : 'bg-emerald-500/50'); ?>"></span>
                <span>Dashboard</span>
            </a>

            <a href="<?php echo e(route('client.students.index', ['client' => $clientSlug])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*students*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('*students*') ? 'bg-emerald-300' : 'bg-sky-500/60'); ?>"></span>
                <span>Data Santri</span>
            </a>

            <a href="<?php echo e(route('client.teachers.index', ['client' => $clientSlug])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*teachers*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('*teachers*') ? 'bg-emerald-300' : 'bg-amber-500/60'); ?>"></span>
                <span>Data Guru</span>
            </a>

            <a href="<?php echo e(route('client.classes.index', ['client' => $clientSlug])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*classes*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('*classes*') ? 'bg-emerald-300' : 'bg-teal-500/60'); ?>"></span>
                <span>Data Kelas</span>
            </a>

            <a href="<?php echo e(route('client.subjects.index', ['client' => $clientSlug])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*subjects*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('*subjects*') ? 'bg-emerald-300' : 'bg-indigo-500/60'); ?>"></span>
                <span>Mata Pelajaran</span>
            </a>

            <a href="<?php echo e(route('client.schedules.index', ['client' => $clientSlug])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*schedules*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('*schedules*') ? 'bg-emerald-300' : 'bg-rose-500/60'); ?>"></span>
                <span>Jadwal Pelajaran</span>
            </a>

            <a href="<?php echo e(route('client.attendance.recap', ['client' => $clientSlug])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*attendance-recap*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('*attendance-recap*') ? 'bg-emerald-300' : 'bg-emerald-500/60'); ?>"></span>
                <span>Rekap Absensi</span>
            </a>

            <a href="<?php echo e(route('client.academic-recap.index', ['client' => $clientSlug])); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*academic-recap*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('*academic-recap*') ? 'bg-emerald-300' : 'bg-teal-400'); ?>"></span>
                <span>Rekap Terpadu</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">Asrama & Kamtib</p>

            <a href="<?php echo e(url('/dormitory/rooms')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('dormitory/rooms*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('dormitory/rooms*') ? 'bg-emerald-300' : 'bg-emerald-500/60'); ?>"></span>
                <span>Kamar & Asrama</span>
            </a>

            <a href="<?php echo e(url('/dormitory/assignments')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('dormitory/assignments*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('dormitory/assignments*') ? 'bg-emerald-300' : 'bg-teal-500/60'); ?>"></span>
                <span>Penempatan Santri</span>
            </a>

            <a href="<?php echo e(url('/dormitory/attendance')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('dormitory/attendance*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('dormitory/attendance*') ? 'bg-emerald-300' : 'bg-sky-500/60'); ?>"></span>
                <span>Absensi Asrama</span>
            </a>

            <a href="<?php echo e(url('/dormitory/cards')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('dormitory/cards*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('dormitory/cards*') ? 'bg-emerald-300' : 'bg-cyan-500/60'); ?>"></span>
                <span>Kartu QR Santri</span>
            </a>

            <a href="<?php echo e(url('/dormitory/leaves')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('dormitory/leaves*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('dormitory/leaves*') ? 'bg-emerald-300' : 'bg-amber-500/60'); ?>"></span>
                <span>Perizinan Santri</span>
            </a>

            <a href="<?php echo e(url('/dormitory/wallets')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('dormitory/wallets*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('dormitory/wallets*') ? 'bg-emerald-300' : 'bg-purple-500/60'); ?>"></span>
                <span>Dompet & Top-up</span>
            </a>

            <a href="<?php echo e(url('/dormitory/scanner')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('dormitory/scanner*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full <?php echo e(request()->is('dormitory/scanner*') ? 'bg-emerald-300' : 'bg-rose-500/60'); ?>"></span>
                <span>Scanner Gerbang</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">Platform & Billing</p>

            <a href="<?php echo e(\Illuminate\Support\Facades\Route::has('client.billing.index') ? route('client.billing.index', ['client' => $clientSlug]) : url('/' . $clientSlug . '/billing')); ?>"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition <?php echo e(request()->is('*billing*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium'); ?>">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span>Langganan & Tagihan</span>
            </a>
        </div>

        <div class="px-4 py-2 border-t border-emerald-100/80 bg-[#ECFDF5]/40 flex items-center justify-between">
            <span class="text-[11px] font-semibold text-gray-500">Akun Admin</span>
            <a href="<?php echo e($profUrl); ?>"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition shadow-2xs shrink-0">
                <span>Edit Profil</span>
            </a>
        </div>
        <div class="h-16 border-t border-emerald-100 flex items-center px-5 gap-3 bg-gradient-to-r from-white via-[#F7FCF9] to-[#ECFDF5]">
            <div class="w-8 h-8 bg-[#065F46] text-white rounded-full flex items-center justify-center font-bold text-sm shadow-2xs">
                <?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?>

            </div>
            <div class="min-w-0">
                <p class="text-sm font-bold text-gray-800 leading-tight truncate"><?php echo e(auth()->user()->name ?? 'Admin'); ?></p>
                <p class="text-xs text-[#059669] font-medium truncate">Pengelola Pesantren</p>
            </div>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 flex flex-col h-full overflow-hidden relative bg-[#F5F5F5] [background-image:radial-gradient(#065F4614_1px,transparent_1px)] [background-size:18px_18px]">
        <header class="h-16 bg-white border-b border-gray-200/80 flex items-center justify-between px-8 z-10 gap-4">
            <div>
                <p class="text-[11px] text-gray-400">Pesantren <?php echo e($clientName); ?> / <span class="text-[#059669] font-medium"><?php echo e($title ?? 'Dashboard'); ?></span></p>
                <h1 class="text-lg font-bold text-gray-800 leading-tight"><?php echo e($title ?? 'Dashboard'); ?></h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="<?php echo e($profUrl); ?>"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition shadow-2xs shrink-0">
                    <span>Edit Profil</span>
                </a>
                <a href="<?php echo e(route('logout.get')); ?>" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition">Logout</a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 md:p-8">
            <?php echo e($slot); ?>

        </div>
    </main>

    <?php app("livewire")->forceAssetInjection(); ?><div x-persist="<?php echo e('toast'); ?>">
        <?php ob_start(); ?><ui-toast-group x-data x-on:toast-show.document="$el.showToast($event.detail)" popover="manual" position="bottom end"  wire:ignore>
    <?php ob_start(); ?>
            <?php ob_start(); ?><ui-toast x-data x-on:toast-show.document="! $el.closest('ui-toast-group') && $el.showToast($event.detail)" popover="manual" position="bottom end" wire:ignore>
    <template>
        <div class="group/toast max-w-sm in-[ui-toast-group]:max-w-auto in-[ui-toast-group]:w-xs sm:in-[ui-toast-group]:w-sm" data-variant=""  data-flux-toast-dialog>
            <div class="p-2 flex rounded-xl shadow-lg bg-white border border-zinc-200 border-b-zinc-300/80 dark:bg-zinc-700 dark:border-zinc-600 group-data-invert/toast:bg-zinc-800 group-data-invert/toast:border-zinc-700 dark:group-data-invert/toast:bg-white dark:group-data-invert/toast:border-zinc-200 dark:group-data-invert/toast:border-b-zinc-300/80">
                <div class="flex-1 flex items-start gap-4 has-data-flux-toast-action:gap-2 overflow-hidden">
                    <div class="flex-1 py-1.5 ps-2.5 flex gap-2">
                        
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="hidden [[data-flux-toast-dialog][data-variant=success]_&]:block shrink-0 mt-0.5 size-4 text-lime-600 dark:text-lime-400">
                            <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm3.844-8.791a.75.75 0 0 0-1.188-.918l-3.7 4.79-1.649-1.833a.75.75 0 1 0-1.114 1.004l2.25 2.5a.75.75 0 0 0 1.15-.043l4.25-5.5Z" clip-rule="evenodd" />
                        </svg>

                        
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="hidden [[data-flux-toast-dialog][data-variant=warning]_&]:block shrink-0 mt-0.5 size-4 text-amber-500 dark:text-amber-400">
                            <path fill-rule="evenodd" d="M6.701 2.25c.577-1 2.02-1 2.598 0l5.196 9a1.5 1.5 0 0 1-1.299 2.25H2.804a1.5 1.5 0 0 1-1.3-2.25l5.197-9ZM8 4a.75.75 0 0 1 .75.75v3a.75.75 0 1 1-1.5 0v-3A.75.75 0 0 1 8 4Zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                        </svg>

                        
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="hidden [[data-flux-toast-dialog][data-variant=info]_&]:block shrink-0 mt-0.5 size-4 text-cyan-500 dark:text-cyan-400">
                            <path fill-rule="evenodd" d="M15 8A7 7 0 1 1 1 8a7 7 0 0 1 14 0ZM9 5a1 1 0 1 1-2 0 1 1 0 0 1 2 0ZM6.75 8a.75.75 0 0 0 0 1.5h.75v1.75a.75.75 0 0 0 1.5 0v-2.5A.75.75 0 0 0 8.25 8h-1.5Z" clip-rule="evenodd" />
                        </svg>

                        
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="hidden [[data-flux-toast-dialog][data-variant=danger]_&]:block shrink-0 mt-0.5 size-4 text-rose-500 dark:text-rose-400">
                            <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14ZM8 4a.75.75 0 0 1 .75.75v3a.75.75 0 0 1-1.5 0v-3A.75.75 0 0 1 8 4Zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                        </svg>

                        <div>
                            
                            <div class="font-medium text-sm text-zinc-800 dark:text-white group-data-invert/toast:text-white dark:group-data-invert/toast:text-zinc-800 [&:not(:empty)+div]:font-normal [&:not(:empty)+div]:text-zinc-500 [&:not(:empty)+div]:dark:text-zinc-300 group-data-invert/toast:[&:not(:empty)+div]:text-zinc-300 dark:group-data-invert/toast:[&:not(:empty)+div]:text-zinc-500 [&:not(:empty)]:pb-2"><slot name="heading"></slot></div>

                            
                            <div class="font-medium text-sm text-zinc-800 dark:text-white group-data-invert/toast:text-white dark:group-data-invert/toast:text-zinc-800"><slot name="text"></slot></div>

                            
                            <template name="link">
                                <a class="block mt-2 font-medium text-sm text-[var(--color-accent-content)] decoration-[color-mix(in_oklab,var(--color-accent-content),transparent_80%)] underline underline-offset-[6px] hover:decoration-current group-data-invert/toast:text-white group-data-invert/toast:decoration-white/20 dark:group-data-invert/toast:text-zinc-800 dark:group-data-invert/toast:decoration-zinc-800/20"><slot name="text"></slot></a>
                            </template>
                        </div>
                    </div>

                    <div class="flex items-center gap-1">
                        
                        <template name="action">
                            <div class="flex items-center" data-flux-toast-action>
                                <button type="button" data-flux-toast-action-button class="relative inline-flex h-8 items-center justify-center gap-2 whitespace-nowrap rounded-md bg-zinc-800/5 px-3 text-sm font-medium text-zinc-800 hover:bg-zinc-800/10 data-loading:pointer-events-none dark:bg-white/10 dark:text-white dark:hover:bg-white/20 group-data-invert/toast:bg-white/10 group-data-invert/toast:text-white group-data-invert/toast:hover:bg-white/20 dark:group-data-invert/toast:bg-zinc-800/5 dark:group-data-invert/toast:text-zinc-800 dark:group-data-invert/toast:hover:bg-zinc-800/10 [&[data-loading]_[data-flux-toast-action-label]]:opacity-0 [&[data-loading]_[data-flux-loading-indicator]]:opacity-100">
                                    <span class="transition-opacity" data-flux-toast-action-label></span>
                                    <span class="absolute inset-0 flex items-center justify-center opacity-0 transition-opacity" data-flux-loading-indicator>
                                        <svg class="size-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4Z"></path>
                                        </svg>
                                    </span>
                                </button>

                                <a data-flux-toast-action-link class="inline-flex h-8 items-center justify-center gap-2 whitespace-nowrap rounded-md bg-zinc-800/5 px-3 text-sm font-medium text-zinc-800 hover:bg-zinc-800/10 dark:bg-white/10 dark:text-white dark:hover:bg-white/20 group-data-invert/toast:bg-white/10 group-data-invert/toast:text-white group-data-invert/toast:hover:bg-white/20 dark:group-data-invert/toast:bg-zinc-800/5 dark:group-data-invert/toast:text-zinc-800 dark:group-data-invert/toast:hover:bg-zinc-800/10">
                                    <span data-flux-toast-action-label></span>
                                </a>
                            </div>
                        </template>

                        
                        <ui-close class="flex items-center">
                            <button type="button" class="inline-flex items-center font-medium justify-center gap-2 truncate disabled:opacity-50 dark:disabled:opacity-75 disabled:cursor-default h-8 text-sm rounded-md w-8 bg-transparent hover:bg-zinc-800/5 dark:hover:bg-white/15 text-zinc-400 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-white group-data-invert/toast:hover:bg-white/15 group-data-invert/toast:hover:text-white dark:group-data-invert/toast:hover:bg-zinc-800/5 dark:group-data-invert/toast:hover:text-zinc-800" as="button">
                                <div>
                                    <svg class="[:where(&)]:size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                                        <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z"></path>
                                    </svg>
                                </div>
                            </button>
                        </ui-close>
                    </div>
                </div>
            </div>
        </div>
    </template>
</ui-toast>
<?php echo ltrim(ob_get_clean()); ?>
        <?php echo trim(ob_get_clean()); ?>

</ui-toast-group>
<?php echo ltrim(ob_get_clean()); ?>
    </div>

    <?php app('livewire')->forceAssetInjection(); ?>
<?php echo app('flux')->scripts(); ?>


    <!-- Modal Konfirmasi Hapus -->
    <div id="sisantri-center-delete-modal" style="position:fixed;inset:0;z-index:9999;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,0.55);">
        <div style="width:100%;max-width:400px;background:#FFFFFF;color:#111827;border-radius:16px;padding:24px;box-shadow:0 20px 50px rgba(0,0,0,0.3);border:1px solid #E5E7EB;">
            <h3 style="margin:0 0 8px 0;font-size:18px;font-weight:700;color:#111827;">Konfirmasi Hapus</h3>
            <p id="sisantriDeleteMessage" style="margin:0 0 20px 0;font-size:14px;color:#374151;">Yakin ingin menghapus data ini?</p>
            <div style="display:flex;justify-content:flex-end;gap:10px;">
                <button type="button" id="sisantri-btn-batal" style="padding:9px 16px;border-radius:10px;border:1px solid #9CA3AF;background:#F3F4F6;color:#111827;font-size:13px;font-weight:700;cursor:pointer;">Batal</button>
                <button type="button" id="sisantri-btn-hapus" style="padding:9px 18px;border-radius:10px;border:1px solid #B91C1C;background:#DC2626;color:#FFFFFF;font-size:13px;font-weight:700;cursor:pointer;">Hapus</button>
            </div>
        </div>
    </div>

    <!-- Modal Rincian Jadwal -->
    <div id="sisantriScheduleDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4" onclick="if(event.target===this){sisantriCloseScheduleDetail();}">
        <div class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                <div>
                    <span class="inline-block rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">Rincian Jadwal</span>
                    <h3 id="sdmMapel" class="mt-1 text-lg font-bold text-slate-900">-</h3>
                </div>
                <button type="button" onclick="sisantriCloseScheduleDetail()" class="rounded-lg px-2 py-1 text-sm font-bold text-slate-500 hover:bg-slate-100 hover:text-slate-800 cursor-pointer">&#10005;</button>
            </div>
            <dl class="mt-4 space-y-2.5 text-sm">
                <div class="flex justify-between gap-4 border-b border-slate-50 pb-2">
                    <dt class="font-semibold text-slate-500">Kelas</dt>
                    <dd id="sdmKelas" class="font-bold text-slate-900 text-right">-</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-slate-50 pb-2">
                    <dt class="font-semibold text-slate-500">Hari &amp; Jam</dt>
                    <dd id="sdmWaktu" class="font-bold text-slate-900 text-right">-</dd>
                </div>
                <div class="flex justify-between gap-4 border-b border-slate-50 pb-2">
                    <dt class="font-semibold text-slate-500">Guru / Pengajar</dt>
                    <dd id="sdmGuru" class="font-bold text-slate-900 text-right">-</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="font-semibold text-slate-500">Ruang</dt>
                    <dd id="sdmRuang" class="font-bold text-slate-900 text-right">-</dd>
                </div>
            </dl>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" onclick="sisantriCloseScheduleDetail()" class="rounded-lg border border-slate-300 bg-white px-4 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <script>
    (function () {
        let targetForm = null;
        const modal = document.getElementById('sisantri-center-delete-modal');
        const msgEl = document.getElementById('sisantriDeleteMessage');

        window.openSisantriDeleteModal = function (formEl, customMessage) {
            targetForm = formEl;
            if (msgEl) {
                msgEl.textContent = customMessage || 'Yakin ingin menghapus data ini?';
            }
            if (modal) modal.style.display = 'flex';
        };

        document.getElementById('sisantri-btn-batal')?.addEventListener('click', function () {
            targetForm = null;
            if (modal) modal.style.display = 'none';
        });

        document.getElementById('sisantri-btn-hapus')?.addEventListener('click', function () {
            const form = targetForm;
            targetForm = null;
            if (modal) modal.style.display = 'none';
            if (form) HTMLFormElement.prototype.submit.call(form);
        });

        document.addEventListener('click', function (e) {
            const btn = e.target?.closest ? e.target.closest('form button[type="submit"], form input[type="submit"]') : null;
            if (!btn) return;
            const form = btn.closest('form');
            if (!form) return;
            const methodInput = form.querySelector('input[name="_method"]');
            if (methodInput && methodInput.value.toUpperCase() === 'DELETE') {
                e.preventDefault();
                e.stopPropagation();
                window.openSisantriDeleteModal(form);
            }
        }, true);
    })();

    function sisantriOpenScheduleDetail(el) {
        const d = el.dataset;
        document.getElementById('sdmMapel').textContent = d.mapel || '-';
        document.getElementById('sdmKelas').textContent = d.kelas || '-';
        document.getElementById('sdmWaktu').textContent = d.waktu || '-';
        document.getElementById('sdmGuru').textContent = d.guru || '-';
        document.getElementById('sdmRuang').textContent = d.ruang || '-';
        const modal = document.getElementById('sisantriScheduleDetailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function sisantriCloseScheduleDetail() {
        const modal = document.getElementById('sisantriScheduleDetailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    </script>
</body>
</html><?php /**PATH D:\ServBay\www\pesantren-multi-client\resources\views/components/layouts/admin.blade.php ENDPATH**/ ?>