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

    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm font-semibold">
            &#9888; {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl border t-theme-border shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gradient-to-r t-theme-banner border-b t-theme-border t-theme-text font-semibold tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider w-16">No</th>
                        <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider">Informasi Utama</th>
                        <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider">Keterangan</th>
                        <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3.5 text-[11px] font-bold t-theme-text uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($items as $idx => $teacher)
                        @php
                            $rowNum = method_exists($items, 'firstItem') && $items->firstItem()
                                ? $items->firstItem() + $idx
                                : $idx + 1;
                            $namaGuru = data_get($teacher, 'name') ?? data_get($teacher, 'full_name') ?? ('Guru #' . $rowNum);
                            $inisial = strtoupper(substr((string) $namaGuru, 0, 2));
                            $kodeGuru = data_get($teacher, 'code') ?? data_get($teacher, 'nip') ?? '-';
                            $statusVal = strtolower((string) (data_get($teacher, 'status') ?? 'active'));
                            $isAktif = in_array($statusVal, ['active', 'aktif', '1', 'true'], true)
                                || (bool) (data_get($teacher, 'is_active') ?? false);
                        @endphp
                        <tr class="hover:bg-[#ECFDF5]/60 transition">
                            <td class="px-5 py-3.5 font-semibold text-gray-600">{{ $rowNum }}</td>
                            <td class="px-5 py-3.5 font-bold text-gray-900">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 rounded-lg bg-[#D1FAE5] text-[#065F46] font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $inisial }}
                                    </span>
                                    <span>{{ $namaGuru }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                                    {{ $kodeGuru }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                @if($isAktif)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ url('/client/' . $clientSlug . '/admin/teachers/' . $teacher->id . '/edit') }}"
                                       class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition">
                                        Edit
                                    </a>
                                    <form action="{{ url('/client/' . $clientSlug . '/admin/teachers/' . $teacher->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data guru ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-600 text-white border border-red-700 hover:bg-red-700 hover:border-red-800 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data guru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($items, 'links'))
            <div class="border-t border-gray-100 px-5 py-3">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
</x-layouts.admin>
