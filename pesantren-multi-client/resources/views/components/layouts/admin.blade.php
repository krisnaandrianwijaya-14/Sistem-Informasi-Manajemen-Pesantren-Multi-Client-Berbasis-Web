<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard Admin' }} - SiSantri</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script>localStorage.setItem('flux.appearance', 'light')</script>
    @fluxAppearance
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-[#F5F5F5] [background-image:radial-gradient(#065F4614_1px,transparent_1px)] [background-size:18px_18px] text-gray-800 flex h-screen overflow-hidden antialiased">
    @php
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
    @endphp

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

            <a href="{{ route('client.dashboard', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*dashboard*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*dashboard*') ? 'bg-emerald-300' : 'bg-emerald-500/50' }}"></span>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('client.students.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*students*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*students*') ? 'bg-emerald-300' : 'bg-sky-500/60' }}"></span>
                <span>Data Santri</span>
            </a>

            <a href="{{ route('client.teachers.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*teachers*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*teachers*') ? 'bg-emerald-300' : 'bg-amber-500/60' }}"></span>
                <span>Data Guru</span>
            </a>

            <a href="{{ route('client.classes.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*classes*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*classes*') ? 'bg-emerald-300' : 'bg-teal-500/60' }}"></span>
                <span>Data Kelas</span>
            </a>

            <a href="{{ route('client.subjects.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*subjects*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*subjects*') ? 'bg-emerald-300' : 'bg-indigo-500/60' }}"></span>
                <span>Mata Pelajaran</span>
            </a>

            <a href="{{ route('client.schedules.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*schedules*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*schedules*') ? 'bg-emerald-300' : 'bg-rose-500/60' }}"></span>
                <span>Jadwal Pelajaran</span>
            </a>

            <a href="{{ route('client.attendance.recap', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*attendance-recap*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*attendance-recap*') ? 'bg-emerald-300' : 'bg-emerald-500/60' }}"></span>
                <span>Rekap Absensi</span>
            </a>

            <a href="{{ route('client.academic-recap.index', ['client' => $clientSlug]) }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*academic-recap*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('*academic-recap*') ? 'bg-emerald-300' : 'bg-teal-400' }}"></span>
                <span>Rekap Terpadu</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">Asrama & Kamtib</p>

            <a href="{{ url('/dormitory/rooms') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('dormitory/rooms*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('dormitory/rooms*') ? 'bg-emerald-300' : 'bg-emerald-500/60' }}"></span>
                <span>Kamar & Asrama</span>
            </a>

            <a href="{{ url('/dormitory/assignments') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('dormitory/assignments*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('dormitory/assignments*') ? 'bg-emerald-300' : 'bg-teal-500/60' }}"></span>
                <span>Penempatan Santri</span>
            </a>

            <a href="{{ url('/dormitory/attendance') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('dormitory/attendance*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('dormitory/attendance*') ? 'bg-emerald-300' : 'bg-sky-500/60' }}"></span>
                <span>Absensi Asrama</span>
            </a>

            <a href="{{ url('/dormitory/cards') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('dormitory/cards*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('dormitory/cards*') ? 'bg-emerald-300' : 'bg-cyan-500/60' }}"></span>
                <span>Kartu QR Santri</span>
            </a>

            <a href="{{ url('/dormitory/leaves') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('dormitory/leaves*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('dormitory/leaves*') ? 'bg-emerald-300' : 'bg-amber-500/60' }}"></span>
                <span>Perizinan Santri</span>
            </a>

            <a href="{{ url('/dormitory/wallets') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('dormitory/wallets*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('dormitory/wallets*') ? 'bg-emerald-300' : 'bg-purple-500/60' }}"></span>
                <span>Dompet & Top-up</span>
            </a>

            <a href="{{ url('/dormitory/scanner') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('dormitory/scanner*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full {{ request()->is('dormitory/scanner*') ? 'bg-emerald-300' : 'bg-rose-500/60' }}"></span>
                <span>Scanner Gerbang</span>
            </a>

            <p class="px-3 pt-4 text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2">Platform & Billing</p>

            <a href="{{ \Illuminate\Support\Facades\Route::has('client.billing.index') ? route('client.billing.index', ['client' => $clientSlug]) : url('/' . $clientSlug . '/billing') }}"
               class="flex items-center gap-3 px-3 py-2.5 text-sm rounded-lg transition {{ request()->is('*billing*') ? 'bg-[#065F46] text-white font-semibold shadow-xs' : 'text-gray-600 hover:bg-[#ECFDF5] hover:text-[#065F46] font-medium' }}">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                <span>Langganan & Tagihan</span>
            </a>
        </div>

        <div class="px-4 py-2 border-t border-emerald-100/80 bg-[#ECFDF5]/40 flex items-center justify-between">
            <span class="text-[11px] font-semibold text-gray-500">Akun Admin</span>
            <a href="{{ $profUrl }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition shadow-2xs shrink-0">
                <span>Edit Profil</span>
            </a>
        </div>
        <div class="h-16 border-t border-emerald-100 flex items-center px-5 gap-3 bg-gradient-to-r from-white via-[#F7FCF9] to-[#ECFDF5]">
            <div class="w-8 h-8 bg-[#065F46] text-white rounded-full flex items-center justify-center font-bold text-sm shadow-2xs">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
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
            <div class="flex items-center gap-3">
                <a href="{{ $profUrl }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition shadow-2xs shrink-0">
                    <span>Edit Profil</span>
                </a>
                <a href="{{ route('logout.get') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-600 bg-rose-50 hover:bg-rose-100 transition">Logout</a>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6 md:p-8">
            {{ $slot }}
        </div>
    </main>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts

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
</html>