<x-layouts.admin title="Mata Pelajaran">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
        $items = $subjects ?? collect();
    @endphp

    <div class="space-y-6">
            <div id="subjects-hero-banner"
         style="background: linear-gradient(135deg, #065F46 0%, #047857 55%, #0F766E 100%) !important; color: #FFFFFF !important;"
         class="rounded-2xl p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div style="background: transparent !important; background-color: transparent !important; box-shadow: none !important; color: #FFFFFF !important;"
             class="space-y-1.5 min-w-0">
            <span style="display: inline-block; background-color: #022C22 !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important; border: 1px solid rgba(255, 255, 255, 0.35) !important; box-shadow: none !important;"
                  class="px-3 py-1 rounded-full text-[11px] font-semibold mb-1">
                Kurikulum Akademik
            </span>
            <h2 style="background: transparent !important; background-color: transparent !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important; box-shadow: none !important;"
                class="text-2xl font-bold tracking-tight">
                Mata Pelajaran
            </h2>
            <p style="background: transparent !important; background-color: transparent !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important; box-shadow: none !important;"
               class="text-xs sm:text-sm">
                Kelola daftar kitab, mata pelajaran diniyah &amp; umum.
            </p>
        </div>
        <a href="{{ url('/client/' . $clientSlug . '/admin/subjects/create') }}"
           style="background-color: #FFFFFF !important; color: #064E3B !important; -webkit-text-fill-color: #064E3B !important; box-shadow: none !important;"
           class="inline-flex items-center gap-2 hover:bg-emerald-50 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition shrink-0">
            <span style="background: transparent !important; color: #064E3B !important; -webkit-text-fill-color: #064E3B !important;">+ Tambah Mata Pelajaran</span>
        </a>
    </div>

        @if(session('success'))
            <div class="bg-[#D1FAE5] border border-emerald-300 text-[#065F46] px-4 py-3 rounded-xl text-sm font-semibold">
                &#10003; {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-emerald-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100 text-emerald-950 font-semibold tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">No</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">Informasi Utama</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">Keterangan</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-right text-emerald-950 font-semibold tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($items as $idx => $row)
                            @php
                                $mainLabel = $row->name ?? $row->full_name ?? $row->title ?? $row->subject->name ?? ('Item #' . ($idx + 1));
                                $subLabel = $row->code ?? $row->nip ?? $row->day ?? $row->schoolClass->name ?? '-';
                            @endphp
                            <tr class="hover:bg-[#ECFDF5]/60 transition">
                                <td class="px-5 py-3.5 font-semibold text-emerald-100">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3.5 font-bold text-gray-900">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-lg bg-[#D1FAE5] text-[#065F46] font-bold text-xs flex items-center justify-center">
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
                                        @if(\Illuminate\Support\Facades\Route::has('client.admin.' . 'subjects' . '.edit'))
                                            <a href="{{ url('/client/' . $clientSlug . '/admin/subjects/' . $row->id . '/edit') }}"
                                               class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition">
                                                Edit
                                            </a>
                                        @endif
                                        <form action="{{ url('/client/' . $clientSlug . '/admin/subjects/' . $row->id) }}"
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
                                <td colspan="4" class="px-5 py-10 text-center text-emerald-100">Belum ada data Mata Pelajaran.</td>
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

    @if(session('error'))
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl text-sm font-semibold">
            &#9888; {{ session('error') }}
        </div>
    @endif




<style id="subjects-banner-fix">
    #subjects-hero-banner,
    #subjects-hero-banner div,
    #subjects-hero-banner h2,
    #subjects-hero-banner p {
        background-color: transparent !important;
        box-shadow: none !important;
        opacity: 1 !important;
    }
    #subjects-hero-banner {
        background: linear-gradient(135deg, #065F46 0%, #047857 55%, #0F766E 100%) !important;
    }
    #subjects-hero-banner h2,
    #subjects-hero-banner p,
    #subjects-hero-banner span {
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
        opacity: 1 !important;
    }
    #subjects-hero-banner span {
        background-color: #022C22 !important;
        border: 1px solid rgba(255, 255, 255, 0.35) !important;
    }
    #subjects-hero-banner a,
    #subjects-hero-banner a span {
        background-color: #FFFFFF !important;
        color: #064E3B !important;
        -webkit-text-fill-color: #064E3B !important;
        border: none !important;
    }
</style>
</x-layouts.admin>