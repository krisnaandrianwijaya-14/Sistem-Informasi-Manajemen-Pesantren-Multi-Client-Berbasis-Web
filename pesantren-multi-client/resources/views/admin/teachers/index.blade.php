<x-layouts.admin title="Data Guru">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
        $items = $teachers ?? collect();
    @endphp

    <div class="space-y-6">
        <div class="bg-gradient-to-r t-theme-banner rounded-2xl p-6 text-white shadow-sm flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-white/15 text-emerald-50 mb-2">
                    Pengajar Pesantren
                </span>
                <h2 class="text-2xl font-bold tracking-tight">Data Guru</h2>
                <p class="text-xs sm:text-sm text-emerald-50/95 mt-1">Kelola data ustadz, pengajar, dan tenaga kependidikan.</p>
            </div>
            <a href="{{ url('/client/' . $clientSlug . '/admin/teachers/create') }}"
               class="inline-flex items-center gap-2 bg-white t-theme-text hover:t-theme-soft px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-xs transition">
                <span>+ Tambah Data Guru</span>
            </a>
        </div>

        @if(session('success'))
            <div class="t-theme-soft border t-theme-border t-theme-text px-4 py-3 rounded-xl text-sm font-semibold">
                &#10003; {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border t-theme-border shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gradient-to-r t-theme-banner border-b t-theme-border t-theme-text font-semibold tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider t-theme-text font-semibold tracking-wider">No</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider t-theme-text font-semibold tracking-wider">Informasi Utama</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider t-theme-text font-semibold tracking-wider">Keterangan</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider text-right t-theme-text font-semibold tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($items as $idx => $row)
                            @php
                                $mainLabel = $row->name ?? $row->full_name ?? $row->title ?? $row->subject->name ?? ('Item #' . ($idx + 1));
                                $subLabel = $row->code ?? $row->nip ?? $row->day ?? $row->schoolClass->name ?? '-';
                            @endphp
                            <tr class="hover:t-theme-soft/60 transition">
                                <td class="px-5 py-3.5 font-semibold t-theme-text">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3.5 font-bold text-gray-900">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-lg t-theme-soft t-theme-text font-bold text-xs flex items-center justify-center">
                                            {{ strtoupper(substr($mainLabel, 0, 2)) }}
                                        </span>
                                        <span>{{ $mainLabel }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                                        {{ $subLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if(\Illuminate\Support\Facades\Route::has('client.admin.' . 'teachers' . '.edit'))
                                            <a href="{{ url('/client/' . $clientSlug . '/admin/teachers/' . $row->id . '/edit') }}"
                                               class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition">
                                                Edit
                                            </a>
                                        @endif
                                        <form action="{{ url('/client/' . $clientSlug . '/admin/teachers/' . $row->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-600 text-white border border-red-700 hover:bg-red-700 hover:border-red-800 transition cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center t-theme-text">Belum ada data Data Guru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($items, 'links'))
            <div>{{ $items->links() }}</div>
        @endif
    </div>
<style id="teachers-dynamic-theme-sync">
[data-sisantri-theme] .t-theme-banner,
[data-sisantri-theme] .t-theme-btn {
background-image: linear-gradient(135deg, var(--theme-primary, #065F46) 0%, var(--theme-hover, #047857) 100%) !important;
background-color: var(--theme-primary, #065F46) !important;
color: #FFFFFF !important;
-webkit-text-fill-color: #FFFFFF !important;
}
[data-sisantri-theme] .t-theme-btn:hover {
background-color: var(--theme-hover, #047857) !important;
}
[data-sisantri-theme] .t-theme-soft {
background-color: var(--theme-soft-bg, #ECFDF5) !important;
color: var(--theme-text-accent, #065F46) !important;
-webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
border-color: var(--theme-border-soft, #A7F3D0) !important;
}
[data-sisantri-theme] .t-theme-text {
color: var(--theme-text-accent, #065F46) !important;
-webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
}
[data-sisantri-theme] .t-theme-border {
border-color: var(--theme-border-soft, #A7F3D0) !important;
}
[data-sisantri-theme] .t-theme-top {
border-top-color: var(--theme-primary, #065F46) !important;
}
[data-sisantri-theme] .t-theme-left {
border-left-color: var(--theme-primary, #065F46) !important;
}
[data-sisantri-theme] .t-theme-dot {
background-color: var(--theme-primary, #065F46) !important;
}
[data-sisantri-theme] .t-theme-input:focus {
border-color: var(--theme-primary, #059669) !important;
}
</style>
</x-layouts.admin>