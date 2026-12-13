<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Admin' }} - SiSantri</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
    @livewireStyles
<style id="sisantri-subtle-bg-waves">
  [data-sisantri-theme] main,
  [data-sisantri-theme] .main-content,
  [data-sisantri-theme] .content-wrapper {
    position: relative;
    background-color: var(--theme-soft-bg, #FDF2F8);
    background-image:
      radial-gradient(circle at 12% 18%, color-mix(in srgb, var(--theme-primary, #9F1239) 8%, transparent) 0%, transparent 45%),
      radial-gradient(circle at 88% 82%, color-mix(in srgb, var(--theme-primary, #9F1239) 10%, transparent) 0%, transparent 48%),
      url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320' preserveAspectRatio='none'%3E%3Cpath fill='%239f1239' fill-opacity='0.045' d='M0,192L60,181.3C120,171,240,149,360,165.3C480,181,600,235,720,245.3C840,256,960,224,1080,197.3C1200,171,1320,149,1380,138.7L1440,128L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
    background-repeat: no-repeat, no-repeat, no-repeat;
    background-size: 100% 100%, 100% 100%, 100% 210px;
    background-position: center center, center center, bottom center;
  }
</style>
</head>
<body class="bg-[#F5F5F5] [background-image:radial-gradient(#065F4614_1px,transparent_1px)] [background-size:18px_18px] text-gray-800 flex h-screen overflow-hidden antialiased">
    @php
        $clientParam = request()->route('client');
        $clientSlug =$clientParam?->slug
            ?? $clientParam
            ?? auth()->user()?->defaultClientSlug()
            ?? 'demo';
        $clientName =$clientParam?->name ?? 'Al-Hikmah';
    @endphp

    <!-- Sidebar Kiri -->
    <aside class="w-64 shrink-0 bg-white border-r border-emerald-100 flex flex-col h-full z-20">
        <div class="h-16 flex items-center px-6 border-b border-gray-100 bg-gradient-to-r from-white via-[#F7FCF9] to-[#ECFDF5]">
            <div class="flex items-center gap-3">
                <div style="background: linear-gradient(135deg, var(--theme-primary, #065F46) 0%, var(--theme-hover, #047857) 100%); color: #FFFFFF;" class="w-10 h-10 rounded-xl flex items-center justify-center font-bold text-lg shadow-xs shrink-0 select-none">S</div>
                <div class="leading-tight">
                    <span class="text-lg font-bold tracking-tight text-gray-900 block">SiSantri</span>
                    <span class="text-[10px] font-semibold text-[#059669]">Sistem Pesantren</span>
                </div>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto py-5 px-3.5 space-y-1">
            <p class="px-3 text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">Menu</p>

            <a href="{{ client_route('client.admin.dashboard', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*dashboard*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*dashboard*') ? 'bg-emerald-300' : 'bg-emerald-500/50' }}"></span>
                <span>Dashboard</span>
            </a>

            <a href="{{ client_route('client.admin.students.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*students*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*students*') ? 'bg-emerald-300' : 'bg-sky-500/60' }}"></span>
                <span>Data Santri</span>
            </a>

            <a href="{{ client_route('client.admin.teachers.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*teachers*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*teachers*') ? 'bg-emerald-300' : 'bg-amber-500/60' }}"></span>
                <span>Data Guru</span>
            </a>

            <a href="{{ client_route('client.admin.classes.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*classes*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*classes*') ? 'bg-emerald-300' : 'bg-teal-500/60' }}"></span>
                <span>Data Kelas</span>
            </a>

            <a href="{{ client_route('client.admin.subjects.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*subjects*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*subjects*') ? 'bg-emerald-300' : 'bg-indigo-500/60' }}"></span>
                <span>Mata Pelajaran</span>
            </a>

            <a href="{{ client_route('client.admin.schedules.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*schedules*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*schedules*') ? 'bg-emerald-300' : 'bg-rose-500/60' }}"></span>
                <span>Jadwal Pelajaran</span>
            </a>

            <a href="{{ client_route('client.admin.attendance.recap', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*attendance-recap*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*attendance-recap*') ? 'bg-emerald-300' : 'bg-emerald-500/60' }}"></span>
                <span>Rekap Absensi</span>
            </a>
    <a href="{{ url('/client/' . $clientSlug . '/admin/academic-recap') }}"
       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->is('*/admin/academic-recap') ? 'bg-[#065F46] text-white shadow-xs' : 'text-gray-600 hover:bg-emerald-50/70 hover:text-[#065F46]' }}">
            <span class="w-2 h-2 rounded-full bg-teal-400"></span>
            <span>Rekap Terpadu</span>
    </a>
        </div>

        <div class="px-4 py-2 border-t border-emerald-100/80 bg-[#ECFDF5]/40 flex items-center justify-between">
            <span class="text-[11px] font-semibold text-gray-500">Akun Admin</span>
            @php
    $__cParam = request()->route('client');
    $__cSlug  = is_object($__cParam) ? ($__cParam->slug ?? 'demo') : ($__cParam ?? 'demo');
    $__profUrl = \Illuminate\Support\Facades\Route::has('client.admin.profile.edit')
        ? route('client.admin.profile.edit', ['client' => $__cSlug])
        : url('/client/' . $__cSlug . '/admin/profile/edit');
@endphp
<a href="{{ $__profUrl }}"
   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition shadow-2xs shrink-0">
    <svg class="w-3.5 h-3.5 text-[#059669]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
    </svg>
    <span>Edit Profil</span>
</a>
        </div>
        <div class="h-16 border-t border-emerald-100 flex items-center px-5 gap-3 bg-gradient-to-r from-white via-[#F7FCF9] to-[#ECFDF5]">
            <div class="w-8 h-8 bg-[#065F46] text-white rounded-full flex items-center justify-center font-bold text-sm shadow-2xs">A</div>
            <div class="min-w-0">
                <p class="text-sm font-bold text-gray-800 leading-tight truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                <p class="text-xs text-[#059669] font-medium truncate">Pengelola Pesantren</p>
            </div>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 flex flex-col h-full overflow-hidden relative bg-[#F5F5F5] [background-image:radial-gradient(#065F4614_1px,transparent_1px)] [background-size:18px_18px]">
        <header class="h-16 bg-white border-b border-gray-200/80 flex items-center justify-between px-8 z-10 gap-4">
            <div>
                <p class="text-[11px] text-gray-400">Pesantren {{ $clientName }} / <span class="text-[#059669] font-medium">{{ $title ?? 'Dashboard' }}</span></p>
                <h1 class="text-lg font-bold text-gray-800 leading-tight">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            <div class="flex items-center gap-4">
                <input type="text"
                       placeholder="Cari info santri..."
                       class="hidden sm:block w-56 rounded-lg border border-emerald-100 bg-[#F5F5F5] [background-image:radial-gradient(#065F4614_1px,transparent_1px)] [background-size:18px_18px] px-3 py-1.5 text-xs text-gray-700 placeholder-gray-400 focus:bg-white focus:border-[#065F46] focus:outline-none">
                @php
    $__cParam = request()->route('client');
    $__cSlug  = is_object($__cParam) ? ($__cParam->slug ?? 'demo') : ($__cParam ?? 'demo');
    $__profUrl = \Illuminate\Support\Facades\Route::has('client.admin.profile.edit')
        ? route('client.admin.profile.edit', ['client' => $__cSlug])
        : url('/client/' . $__cSlug . '/admin/profile/edit');
@endphp
<a href="{{ $__profUrl }}"
   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition shadow-2xs shrink-0">
    <svg class="w-3.5 h-3.5 text-[#059669]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
    </svg>
    <span>Edit Profil</span>
</a>
                <a href="{{ route('logout.get') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition">Logout</a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 md:p-8">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts

<!-- Modal Konfirmasi Hapus Kustom -->
<div id="sisantriDeleteModal"
     class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[2px] transition-opacity"
     role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">
    <div id="sisantriDeletePanel"
         class="w-full max-w-md bg-white rounded-2xl border border-emerald-100 shadow-2xl overflow-hidden transform transition-all duration-150 scale-95 opacity-0">
        <!-- Header Emerald Berkarisma (Satu Palet) -->
        <div class="px-6 py-5 bg-gradient-to-r from-white via-[#F7FCF9] to-[#ECFDF5] text-white flex items-start justify-between gap-3">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-rose-50/95 border border-rose-200/80 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </div>
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/15 text-emerald-100">
                        Konfirmasi Hapus
                    </span>
                    <h3 id="deleteModalTitle" class="text-lg font-bold tracking-tight text-white mt-1">
                        Hapus Data
                    </h3>
                </div>
            </div>

            <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #94a3b8 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Terapkan</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    let pendingDeleteForm = null;

    function getModalEls() {
        return {
            modal: document.getElementById('sisantriDeleteModal'),
            panel: document.getElementById('sisantriDeletePanel'),
            msg: document.getElementById('sisantriDeleteMessage'),
            targetBox: document.getElementById('sisantriDeleteTargetBox'),
            targetName: document.getElementById('sisantriDeleteTargetName'),
            confirmBtn: document.getElementById('sisantriConfirmDeleteBtn'),
        };
    }

    function extractRowLabel(formEl) {
        const row = formEl.closest('tr');
        if (!row) return '';
        const boldEl = row.querySelector('.font-bold');
        return boldEl ? boldEl.textContent.trim() : '';
    }

    window.openSisantriDeleteModal = function (formEl, customMessage) {
        const { modal, panel, msg, targetBox, targetName } = getModalEls();
        if (!modal || !panel) {
            if (confirm(customMessage || 'Yakin ingin menghapus data ini?')) {
                formEl.submit();
            }
            return;
        }

        pendingDeleteForm = formEl;
        if (msg) {
            msg.textContent = customMessage || 'Yakin ingin menghapus data ini? Data yang dihapus tidak dapat dikembalikan.';
        }

        const label = extractRowLabel(formEl);
        if (targetBox && targetName) {
            if (label) {
                targetName.textContent = label;
                targetBox.classList.remove('hidden');
            } else {
                targetBox.classList.add('hidden');
            }
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        requestAnimationFrame(() => {
            panel.classList.remove('scale-95', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        });
    };

    window.closeSisantriDeleteModal = function () {
        const { modal, panel } = getModalEls();
        pendingDeleteForm = null;
        if (!modal || !panel) return;
        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 150);
    };

    document.addEventListener('DOMContentLoaded', function () {
        const { modal, confirmBtn } = getModalEls();

        if (confirmBtn) {
            confirmBtn.addEventListener('click', function () {
                if (pendingDeleteForm) {
                    const formToSubmit = pendingDeleteForm;
                    pendingDeleteForm = null;
                    formToSubmit.submit();
                }
            });
        }

        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeSisantriDeleteModal();
                }
            });
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeSisantriDeleteModal();
            }
        });

        document.querySelectorAll('form[data-delete-confirm], form[onsubmit*="confirm"]').forEach(function (form) {
            if (form.hasAttribute('onsubmit')) {
                const rawOnSubmit = form.getAttribute('onsubmit') || '';
                const match = rawOnSubmit.match(/confirm\(\s*(['"])(.*?)\1\s*\)/);
                if (match && match[2]) {
                    form.setAttribute('data-delete-message', match[2]);
                }
                form.removeAttribute('onsubmit');
            }
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const customMsg = form.getAttribute('data-delete-message') || 'Yakin ingin menghapus data ini?';
                window.openSisantriDeleteModal(form, customMsg);
            });
        });
    });
})();
</script>

<script>
(function () {
    const STORAGE_KEY = 'sisantri_admin_ui_prefs_v1';

    const PALETTES = {
        emerald: {
            primary: '#065F46',
            hover: '#047857',
            light: '#34D399',
            softBg: '#ECFDF5',
            softerBg: '#F6F9F7',
            badgeBg: '#D1FAE5',
            borderSoft: '#A7F3D0',
            textAccent: '#065F46',
            bannerGrad: 'linear-gradient(135deg, #064E3B 0%, #065F46 55%, #047857 100%)',
            bars: [
                ['#065F46', '#10B981'],
                ['#047857', '#34D399'],
                ['#0F766E', '#2DD4BF'],
                ['#064E3B', '#059669'],
                ['#047857', '#6EE7B7'],
                ['#0F766E', '#5EEAD4']
            ]
        },
        teal: {
            primary: '#115E59',
            hover: '#0F766E',
            light: '#5EEAD4',
            softBg: '#F0FDFA',
            softerBg: '#F5F9F9',
            badgeBg: '#CCFBF1',
            borderSoft: '#99F6E4',
            textAccent: '#115E59',
            bannerGrad: 'linear-gradient(135deg, #134E4A 0%, #115E59 55%, #0F766E 100%)',
            bars: [
                ['#115E59', '#14B8A6'],
                ['#0F766E', '#2DD4BF'],
                ['#155E75', '#22D3EE'],
                ['#134E4A', '#0D9488'],
                ['#0F766E', '#5EEAD4'],
                ['#115E59', '#99F6E4']
            ]
        },
        sky: {
            primary: '#1E3A8A',
            hover: '#1D4ED8',
            light: '#7DD3FC',
            softBg: '#EFF6FF',
            softerBg: '#F6F8FB',
            badgeBg: '#DBEAFE',
            borderSoft: '#BFDBFE',
            textAccent: '#1E3A8A',
            bannerGrad: 'linear-gradient(135deg, #172554 0%, #1E3A8A 55%, #1D4ED8 100%)',
            bars: [
                ['#1E3A8A', '#3B82F6'],
                ['#1D4ED8', '#60A5FA'],
                ['#0369A1', '#38BDF8'],
                ['#172554', '#2563EB'],
                ['#1D4ED8', '#7DD3FC'],
                ['#1E40AF', '#93C5FD']
            ]
        },
        rose: {
            primary: '#881337',
            hover: '#9F1239',
            light: '#FDA4AF',
            softBg: '#FFF1F2',
            softerBg: '#FAF6F7',
            badgeBg: '#FFE4E6',
            borderSoft: '#FECDD3',
            textAccent: '#881337',
            bannerGrad: 'linear-gradient(135deg, #4C0519 0%, #881337 55%, #9F1239 100%)',
            bars: [
                ['#881337', '#E11D48'],
                ['#9F1239', '#FB7185'],
                ['#831843', '#F472B6'],
                ['#4C0519', '#BE123C'],
                ['#9F1239', '#FDA4AF'],
                ['#881337', '#FBCFE8']
            ]
        }
    };

    const SWATCHES = {
        emerald: 'linear-gradient(135deg, #064E3B 0%, #10B981 100%)',
        teal: 'linear-gradient(135deg, #134E4A 0%, #14B8A6 100%)',
        sky: 'linear-gradient(135deg, #172554 0%, #3B82F6 100%)',
        rose: 'linear-gradient(135deg, #4C0519 0%, #E11D48 100%)'
    };

    function readPrefs() {
        try {
            return Object.assign({
                theme_color: 'emerald',
                card_radius: 'rounded',
                ui_density: 'comfortable'
            }, JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}'));
        } catch (e) {
            return { theme_color: 'emerald', card_radius: 'rounded', ui_density: 'comfortable' };
        }
    }

    function applyCharismaticSymmetricUI(prefs) {
        const key = PALETTES[prefs.theme_color] ? prefs.theme_color : 'emerald';
        const p = PALETTES[key];

        document.documentElement.setAttribute('data-sisantri-theme', key);
        document.documentElement.style.setProperty('--theme-primary', p.primary);
        document.documentElement.style.setProperty('--theme-hover', p.hover);
        document.documentElement.style.setProperty('--theme-light', p.light);
        document.documentElement.style.setProperty('--theme-soft-bg', p.softBg);
        document.documentElement.style.setProperty('--theme-softer-bg', p.softerBg);
        document.documentElement.style.setProperty('--theme-badge-bg', p.badgeBg);
        document.documentElement.style.setProperty('--theme-border-soft', p.borderSoft);
        document.documentElement.style.setProperty('--theme-text-accent', p.textAccent);

        let styleEl = document.getElementById('sisantri-charismatic-ui-style');
        if (!styleEl) {
            styleEl = document.createElement('style');
            styleEl.id = 'sisantri-charismatic-ui-style';
            document.head.appendChild(styleEl);
        }

        styleEl.textContent = `
            /* Latar & tipografi bersih, simetris, berkarisma */
            body, main {
                background-color: var(--theme-softer-bg) !important;
                color: #111827;
            }
            main .text-2xl, main .text-3xl, main table td, main table th {
                font-variant-numeric: tabular-nums;
            }

            /* Transisi halus & terukur */
            aside a, main a, main button, main input, main select, main textarea, main .bg-white {
                transition: background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, transform 0.16s ease, color 0.16s ease;
            }

            /* Sidebar elegan & konsisten */
            aside a[data-active-nav="1"] {
                background: var(--theme-primary) !important;
                color: #FFFFFF !important;
                box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.24) !important;
            }
            aside a:not([data-active-nav="1"]):hover {
                background-color: var(--theme-soft-bg) !important;
                color: var(--theme-text-accent) !important;
            }

            /* Brand logo & avatar */
            [data-sisantri-brand-logo="1"] > div:first-child,
            #profileAvatarBadge {
                background: ${p.bannerGrad} !important;
                color: #FFFFFF !important;
                border-radius: 12px !important;
                box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.22) !important;
            }
            [data-sisantri-brand-logo="1"] .text-xs {
                color: var(--theme-text-accent) !important;
                font-weight: 600 !important;
            }

            /* Kartu putih: simetris, berkelas, bayangan halus */
            main .bg-white {
                background-color: #FFFFFF !important;
                border: 1px solid #E5E7EB !important;
                border-radius: 16px !important;
                box-shadow: 0 4px 16px -8px rgba(15, 23, 42, 0.08), 0 1px 3px rgba(15, 23, 42, 0.03) !important;
            }
            main .grid > .bg-white:hover {
                border-color: var(--theme-border-soft) !important;
                box-shadow: 0 10px 24px -10px rgba(15, 23, 42, 0.12) !important;
            }

            /* Banner header kecil & kartu pratinjau bertema */
            main [class*="bg-gradient-to-r"],
            main [class*="bg-gradient-to-br"],
            #themePreviewCard {
                background-image: ${p.bannerGrad} !important;
                border-radius: 18px !important;
                box-shadow: 0 10px 24px -12px rgba(15, 23, 42, 0.22) !important;
            }
            main [class*="bg-gradient-to-r"] h1,
            main [class*="bg-gradient-to-r"] h2,
            main [class*="bg-gradient-to-r"] h3,
            main [class*="bg-gradient-to-r"] p,
            main [class*="bg-gradient-to-br"] h1,
            main [class*="bg-gradient-to-br"] h2,
            main [class*="bg-gradient-to-br"] h3,
            main [class*="bg-gradient-to-br"] p {
                color: #FFFFFF !important;
                opacity: 1 !important;
            }

            /* Teks di atas area terang/putih selalu tegas & jelas */
            main .bg-white h1, main .bg-white h2, main .bg-white h3, main .bg-white h4,
            main .bg-white label, main form label {
                color: #111827 !important;
                opacity: 1 !important;
            }
            main .bg-white p, main .bg-white li, main form p {
                color: #374151 !important;
                opacity: 1 !important;
            }

            /* Input & select simetris */
            main input, main select, main textarea {
                background-color: #FFFFFF !important;
                color: #111827 !important;
                border: 1px solid #CBD5E1 !important;
                border-radius: 10px !important;
                opacity: 1 !important;
            }
            main input:focus, main select:focus, main textarea:focus {
                outline: none !important;
                border-color: var(--theme-primary) !important;
                box-shadow: 0 0 0 3px var(--theme-soft-bg) !important;
            }

            /* Tombol submit utama berkarisma */
            main button[type="submit"] {
                background: ${p.bannerGrad} !important;
                color: #FFFFFF !important;
                border: none !important;
                border-radius: 10px !important;
                font-weight: 600 !important;
                box-shadow: 0 6px 14px -6px rgba(15, 23, 42, 0.28) !important;
            }
            main button[type="submit"]:hover {
                transform: translateY(-1px) !important;
                box-shadow: 0 10px 18px -6px rgba(15, 23, 42, 0.34) !important;
            }

            /* Header tabel & baris rapi */
            main table thead,
            main table thead tr,
            main table thead th,
            main table thead th * {
                background-color: var(--theme-soft-bg) !important;
                color: var(--theme-text-accent) !important;
                border-color: var(--theme-border-soft) !important;
                font-weight: 700 !important;
            }
            main table tbody td {
                color: #1F2937 !important;
            }
            main table tbody tr:hover {
                background-color: var(--theme-softer-bg) !important;
            }

            /* Diagram simetris & jelas */
            main .h-56, main [class*="h-56"] {
                padding-top: 26px !important;
                border-bottom: 1.5px solid #E5E7EB !important;
                overflow: visible !important;
            }
            main .h-56 > div, main [class*="h-56"] > div {
                overflow: visible !important;
            }
            main .h-56 [class*="bg-gradient-to-t"],
            main [class*="h-56"] [class*="bg-gradient-to-t"] {
                border-radius: 8px 8px 3px 3px !important;
                box-shadow: 0 4px 12px -4px rgba(15, 23, 42, 0.18) !important;
            }
            ${p.bars.map((pair, idx) => `
                main .h-56 > div:nth-child(${idx + 1}) [class*="bg-gradient-to-t"],
                main [class*="h-56"] > div:nth-child(${idx + 1}) [class*="bg-gradient-to-t"] {
                    background-image: linear-gradient(to top, ${pair[0]}, ${pair[1]}) !important;
                }
            `).join('\n')}
        `;

        // Tandai item menu sidebar aktif
        document.querySelectorAll('aside a').forEach(a => {
            if ((a.className || '').includes('bg-[#065F46]') || a.getAttribute('aria-current') === 'page') {
                a.setAttribute('data-active-nav', '1');
            }
        });

        // Swatch & status aktif pada tombol pilihan tema
        document.querySelectorAll('#themePaletteOptions .theme-choice').forEach(btn => {
            const btnKey = (btn.getAttribute('data-theme-key') || '').toLowerCase();
            const circle = btn.querySelector('span[class*="rounded-full"]');
            if (circle && SWATCHES[btnKey]) {
                circle.style.background = SWATCHES[btnKey];
            }
            const active = btnKey === key;
            btn.style.setProperty('border-color', active ? p.primary : '#E2E8F0', 'important');
            btn.style.setProperty('background-color', active ? p.softBg : '#FFFFFF', 'important');
            btn.style.setProperty('box-shadow', active ? `0 0 0 2px ${p.badgeBg}` : 'none', 'important');
            const lbl = btn.querySelector('span:not([class*="rounded-full"])');
            if (lbl) {
                lbl.style.setProperty('color', active ? p.textAccent : '#1F2937', 'important');
                lbl.style.setProperty('font-weight', active ? '700' : '600', 'important');
            }
        });

        const main = document.querySelector('main');
        if (!main) return;

        // Cegah wadah pembungkus besar jadi gradasi penuh
        main.querySelectorAll('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]').forEach(el => {
            if (el.offsetHeight > 320 || el.querySelector('form')) {
                el.style.setProperty('background', 'transparent', 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('box-shadow', 'none', 'important');
            }
        });

        // Rapikan badge / chip / tombol navigasi banner / persentase diagram
        main.querySelectorAll('a, button, span, div, p, li').forEach(el => {
            if (el.closest('#themePaletteOptions') || el.closest('table tbody') || el.closest('aside')) return;
            const raw = (el.textContent || '').trim();
            if (!raw) return;

            if (/^(Panel\s+Akademik\s+Pesantren|Performa\s+Mingguan|0[1-9]\s*\/\s*[A-Za-z]+|Tips|IDENTITAS\s+UTAMA|KELAHIRAN\s*&\s*ORANG\s*TUA|KONTAK\s*&\s*DOMISILI|KELAS,\s*MAPEL\s*&\s*PENGAJAR|HARI\s*&\s*WAKTU\s*PELAKSANAAN|LOKASI\s*\/\s*RUANG|INFORMASI\s+KELAS|INFORMASI\s+GURU)$/i.test(raw) && raw.length <= 42) {
                const leaf = (el.children.length === 0) ? el : (el.querySelector('span') || el);
                leaf.style.setProperty('background-color', p.softBg, 'important');
                leaf.style.setProperty('background-image', 'none', 'important');
                leaf.style.setProperty('color', p.textAccent, 'important');
                leaf.style.setProperty('border', `1px solid ${p.borderSoft}`, 'important');
                leaf.style.setProperty('font-weight', '700', 'important');
                leaf.style.setProperty('opacity', '1', 'important');
                return;
            }

            if (/^(Data\s+Kelas|Data\s+Guru|Data\s+Santri|Lihat\s+Data\s+Santri)$/i.test(raw) && (el.tagName === 'A' || el.tagName === 'BUTTON' || el.closest('a, button'))) {
                const btn = el.closest('a, button') || el;
                btn.style.setProperty('background-color', '#FFFFFF', 'important');
                btn.style.setProperty('background-image', 'none', 'important');
                btn.style.setProperty('color', p.textAccent, 'important');
                btn.style.setProperty('border', `1px solid ${p.borderSoft}`, 'important');
                btn.style.setProperty('font-weight', '700', 'important');
                btn.style.setProperty('opacity', '1', 'important');
                btn.querySelectorAll('*').forEach(ch => {
                    ch.style.setProperty('background', 'transparent', 'important');
                    ch.style.setProperty('color', p.textAccent, 'important');
                    ch.style.setProperty('font-weight', '700', 'important');
                    ch.style.setProperty('opacity', '1', 'important');
                });
                return;
            }

            if (/^\d{1,3}(?:\.\d+)?%$/.test(raw) && el.children.length === 0) {
                el.style.setProperty('background-color', p.primary, 'important');
                el.style.setProperty('color', '#FFFFFF', 'important');
                el.style.setProperty('padding', '3px 7px', 'important');
                el.style.setProperty('border-radius', '6px', 'important');
                el.style.setProperty('font-size', '11px', 'important');
                el.style.setProperty('font-weight', '700', 'important');
                el.style.setProperty('opacity', '1', 'important');
                return;
            }

            // Pastikan teks kecil/deskripsi di area terang tetap jelas terbaca
            if (el.children.length === 0 && !el.closest('[class*="bg-gradient-to-"]')) {
                const col = getComputedStyle(el).color || '';
                const m = col.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/i);
                if (m && parseInt(m[1], 10) > 140 && parseInt(m[2], 10) > 140 && parseInt(m[3], 10) > 140) {
                    el.style.setProperty('color', '#374151', 'important');
                    el.style.setProperty('opacity', '1', 'important');
                }
            }
        });

        // Simetri & keterbacaan khusus halaman Pengaturan Profil Admin
        if (/\/profile\/edit/i.test(window.location.pathname || '')) {
            main.querySelectorAll('div').forEach(card => {
                const txt = card.textContent || '';
                if (/Pratinjau\s+Tema\s+Aktif/i.test(txt) && /Tema\s+Terpilih/i.test(txt) && card.offsetHeight < 440 && card.offsetWidth < 540) {
                    card.id = 'themePreviewCard';
                    card.style.setProperty('background', p.bannerGrad, 'important');
                    card.style.setProperty('border-radius', '18px', 'important');
                    card.querySelectorAll('h1, h2, h3, h4, p, span, div').forEach(node => {
                        if (!node.closest('button, a') && !(node.className || '').includes('rounded-full')) {
                            node.style.setProperty('color', '#FFFFFF', 'important');
                            node.style.setProperty('opacity', '1', 'important');
                        }
                    });
                }
            });

            main.querySelectorAll('div, h1, h2, h3, h4, p, span').forEach(el => {
                if (/^CATATAN\s+TAMPILAN$/i.test((el.textContent || '').trim())) {
                    const noteCard = el.closest('[class*="rounded-2xl"], [class*="rounded-xl"], .bg-white') || el.parentElement;
                    if (noteCard && !/Pratinjau\s+Tema\s+Aktif/i.test(noteCard.textContent || '')) {
                        noteCard.style.setProperty('background', '#FFFFFF', 'important');
                        noteCard.style.setProperty('background-image', 'none', 'important');
                        noteCard.style.setProperty('border-left', `4px solid ${p.primary}`, 'important');
                        noteCard.style.setProperty('border-radius', '16px', 'important');
                        noteCard.querySelectorAll('h1, h2, h3, h4, p, span, div').forEach(c => {
                            if (!(c.className || '').includes('rounded-full')) {
                                c.style.setProperty('background-image', 'none', 'important');
                                c.style.setProperty('color', /^CATATAN\s+TAMPILAN$/i.test((c.textContent || '').trim()) ? '#111827' : '#374151', 'important');
                                c.style.setProperty('opacity', '1', 'important');
                            }
                        });
                    }
                }
            });
        }
    }

    window.SisantriThemeEngine = {
        getPrefs: readPrefs,
        apply: function (partial) {
            const next = Object.assign(readPrefs(), partial || {});
            try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
            } catch (e) {}
            applyCharismaticSymmetricUI(next);
            return next;
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => applyCharismaticSymmetricUI(readPrefs()), { once: true });
    } else {
        applyCharismaticSymmetricUI(readPrefs());
    }

    document.addEventListener('click', function (e) {
        const choice = e.target && e.target.closest ? e.target.closest('#themePaletteOptions .theme-choice') : null;
        if (choice) {
            const clickedKey = (choice.getAttribute('data-theme-key') || '').toLowerCase();
            if (clickedKey && PALETTES[clickedKey]) {
                try {
                    const prev = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
                    prev.theme_color = clickedKey;
                    localStorage.setItem(STORAGE_KEY, JSON.stringify(prev));
                } catch (err) {}
                document.documentElement.setAttribute('data-sisantri-theme', clickedKey);
            }
            setTimeout(() => applyCharismaticSymmetricUI(readPrefs()), 25);
        }
    });
})();
</script>
<script>
(function () {
    const BG_PRESETS = {
        emerald: {
            base: '#F3F8F5',
            glowA: 'rgba(16, 185, 129, 0.14)',
            glowB: 'rgba(6, 95, 70, 0.09)',
            dot: 'rgba(6, 95, 70, 0.08)'
        },
        teal: {
            base: '#F2F9F8',
            glowA: 'rgba(20, 184, 166, 0.14)',
            glowB: 'rgba(17, 94, 89, 0.09)',
            dot: 'rgba(17, 94, 89, 0.08)'
        },
        sky: {
            base: '#F2F6FC',
            glowA: 'rgba(59, 130, 246, 0.14)',
            glowB: 'rgba(30, 58, 138, 0.09)',
            dot: 'rgba(30, 58, 138, 0.08)'
        },
        rose: {
            base: '#FCF4F6',
            glowA: 'rgba(244, 63, 94, 0.13)',
            glowB: 'rgba(136, 19, 55, 0.09)',
            dot: 'rgba(136, 19, 55, 0.08)'
        }
    };

    function getThemeKey() {
        try {
            const raw = localStorage.getItem('sisantri_admin_ui_prefs_v1');
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && parsed.theme_color && BG_PRESETS[parsed.theme_color]) {
                    return parsed.theme_color;
                }
            }
        } catch (e) {}
        const attr = (document.documentElement.getAttribute('data-sisantri-theme') || '').toLowerCase();
        return BG_PRESETS[attr] ? attr : 'emerald';
    }

    function addDecorativeBackdrop() {
        const key = getThemeKey();
        const preset = BG_PRESETS[key] || BG_PRESETS.emerald;

        let styleEl = document.getElementById('sisantri-decorative-backdrop-style');
        if (!styleEl) {
            styleEl = document.createElement('style');
            styleEl.id = 'sisantri-decorative-backdrop-style';
            document.head.appendChild(styleEl);
        }

        styleEl.textContent = `
            body, main {
                position: relative;
                background-color: ${preset.base} !important;
                background-image:
                    radial-gradient(circle at 12% 10%, ${preset.glowA} 0%, transparent 42%),
                    radial-gradient(circle at 88% 18%, ${preset.glowB} 0%, transparent 45%),
                    radial-gradient(${preset.dot} 1px, transparent 1px) !important;
                background-size: 100% 100%, 100% 100%, 22px 22px !important;
                background-position: 0 0, 0 0, 0 0 !important;
                background-attachment: fixed !important;
            }

            /* Jaga area pembungkus besar tetap transparan agar pola & glow belakang terlihat lembut */
            main > div,
            main > div > div:not(.bg-white):not([class*="bg-gradient-to-"]) {
                background-color: transparent !important;
            }

            /* Pastikan kartu konten tetap putih bersih & jelas */
            main .bg-white {
                background-color: #FFFFFF !important;
            }
        `;
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', addDecorativeBackdrop, { once: true });
    } else {
        addDecorativeBackdrop();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(addDecorativeBackdrop, 35);
        }
    });
})();
</script>
<script>
(function () {
    function fixSchedulesCreateReadability() {
        if (!/\/schedules\/create/i.test(window.location.pathname || '')) return;

        const main = document.querySelector('main');
        if (!main) return;

        let styleEl = document.getElementById('sisantri-schedules-create-readability');
        if (!styleEl) {
            styleEl = document.createElement('style');
            styleEl.id = 'sisantri-schedules-create-readability';
            document.head.appendChild(styleEl);
        }

        styleEl.textContent = `
            /* Subjudul & teks di dalam banner hijau Tambah Jadwal Pelajaran */
            main [class*="bg-gradient-to-r"] p,
            main [class*="bg-gradient-to-br"] p {
                color: #FFFFFF !important;
                opacity: 1 !important;
                font-weight: 500 !important;
            }

            /* Label, select, input, dan placeholder pada form jadwal */
            main label {
                color: #111827 !important;
                font-weight: 600 !important;
                opacity: 1 !important;
            }
            main select,
            main input,
            main textarea {
                color: #111827 !important;
                background-color: #FFFFFF !important;
                border-color: #CBD5E1 !important;
                opacity: 1 !important;
                font-weight: 500 !important;
            }
            main select option {
                color: #111827 !important;
                background-color: #FFFFFF !important;
            }
            main input::placeholder,
            main textarea::placeholder {
                color: #4B5563 !important;
                opacity: 1 !important;
            }

            /* Teks panduan & catatan footer di bawah form */
            main .bg-white p,
            main .bg-white li,
            main .bg-white span:not([class*="rounded-full"]) {
                color: #374151 !important;
                opacity: 1 !important;
            }
        `;

        // Paksa elemen teks daun pada banner gradasi agar putih jelas, dan pada kartu putih agar gelap jelas
        main.querySelectorAll('p, span, div, li, label, select, input').forEach(el => {
            if (el.children.length > 0 && !['SELECT', 'INPUT'].includes(el.tagName)) return;
            const raw = (el.textContent || '').trim();
            if (!raw && !['SELECT', 'INPUT'].includes(el.tagName)) return;

            const insideGradBanner = !!el.closest('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]') &&
                !(el.closest('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]').offsetHeight > 320);

            if (insideGradBanner) {
                const bg = getComputedStyle(el).backgroundColor || '';
                const isLightChip = /rgb\(\s*255,\s*255,\s*255\s*\)/i.test(bg);
                if (!isLightChip) {
                    el.style.setProperty('color', '#FFFFFF', 'important');
                    el.style.setProperty('opacity', '1', 'important');
                }
            } else {
                const col = getComputedStyle(el).color || '';
                const m = col.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/i);
                if (!m || (parseInt(m[1], 10) > 120 && parseInt(m[2], 10) > 120 && parseInt(m[3], 10) > 120)) {
                    el.style.setProperty('color', el.tagName === 'LABEL' ? '#111827' : '#374151', 'important');
                    el.style.setProperty('opacity', '1', 'important');
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixSchedulesCreateReadability, { once: true });
    } else {
        fixSchedulesCreateReadability();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixSchedulesCreateReadability, 30);
        }
    });
})();
</script>
<script>
(function () {
    function fixJadwalPelajaranTitleVisibility() {
        const main = document.querySelector('main');
        if (!main) return;

        const rootStyle = getComputedStyle(document.documentElement);
        const primary = rootStyle.getPropertyValue('--theme-primary').trim() || '#065F46';
        const hover = rootStyle.getPropertyValue('--theme-hover').trim() || '#047857';

        main.querySelectorAll('div, section, article').forEach(box => {
            const fullText = box.textContent || '';
            if (/Penyusunan\s+Jadwal/i.test(fullText) && /Jadwal\s+Pelajaran/i.test(fullText) && box.offsetHeight < 340) {
                box.style.setProperty('background', `linear-gradient(135deg, ${primary} 0%, ${hover} 100%)`, 'important');
                box.style.setProperty('background-image', `linear-gradient(135deg, ${primary} 0%, ${hover} 100%)`, 'important');

                box.querySelectorAll('h1, h2, h3, h4, p, span, div').forEach(el => {
                    if (el.closest('a, button')) return;
                    const txt = (el.textContent || '').trim();
                    if (!txt) return;

                    // Badge kecil "Penyusunan Jadwal" tetap bergaya badge halus, sedangkan judul & deskripsi putih jelas
                    if (/^Penyusunan\s+Jadwal$/i.test(txt) && el.children.length === 0) {
                        el.style.setProperty('background-color', 'rgba(255, 255, 255, 0.18)', 'important');
                        el.style.setProperty('color', '#FFFFFF', 'important');
                        el.style.setProperty('border', '1px solid rgba(255, 255, 255, 0.32)', 'important');
                        el.style.setProperty('opacity', '1', 'important');
                        return;
                    }

                    if (el.children.length === 0 || /^Jadwal\s+Pelajaran$/i.test(txt)) {
                        el.style.setProperty('color', '#FFFFFF', 'important');
                        el.style.setProperty('opacity', '1', 'important');
                    }
                });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixJadwalPelajaranTitleVisibility, { once: true });
    } else {
        fixJadwalPelajaranTitleVisibility();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixJadwalPelajaranTitleVisibility, 35);
        }
    });
})();
</script>
<script>
(function () {
    function fixBannerInnerTextsWhite() {
        const main = document.querySelector('main');
        if (!main) return;

        const rootStyle = getComputedStyle(document.documentElement);
        const softBg = rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#ECFDF5';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#065F46';

        let styleEl = document.getElementById('sisantri-banner-white-text-style');
        if (!styleEl) {
            styleEl = document.createElement('style');
            styleEl.id = 'sisantri-banner-white-text-style';
            document.head.appendChild(styleEl);
        }

        styleEl.textContent = `
            main [class*="bg-gradient-to-r"]:not(form):not([data-large-wrapper="1"]),
            main [class*="bg-gradient-to-br"]:not(form):not([data-large-wrapper="1"]) {
                color: #FFFFFF !important;
            }
            main [class*="bg-gradient-to-r"]:not(form):not([data-large-wrapper="1"]) h1,
            main [class*="bg-gradient-to-r"]:not(form):not([data-large-wrapper="1"]) h2,
            main [class*="bg-gradient-to-r"]:not(form):not([data-large-wrapper="1"]) h3,
            main [class*="bg-gradient-to-r"]:not(form):not([data-large-wrapper="1"]) h4,
            main [class*="bg-gradient-to-r"]:not(form):not([data-large-wrapper="1"]) p,
            main [class*="bg-gradient-to-br"]:not(form):not([data-large-wrapper="1"]) h1,
            main [class*="bg-gradient-to-br"]:not(form):not([data-large-wrapper="1"]) h2,
            main [class*="bg-gradient-to-br"]:not(form):not([data-large-wrapper="1"]) h3,
            main [class*="bg-gradient-to-br"]:not(form):not([data-large-wrapper="1"]) h4,
            main [class*="bg-gradient-to-br"]:not(form):not([data-large-wrapper="1"]) p {
                color: #FFFFFF !important;
                opacity: 1 !important;
            }
        `;

        main.querySelectorAll('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]').forEach(banner => {
            if (banner.offsetHeight > 320 || banner.querySelector('form')) {
                banner.setAttribute('data-large-wrapper', '1');
                return;
            }

            banner.querySelectorAll('h1, h2, h3, h4, p, span, div, svg').forEach(el => {
                if (el.closest('a, button')) return;
                const bg = getComputedStyle(el).backgroundColor || '';
                const isLightPill = /rgb\(\s*255,\s*255,\s*255\s*\)/i.test(bg) || bg === softBg;
                if (isLightPill) return;

                el.style.setProperty('color', '#FFFFFF', 'important');
                el.style.setProperty('opacity', '1', 'important');
            });

            banner.querySelectorAll('a, button').forEach(btn => {
                btn.style.setProperty('background-color', '#FFFFFF', 'important');
                btn.style.setProperty('background-image', 'none', 'important');
                btn.style.setProperty('color', textAccent, 'important');
                btn.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                btn.style.setProperty('font-weight', '700', 'important');
                btn.style.setProperty('opacity', '1', 'important');
                btn.querySelectorAll('*').forEach(ch => {
                    ch.style.setProperty('background', 'transparent', 'important');
                    ch.style.setProperty('color', textAccent, 'important');
                    ch.style.setProperty('font-weight', '700', 'important');
                    ch.style.setProperty('opacity', '1', 'important');
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixBannerInnerTextsWhite, { once: true });
    } else {
        fixBannerInnerTextsWhite();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixBannerInnerTextsWhite, 35);
        }
    });
})();
</script>
<script>
(function () {
    const STATUS_STYLES = {
        hadir: { bg: '#DCFCE7', border: '#86EFAC', color: '#065F46' },
        izin:  { bg: '#DBEAFE', border: '#93C5FD', color: '#1E40AF' },
        sakit: { bg: '#FEF3C7', border: '#FCD34D', color: '#92400E' },
        alpa:  { bg: '#FFE4E6', border: '#FDA4AF', color: '#9F1239' }
    };

    function isLightRgb(rgbStr) {
        if (!rgbStr || rgbStr === 'transparent' || rgbStr === 'rgba(0, 0, 0, 0)') return false;
        const m = rgbStr.match(/rgba?\((\d+),\s*(\d+),\s*(\d+)/i);
        if (!m) return false;
        const r = parseInt(m[1], 10);
        const g = parseInt(m[2], 10);
        const b = parseInt(m[3], 10);
        return ((0.299 * r + 0.587 * g + 0.114 * b) / 255) > 0.65;
    }

    function fixBannerRightChipsContrast() {
        const main = document.querySelector('main');
        if (!main) return;

        const rootStyle = getComputedStyle(document.documentElement);
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#065F46';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0';

        main.querySelectorAll('a, button, span, div').forEach(el => {
            if (el.closest('#themePaletteOptions') || el.closest('aside') || el.closest('table tbody')) return;
            const raw = (el.textContent || '').trim();
            if (!raw || raw.length > 32) return;

            const lower = raw.toLowerCase();

            // 1. Chip status kehadiran: Hadir, Izin, Sakit, Alpa
            if (STATUS_STYLES[lower] && el.children.length === 0) {
                const st = STATUS_STYLES[lower];
                el.style.setProperty('background-color', st.bg, 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('border', `1px solid ${st.border}`, 'important');
                el.style.setProperty('color', st.color, 'important');
                el.style.setProperty('font-weight', '700', 'important');
                el.style.setProperty('opacity', '1', 'important');
                return;
            }

            // 2. Chip/tombol navigasi di kanan banner (seperti "Mata Pelajaran", "Data Kelas", "Data Santri", "Data Guru", "Jadwal KBM")
            const inBanner = !!el.closest('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]');
            const isActionOrPill = el.tagName === 'A' || el.tagName === 'BUTTON' || (el.className || '').includes('rounded-full') || (el.className || '').includes('rounded-xl') || (el.className || '').includes('rounded-lg');

            if (inBanner && isActionOrPill && /^(Mata\s+Pelajaran|Data\s+Kelas|Data\s+Santri|Data\s+Guru|Jadwal\s+KBM|Lihat\s+Data\s+Santri|Kembali)$/i.test(raw)) {
                const target = (el.tagName === 'A' || el.tagName === 'BUTTON') ? el : (el.closest('a, button') || el);
                target.style.setProperty('background-color', '#FFFFFF', 'important');
                target.style.setProperty('background-image', 'none', 'important');
                target.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                target.style.setProperty('color', textAccent, 'important');
                target.style.setProperty('font-weight', '700', 'important');
                target.style.setProperty('opacity', '1', 'important');
                target.querySelectorAll('*').forEach(ch => {
                    ch.style.setProperty('background', 'transparent', 'important');
                    ch.style.setProperty('background-image', 'none', 'important');
                    ch.style.setProperty('color', textAccent, 'important');
                    ch.style.setProperty('font-weight', '700', 'important');
                    ch.style.setProperty('opacity', '1', 'important');
                });
                return;
            }

            // 3. Pengaman umum: jika elemen kecil (seperti badge/chip) berlatar terang, paksa teksnya gelap
            if (el.children.length === 0 && el.offsetHeight > 0 && el.offsetHeight <= 48 && el.offsetWidth <= 240) {
                const bg = getComputedStyle(el).backgroundColor || '';
                if (isLightRgb(bg)) {
                    el.style.setProperty('color', textAccent, 'important');
                    el.style.setProperty('font-weight', '700', 'important');
                    el.style.setProperty('opacity', '1', 'important');
                }
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixBannerRightChipsContrast, { once: true });
    } else {
        fixBannerRightChipsContrast();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixBannerRightChipsContrast, 40);
        }
    });
})();
</script>
<script>
(function () {
    function parseRgba(str) {
        if (!str) return null;
        const m = str.match(/rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)(?:\s*,\s*([0-9.]+))?\s*\)/i);
        if (!m) return null;
        return {
            r: parseInt(m[1], 10),
            g: parseInt(m[2], 10),
            b: parseInt(m[3], 10),
            a: m[4] !== undefined ? parseFloat(m[4]) : 1
        };
    }

    function fixBannerPillBadgesContrast() {
        const main = document.querySelector('main');
        if (!main) return;

        const rootStyle = getComputedStyle(document.documentElement);
        const softBg = rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#ECFDF5';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#065F46';

        const bannerSelector = '[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]';

        main.querySelectorAll(`${bannerSelector} span, ${bannerSelector} div, ${bannerSelector} a`).forEach(el => {
            if (el.closest('button') || el.tagName === 'A') return;
            const cls = el.className || '';
            const isPill = cls.includes('rounded-full') || (el.offsetHeight > 0 && el.offsetHeight <= 40 && el.children.length <= 2);
            if (!isPill) return;

            const txt = (el.textContent || '').trim();
            if (!txt || txt.length > 48) return;
            // Jangan sentuh judul utama banner atau chip status yang sudah ditangani khusus
            if (/^(Hadir|Izin|Sakit|Alpa|Mata\s+Pelajaran|Data\s+Kelas|Data\s+Santri|Data\s+Guru|Jadwal\s+KBM)$/i.test(txt)) return;

            const bgStr = getComputedStyle(el).backgroundColor || '';
            const rgba = parseRgba(bgStr);
            const isLightPill = rgba && rgba.a > 0.35 && (((0.299 * rgba.r + 0.587 * rgba.g + 0.114 * rgba.b) / 255) > 0.62);

            if (isLightPill) {
                el.style.setProperty('background-color', softBg, 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                el.style.setProperty('color', textAccent, 'important');
                el.style.setProperty('font-weight', '700', 'important');
                el.style.setProperty('opacity', '1', 'important');
            } else {
                // Pill di atas banner gelap: beri latar lembut bertema agar teks gelap kontras jelas
                el.style.setProperty('background-color', softBg, 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                el.style.setProperty('color', textAccent, 'important');
                el.style.setProperty('font-weight', '700', 'important');
                el.style.setProperty('opacity', '1', 'important');
            }

            el.querySelectorAll('span, div, p, svg, i').forEach(child => {
                child.style.setProperty('color', textAccent, 'important');
                child.style.setProperty('opacity', '1', 'important');
                if (child.tagName === 'SPAN' || child.tagName === 'P') {
                    child.style.setProperty('font-weight', '700', 'important');
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixBannerPillBadgesContrast, { once: true });
    } else {
        fixBannerPillBadgesContrast();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixBannerPillBadgesContrast, 40);
        }
    });
})();
</script>
<script>
(function () {
    function fixSubjectsBannerSubtext() {
        const main = document.querySelector('main');
        if (!main) return;

        const rootStyle = getComputedStyle(document.documentElement);
        const primary = rootStyle.getPropertyValue('--theme-primary').trim() || '#065F46';
        const hover = rootStyle.getPropertyValue('--theme-hover').trim() || '#047857';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#065F46';

        // Cari blok hijau/banner atas yang memuat judul "Mata Pelajaran" dan deskripsi "Kelola daftar kitab..."
        main.querySelectorAll('div, section, header').forEach(box => {
            const txt = box.textContent || '';
            if (/Mata\s+Pelajaran/i.test(txt) && /Kelola\s+daftar\s+kitab/i.test(txt) && box.offsetHeight > 0 && box.offsetHeight < 300) {
                box.style.setProperty('background', `linear-gradient(135deg, ${primary} 0%, ${hover} 100%)`, 'important');
                box.style.setProperty('background-image', `linear-gradient(135deg, ${primary} 0%, ${hover} 100%)`, 'important');
                box.style.setProperty('opacity', '1', 'important');

                box.querySelectorAll('h1, h2, h3, h4, p, span, div').forEach(el => {
                    if (el.closest('a, button')) return;
                    const ownText = (el.textContent || '').trim();
                    if (!ownText) return;

                    if (el.children.length === 0 || /Mata\s+Pelajaran/i.test(ownText) || /Kelola\s+daftar\s+kitab/i.test(ownText)) {
                        el.style.setProperty('color', '#FFFFFF', 'important');
                        el.style.setProperty('opacity', '1', 'important');
                    }
                });

                box.querySelectorAll('a, button').forEach(btn => {
                    btn.style.setProperty('background-color', '#FFFFFF', 'important');
                    btn.style.setProperty('background-image', 'none', 'important');
                    btn.style.setProperty('color', textAccent, 'important');
                    btn.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                    btn.style.setProperty('font-weight', '700', 'important');
                    btn.style.setProperty('opacity', '1', 'important');
                    btn.querySelectorAll('*').forEach(ch => {
                        ch.style.setProperty('background', 'transparent', 'important');
                        ch.style.setProperty('color', textAccent, 'important');
                        ch.style.setProperty('font-weight', '700', 'important');
                        ch.style.setProperty('opacity', '1', 'important');
                    });
                });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixSubjectsBannerSubtext, { once: true });
    } else {
        fixSubjectsBannerSubtext();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixSubjectsBannerSubtext, 35);
        }
    });
})();
</script>
<script>
(function () {
    function fixPanelAkademikPillText() {
        const rootStyle = getComputedStyle(document.documentElement);
        const softBg = rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#D1FAE5';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#6EE7B7';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B';

        document.querySelectorAll('span, div, a, p').forEach(el => {
            const raw = (el.textContent || '').trim();
            if (!/Panel\s+Akademik\s+Pesantren/i.test(raw) || raw.length > 45) return;

            // Tentukan elemen pill terluar yang ukurannya kecil (bukan seluruh banner)
            let pill = el;
            let parent = el.parentElement;
            while (parent && parent !== document.body) {
                const pText = (parent.textContent || '').trim();
                const pRect = parent.getBoundingClientRect();
                if (pText.length <= 45 && pRect.height > 0 && pRect.height <= 46 && pRect.width < 320) {
                    pill = parent;
                    parent = parent.parentElement;
                } else {
                    break;
                }
            }

            pill.style.setProperty('background-color', softBg, 'important');
            pill.style.setProperty('background-image', 'none', 'important');
            pill.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
            pill.style.setProperty('color', textAccent, 'important');
            pill.style.setProperty('opacity', '1', 'important');
            pill.style.setProperty('font-weight', '700', 'important');

            pill.querySelectorAll('*').forEach(child => {
                child.style.setProperty('background', 'transparent', 'important');
                child.style.setProperty('background-image', 'none', 'important');
                child.style.setProperty('color', textAccent, 'important');
                child.style.setProperty('stroke', textAccent, 'important');
                child.style.setProperty('fill', textAccent, 'important');
                child.style.setProperty('opacity', '1', 'important');
                if (child.tagName !== 'SVG' && child.tagName !== 'PATH' && child.tagName !== 'CIRCLE') {
                    child.style.setProperty('font-weight', '700', 'important');
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixPanelAkademikPillText, { once: true });
    } else {
        fixPanelAkademikPillText();
    }

    setTimeout(fixPanelAkademikPillText, 100);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixPanelAkademikPillText, 40);
        }
    });
})();
</script>
<script>
(function () {
    function fixDirektoriSantriPillText() {
        const rootStyle = getComputedStyle(document.documentElement);
        const softBg = rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#D1FAE5';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#6EE7B7';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B';

        document.querySelectorAll('span, div, a, p').forEach(el => {
            const raw = (el.textContent || '').trim();
            if (!/Direktori\s+Santri\s+Pesantren/i.test(raw) || raw.length > 48) return;

            let pill = el;
            let parent = el.parentElement;
            while (parent && parent !== document.body) {
                const pText = (parent.textContent || '').trim();
                const pRect = parent.getBoundingClientRect();
                if (pText.length <= 48 && pRect.height > 0 && pRect.height <= 46 && pRect.width < 340) {
                    pill = parent;
                    parent = parent.parentElement;
                } else {
                    break;
                }
            }

            pill.style.setProperty('background', softBg, 'important');
            pill.style.setProperty('background-color', softBg, 'important');
            pill.style.setProperty('background-image', 'none', 'important');
            pill.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
            pill.style.setProperty('color', textAccent, 'important');
            pill.style.setProperty('opacity', '1', 'important');
            pill.style.setProperty('font-weight', '700', 'important');

            pill.querySelectorAll('*').forEach(child => {
                child.style.setProperty('background', 'transparent', 'important');
                child.style.setProperty('background-color', 'transparent', 'important');
                child.style.setProperty('background-image', 'none', 'important');
                child.style.setProperty('color', textAccent, 'important');
                child.style.setProperty('stroke', textAccent, 'important');
                child.style.setProperty('fill', textAccent, 'important');
                child.style.setProperty('opacity', '1', 'important');
                if (child.tagName !== 'SVG' && child.tagName !== 'PATH' && child.tagName !== 'CIRCLE') {
                    child.style.setProperty('font-weight', '700', 'important');
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixDirektoriSantriPillText, { once: true });
    } else {
        fixDirektoriSantriPillText();
    }

    setTimeout(fixDirektoriSantriPillText, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixDirektoriSantriPillText, 40);
        }
    });
})();
</script>
<script>
(function () {
    function fixAllBannerSubPills() {
        const rootStyle = getComputedStyle(document.documentElement);
        const softBg = rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#D1FAE5';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#6EE7B7';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B';

        const banners = document.querySelectorAll('main [class*="bg-gradient-to-r"], main [class*="bg-gradient-to-br"]');
        banners.forEach(banner => {
            if (banner.offsetHeight > 320 || banner.querySelector('form')) return;

            banner.querySelectorAll('span, div, p').forEach(el => {
                if (el.closest('a, button')) return;
                const txt = (el.textContent || '').trim();
                if (!txt || txt.length > 45) return;

                const cls = el.className || '';
                const rect = el.getBoundingClientRect();
                const looksLikePill = cls.includes('rounded-full') || (rect.height > 0 && rect.height <= 42 && rect.width > 40 && rect.width <= 320 && el.children.length <= 2);
                const isKnownSubPill = /^(Pengajar\s+Pesantren|Direktori\s+Santri\s+Pesantren|Panel\s+Akademik\s+Pesantren|Data\s+Kelas|Mata\s+Pelajaran|Jadwal\s+Pelajaran|Rekap\s+Absensi|Penyusunan\s+Jadwal|Panduan\s+Pengisian)$/i.test(txt);

                if (!looksLikePill && !isKnownSubPill) return;

                el.style.setProperty('background', softBg, 'important');
                el.style.setProperty('background-color', softBg, 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                el.style.setProperty('color', textAccent, 'important');
                el.style.setProperty('font-weight', '700', 'important');
                el.style.setProperty('opacity', '1', 'important');

                el.querySelectorAll('*').forEach(child => {
                    child.style.setProperty('background', 'transparent', 'important');
                    child.style.setProperty('background-color', 'transparent', 'important');
                    child.style.setProperty('background-image', 'none', 'important');
                    child.style.setProperty('color', textAccent, 'important');
                    child.style.setProperty('stroke', textAccent, 'important');
                    child.style.setProperty('fill', textAccent, 'important');
                    child.style.setProperty('opacity', '1', 'important');
                    if (child.tagName !== 'SVG' && child.tagName !== 'PATH' && child.tagName !== 'CIRCLE') {
                        child.style.setProperty('font-weight', '700', 'important');
                    }
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixAllBannerSubPills, { once: true });
    } else {
        fixAllBannerSubPills();
    }

    setTimeout(fixAllBannerSubPills, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixAllBannerSubPills, 40);
        }
    });
})();
</script>
<script>
(function () {
    function fixJadwalBannerDescriptionBox() {
        const banners = document.querySelectorAll('main [class*="bg-gradient-to-r"], main [class*="bg-gradient-to-br"]');
        banners.forEach(banner => {
            if (banner.offsetHeight > 320 || banner.querySelector('form')) return;

            banner.querySelectorAll('p, span, div').forEach(el => {
                if (el.closest('a, button')) return;
                const txt = (el.textContent || '').trim();
                if (!txt) return;

                // Biarkan pill pendek (seperti "Agenda KBM") tetap berupa pill
                const isAgendaPill = /^Agenda\s+KBM$/i.test(txt) && txt.length <= 24;
                if (isAgendaPill) return;

                // Kalimat deskripsi/subjudul di dalam banner harus berupa teks polos putih tanpa kotak latar
                if (/Atur\s+hari,\s*jam\s+mengajar/i.test(txt) || (el.tagName === 'P' && txt.length > 24)) {
                    el.style.setProperty('background', 'transparent', 'important');
                    el.style.setProperty('background-color', 'transparent', 'important');
                    el.style.setProperty('background-image', 'none', 'important');
                    el.style.setProperty('border', 'none', 'important');
                    el.style.setProperty('box-shadow', 'none', 'important');
                    el.style.setProperty('padding', '0', 'important');
                    el.style.setProperty('color', '#FFFFFF', 'important');
                    el.style.setProperty('font-weight', '400', 'important');
                    el.style.setProperty('opacity', '0.95', 'important');

                    el.querySelectorAll('*').forEach(ch => {
                        ch.style.setProperty('background', 'transparent', 'important');
                        ch.style.setProperty('background-color', 'transparent', 'important');
                        ch.style.setProperty('background-image', 'none', 'important');
                        ch.style.setProperty('border', 'none', 'important');
                        ch.style.setProperty('box-shadow', 'none', 'important');
                        ch.style.setProperty('padding', '0', 'important');
                        ch.style.setProperty('color', '#FFFFFF', 'important');
                        ch.style.setProperty('opacity', '0.95', 'important');
                    });
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixJadwalBannerDescriptionBox, { once: true });
    } else {
        fixJadwalBannerDescriptionBox();
    }

    setTimeout(fixJadwalBannerDescriptionBox, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixJadwalBannerDescriptionBox, 40);
        }
    });
})();
</script>
<script>
(function () {
    const PILL_PALETTES = {
        emerald: { bg: '#ECFDF5', text: '#064E3B', border: 'rgba(209, 250, 229, 0.85)' },
        teal:    { bg: '#F0FDFA', text: '#134E4A', border: 'rgba(204, 251, 241, 0.85)' },
        sky:     { bg: '#F0F9FF', text: '#0C4A6E', border: 'rgba(224, 242, 254, 0.85)' },
        rose:    { bg: '#FFF1F2', text: '#881337', border: 'rgba(255, 228, 230, 0.85)' }
    };

    function getActiveKey() {
        const attr = (document.documentElement.getAttribute('data-sisantri-theme') || '').toLowerCase().trim();
        if (PILL_PALETTES[attr]) return attr;
        try {
            const raw = localStorage.getItem('sisantri_admin_ui_prefs_v1');
            if (raw) {
                const p = JSON.parse(raw);
                if (p && p.theme_color && PILL_PALETTES[p.theme_color]) return p.theme_color;
            }
        } catch (e) {}
        return 'emerald';
    }

    function matchRombonganBelajarPillStyle() {
        const key = getActiveKey();
        const pal = PILL_PALETTES[key] || PILL_PALETTES.emerald;

        const banners = document.querySelectorAll('main [class*="bg-gradient-to-r"], main [class*="bg-gradient-to-br"]');
        banners.forEach(banner => {
            if (banner.offsetHeight > 320 || banner.querySelector('form')) return;

            banner.querySelectorAll('span, div, p').forEach(el => {
                if (el.closest('a, button')) return;
                const txt = (el.textContent || '').trim();
                if (!txt || txt.length > 48) return;

                // Lewati chip status kehadiran dan tombol aksi
                if (/^(Hadir|Izin|Sakit|Alpa|Data\s+Kelas|Data\s+Guru|Data\s+Santri|Mata\s+Pelajaran|Jadwal\s+KBM)$/i.test(txt)) return;

                const cls = el.className || '';
                const rect = el.getBoundingClientRect();
                const isBannerBadge = cls.includes('rounded-full') ||
                    /^(Manajemen\s+Rombongan\s+Belajar|Pengajar\s+Pesantren|Direktori\s+Santri\s+Pesantren|Panel\s+Akademik\s+Pesantren|Penyusunan\s+Jadwal|Panduan\s+Pengisian)$/i.test(txt) ||
                    (rect.height > 0 && rect.height <= 38 && rect.width > 50 && rect.width <= 320 && el.children.length <= 2 && !el.querySelector('h1, h2, h3, p'));

                if (!isBannerBadge) return;

                el.style.setProperty('display', 'inline-flex', 'important');
                el.style.setProperty('align-items', 'center', 'important');
                el.style.setProperty('gap', '6px', 'important');
                el.style.setProperty('background', pal.bg, 'important');
                el.style.setProperty('background-color', pal.bg, 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('color', pal.text, 'important');
                el.style.setProperty('border', `1px solid ${pal.border}`, 'important');
                el.style.setProperty('border-radius', '9999px', 'important');
                el.style.setProperty('padding', '4px 12px', 'important');
                el.style.setProperty('font-size', '12px', 'important');
                el.style.setProperty('font-weight', '600', 'important');
                el.style.setProperty('line-height', '1.25', 'important');
                el.style.setProperty('opacity', '1', 'important');
                el.style.setProperty('box-shadow', '0 1px 3px rgba(15, 23, 42, 0.08)', 'important');

                el.querySelectorAll('*').forEach(child => {
                    child.style.setProperty('background', 'transparent', 'important');
                    child.style.setProperty('background-color', 'transparent', 'important');
                    child.style.setProperty('background-image', 'none', 'important');
                    child.style.setProperty('color', pal.text, 'important');
                    child.style.setProperty('stroke', pal.text, 'important');
                    child.style.setProperty('fill', pal.text, 'important');
                    child.style.setProperty('opacity', '1', 'important');
                    if (child.tagName !== 'SVG' && child.tagName !== 'PATH' && child.tagName !== 'CIRCLE') {
                        child.style.setProperty('font-weight', '600', 'important');
                    }
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', matchRombonganBelajarPillStyle, { once: true });
    } else {
        matchRombonganBelajarPillStyle();
    }

    setTimeout(matchRombonganBelajarPillStyle, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(matchRombonganBelajarPillStyle, 40);
        }
    });
})();
</script>
<script>
(function () {
    function fixBannerInnerBlockPatch() {
        const main = document.querySelector('main');
        if (!main) return;

        const rootStyle = getComputedStyle(document.documentElement);
        const primary = rootStyle.getPropertyValue('--theme-primary').trim() || '#065F46';
        const hover = rootStyle.getPropertyValue('--theme-hover').trim() || '#047857';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#065F46';

        const bannerGrad = `linear-gradient(135deg, ${primary} 0%, ${hover} 100%)`;

        main.querySelectorAll('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]').forEach(banner => {
            if (banner.offsetHeight > 320 || banner.querySelector('form')) return;

            // Pastikan hanya banner utama yang memakai gradasi tema
            banner.style.setProperty('background', bannerGrad, 'important');
            banner.style.setProperty('background-image', bannerGrad, 'important');

            // Bersihkan kotak/blok pembungkus di dalam banner agar tidak membentuk persegi panjang terpotong
            banner.querySelectorAll('div, h1, h2, h3, h4, p').forEach(node => {
                if (node === banner || node.closest('a, button')) return;
                const cls = node.className || '';
                const txt = (node.textContent || '').trim();
                const isPill = cls.includes('rounded-full') ||
                    /^(Kurikulum\s+Akademik|Manajemen\s+Rombongan\s+Belajar|Pengajar\s+Pesantren|Direktori\s+Santri\s+Pesantren|Panel\s+Akademik\s+Pesantren|Penyusunan\s+Jadwal|Panduan\s+Pengisian)$/i.test(txt);

                if (isPill || node.querySelector('[class*="rounded-full"], .rounded-full')) return;

                node.style.setProperty('background', 'transparent', 'important');
                node.style.setProperty('background-color', 'transparent', 'important');
                node.style.setProperty('background-image', 'none', 'important');
                node.style.setProperty('box-shadow', 'none', 'important');
                node.style.setProperty('border', 'none', 'important');

                if (node.children.length === 0 || /^(H1|H2|H3|H4|P)$/.test(node.tagName)) {
                    node.style.setProperty('color', '#FFFFFF', 'important');
                    node.style.setProperty('opacity', '1', 'important');
                }
            });

            // Tombol aksi di kanan banner tetap putih bersih dengan teks kontras
            banner.querySelectorAll('a, button').forEach(btn => {
                btn.style.setProperty('background-color', '#FFFFFF', 'important');
                btn.style.setProperty('background-image', 'none', 'important');
                btn.style.setProperty('color', textAccent, 'important');
                btn.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                btn.style.setProperty('font-weight', '700', 'important');
                btn.style.setProperty('opacity', '1', 'important');
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixBannerInnerBlockPatch, { once: true });
    } else {
        fixBannerInnerBlockPatch();
    }

    setTimeout(fixBannerInnerBlockPatch, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixBannerInnerBlockPatch, 40);
        }
    });
})();
</script>
<script>
(function () {
    function unwrapDashboardMetaTextFromPill() {
        const banners = document.querySelectorAll('main [class*="bg-gradient-to-r"], main [class*="bg-gradient-to-br"]');
        banners.forEach(banner => {
            if (banner.offsetHeight > 320 || banner.querySelector('form')) return;

            banner.querySelectorAll('span, div, p').forEach(el => {
                if (el.closest('a, button')) return;
                const txt = (el.textContent || '').trim();
                if (!txt || txt.length > 70) return;

                // Jangan sentuh pill "Panel Akademik Pesantren" maupun pill badge sejenis
                if (/Panel\s+Akademik\s+Pesantren/i.test(txt)) return;

                const isDateOrSummary =
                    /^(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday|Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Minggu),\s+\d{1,2}\s+[A-Za-z]+\s+\d{4}$/i.test(txt) ||
                    /\b\d+\s+Kelas\b/i.test(txt) ||
                    /\b\d+\s+Jadwal\b/i.test(txt);

                if (!isDateOrSummary) return;

                el.style.setProperty('background', 'transparent', 'important');
                el.style.setProperty('background-color', 'transparent', 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('border', 'none', 'important');
                el.style.setProperty('box-shadow', 'none', 'important');
                el.style.setProperty('padding', '0', 'important');
                el.style.setProperty('color', '#FFFFFF', 'important');
                el.style.setProperty('opacity', '1', 'important');

                el.querySelectorAll('*').forEach(child => {
                    if (child.tagName === 'SVG' || child.tagName === 'PATH' || child.tagName === 'CIRCLE') {
                        child.style.setProperty('background', 'transparent', 'important');
                        child.style.setProperty('color', '#FFFFFF', 'important');
                        child.style.setProperty('stroke', '#FFFFFF', 'important');
                        child.style.setProperty('opacity', '1', 'important');
                        return;
                    }
                    child.style.setProperty('background', 'transparent', 'important');
                    child.style.setProperty('background-color', 'transparent', 'important');
                    child.style.setProperty('background-image', 'none', 'important');
                    child.style.setProperty('border', 'none', 'important');
                    child.style.setProperty('box-shadow', 'none', 'important');
                    child.style.setProperty('padding', '0', 'important');
                    child.style.setProperty('color', '#FFFFFF', 'important');
                    child.style.setProperty('opacity', '1', 'important');
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', unwrapDashboardMetaTextFromPill, { once: true });
    } else {
        unwrapDashboardMetaTextFromPill();
    }

    setTimeout(unwrapDashboardMetaTextFromPill, 140);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(unwrapDashboardMetaTextFromPill, 50);
        }
    });
})();
</script>
<script>
(function () {
    const PROFILE_THEMES = {
        emerald: {
            primary: '#065F46',
            hover: '#047857',
            softBg: '#ECFDF5',
            borderSoft: '#A7F3D0',
            textAccent: '#064E3B',
            grad: 'linear-gradient(135deg, #064E3B 0%, #065F46 55%, #047857 100%)'
        },
        teal: {
            primary: '#0F766E',
            hover: '#115E59',
            softBg: '#F0FDFA',
            borderSoft: '#99F6E4',
            textAccent: '#134E4A',
            grad: 'linear-gradient(135deg, #134E4A 0%, #0F766E 55%, #115E59 100%)'
        },
        sky: {
            primary: '#0369A1',
            hover: '#1D4ED8',
            softBg: '#F0F9FF',
            borderSoft: '#BAE6FD',
            textAccent: '#0C4A6E',
            grad: 'linear-gradient(135deg, #1E3A8A 0%, #0369A1 55%, #0284C7 100%)'
        },
        rose: {
            primary: '#BE123C',
            hover: '#9F1239',
            softBg: '#FFF1F2',
            borderSoft: '#FECDD3',
            textAccent: '#881337',
            grad: 'linear-gradient(135deg, #881337 0%, #BE123C 55%, #E11D48 100%)'
        }
    };

    function getActiveProfileTheme() {
        const attr = (document.documentElement.getAttribute('data-sisantri-theme') || '').toLowerCase().trim();
        if (PROFILE_THEMES[attr]) return attr;
        try {
            const raw = localStorage.getItem('sisantri_admin_ui_prefs_v1');
            if (raw) {
                const p = JSON.parse(raw);
                if (p && p.theme_color && PROFILE_THEMES[p.theme_color]) return p.theme_color;
            }
        } catch (e) {}
        return 'emerald';
    }

    function /* disabled-profile-patch */ null {
        if (!/\/profile\/edit/i.test(window.location.pathname || '')) return;
        const main = document.querySelector('main');
        if (!main) return;

        const key = getActiveProfileTheme();
        const t = PROFILE_THEMES[key] || PROFILE_THEMES.emerald;

        // Cari elemen paling kecil (daun) yang memuat "Pratinjau Tema Aktif"
        let headerBadge = null;
        main.querySelectorAll('span, div, p, h2, h3, h4').forEach(el => {
            if (headerBadge) return;
            const txt = (el.textContent || '').trim();
            if (/^Pratinjau\s+Tema\s+Aktif$/i.test(txt) && el.children.length === 0) {
                headerBadge = el;
            }
        });

        // Temukan kartu pratinjau yang memuat "Tema Terpilih" dan "Client", tapi BUKAN pembungkus yang memuat "CATATAN TAMPILAN"
        let previewCard = null;
        if (headerBadge) {
            let cur = headerBadge.parentElement;
            while (cur && cur !== main) {
                const full = cur.textContent || '';
                const hasPreviewMeta = /Tema\s+Terpilih/i.test(full) && /Client/i.test(full);
                const containsNote = /CATATAN\s+TAMPILAN/i.test(full);
                if (hasPreviewMeta && !containsNote) {
                    previewCard = cur;
                    break;
                }
                cur = cur.parentElement;
            }
        }

        if (previewCard) {
            previewCard.id = 'themePreviewCard';
            previewCard.style.setProperty('width', '100%', 'important');
            previewCard.style.setProperty('position', 'relative', 'important');
            previewCard.style.setProperty('z-index', '1', 'important');
            previewCard.style.setProperty('background', t.grad, 'important');
            previewCard.style.setProperty('background-image', t.grad, 'important');
            previewCard.style.setProperty('border', 'none', 'important');
            previewCard.style.setProperty('border-radius', '20px', 'important');
            previewCard.style.setProperty('padding', '22px', 'important');
            previewCard.style.setProperty('margin-bottom', '16px', 'important');
            previewCard.style.setProperty('box-shadow', '0 14px 28px -12px rgba(15, 23, 42, 0.24)', 'important');

            // Reset semua elemen di dalam previewCard agar tidak ada kotak putih/pil liar
            previewCard.querySelectorAll('*').forEach(node => {
                if (node === headerBadge) return;
                node.style.setProperty('background', 'transparent', 'important');
                node.style.setProperty('background-color', 'transparent', 'important');
                node.style.setProperty('background-image', 'none', 'important');
                node.style.setProperty('border', 'none', 'important');
                node.style.setProperty('box-shadow', 'none', 'important');
                node.style.setProperty('color', '#FFFFFF', 'important');
                node.style.setProperty('opacity', '1', 'important');
            });

            if (headerBadge) {
                headerBadge.style.setProperty('display', 'inline-flex', 'important');
                headerBadge.style.setProperty('align-items', 'center', 'important');
                headerBadge.style.setProperty('background', t.softBg, 'important');
                headerBadge.style.setProperty('background-color', t.softBg, 'important');
                headerBadge.style.setProperty('color', t.textAccent, 'important');
                headerBadge.style.setProperty('border', `1px solid ${t.borderSoft}`, 'important');
                headerBadge.style.setProperty('border-radius', '9999px', 'important');
                headerBadge.style.setProperty('padding', '4px 12px', 'important');
                headerBadge.style.setProperty('font-size', '11px', 'important');
                headerBadge.style.setProperty('font-weight', '700', 'important');
                headerBadge.style.setProperty('margin-bottom', '14px', 'important');
                headerBadge.style.setProperty('opacity', '1', 'important');
            }

            // Rapikan baris pasangan metadata (Tema Terpilih / EMERALD dan Client / al-hikmah) agar simetris kiri-kanan
            previewCard.querySelectorAll('div, p, li').forEach(row => {
                const txt = (row.textContent || '').trim();
                const isThemeRow = /^Tema\s+Terpilih/i.test(txt) && txt.length < 40 && row.children.length >= 2;
                const isClientRow = /^Client/i.test(txt) && txt.length < 40 && row.children.length >= 2;
                if (isThemeRow || isClientRow) {
                    row.style.setProperty('display', 'flex', 'important');
                    row.style.setProperty('align-items', 'center', 'important');
                    row.style.setProperty('justify-content', 'space-between', 'important');
                    row.style.setProperty('gap', '12px', 'important');
                    row.style.setProperty('padding', '10px 0', 'important');
                    row.style.setProperty('margin', '0', 'important');
                    row.style.setProperty('border-top', '1px solid rgba(255, 255, 255, 0.16)', 'important');
                }
            });
        }

        // Rapikan kartu CATATAN TAMPILAN secara terpisah di bawahnya agar tidak tumpang tindih
        let noteHeading = null;
        main.querySelectorAll('span, div, p, h2, h3, h4').forEach(el => {
            if (noteHeading) return;
            if (/^CATATAN\s+TAMPILAN$/i.test((el.textContent || '').trim()) && el.children.length === 0) {
                noteHeading = el;
            }
        });

        if (noteHeading) {
            let noteCard = noteHeading.parentElement;
            while (noteCard && noteCard !== main) {
                const tNote = noteCard.textContent || '';
                if (!/Pratinjau\s+Tema\s+Aktif/i.test(tNote) && noteCard.offsetHeight > 70 && noteCard.offsetHeight < 360) {
                    break;
                }
                noteCard = noteCard.parentElement;
            }

            if (noteCard && noteCard !== main && !/Pratinjau\s+Tema\s+Aktif/i.test(noteCard.textContent || '')) {
                noteCard.style.setProperty('width', '100%', 'important');
                noteCard.style.setProperty('position', 'relative', 'important');
                noteCard.style.setProperty('z-index', '2', 'important');
                noteCard.style.setProperty('background', '#FFFFFF', 'important');
                noteCard.style.setProperty('background-color', '#FFFFFF', 'important');
                noteCard.style.setProperty('background-image', 'none', 'important');
                noteCard.style.setProperty('border', '1px solid #E5E7EB', 'important');
                noteCard.style.setProperty('border-left', `4px solid ${t.primary}`, 'important');
                noteCard.style.setProperty('border-radius', '18px', 'important');
                noteCard.style.setProperty('padding', '20px 22px', 'important');
                noteCard.style.setProperty('box-shadow', '0 8px 22px -12px rgba(15, 23, 42, 0.12)', 'important');

                noteHeading.style.setProperty('color', t.textAccent, 'important');
                noteHeading.style.setProperty('font-weight', '700', 'important');
                noteHeading.style.setProperty('letter-spacing', '0.05em', 'important');
                noteHeading.style.setProperty('margin-bottom', '8px', 'important');
                noteHeading.style.setProperty('opacity', '1', 'important');

                noteCard.querySelectorAll('p, span, div').forEach(child => {
                    if (child === noteHeading) return;
                    child.style.setProperty('background', 'transparent', 'important');
                    child.style.setProperty('background-image', 'none', 'important');
                    if (child.children.length === 0) {
                        child.style.setProperty('color', '#374151', 'important');
                        child.style.setProperty('opacity', '1', 'important');
                    }
                });
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', polishProfileRightColumnCards, { once: true });
    } else {
        /* disabled-profile-patch */ null;
    }

    setTimeout(polishProfileRightColumnCards, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(polishProfileRightColumnCards, 45);
        }
    });
})();
</script>
<script>
(function () {
    const UI_THEMES = {
        emerald: {
            primary: '#065F46',
            hover: '#047857',
            softBg: '#ECFDF5',
            softerBg: '#F4F9F6',
            borderSoft: '#A7F3D0',
            textAccent: '#064E3B',
            grad: 'linear-gradient(135deg, #064E3B 0%, #065F46 55%, #047857 100%)',
            glowA: 'rgba(16, 185, 129, 0.13)',
            glowB: 'rgba(6, 95, 70, 0.08)',
            dot: 'rgba(6, 95, 70, 0.07)'
        },
        teal: {
            primary: '#0F766E',
            hover: '#115E59',
            softBg: '#F0FDFA',
            softerBg: '#F3F9F8',
            borderSoft: '#99F6E4',
            textAccent: '#134E4A',
            grad: 'linear-gradient(135deg, #134E4A 0%, #0F766E 55%, #115E59 100%)',
            glowA: 'rgba(20, 184, 166, 0.13)',
            glowB: 'rgba(19, 78, 74, 0.08)',
            dot: 'rgba(15, 118, 110, 0.07)'
        },
        sky: {
            primary: '#0369A1',
            hover: '#1D4ED8',
            softBg: '#F0F9FF',
            softerBg: '#F4F7FB',
            borderSoft: '#BAE6FD',
            textAccent: '#0C4A6E',
            grad: 'linear-gradient(135deg, #1E3A8A 0%, #0369A1 55%, #0284C7 100%)',
            glowA: 'rgba(14, 165, 233, 0.13)',
            glowB: 'rgba(30, 58, 138, 0.08)',
            dot: 'rgba(3, 105, 161, 0.07)'
        },
        rose: {
            primary: '#BE123C',
            hover: '#9F1239',
            softBg: '#FFF1F2',
            softerBg: '#FCF5F6',
            borderSoft: '#FECDD3',
            textAccent: '#881337',
            grad: 'linear-gradient(135deg, #881337 0%, #BE123C 55%, #E11D48 100%)',
            glowA: 'rgba(244, 63, 94, 0.13)',
            glowB: 'rgba(136, 19, 55, 0.08)',
            dot: 'rgba(190, 18, 60, 0.07)'
        }
    };

    function getCurrentTheme() {
        const attr = (document.documentElement.getAttribute('data-sisantri-theme') || '').toLowerCase().trim();
        if (UI_THEMES[attr]) return attr;
        try {
            const raw = localStorage.getItem('sisantri_admin_ui_prefs_v1');
            if (raw) {
                const p = JSON.parse(raw);
                if (p && p.theme_color && UI_THEMES[p.theme_color]) return p.theme_color;
            }
        } catch (e) {}
        return 'emerald';
    }

    function /* disabled-profile-patch */ null {
        const main = document.querySelector('main');
        if (!main) return;

        const key = getCurrentTheme();
        const t = UI_THEMES[key] || UI_THEMES.emerald;

        let styleEl = document.getElementById('sisantri-refined-elegant-style');
        if (!styleEl) {
            styleEl = document.createElement('style');
            styleEl.id = 'sisantri-refined-elegant-style';
            document.head.appendChild(styleEl);
        }

        styleEl.textContent = `
            body, main {
                background-color: ${t.softerBg} !important;
                background-image:
                    radial-gradient(circle at 12% 10%, ${t.glowA} 0%, transparent 42%),
                    radial-gradient(circle at 88% 18%, ${t.glowB} 0%, transparent 45%),
                    radial-gradient(${t.dot} 1px, transparent 1px) !important;
                background-size: 100% 100%, 100% 100%, 22px 22px !important;
                background-attachment: fixed !important;
            }

            /* Simetri & keanggunan kartu konten */
            main .bg-white {
                border-radius: 18px !important;
                border: 1px solid rgba(15, 23, 42, 0.07) !important;
                box-shadow: 0 8px 24px -12px rgba(15, 23, 42, 0.08), 0 2px 6px rgba(15, 23, 42, 0.03) !important;
            }
            main .grid {
                align-items: start;
            }

            /* Banner gradasi menyatu mulus & berwibawa */
            main [class*="bg-gradient-to-r"]:not([data-large-box="1"]),
            main [class*="bg-gradient-to-br"]:not([data-large-box="1"]) {
                background: ${t.grad} !important;
                background-image: ${t.grad} !important;
                border-radius: 20px !important;
                box-shadow: 0 12px 28px -12px rgba(15, 23, 42, 0.22) !important;
            }

            /* Tombol submit & kontrol input simetris */
            main button[type="submit"] {
                background: ${t.grad} !important;
                color: #FFFFFF !important;
                border-radius: 11px !important;
                font-weight: 600 !important;
            }
            main input, main select, main textarea {
                border-radius: 11px !important;
                border-color: #CBD5E1 !important;
                color: #111827 !important;
                background-color: #FFFFFF !important;
                opacity: 1 !important;
            }
            main input:focus, main select:focus, main textarea:focus {
                border-color: ${t.primary} !important;
                box-shadow: 0 0 0 3px ${t.softBg} !important;
            }
        `;

        // Pastikan wadah pembungkus besar tidak mendapat latar gradasi penuh
        main.querySelectorAll('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]').forEach(el => {
            if (el.offsetHeight > 320 || el.querySelector('form')) {
                el.setAttribute('data-large-box', '1');
                el.style.setProperty('background', 'transparent', 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('box-shadow', 'none', 'important');
            }
        });

        // Samakan pill badge utama di banner seperti gaya "Manajemen Rombongan Belajar"
        main.querySelectorAll('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]').forEach(banner => {
            if (banner.getAttribute('data-large-box') === '1') return;

            banner.querySelectorAll('span, div, p').forEach(el => {
                if (el.closest('a, button')) return;
                const txt = (el.textContent || '').trim();
                if (!txt || txt.length > 48) return;
                if (/^(Hadir|Izin|Sakit|Alpa|Data\s+Kelas|Data\s+Guru|Data\s+Santri|Mata\s+Pelajaran|Jadwal\s+KBM)$/i.test(txt)) return;
                if (/^(Monday|Tuesday|Wednesday|Thursday|Friday|Saturday|Sunday|Senin|Selasa|Rabu|Kamis|Jumat|Sabtu|Minggu),\s+\d{1,2}\s+[A-Za-z]+\s+\d{4}$/i.test(txt) || /\b\d+\s+(Kelas|Jadwal)\b/i.test(txt)) return;

                const cls = el.className || '';
                const rect = el.getBoundingClientRect();
                const isBadge = cls.includes('rounded-full') ||
                    /^(Manajemen\s+Rombongan\s+Belajar|Kurikulum\s+Akademik|Pengajar\s+Pesantren|Direktori\s+Santri\s+Pesantren|Panel\s+Akademik\s+Pesantren|Penyusunan\s+Jadwal|Panduan\s+Pengisian)$/i.test(txt) ||
                    (rect.height > 0 && rect.height <= 38 && rect.width > 50 && rect.width <= 320 && el.children.length <= 2 && !el.querySelector('h1, h2, h3, p'));

                if (!isBadge) return;

                el.style.setProperty('display', 'inline-flex', 'important');
                el.style.setProperty('align-items', 'center', 'important');
                el.style.setProperty('gap', '6px', 'important');
                el.style.setProperty('background', t.softBg, 'important');
                el.style.setProperty('background-color', t.softBg, 'important');
                el.style.setProperty('background-image', 'none', 'important');
                el.style.setProperty('color', t.textAccent, 'important');
                el.style.setProperty('border', `1px solid ${t.borderSoft}`, 'important');
                el.style.setProperty('border-radius', '9999px', 'important');
                el.style.setProperty('padding', '4px 12px', 'important');
                el.style.setProperty('font-size', '12px', 'important');
                el.style.setProperty('font-weight', '600', 'important');
                el.style.setProperty('opacity', '1', 'important');

                el.querySelectorAll('*').forEach(child => {
                    child.style.setProperty('background', 'transparent', 'important');
                    child.style.setProperty('background-image', 'none', 'important');
                    child.style.setProperty('color', t.textAccent, 'important');
                    child.style.setProperty('stroke', t.textAccent, 'important');
                    child.style.setProperty('fill', t.textAccent, 'important');
                    child.style.setProperty('opacity', '1', 'important');
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', refineSymmetricalElegantUI, { once: true });
    } else {
        /* disabled-profile-patch */ null;
    }

    setTimeout(refineSymmetricalElegantUI, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(refineSymmetricalElegantUI, 45);
        }
    });
})();
</script>
<script>
(function () {
    function fixBannerRightSantriButtonAndSideText() {
        const main = document.querySelector('main');
        if (!main) return;

        const rootStyle = getComputedStyle(document.documentElement);
        const softBg = rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#ECFDF5';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B';

        const banners = main.querySelectorAll('[class*="bg-gradient-to-r"], [class*="bg-gradient-to-br"]');
        banners.forEach(banner => {
            if (banner.offsetHeight > 320 || banner.querySelector('form')) return;

            // 1. Pastikan tombol/kolom "Lihat Data Santri" jelas terbaca
            banner.querySelectorAll('a, button').forEach(btn => {
                const txt = (btn.textContent || '').trim();
                if (/Lihat\s+Data\s+Santri/i.test(txt)) {
                    btn.style.setProperty('display', 'inline-flex', 'important');
                    btn.style.setProperty('align-items', 'center', 'important');
                    btn.style.setProperty('gap', '8px', 'important');
                    btn.style.setProperty('background-color', '#FFFFFF', 'important');
                    btn.style.setProperty('background-image', 'none', 'important');
                    btn.style.setProperty('color', textAccent, 'important');
                    btn.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                    btn.style.setProperty('border-radius', '12px', 'important');
                    btn.style.setProperty('padding', '8px 14px', 'important');
                    btn.style.setProperty('font-weight', '700', 'important');
                    btn.style.setProperty('opacity', '1', 'important');
                    btn.style.setProperty('box-shadow', '0 4px 12px rgba(15, 23, 42, 0.14)', 'important');

                    btn.querySelectorAll('*').forEach(ch => {
                        ch.style.setProperty('background', 'transparent', 'important');
                        ch.style.setProperty('background-image', 'none', 'important');
                        ch.style.setProperty('color', textAccent, 'important');
                        ch.style.setProperty('stroke', textAccent, 'important');
                        ch.style.setProperty('opacity', '1', 'important');
                    });
                }
            });

            // 2. Pastikan teks di sebelah kanan / samping kolom "Lihat Data Santri" di dalam banner tetap putih jelas
            banner.querySelectorAll('span, p, div, small').forEach(el => {
                if (el.closest('a, button')) return;
                const txt = (el.textContent || '').trim();
                if (!txt) return;

                // Jangan sentuh pill badge "Panel Akademik Pesantren" atau tanggal/kelas yang sudah diatur
                if (/Panel\s+Akademik\s+Pesantren/i.test(txt)) return;

                const rect = el.getBoundingClientRect();
                const bannerRect = banner.getBoundingClientRect();
                const isRightSide = rect.left > (bannerRect.left + bannerRect.width * 0.5);

                if (isRightSide && el.children.length === 0) {
                    el.style.setProperty('color', '#FFFFFF', 'important');
                    el.style.setProperty('opacity', '1', 'important');
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixBannerRightSantriButtonAndSideText, { once: true });
    } else {
        fixBannerRightSantriButtonAndSideText();
    }

    setTimeout(fixBannerRightSantriButtonAndSideText, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixBannerRightSantriButtonAndSideText, 45);
        }
    });
})();
</script>
<script>
(function () {
    function fixEntriAbsensiHarianButton() {
    const parts = window.location.pathname.split('/').filter(Boolean);
    const clientIdx = parts.indexOf('client');
    const clientSlug = (clientIdx !== -1 && parts[clientIdx + 1]) ? parts[clientIdx + 1] : 'al-hikmah';
    const targetUrl = '/client/' + clientSlug + '/admin/attendance/1';

    document.querySelectorAll('a, button').forEach(function (el) {
        const txt = (el.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
        if (txt.includes('entri absensi harian')) {
            if (el.tagName === 'A') {
                el.setAttribute('href', targetUrl);
            }
            el.onclick = function (e) {
                e.preventDefault();
                e.stopPropagation();
                window.location.assign(targetUrl);
            };
        }
    });
}
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixEntriAbsensiHarianButton, { once: true });
    } else {
        fixEntriAbsensiHarianButton();
    }

    setTimeout(fixEntriAbsensiHarianButton, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixEntriAbsensiHarianButton, 45);
        }
    });
})();
</script>
<script>
(function () {
    function fixTambahKelasLayoutAndText() {
        const main = document.querySelector('main');
        if (!main) return;

        const rootStyle = getComputedStyle(document.documentElement);
        const primary = rootStyle.getPropertyValue('--theme-primary').trim() || '#065F46';
        const hover = rootStyle.getPropertyValue('--theme-hover').trim() || '#047857';
        const softBg = rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#ECFDF5';
        const borderSoft = rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0';
        const textAccent = rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B';

        // 1. Subjudul di bawah "Tambah Kelas": lepas kolom/pill dan jadikan teks putih biasa
        main.querySelectorAll('span, div, p').forEach(el => {
            if (el.closest('a, button')) return;
            const txt = (el.textContent || '').trim();
            if (/Kelola\s+informasi\s+Data\s+Kelas\s+secara\s+terstruktur\.?/i.test(txt) && txt.length <= 80) {
                let target = el;
                if (el.children.length === 1 && el.firstElementChild) {
                    const ch = el.firstElementChild;
                    const chTxt = (ch.textContent || '').trim();
                    if (/Kelola\s+informasi\s+Data\s+Kelas/i.test(chTxt)) {
                        target = ch;
                    }
                }
                [el, target].forEach(node => {
                    node.style.setProperty('display', 'block', 'important');
                    node.style.setProperty('background', 'transparent', 'important');
                    node.style.setProperty('background-color', 'transparent', 'important');
                    node.style.setProperty('background-image', 'none', 'important');
                    node.style.setProperty('border', 'none', 'important');
                    node.style.setProperty('box-shadow', 'none', 'important');
                    node.style.setProperty('padding', '0', 'important');
                    node.style.setProperty('border-radius', '0', 'important');
                    node.style.setProperty('color', '#FFFFFF', 'important');
                    node.style.setProperty('font-weight', '400', 'important');
                    node.style.setProperty('opacity', '1', 'important');
                });
                target.querySelectorAll('*').forEach(c => {
                    c.style.setProperty('background', 'transparent', 'important');
                    c.style.setProperty('background-image', 'none', 'important');
                    c.style.setProperty('border', 'none', 'important');
                    c.style.setProperty('box-shadow', 'none', 'important');
                    c.style.setProperty('padding', '0', 'important');
                    c.style.setProperty('color', '#FFFFFF', 'important');
                    c.style.setProperty('font-weight', '400', 'important');
                    c.style.setProperty('opacity', '1', 'important');
                });
            }
        });

        // 2. Tombol "Data Kelas" di kanan banner agar tulisannya tajam gelap kontras
        main.querySelectorAll('a, button').forEach(btn => {
            if (btn.closest('aside')) return;
            const txt = (btn.textContent || '').trim();
            if (/^Data\s+Kelas$/i.test(txt)) {
                btn.style.setProperty('background-color', '#FFFFFF', 'important');
                btn.style.setProperty('background-image', 'none', 'important');
                btn.style.setProperty('color', textAccent, 'important');
                btn.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                btn.style.setProperty('font-weight', '700', 'important');
                btn.style.setProperty('opacity', '1', 'important');
                btn.querySelectorAll('*').forEach(ch => {
                    ch.style.setProperty('background', 'transparent', 'important');
                    ch.style.setProperty('background-image', 'none', 'important');
                    ch.style.setProperty('color', textAccent, 'important');
                    ch.style.setProperty('font-weight', '700', 'important');
                    ch.style.setProperty('opacity', '1', 'important');
                });
            }

            // Tombol "<- Kembali ke Data Kelas" di kolom samping
            if (/Kembali\s+ke\s+Data\s+Kelas/i.test(txt)) {
                btn.style.setProperty('background-color', softBg, 'important');
                btn.style.setProperty('background-image', 'none', 'important');
                btn.style.setProperty('color', textAccent, 'important');
                btn.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
                btn.style.setProperty('font-weight', '700', 'important');
                btn.style.setProperty('opacity', '1', 'important');
                btn.querySelectorAll('*').forEach(ch => {
                    ch.style.setProperty('background', 'transparent', 'important');
                    ch.style.setProperty('background-image', 'none', 'important');
                    ch.style.setProperty('color', textAccent, 'important');
                    ch.style.setProperty('stroke', textAccent, 'important');
                    ch.style.setProperty('font-weight', '700', 'important');
                    ch.style.setProperty('opacity', '1', 'important');
                });
            }
        });

        // 3. Kolom samping kanan atas yang memuat "Modul Akademik" dan "Data Kelas"
        main.querySelectorAll('div, section, article').forEach(card => {
            const full = card.textContent || '';
            if (/Modul\s+Akademik/i.test(full) && /Data\s+Kelas/i.test(full) && /jadwal\s+pelajaran/i.test(full) && card.offsetHeight > 80 && card.offsetHeight < 340) {
                card.style.setProperty('background', `linear-gradient(135deg, ${primary} 0%, ${hover} 100%)`, 'important');
                card.style.setProperty('background-image', `linear-gradient(135deg, ${primary} 0%, ${hover} 100%)`, 'important');
                card.style.setProperty('border-radius', '20px', 'important');
                card.style.setProperty('opacity', '1', 'important');

                card.querySelectorAll('h1, h2, h3, h4, p, div').forEach(node => {
                    if (node.closest('a, button')) return;
                    const t = (node.textContent || '').trim();
                    if (!t) return;
                    if (/^Modul\s+Akademik$/i.test(t) || (node.className || '').includes('rounded-full')) {
                        node.style.setProperty('background', softBg, 'important');
                        node.style.setProperty('background-color', softBg, 'important');
                        node.style.setProperty('color', textAccent, 'important');
                        node.style.setProperty('font-weight', '700', 'important');
                        node.style.setProperty('opacity', '1', 'important');
                        return;
                    }
                    if (node.children.length === 0 || /^Data\s+Kelas$/i.test(t)) {
                        node.style.setProperty('background', 'transparent', 'important');
                        node.style.setProperty('background-image', 'none', 'important');
                        node.style.setProperty('color', '#FFFFFF', 'important');
                        node.style.setProperty('opacity', '1', 'important');
                    }
                });
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fixTambahKelasLayoutAndText, { once: true });
    } else {
        fixTambahKelasLayoutAndText();
    }

    setTimeout(fixTambahKelasLayoutAndText, 120);

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            setTimeout(fixTambahKelasLayoutAndText, 45);
        }
    });
})();
</script>
<script>
(function () {
    const STATUS_BADGE_MAP = {
        hadir: { bg: '#DCFCE7', border: '#4ADE80', fg: '#064E3B' },
        izin:  { bg: '#DBEAFE', border: '#60A5FA', fg: '#1E3A8A' },
        sakit: { bg: '#FEF3C7', border: '#FBBF24', fg: '#78350F' },
        alpa:  { bg: '#FFE4E6', border: '#FB7185', fg: '#881337' }
    };

    function fixAttendanceStatusPillsVisibility() {
        const main = document.querySelector('main');
        if (!main) return;

        // Jangan ubah header tabel (THEAD); fokus pada pill/badge di banner/area atas
        main.querySelectorAll('span, div, a, button').forEach(el => {
            if (el.closest('thead') || el.closest('aside')) return;
            const raw = (el.textContent || '').trim();
            if (!raw || raw.length > 16) return;

            const key = raw.toLowerCase();
            const cfg = STATUS_BADGE_MAP[key];
            if (!cfg) return;

            // Pastikan ini memang pill/badge kecil, bukan baris tabel besar
            const rect = el.getBoundingClientRect();
            if (rect.height === 0 || rect.height > 48 || rect.width > 220) return;

            // Jika elemen punya anak teks yang sama persis, utamakan elemen terluar pill tersebut
            let pill = el;
            if (el.parentElement && el.parentElement !== main) {
                const pRect = el.parentElement.getBoundingClientRect();
                const pText = (el.parentElement.textContent || '').trim().toLowerCase();
                if (pText === key && pRect.height > 0 && pRect.height <= 48 && pRect.width <= 220 && !el.parentElement.closest('thead')) {
                    pill = el.parentElement;
                }
            }

            pill.style.setProperty('display', 'inline-flex', 'important');
            pill.style.setProperty('align-items', 'center', 'important');
            pill.style.setProperty('justify-content', 'center', 'important');
            pill.style.setProperty('background', cfg.bg, 'important');
            pill.style.setProperty('background-color', cfg.bg, 'important');
            pill.style.setProperty('background-image', 'none', 'important');
            pill.style.setProperty('border', `1px solid ${cfg.border}`, 'important');
            pill.style.setProperty('border-radius', '9999px', 'important');
            pill.style.setProperty('color', cfg.fg, 'important');
            pill.style.setProperty('font-weight', '700', 'important');
            pill.style.setProperty('opacity', '1', 'important');
            pill.style.setProperty('box-shadow', '0 1px 3px rgba(15, 23, 42, 0.12)', 'important');

            pill.querySelectorAll('*').forEach(child => {
                child.style.setProperty('background', 'transparent', 'important');
                child.style.setProperty('background-color', 'transparent', 'important');
                child.style.setProperty('background-image', 'none', 'important');
                child.style.setProperty('border', 'none', 'important');
                child.style.setProperty('box-shadow', 'none', 'important');
                child.style.setProperty('color', cfg.fg, 'important');
                child.style.setProperty('stroke', cfg.fg, 'important');
                child.style.setProperty('fill', cfg.fg, 'important');
                child.style.setProperty('font-weight', '700', 'important');
                child.style.setProperty('opacity', '1', 'important');
            });
        });
    }

    function runAttendanceFixBurst() {
        fixAttendanceStatusPillsVisibility();
        setTimeout(fixAttendanceStatusPillsVisibility, 80);
        setTimeout(fixAttendanceStatusPillsVisibility, 240);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runAttendanceFixBurst, { once: true });
    } else {
        runAttendanceFixBurst();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            runAttendanceFixBurst();
        }
    });
})();
</script>
<script>
(function () {
    function getAccentColors() {
        const rootStyle = getComputedStyle(document.documentElement);
        return {
            softBg: rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#ECFDF5',
            borderSoft: rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0',
            textAccent: rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B'
        };
    }

    function applyToDataGuruElements() {
        const { borderSoft, textAccent } = getAccentColors();
        const candidates = document.querySelectorAll('main a, main button, main [role="button"], main span, main div');

        candidates.forEach(el => {
            if (el.closest('aside') || el.closest('#themePaletteOptions')) return;
            const txt = (el.textContent || '').trim();
            if (!/^Data\s+Guru$/i.test(txt)) return;

            const rect = el.getBoundingClientRect();
            if (rect.height === 0 || rect.height > 64 || rect.width > 240) return;

            // Cari elemen tombol/pill terluar yang teksnya hanya "Data Guru"
            let target = el;
            let p = el.parentElement;
            while (p && p !== document.body) {
                const pTxt = (p.textContent || '').trim();
                const pRect = p.getBoundingClientRect();
                if (/^Data\s+Guru$/i.test(pTxt) && pRect.height > 0 && pRect.height <= 64 && pRect.width <= 240) {
                    target = p;
                    p = p.parentElement;
                } else {
                    break;
                }
            }

            target.style.setProperty('display', 'inline-flex', 'important');
            target.style.setProperty('align-items', 'center', 'important');
            target.style.setProperty('justify-content', 'center', 'important');
            target.style.setProperty('gap', '6px', 'important');
            target.style.setProperty('background', '#FFFFFF', 'important');
            target.style.setProperty('background-color', '#FFFFFF', 'important');
            target.style.setProperty('background-image', 'none', 'important');
            target.style.setProperty('border', `1.5px solid ${borderSoft}`, 'important');
            target.style.setProperty('border-radius', '9999px', 'important');
            target.style.setProperty('padding', '8px 18px', 'important');
            target.style.setProperty('color', textAccent, 'important');
            target.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
            target.style.setProperty('font-weight', '700', 'important');
            target.style.setProperty('opacity', '1', 'important');
            target.style.setProperty('box-shadow', '0 4px 12px rgba(15, 23, 42, 0.14)', 'important');

            target.querySelectorAll('*').forEach(ch => {
                ch.style.setProperty('background', 'transparent', 'important');
                ch.style.setProperty('background-color', 'transparent', 'important');
                ch.style.setProperty('background-image', 'none', 'important');
                ch.style.setProperty('border', 'none', 'important');
                ch.style.setProperty('box-shadow', 'none', 'important');
                ch.style.setProperty('color', textAccent, 'important');
                ch.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
                ch.style.setProperty('stroke', textAccent, 'important');
                ch.style.setProperty('fill', textAccent, 'important');
                ch.style.setProperty('font-weight', '700', 'important');
                ch.style.setProperty('opacity', '1', 'important');
            });
        });
    }

    function forceDataGuruButtonVisibleForever() {
        applyToDataGuruElements();
        [60, 180, 450, 900].forEach(delay => {
            setTimeout(applyToDataGuruElements, delay);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', forceDataGuruButtonVisibleForever, { once: true });
    } else {
        forceDataGuruButtonVisibleForever();
    }

    window.addEventListener('load', forceDataGuruButtonVisibleForever, { once: true });

    const observer = new MutationObserver(function () {
        applyToDataGuruElements();
    });

    if (document.body) {
        /* disabled-observer */ if (false) observer.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class'] });
    } else {
        document.addEventListener('DOMContentLoaded', function () {
            if (document.body) {
                observer.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class'] });
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            forceDataGuruButtonVisibleForever();
        }
    });
})();
</script>
<script>
(function () {
    function getSoftTableColors() {
        const rootStyle = getComputedStyle(document.documentElement);
        return {
            softBg: rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#ECFDF5',
            borderSoft: rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0',
            textAccent: rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B'
        };
    }

    function enforceSoftTeachersTableHeader() {
        const main = document.querySelector('main');
        if (!main) return;

        const { softBg, borderSoft, textAccent } = getSoftTableColors();

        main.querySelectorAll('table').forEach(table => {
            const thead = table.querySelector('thead');
            if (!thead) return;

            thead.style.setProperty('background', softBg, 'important');
            thead.style.setProperty('background-color', softBg, 'important');
            thead.style.setProperty('background-image', 'none', 'important');
            thead.style.setProperty('border-bottom', `1px solid ${borderSoft}`, 'important');
            thead.style.setProperty('opacity', '1', 'important');

            thead.querySelectorAll('tr').forEach(tr => {
                tr.style.setProperty('background', softBg, 'important');
                tr.style.setProperty('background-color', softBg, 'important');
                tr.style.setProperty('background-image', 'none', 'important');
                tr.style.setProperty('opacity', '1', 'important');
            });

            thead.querySelectorAll('th').forEach(th => {
                th.style.setProperty('background', softBg, 'important');
                th.style.setProperty('background-color', softBg, 'important');
                th.style.setProperty('background-image', 'none', 'important');
                th.style.setProperty('color', textAccent, 'important');
                th.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
                th.style.setProperty('font-weight', '700', 'important');
                th.style.setProperty('opacity', '1', 'important');

                th.querySelectorAll('*').forEach(ch => {
                    ch.style.setProperty('background', 'transparent', 'important');
                    ch.style.setProperty('background-color', 'transparent', 'important');
                    ch.style.setProperty('background-image', 'none', 'important');
                    ch.style.setProperty('color', textAccent, 'important');
                    ch.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
                    ch.style.setProperty('opacity', '1', 'important');
                });
            });

            // Pastikan kolom nomor (kolom pertama tbody) tampil jelas gelap
            table.querySelectorAll('tbody tr td:first-child').forEach(firstTd => {
                firstTd.style.setProperty('color', '#111827', 'important');
                firstTd.style.setProperty('-webkit-text-fill-color', '#111827', 'important');
                firstTd.style.setProperty('font-weight', '600', 'important');
                firstTd.style.setProperty('opacity', '1', 'important');
                firstTd.querySelectorAll('*').forEach(ch => {
                    ch.style.setProperty('color', '#111827', 'important');
                    ch.style.setProperty('-webkit-text-fill-color', '#111827', 'important');
                    ch.style.setProperty('opacity', '1', 'important');
                });
            });
        });

        // Samakan pill "Pengajar Pesantren" agar bersih soft seperti "Direktori Santri Pesantren"
        main.querySelectorAll('span, div, p').forEach(el => {
            if (el.closest('a, button')) return;
            const txt = (el.textContent || '').trim();
            if (!/^Pengajar\s+Pesantren$/i.test(txt)) return;
            const rect = el.getBoundingClientRect();
            if (rect.height === 0 || rect.height > 44 || rect.width > 260) return;

            el.style.setProperty('display', 'inline-flex', 'important');
            el.style.setProperty('align-items', 'center', 'important');
            el.style.setProperty('background', softBg, 'important');
            el.style.setProperty('background-color', softBg, 'important');
            el.style.setProperty('background-image', 'none', 'important');
            el.style.setProperty('border', `1px solid ${borderSoft}`, 'important');
            el.style.setProperty('border-radius', '9999px', 'important');
            el.style.setProperty('padding', '4px 12px', 'important');
            el.style.setProperty('color', textAccent, 'important');
            el.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
            el.style.setProperty('font-weight', '600', 'important');
            el.style.setProperty('opacity', '1', 'important');
        });
    }

    function runSoftTableBurst() {
        enforceSoftTeachersTableHeader();
        [60, 180, 420].forEach(d => setTimeout(enforceSoftTeachersTableHeader, d));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runSoftTableBurst, { once: true });
    } else {
        runSoftTableBurst();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            runSoftTableBurst();
        }
    });

    const obs = new MutationObserver(function () {
        enforceSoftTeachersTableHeader();
    });

    function startObserver() {
        if (document.body) {
            /* disabled-observer */ if (false) obs.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class'] });
        }
    }

    if (document.body) {
        startObserver();
    } else {
        document.addEventListener('DOMContentLoaded', startObserver, { once: true });
    }
})();
</script>
<script>
(function () {
    function getSoftColors() {
        const rootStyle = getComputedStyle(document.documentElement);
        return {
            softBg: rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#ECFDF5',
            borderSoft: rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0',
            textAccent: rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B'
        };
    }

    function fixTableHeaderAnyStructure() {
        const main = document.querySelector('main');
        if (!main) return;

        const { softBg, borderSoft, textAccent } = getSoftColors();

        // 1. Jika header memakai @php
$selectedClassId = trim((string) request()->query('class_id', ''));
$allClassesForFilter = \Illuminate\Support\Facades\DB::table('classes')->orderBy('name')->pluck('name', 'id');

$targetCollection = $items ?? $schedules ?? $jadwals ?? collect();
$rawList = method_exists($targetCollection, 'getCollection') ? $targetCollection->getCollection() : collect($targetCollection);

if ($selectedClassId !== '') {
    $rawList = $rawList->filter(function ($item) use ($selectedClassId) {
        $candidates = [
            data_get($item, 'class_id'),
            data_get($item, 'school_class_id'),
            data_get($item, 'kelas_id'),
            data_get($item, 'schoolClass.id'),
            data_get($item, 'class.id'),
            data_get($item, 'kelas.id'),
        ];
        foreach ($candidates as $cand) {
            if ($cand !== null && (string) $cand === $selectedClassId) {
                return true;
            }
        }
        return false;
    })->values();

    if (method_exists($targetCollection, 'setCollection')) {
        $targetCollection->setCollection($rawList);
        $items = $targetCollection;
    } else {
        $items = $rawList;
    }
}
@endphp

<form method="GET" action="{{ request()->url() }}" class="sisantri-class-filter-bar mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
<div class="flex flex-wrap items-center gap-2.5">
    <label for="filter_class_id" class="text-xs font-bold uppercase tracking-wider text-slate-700">
        Filter Kelas:
    </label>
    <select id="filter_class_id" name="class_id" onchange="this.form.submit()"
            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-900 focus:border-blue-600 focus:outline-none">
        <option value="">Semua Kelas</option>
        @foreach($allClassesForFilter as $clsId => $clsName)
            <option value="{{ $clsId }}" {{ $selectedClassId === (string) $clsId ? 'selected' : '' }}>
                {{ $clsName }}
            </option>
        @endforeach
    </select>
    <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #94a3b8 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Terapkan</button>
    @if($selectedClassId !== '')
        <a href="{{ request()->url() }}"
           style="background-color:#ffffff;color:#1e293b;"
           class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-100 transition">
            Reset
        </a>
    @endif
</div>

@if($selectedClassId !== '' && isset($allClassesForFilter[$selectedClassId]))
    <div class="text-xs text-slate-700">
        Menampilkan kelas: <strong class="text-slate-900">{{ $allClassesForFilter[$selectedClassId] }}</strong>
    </div>
@endif
</form>
<table><thead>
        main.querySelectorAll('table').forEach(table => {
            const thead = table.querySelector('thead');
            if (thead) {
                [thead, ...thead.querySelectorAll('tr, th')].forEach(el => {
                    el.style.setProperty('background', softBg, 'important');
                    el.style.setProperty('background-color', softBg, 'important');
                    el.style.setProperty('background-image', 'none', 'important');
                    el.style.setProperty('color', textAccent, 'important');
                    el.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
                    el.style.setProperty('font-weight', '700', 'important');
                    el.style.setProperty('opacity', '1', 'important');
                });
                thead.querySelectorAll('th *').forEach(ch => {
                    ch.style.setProperty('background', 'transparent', 'important');
                    ch.style.setProperty('background-image', 'none', 'important');
                    ch.style.setProperty('color', textAccent, 'important');
                    ch.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
                    ch.style.setProperty('opacity', '1', 'important');
                });
                thead.style.setProperty('border-bottom', `1px solid ${borderSoft}`, 'important');
            }

            // Kolom pertama (nomor urut) agar tidak pucat
            table.querySelectorAll('tbody tr').forEach(tr => {
                const firstCell = tr.querySelector('td:first-child');
                if (firstCell) {
                    firstCell.style.setProperty('color', '#111827', 'important');
                    firstCell.style.setProperty('-webkit-text-fill-color', '#111827', 'important');
                    firstCell.style.setProperty('font-weight', '600', 'important');
                    firstCell.style.setProperty('opacity', '1', 'important');
                    firstCell.querySelectorAll('*').forEach(c => {
                        c.style.setProperty('color', '#111827', 'important');
                        c.style.setProperty('-webkit-text-fill-color', '#111827', 'important');
                        c.style.setProperty('opacity', '1', 'important');
                    });
                }
            });
        });

        // 2. Jika header tabel memakai struktur non-@php
$selectedClassId = trim((string) request()->query('class_id', ''));
$allClassesForFilter = \Illuminate\Support\Facades\DB::table('classes')->orderBy('name')->pluck('name', 'id');

$targetCollection = $items ?? $schedules ?? $jadwals ?? collect();
$rawList = method_exists($targetCollection, 'getCollection') ? $targetCollection->getCollection() : collect($targetCollection);

if ($selectedClassId !== '') {
    $rawList = $rawList->filter(function ($item) use ($selectedClassId) {
        $candidates = [
            data_get($item, 'class_id'),
            data_get($item, 'school_class_id'),
            data_get($item, 'kelas_id'),
            data_get($item, 'schoolClass.id'),
            data_get($item, 'class.id'),
            data_get($item, 'kelas.id'),
        ];
        foreach ($candidates as $cand) {
            if ($cand !== null && (string) $cand === $selectedClassId) {
                return true;
            }
        }
        return false;
    })->values();

    if (method_exists($targetCollection, 'setCollection')) {
        $targetCollection->setCollection($rawList);
        $items = $targetCollection;
    } else {
        $items = $rawList;
    }
}
@endphp

<form method="GET" action="{{ request()->url() }}" class="sisantri-class-filter-bar mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
<div class="flex flex-wrap items-center gap-2.5">
    <label for="filter_class_id" class="text-xs font-bold uppercase tracking-wider text-slate-700">
        Filter Kelas:
    </label>
    <select id="filter_class_id" name="class_id" onchange="this.form.submit()"
            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-900 focus:border-blue-600 focus:outline-none">
        <option value="">Semua Kelas</option>
        @foreach($allClassesForFilter as $clsId => $clsName)
            <option value="{{ $clsId }}" {{ $selectedClassId === (string) $clsId ? 'selected' : '' }}>
                {{ $clsName }}
            </option>
        @endforeach
    </select>
    <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #94a3b8 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Terapkan</button>
    @if($selectedClassId !== '')
        <a href="{{ request()->url() }}"
           style="background-color:#ffffff;color:#1e293b;"
           class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-100 transition">
            Reset
        </a>
    @endif
</div>

@if($selectedClassId !== '' && isset($allClassesForFilter[$selectedClassId]))
    <div class="text-xs text-slate-700">
        Menampilkan kelas: <strong class="text-slate-900">{{ $allClassesForFilter[$selectedClassId] }}</strong>
    </div>
@endif
</form>
<table> (misalnya div/grid/flex yang memuat "INFORMASI UTAMA" dan "KETERANGAN")
        main.querySelectorAll('div, section').forEach(el => {
            if (el.closest('table') || el.closest('aside')) return;
            const txt = (el.textContent || '').replace(/\s+/g, ' ').trim();
            if (!txt || txt.length > 160) return;
            if (!/INFORMASI\s+UTAMA/i.test(txt) || !/KETERANGAN/i.test(txt)) return;

            const rect = el.getBoundingClientRect();
            if (rect.height === 0 || rect.height > 90) return;

            el.style.setProperty('background', softBg, 'important');
            el.style.setProperty('background-color', softBg, 'important');
            el.style.setProperty('background-image', 'none', 'important');
            el.style.setProperty('border-bottom', `1px solid ${borderSoft}`, 'important');
            el.style.setProperty('color', textAccent, 'important');
            el.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
            el.style.setProperty('opacity', '1', 'important');

            el.querySelectorAll('div, span, p, th').forEach(child => {
                child.style.setProperty('background', 'transparent', 'important');
                child.style.setProperty('background-color', 'transparent', 'important');
                child.style.setProperty('background-image', 'none', 'important');
                child.style.setProperty('color', textAccent, 'important');
                child.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
                child.style.setProperty('font-weight', '700', 'important');
                child.style.setProperty('opacity', '1', 'important');
            });
        });

        // 3. Perbaiki angka nomor urut di luar @php
$selectedClassId = trim((string) request()->query('class_id', ''));
$allClassesForFilter = \Illuminate\Support\Facades\DB::table('classes')->orderBy('name')->pluck('name', 'id');

$targetCollection = $items ?? $schedules ?? $jadwals ?? collect();
$rawList = method_exists($targetCollection, 'getCollection') ? $targetCollection->getCollection() : collect($targetCollection);

if ($selectedClassId !== '') {
    $rawList = $rawList->filter(function ($item) use ($selectedClassId) {
        $candidates = [
            data_get($item, 'class_id'),
            data_get($item, 'school_class_id'),
            data_get($item, 'kelas_id'),
            data_get($item, 'schoolClass.id'),
            data_get($item, 'class.id'),
            data_get($item, 'kelas.id'),
        ];
        foreach ($candidates as $cand) {
            if ($cand !== null && (string) $cand === $selectedClassId) {
                return true;
            }
        }
        return false;
    })->values();

    if (method_exists($targetCollection, 'setCollection')) {
        $targetCollection->setCollection($rawList);
        $items = $targetCollection;
    } else {
        $items = $rawList;
    }
}
@endphp

<form method="GET" action="{{ request()->url() }}" class="sisantri-class-filter-bar mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
<div class="flex flex-wrap items-center gap-2.5">
    <label for="filter_class_id" class="text-xs font-bold uppercase tracking-wider text-slate-700">
        Filter Kelas:
    </label>
    <select id="filter_class_id" name="class_id" onchange="this.form.submit()"
            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-900 focus:border-blue-600 focus:outline-none">
        <option value="">Semua Kelas</option>
        @foreach($allClassesForFilter as $clsId => $clsName)
            <option value="{{ $clsId }}" {{ $selectedClassId === (string) $clsId ? 'selected' : '' }}>
                {{ $clsName }}
            </option>
        @endforeach
    </select>
    <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #94a3b8 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Terapkan</button>
    @if($selectedClassId !== '')
        <a href="{{ request()->url() }}"
           style="background-color:#ffffff;color:#1e293b;"
           class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-100 transition">
            Reset
        </a>
    @endif
</div>

@if($selectedClassId !== '' && isset($allClassesForFilter[$selectedClassId]))
    <div class="text-xs text-slate-700">
        Menampilkan kelas: <strong class="text-slate-900">{{ $allClassesForFilter[$selectedClassId] }}</strong>
    </div>
@endif
</form>
<table> jika ada
        main.querySelectorAll('div, span').forEach(el => {
            if (el.closest('table') || el.closest('thead') || el.closest('a, button')) return;
            const txt = (el.textContent || '').trim();
            if (/^\d{1,3}$/.test(txt) && el.children.length === 0) {
                const rect = el.getBoundingClientRect();
                if (rect.width > 0 && rect.width < 90 && rect.height > 0 && rect.height < 60) {
                    el.style.setProperty('color', '#111827', 'important');
                    el.style.setProperty('-webkit-text-fill-color', '#111827', 'important');
                    el.style.setProperty('font-weight', '600', 'important');
                    el.style.setProperty('opacity', '1', 'important');
                }
            }
        });
    }

    function runBurst() {
        fixTableHeaderAnyStructure();
        [50, 160, 380].forEach(d => setTimeout(fixTableHeaderAnyStructure, d));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runBurst, { once: true });
    } else {
        runBurst();
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            runBurst();
        }
    });

    const obs = new MutationObserver(function () {
        fixTableHeaderAnyStructure();
    });

    if (document.body) {
        /* disabled-observer */ if (false) obs.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class'] });
    } else {
        document.addEventListener('DOMContentLoaded', function () {
            if (document.body) {
                obs.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class'] });
            }
        }, { once: true });
    }
})();
</script>
<script>
(function () {
    function getThemeSoftVars() {
        const rootStyle = getComputedStyle(document.documentElement);
        return {
            softBg: rootStyle.getPropertyValue('--theme-soft-bg').trim() || '#ECFDF5',
            borderSoft: rootStyle.getPropertyValue('--theme-border-soft').trim() || '#A7F3D0',
            textAccent: rootStyle.getPropertyValue('--theme-text-accent').trim() || '#064E3B'
        };
    }

    function paintSoftHeaderEl(el, softBg, borderSoft, textAccent) {
        if (!el) return;
        el.style.setProperty('background', softBg, 'important');
        el.style.setProperty('background-color', softBg, 'important');
        el.style.setProperty('background-image', 'none', 'important');
        el.style.setProperty('border-bottom', `1px solid ${borderSoft}`, 'important');
        el.style.setProperty('opacity', '1', 'important');
    }

    function paintHeaderLabel(el, textAccent) {
        if (!el) return;
        el.style.setProperty('background', 'transparent', 'important');
        el.style.setProperty('background-color', 'transparent', 'important');
        el.style.setProperty('background-image', 'none', 'important');
        el.style.setProperty('color', textAccent, 'important');
        el.style.setProperty('-webkit-text-fill-color', textAccent, 'important');
        el.style.setProperty('font-weight', '700', 'important');
        el.style.setProperty('opacity', '1', 'important');
    }

    function paintRowNumber(el) {
        if (!el) return;
        el.style.setProperty('color', '#111827', 'important');
        el.style.setProperty('-webkit-text-fill-color', '#111827', 'important');
        el.style.setProperty('font-weight', '600', 'important');
        el.style.setProperty('opacity', '1', 'important');
    }

    function lockSoftTableHeaderAndNumbers() {
        const main = document.querySelector('main');
        if (!main) return;

        const { softBg, borderSoft, textAccent } = getThemeSoftVars();

        // 1. Struktur @php
$selectedClassId = trim((string) request()->query('class_id', ''));
$allClassesForFilter = \Illuminate\Support\Facades\DB::table('classes')->orderBy('name')->pluck('name', 'id');

$targetCollection = $items ?? $schedules ?? $jadwals ?? collect();
$rawList = method_exists($targetCollection, 'getCollection') ? $targetCollection->getCollection() : collect($targetCollection);

if ($selectedClassId !== '') {
    $rawList = $rawList->filter(function ($item) use ($selectedClassId) {
        $candidates = [
            data_get($item, 'class_id'),
            data_get($item, 'school_class_id'),
            data_get($item, 'kelas_id'),
            data_get($item, 'schoolClass.id'),
            data_get($item, 'class.id'),
            data_get($item, 'kelas.id'),
        ];
        foreach ($candidates as $cand) {
            if ($cand !== null && (string) $cand === $selectedClassId) {
                return true;
            }
        }
        return false;
    })->values();

    if (method_exists($targetCollection, 'setCollection')) {
        $targetCollection->setCollection($rawList);
        $items = $targetCollection;
    } else {
        $items = $rawList;
    }
}
@endphp

<form method="GET" action="{{ request()->url() }}" class="sisantri-class-filter-bar mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
<div class="flex flex-wrap items-center gap-2.5">
    <label for="filter_class_id" class="text-xs font-bold uppercase tracking-wider text-slate-700">
        Filter Kelas:
    </label>
    <select id="filter_class_id" name="class_id" onchange="this.form.submit()"
            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-900 focus:border-blue-600 focus:outline-none">
        <option value="">Semua Kelas</option>
        @foreach($allClassesForFilter as $clsId => $clsName)
            <option value="{{ $clsId }}" {{ $selectedClassId === (string) $clsId ? 'selected' : '' }}>
                {{ $clsName }}
            </option>
        @endforeach
    </select>
    <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #94a3b8 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Terapkan</button>
    @if($selectedClassId !== '')
        <a href="{{ request()->url() }}"
           style="background-color:#ffffff;color:#1e293b;"
           class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-100 transition">
            Reset
        </a>
    @endif
</div>

@if($selectedClassId !== '' && isset($allClassesForFilter[$selectedClassId]))
    <div class="text-xs text-slate-700">
        Menampilkan kelas: <strong class="text-slate-900">{{ $allClassesForFilter[$selectedClassId] }}</strong>
    </div>
@endif
</form>
<table>
        main.querySelectorAll('table').forEach(table => {
            const thead = table.querySelector('thead');
            if (thead) {
                paintSoftHeaderEl(thead, softBg, borderSoft, textAccent);
                thead.querySelectorAll('tr').forEach(tr => paintSoftHeaderEl(tr, softBg, borderSoft, textAccent));
                thead.querySelectorAll('th').forEach(th => {
                    paintSoftHeaderEl(th, softBg, borderSoft, textAccent);
                    paintHeaderLabel(th, textAccent);
                    th.querySelectorAll('*').forEach(ch => paintHeaderLabel(ch, textAccent));
                });
            }

            table.querySelectorAll('tbody tr').forEach(tr => {
                const firstTd = tr.querySelector('td:first-child');
                if (firstTd) {
                    paintRowNumber(firstTd);
                    firstTd.querySelectorAll('*').forEach(ch => paintRowNumber(ch));
                }
            });
        });

        // 2. Struktur non-@php
$selectedClassId = trim((string) request()->query('class_id', ''));
$allClassesForFilter = \Illuminate\Support\Facades\DB::table('classes')->orderBy('name')->pluck('name', 'id');

$targetCollection = $items ?? $schedules ?? $jadwals ?? collect();
$rawList = method_exists($targetCollection, 'getCollection') ? $targetCollection->getCollection() : collect($targetCollection);

if ($selectedClassId !== '') {
    $rawList = $rawList->filter(function ($item) use ($selectedClassId) {
        $candidates = [
            data_get($item, 'class_id'),
            data_get($item, 'school_class_id'),
            data_get($item, 'kelas_id'),
            data_get($item, 'schoolClass.id'),
            data_get($item, 'class.id'),
            data_get($item, 'kelas.id'),
        ];
        foreach ($candidates as $cand) {
            if ($cand !== null && (string) $cand === $selectedClassId) {
                return true;
            }
        }
        return false;
    })->values();

    if (method_exists($targetCollection, 'setCollection')) {
        $targetCollection->setCollection($rawList);
        $items = $targetCollection;
    } else {
        $items = $rawList;
    }
}
@endphp

<form method="GET" action="{{ request()->url() }}" class="sisantri-class-filter-bar mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
<div class="flex flex-wrap items-center gap-2.5">
    <label for="filter_class_id" class="text-xs font-bold uppercase tracking-wider text-slate-700">
        Filter Kelas:
    </label>
    <select id="filter_class_id" name="class_id" onchange="this.form.submit()"
            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-900 focus:border-blue-600 focus:outline-none">
        <option value="">Semua Kelas</option>
        @foreach($allClassesForFilter as $clsId => $clsName)
            <option value="{{ $clsId }}" {{ $selectedClassId === (string) $clsId ? 'selected' : '' }}>
                {{ $clsName }}
            </option>
        @endforeach
    </select>
    <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #94a3b8 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Terapkan</button>
    @if($selectedClassId !== '')
        <a href="{{ request()->url() }}"
           style="background-color:#ffffff;color:#1e293b;"
           class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-100 transition">
            Reset
        </a>
    @endif
</div>

@if($selectedClassId !== '' && isset($allClassesForFilter[$selectedClassId]))
    <div class="text-xs text-slate-700">
        Menampilkan kelas: <strong class="text-slate-900">{{ $allClassesForFilter[$selectedClassId] }}</strong>
    </div>
@endif
</form>
<table> (misal div/flex/grid header yang memuat "INFORMASI UTAMA" dan "KETERANGAN")
        main.querySelectorAll('div, section, header').forEach(box => {
            if (box.closest('table') || box.closest('aside')) return;
            const normText = (box.textContent || '').replace(/\s+/g, ' ').trim();
            if (!normText || normText.length > 180) return;

            const hasMainInfo = /INFORMASI\s+UTAMA/i.test(normText);
            const hasKetOrAction = /(KETERANGAN|AKSI|KODE|KELAS|STATUS)/i.test(normText);
            if (!hasMainInfo || !hasKetOrAction) return;

            const rect = box.getBoundingClientRect();
            if (rect.height === 0 || rect.height > 95) return;

            // Pastikan bukan pembungkus yang menaungi banyak baris data
            const rowLikeCount = box.querySelectorAll('tr, [role="row"]').length;
            if (rowLikeCount > 1) return;

            paintSoftHeaderEl(box, softBg, borderSoft, textAccent);

            box.querySelectorAll('div, span, p, th, strong, label').forEach(child => {
                const cTxt = (child.textContent || '').trim();
                if (!cTxt || cTxt.length > 40) return;
                if (/^(NO|NIS|INFORMASI\s+UTAMA|NAMA\s+SANTRI|KETERANGAN|KELAS|STATUS|AKSI|KODE)$/i.test(cTxt)) {
                    paintHeaderLabel(child, textAccent);
                } else if (child.children.length === 0) {
                    paintHeaderLabel(child, textAccent);
                }
            });
        });

        // 3. Angka nomor urut di luar @php
$selectedClassId = trim((string) request()->query('class_id', ''));
$allClassesForFilter = \Illuminate\Support\Facades\DB::table('classes')->orderBy('name')->pluck('name', 'id');

$targetCollection = $items ?? $schedules ?? $jadwals ?? collect();
$rawList = method_exists($targetCollection, 'getCollection') ? $targetCollection->getCollection() : collect($targetCollection);

if ($selectedClassId !== '') {
    $rawList = $rawList->filter(function ($item) use ($selectedClassId) {
        $candidates = [
            data_get($item, 'class_id'),
            data_get($item, 'school_class_id'),
            data_get($item, 'kelas_id'),
            data_get($item, 'schoolClass.id'),
            data_get($item, 'class.id'),
            data_get($item, 'kelas.id'),
        ];
        foreach ($candidates as $cand) {
            if ($cand !== null && (string) $cand === $selectedClassId) {
                return true;
            }
        }
        return false;
    })->values();

    if (method_exists($targetCollection, 'setCollection')) {
        $targetCollection->setCollection($rawList);
        $items = $targetCollection;
    } else {
        $items = $rawList;
    }
}
@endphp

<form method="GET" action="{{ request()->url() }}" class="sisantri-class-filter-bar mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
<div class="flex flex-wrap items-center gap-2.5">
    <label for="filter_class_id" class="text-xs font-bold uppercase tracking-wider text-slate-700">
        Filter Kelas:
    </label>
    <select id="filter_class_id" name="class_id" onchange="this.form.submit()"
            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-900 focus:border-blue-600 focus:outline-none">
        <option value="">Semua Kelas</option>
        @foreach($allClassesForFilter as $clsId => $clsName)
            <option value="{{ $clsId }}" {{ $selectedClassId === (string) $clsId ? 'selected' : '' }}>
                {{ $clsName }}
            </option>
        @endforeach
    </select>
    <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #64748b !important;opacity:1 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Terapkan</button>
    @if($selectedClassId !== '')
        <a href="{{ request()->url() }}"
           style="background-color:#ffffff;color:#1e293b;"
           class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-100 transition">
            Reset
        </a>
    @endif
</div>

@if($selectedClassId !== '' && isset($allClassesForFilter[$selectedClassId]))
    <div class="text-xs text-slate-700">
        Menampilkan kelas: <strong class="text-slate-900">{{ $allClassesForFilter[$selectedClassId] }}</strong>
    </div>
@endif
</form>
<table> (1, 2, 3, ...)
        main.querySelectorAll('div, span, p').forEach(el => {
            if (el.closest('table') || el.closest('thead') || el.closest('a, button')) return;
            const txt = (el.textContent || '').trim();
            if (/^\d{1,3}$/.test(txt) && el.children.length === 0) {
                const rect = el.getBoundingClientRect();
                if (rect.width > 0 && rect.width < 100 && rect.height > 0 && rect.height < 64) {
                    paintRowNumber(el);
                }
            }
        });
    }

    let isApplying = false;
    function safeRun() {
        if (isApplying) return;
        isApplying = true;
        try {
            lockSoftTableHeaderAndNumbers();
        } finally {
            setTimeout(() => { isApplying = false; }, 20);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            safeRun();
            [80, 220, 500].forEach(d => setTimeout(safeRun, d));
        }, { once: true });
    } else {
        safeRun();
        [80, 220, 500].forEach(d => setTimeout(safeRun, d));
    }

    document.addEventListener('click', function (e) {
        if (e.target && e.target.closest && e.target.closest('#themePaletteOptions .theme-choice')) {
            [30, 120].forEach(d => setTimeout(safeRun, d));
        }
    });

    const obs = new MutationObserver(function () {
        safeRun();
    });

    function attachObs() {
        if (document.body) {
            /* disabled-observer */ if (false) obs.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style', 'class'] });
        }
    }

    if (document.body) {
        attachObs();
    } else {
        document.addEventListener('DOMContentLoaded', attachObs, { once: true });
    }
})();
</script>
<style id="sisantri-clean-base-css">
main table thead,
main table thead tr,
main table thead th {
    background: var(--theme-soft-bg, #ECFDF5) !important;
    background-color: var(--theme-soft-bg, #ECFDF5) !important;
    background-image: none !important;
    color: var(--theme-text-accent, #064E3B) !important;
    -webkit-text-fill-color: var(--theme-text-accent, #064E3B) !important;
    border-bottom-color: var(--theme-border-soft, #A7F3D0) !important;
    opacity: 1 !important;
}
main table thead th * {
    background: transparent !important;
    background-image: none !important;
    color: var(--theme-text-accent, #064E3B) !important;
    -webkit-text-fill-color: var(--theme-text-accent, #064E3B) !important;
    opacity: 1 !important;
}
main table tbody tr td:first-child,
main table tbody tr td:first-child * {
    color: #111827 !important;
    -webkit-text-fill-color: #111827 !important;
    opacity: 1 !important;
}
</style>
<style id="sisantri-delete-btn-red">
    form button[type="submit"].btn-delete-red,
    form[method="POST"] button[type="submit"],
    button[data-action="delete"],
    a[data-action="delete"] {
        background-color: #DC2626 !important;
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
        border-color: #B91C1C !important;
        opacity: 1 !important;
    }
    form button[type="submit"]:hover,
    button[data-action="delete"]:hover,
    a[data-action="delete"]:hover {
        background-color: #B91C1C !important;
        border-color: #991B1B !important;
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
    }
</style>
<script id="admin-attendance-guard">
(function () {
    function getAdminAttendanceUrl() {
        const parts = window.location.pathname.split('/').filter(Boolean);
        const idx = parts.indexOf('client');
        const slug = (idx !== -1 && parts[idx + 1]) ? parts[idx + 1] : 'al-hikmah';
        return '/client/' + slug + '/admin/attendance/1';
    }

    function rewriteEntriButton() {
        const target = getAdminAttendanceUrl();
        document.querySelectorAll('a, button').forEach(function (el) {
            const label = (el.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
            const href = (el.getAttribute('href') || '').toLowerCase();
            if (label.includes('entri absensi harian') || href.includes('guru/schedules')) {
                if (el.tagName === 'A') {
                    el.setAttribute('href', target);
                }
                el.setAttribute('data-href', target);
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (!window.location.pathname.includes('/admin/')) return;
        const el = e.target && e.target.closest ? e.target.closest('a, button, [role="button"]') : null;
        if (!el) return;

        const label = (el.textContent || '').replace(/\s+/g, ' ').trim().toLowerCase();
        const href = (el.getAttribute('href') || el.getAttribute('data-href') || '').toLowerCase();

        if (label.includes('entri absensi harian') || href.includes('guru/schedules')) {
            e.preventDefault();
            e.stopPropagation();
            if (typeof e.stopImmediatePropagation === 'function') {
                e.stopImmediatePropagation();
            }
            window.location.assign(getAdminAttendanceUrl());
        }
    }, true);

    rewriteEntriButton();
    document.addEventListener('DOMContentLoaded', rewriteEntriButton);
    window.addEventListener('load', rewriteEntriButton);
    setTimeout(rewriteEntriButton, 200);
})();
</script>
<script id="hard-redirect-guard">
(function () {
function getTarget() {
    const parts = window.location.pathname.split('/').filter(Boolean);
    const idx = parts.indexOf('client');
    const slug = (idx !== -1 && parts[idx + 1]) ? parts[idx + 1] : 'al-hikmah';
    return '/client/' + slug + '/admin/attendance/1';
}

const origAssign = window.location.assign.bind(window.location);
const origReplace = window.location.replace.bind(window.location);

window.location.assign = function (url) {
    if (window.location.pathname.includes('/admin/') && String(url).includes('/guru/schedules')) {
        return origAssign(getTarget());
    }
    return origAssign(url);
};

window.location.replace = function (url) {
    if (window.location.pathname.includes('/admin/') && String(url).includes('/guru/schedules')) {
        return origReplace(getTarget());
    }
    return origReplace(url);
};

document.addEventListener('click', function (e) {
    if (!window.location.pathname.includes('/admin/')) return;
    const a = e.target && e.target.closest ? e.target.closest('a') : null;
    if (!a) return;
    const txt = (a.textContent || '').toLowerCase();
    const href = (a.getAttribute('href') || '').toLowerCase();
    if (txt.includes('entri absensi harian') || href.includes('guru/schedules')) {
        e.preventDefault();
        e.stopPropagation();
        if (typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
        origAssign(getTarget());
    }
}, true);
})();
</script>
<style id="sisantri-modal-delete-fix">
[role="dialog"], [role="dialog"] *,
.modal, .modal *,
[id*="modal" i], [id*="modal" i] *,
[class*="modal" i], [class*="modal" i] * {
    opacity: 1 !important;
}
[role="dialog"] button, .modal button, [id*="modal" i] button, [class*="modal" i] button {
    color: #111827 !important;
    -webkit-text-fill-color: #111827 !important;
}
[role="dialog"] button[type="submit"],
[role="dialog"] .btn-danger,
[role="dialog"] [data-confirm],
.modal button[type="submit"],
.modal .btn-danger,
[id*="modal" i] button[type="submit"],
[class*="modal" i] button[type="submit"] {
    background-color: #DC2626 !important;
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
}
</style>
<script id="sisantri-modal-delete-guard">
(function () {
let pendingDeleteForm = null;

document.addEventListener('click', function (e) {
    const btn = e.target && e.target.closest ? e.target.closest('button, a, [role="button"]') : null;
    if (!btn) return;

    const form = btn.closest('form');
    const txt = (btn.textContent || '').trim().toLowerCase();

    if (form && (form.querySelector('input[name="_method"][value="DELETE"]') || /\/subjects\/\d+/.test(form.action || ''))) {
        pendingDeleteForm = form;
    }

    if (pendingDeleteForm && /^(hapus|delete|ya,\s*hapus|konfirmasi)$/i.test(txt) && !form) {
        e.preventDefault();
        e.stopPropagation();
        if (typeof pendingDeleteForm.requestSubmit === 'function') {
            pendingDeleteForm.requestSubmit();
        } else {
            pendingDeleteForm.submit();
        }
        pendingDeleteForm = null;
    }
}, true);
})();
</script>




<script id="sisantri-direct-delete-fix">
(function () {
let targetForm = null;
let watchTimer = null;

function killAllOtherCenterOverlays() {
    const centerModal = document.getElementById('sisantri-center-delete-modal');
    const vw = window.innerWidth || document.documentElement.clientWidth || 1280;
    const vh = window.innerHeight || document.documentElement.clientHeight || 720;

    document.querySelectorAll('div, section, aside, dialog, [role="dialog"]').forEach(function (el) {
        if (!el) return;
        if (el === centerModal || (centerModal && centerModal.contains(el))) return;
        if (el.id === 'app' || el.tagName === 'MAIN' || el.tagName === 'BODY' || el.tagName === 'HTML') return;

        const st = getComputedStyle(el);
        const rect = el.getBoundingClientRect();
        const isFloating = st.position === 'fixed' || st.position === 'absolute';
        const isCenterish = rect.width > 120 && rect.width < vw * 0.85 && rect.height > 60 && rect.height < vh * 0.75;
        const text = (el.textContent || '').trim();
        const looksLikeDeleteDialog = /KONFIRMASI\s+HAPUS|Yakin\s+ingin\s+menghapus/i.test(text) && rect.height < 360;

        if ((isFloating && isCenterish && el.children.length > 0 && !el.closest('table')) || looksLikeDeleteDialog) {
            el.style.setProperty('display', 'none', 'important');
            el.style.setProperty('visibility', 'hidden', 'important');
            el.style.setProperty('opacity', '0', 'important');
            el.style.setProperty('pointer-events', 'none', 'important');
        }
    });
}

function startWatch() {
    if (watchTimer) clearInterval(watchTimer);
    killAllOtherCenterOverlays();
    let count = 0;
    watchTimer = setInterval(function () {
        killAllOtherCenterOverlays();
        count++;
        if (count >= 30) {
            clearInterval(watchTimer);
            watchTimer = null;
        }
    }, 50);
}

function ensureModal() {
    let modal = document.getElementById('sisantri-center-delete-modal');
    if (modal) return modal;

    modal = document.createElement('div');
    modal.id = 'sisantri-center-delete-modal';
    modal.setAttribute('style', 'position:fixed;inset:0;z-index:2147483647;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,0.55);');
    modal.innerHTML = ''
        + '<div style="width:100%;max-width:400px;background:#FFFFFF;color:#111827;border-radius:16px;padding:24px;box-shadow:0 20px 50px rgba(0,0,0,0.3);border:1px solid #E5E7EB;opacity:1;">'
        + '  <h3 style="margin:0 0 8px 0;font-size:18px;font-weight:700;color:#111827;-webkit-text-fill-color:#111827;">Konfirmasi Hapus</h3>'
        + '  <p style="margin:0 0 20px 0;font-size:14px;color:#374151;-webkit-text-fill-color:#374151;">Yakin ingin menghapus data ini?</p>'
        + '  <div style="display:flex;justify-content:flex-end;gap:10px;">'
        + '    <button type="button" id="sisantri-btn-batal" style="padding:9px 16px;border-radius:10px;border:1px solid #9CA3AF;background:#F3F4F6;color:#111827;-webkit-text-fill-color:#111827;font-size:13px;font-weight:700;cursor:pointer;">Batal</button>'
        + '    <button type="button" id="sisantri-btn-hapus" style="padding:9px 18px;border-radius:10px;border:1px solid #B91C1C;background:#DC2626;color:#FFFFFF;-webkit-text-fill-color:#FFFFFF;font-size:13px;font-weight:700;cursor:pointer;">Hapus</button>'
        + '  </div>'
        + '</div>';

    document.body.appendChild(modal);

    document.getElementById('sisantri-btn-batal').addEventListener('click', function () {
        targetForm = null;
        modal.style.display = 'none';
        if (watchTimer) {
            clearInterval(watchTimer);
            watchTimer = null;
        }
    });

    document.getElementById('sisantri-btn-hapus').addEventListener('click', function () {
        const form = targetForm;
        targetForm = null;
        modal.style.display = 'none';
        if (!form) return;

        let methodInput = form.querySelector('input[name="_method"]');
        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
        } else {
            methodInput.value = 'DELETE';
        }

        HTMLFormElement.prototype.submit.call(form);
    });

    return modal;
}

document.addEventListener('click', function (e) {
    const btn = e.target && e.target.closest ? e.target.closest('form button[type="submit"], form input[type="submit"]') : null;
    if (!btn) return;

    const form = btn.closest('form');
    if (!form) return;

    const methodInput = form.querySelector('input[name="_method"]');
    const isDelete = (methodInput && methodInput.value.toUpperCase() === 'DELETE') || /\/subjects\/\d+/.test(form.action || '');
    if (!isDelete) return;

    e.preventDefault();
    e.stopPropagation();
    if (typeof e.stopImmediatePropagation === 'function') {
        e.stopImmediatePropagation();
    }

    targetForm = form;
    const modal = ensureModal();
    modal.style.display = 'flex';
    startWatch();
}, true);

document.addEventListener('DOMContentLoaded', function () {
    setTimeout(killAllOtherCenterOverlays, 100);
});
})();
</script>
</body>
</html>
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
