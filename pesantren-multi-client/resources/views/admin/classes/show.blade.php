<x-layouts.admin title="Detail Kelas">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    @endphp

    <div class="space-y-6">
        <div class="bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] rounded-2xl p-6 text-white shadow-sm flex flex-wrap items-center justify-between gap-4" data-class-header="1">
            <div class="flex items-center gap-4" data-class-header="1">
                <div class="w-14 h-14 rounded-2xl bg-emerald-950 text-white border border-emerald-200/40 border border-white/25 flex items-center justify-center text-xl font-extrabold" data-class-header="1">
                    {{ strtoupper(substr($class->name ?? 'K', 0, 2)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1" data-class-header="1">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#D1FAE5] text-[#065F46]">
                            {{ $class->academic_year ?? 'Tahun Ajaran' }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-200 text-amber-900">
                            {{ $class->level ?? 'Tingkat Kelas' }}
                        </span>
                    </div>
                    <h2 class="text-2xl font-bold">{{ $class->name }}</h2>
                    <p class="text-xs text-emerald-50/95 mt-0.5">
                        Wali Kelas: <span class="font-semibold text-white">{{ $class->homeroomTeacher->name ?? 'Belum ditentukan' }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2" data-class-header="1">
                <a href="{{ url('/client/' . $clientSlug . '/admin/classes') }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-950 text-white border border-emerald-200/40 hover:bg-white/25 text-white transition">
                    &larr; Kembali
                </a>
                <a href="{{ url('/client/' . $clientSlug . '/admin/classes/' . $class->id . '/edit') }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold bg-amber-400 hover:bg-amber-300 text-amber-950 shadow-xs transition">
                    Edit Kelas
                </a>
                <form action="{{ url('/client/' . $clientSlug . '/admin/classes/' . $class->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus kelas {{ $class->name }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-600 text-white border border-red-700 hover:bg-red-700 hover:border-red-800 transition cursor-pointer">Hapus</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] p-4 shadow-xs hover:shadow-sm transition-shadow">
                <p class="text-[11px] font-bold uppercase text-gray-400">Jumlah Santri</p>
                <p class="text-2xl font-bold text-[#065F46] mt-1">{{ $class->students->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-sky-100 border-t-4 border-t-sky-500 p-4 shadow-xs hover:shadow-sm transition-shadow">
                <p class="text-[11px] font-bold uppercase text-gray-400">Tahun Ajaran</p>
                <p class="text-lg font-bold text-sky-800 mt-1">{{ $class->academic_year ?? '-' }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-amber-100 border-t-4 border-t-amber-500 p-4 shadow-xs hover:shadow-sm transition-shadow">
                <p class="text-[11px] font-bold uppercase text-gray-400">Tingkat</p>
                <p class="text-lg font-bold text-amber-800 mt-1">{{ $class->level ?? '-' }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-emerald-100 shadow-xs overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100 flex items-center justify-between" data-class-header="1">
                <h3 class="text-sm font-bold text-[#065F46]">Daftar Santri di Kelas Ini</h3>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46]">
                    {{ $class->students->count() }} Santri
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#F5F5F5] border-b border-gray-100 text-[11px] font-bold font-semibold uppercase text-emerald-950 font-semibold tracking-wider">
                        <tr>
                            <th class="px-5 py-3 text-emerald-950 font-semibold tracking-wider">NIS</th>
                            <th class="px-5 py-3 text-emerald-950 font-semibold tracking-wider">Nama Santri</th>
                            <th class="px-5 py-3 text-emerald-950 font-semibold tracking-wider">L/P</th>
                            <th class="px-5 py-3 text-emerald-950 font-semibold tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($class->students as $st)
                            <tr class="hover:bg-[#ECFDF5]/50 transition">
                                <td class="px-5 py-3 font-semibold text-emerald-100">{{ $st->nis ?? '-' }}</td>
                                <td class="px-5 py-3 font-bold text-gray-900">{{ $st->full_name }}</td>
                                <td class="px-5 py-3">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                                        {{ $st->gender ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46]">
                                        {{ $st->status ?? 'active' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-emerald-100">Belum ada santri terdaftar di kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>





<style id="class-show-contrast-fix">
    /* Kotak inisial UL di kiri atas: latar hijau tua, teks putih */
    [data-class-header="1"] > div:first-child > div:first-child,
    [data-class-header="1"] > div:first-child > div:first-child * {
        background-color: #064E3B !important;
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
        opacity: 1 !important;
    }

    /* Teks identitas kelas (2025/2026, Ula 1A, Wali Kelas) di sebelah kotak UL -> gelap & terbaca jelas */
    [data-class-header="1"] > div:first-child > div:nth-child(2) h1,
    [data-class-header="1"] > div:first-child > div:nth-child(2) h2,
    [data-class-header="1"] > div:first-child > div:nth-child(2) p,
    [data-class-header="1"] > div:first-child > div:nth-child(2) span {
        color: #064E3B !important;
        -webkit-text-fill-color: #064E3B !important;
        opacity: 1 !important;
    }

    /* Tombol kanan atas: Kembali (putih), Edit Kelas (kuning/putih), Hapus (hijau/merah) */
    [data-class-header="1"] a[href*="classes"] {
        background-color: #FFFFFF !important;
        color: #1F2937 !important;
        -webkit-text-fill-color: #1F2937 !important;
        border: 1px solid #D1D5DB !important;
        opacity: 1 !important;
    }
    [data-class-header="1"] a[href*="edit"] {
        background-color: #F59E0B !important;
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
        border: none !important;
        opacity: 1 !important;
    }

    /* Header hijau "Daftar Santri di Kelas Ini" & pill "4 Santri" */
    [class*="from-[#065F46]"],
    [class*="bg-[#065F46]"],
    [class*="bg-[#047857]"] {
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
    }
    [class*="from-[#065F46]"] > span,
    [class*="bg-[#065F46]"] > span,
    [class*="bg-[#047857]"] > span {
        color: #064E3B !important;
        -webkit-text-fill-color: #064E3B !important;
    }
</style>
</x-layouts.admin>