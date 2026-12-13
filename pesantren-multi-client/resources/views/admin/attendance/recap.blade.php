<x-layouts.admin title="Rekap Absensi">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug
            ?? $clientParam
            ?? auth()->user()?->defaultClientSlug()
            ?? 'al-hikmah';
    @endphp

    <div class="max-w-6xl mx-auto space-y-6">
        <!-- Header Banner -->
        <div class="bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-white/15 text-emerald-50 mb-2">
                    Laporan &amp; Akumulasi Kehadiran
                </span>
                <h2 class="text-2xl font-bold tracking-tight">Rekap Absensi Santri</h2>
                <p class="text-xs sm:text-sm text-emerald-50/95 mt-1">Akumulasi kehadiran santri berdasarkan data yang telah diinput oleh guru.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <span class="px-3 py-1.5 rounded-xl bg-[#D1FAE5] text-[#065F46]">Hadir</span>
                <span class="px-3 py-1.5 rounded-xl bg-sky-100 text-sky-800">Izin</span>
                <span class="px-3 py-1.5 rounded-xl bg-amber-100 text-amber-800">Sakit</span>
                <span class="px-3 py-1.5 rounded-xl bg-rose-100 text-rose-800">Alpa</span>
            </div>
        </div>

        <!-- Kartu Filter -->
        <div class="bg-white p-5 rounded-2xl shadow-xs border border-emerald-100 border-t-4 border-t-[#065F46] hover:shadow-sm transition-shadow">
            <form id="recap-filter-form" action="{{ url('/client/' . $clientSlug . '/admin/attendance-recap') }}" method="GET" class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[220px] max-w-xs">
                    <label class="block text-[11px] font-bold text-[#065F46] uppercase tracking-wider mb-1.5">Filter Kelas</label>
                    <select name="class_id" class="w-full rounded-xl border border-emerald-200 bg-[#FAFAFA] focus:bg-white focus:border-[#065F46] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2.5 text-sm font-medium text-gray-800">
                        <option value="">Semua Kelas</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button id="recap-filter-btn" type="submit" class="bg-gradient-to-r from-[#047857] to-[#0D9488] text-white shadow-xs hover:from-[#047857] hover:to-[#10B981] text-white px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-xs transition">
                    Terapkan Filter
                </button>
            </form>
        </div>

        <!-- Tabel Rekap -->
        <div class="bg-white rounded-2xl shadow-xs border border-emerald-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100 text-emerald-950 font-semibold tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">Nama Santri</th>
                            <th class="px-6 py-4 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">Kelas</th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wider text-center text-emerald-950 font-semibold tracking-wider">
                                <span class="px-2.5 py-1 rounded-full bg-[#D1FAE5] text-[#065F46] font-bold">Hadir</span>
                            </th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wider text-center text-emerald-950 font-semibold tracking-wider">
                                <span class="px-2.5 py-1 rounded-full bg-sky-100 text-sky-800 font-bold">Izin</span>
                            </th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wider text-center text-emerald-950 font-semibold tracking-wider">
                                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold">Sakit</span>
                            </th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wider text-center text-emerald-950 font-semibold tracking-wider">
                                <span class="px-2.5 py-1 rounded-full bg-rose-100 text-rose-800 font-bold">Alpa</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($recaps as $recap)
                        <tr class="hover:bg-[#ECFDF5]/60 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900">
                                <div class="flex items-center gap-2.5">
                                    @php $__avPalette = ['bg-teal-600 text-white', 'bg-sky-500 text-white', 'bg-cyan-500 text-white', 'bg-indigo-600 text-white', 'bg-blue-600 text-white', 'bg-emerald-600 text-white', 'bg-amber-500 text-white', 'bg-emerald-500 text-white', 'bg-cyan-600 text-white', 'bg-amber-600 text-white'][$loop->index % 10]; @endphp
<span class="w-8 h-8 rounded-full {{ $__avPalette }} text-xs font-bold flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr(($recap['student']->full_name ?: $recap['student']->name ?: 'S'), 0, 1)) }}
                                    </span>
                                    <span>{{ $recap['student']->full_name ?: $recap['student']->name ?: '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                                    {{ $recap['student']->classRoom->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block min-w-[2.25rem] px-2.5 py-1 rounded-lg bg-[#ECFDF5] text-[#065F46] font-bold border border-emerald-200/80">
                                    {{ $recap['hadir'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block min-w-[2.25rem] px-2.5 py-1 rounded-lg bg-sky-50 text-sky-800 font-bold border border-sky-200/80">
                                    {{ $recap['izin'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block min-w-[2.25rem] px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 font-bold border border-amber-200/80">
                                    {{ $recap['sakit'] }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block min-w-[2.25rem] px-2.5 py-1 rounded-lg bg-rose-50 text-rose-800 font-bold border border-rose-200/80">
                                    {{ $recap['alpa'] }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center">
                                <div class="inline-flex flex-col items-center gap-1.5 text-gray-500">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#ECFDF5] text-[#065F46]">Info Kehadiran</span>
                                    <span>Belum ada data absensi yang tercatat.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<script id="recap-filter-btn-fix">
(function () {
function getTargetUrl() {
    const selectEl = document.querySelector('select[name="class_id"]');
    const formEl = (selectEl && selectEl.closest('form')) || document.getElementById('recap-filter-form') || document.querySelector('form[action*="attendance-recap"]');
    const actionAttr = formEl ? formEl.getAttribute('action') : '';
    const baseUrl = (actionAttr && actionAttr.trim() !== '') ? actionAttr.trim() : window.location.pathname;
    const urlObj = new URL(baseUrl, window.location.origin);

    if (selectEl && selectEl.value !== '') {
        urlObj.searchParams.set('class_id', selectEl.value);
    } else {
        urlObj.searchParams.delete('class_id');
    }
    return urlObj.toString();
}

function navigateFilter() {
    const nextUrl = getTargetUrl();
    if (window.location.href !== nextUrl) {
        window.location.assign(nextUrl);
    } else {
        window.location.reload();
    }
}

function matchesFilterButton(el) {
    if (!el || typeof el.closest !== 'function') return false;
    const hit = el.closest('button, a, [role="button"], input[type="submit"]');
    if (!hit) return false;
    const txt = (hit.textContent || hit.value || '').trim().toLowerCase();
    return hit.id === 'recap-filter-btn' || txt === 'filter' || txt === 'terapkan filter';
}

['pointerdown', 'mousedown', 'click'].forEach(function (evtName) {
    window.addEventListener(evtName, function (e) {
        if (!matchesFilterButton(e.target)) return;
        e.preventDefault();
        e.stopPropagation();
        if (typeof e.stopImmediatePropagation === 'function') {
            e.stopImmediatePropagation();
        }
        if (evtName === 'click') {
            navigateFilter();
        }
    }, true);
});

document.addEventListener('change', function (e) {
    if (e.target && e.target.matches('select[name="class_id"]')) {
        navigateFilter();
    }
}, true);
})();
</script>
</x-layouts.admin>