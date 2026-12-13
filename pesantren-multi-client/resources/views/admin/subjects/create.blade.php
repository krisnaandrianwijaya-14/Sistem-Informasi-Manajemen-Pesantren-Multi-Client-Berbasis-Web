<x-layouts.admin title="Tambah Mata Pelajaran">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    @endphp

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Form Utama -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
            <div class="px-6 py-5 bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100/90 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#065F46] to-[#059669] text-white flex items-center justify-center font-bold text-sm shadow-2xs shrink-0">
                        {{ strtoupper(substr('Mata Pelajaran', 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Tambah Mata Pelajaran</h2>
                        <p class="text-xs text-emerald-100 mt-0.5">Kelola informasi Mata Pelajaran secara terstruktur.</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46] border border-emerald-200/80 shrink-0">
                    Mata Pelajaran
                </span>
            </div>

            <div class="p-6 space-y-6">
                @if ($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-xs">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ url('/client/' . $clientSlug . '/admin/subjects') }}" method="POST" class="space-y-6">
                    @csrf
                    

                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#065F46]">Informasi Mata Pelajaran</span>
                            <span class="h-px flex-1 bg-emerald-100"></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Mapel / Kitab</label>
                        <input type="text" name="code" value="{{ old('code') }}"  placeholder="Contoh: MP-FQH01"
                               class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Mata Pelajaran / Kitab *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Fiqih Safinatun Najah"
                               class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
                        <textarea name="description" rows="3"  placeholder="Catatan kurikulum atau kitab rujukan..."
                                  class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">{{ old('description') }}</textarea>
                    </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                        <span class="text-[11px] text-gray-400">Periksa kembali sebelum menyimpan</span>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ url('/client/' . $clientSlug . '/admin/subjects') }}"
                               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-amber-50 text-amber-800 border border-amber-200/80 hover:bg-amber-100 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-[#047857] to-[#0D9488] text-white shadow-xs hover:from-[#047857] hover:to-[#10B981] text-white shadow-xs transition">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <!-- Panel Samping -->
        <div class="lg:col-span-4 space-y-5">
            <div class="trc-hero relative overflow-hidden rounded-2xl p-6 text-white shadow-sm space-y-5">
                <div class="trc-deco pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full"></div>

                <div class="relative z-10 flex items-center justify-between gap-2">
                    <span class="trc-pill-dark inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold">
                        <span class="h-2 w-2 rounded-full bg-white"></span>
                        <span>Modul Akademik</span>
                    </span>
                </div>

                <div class="relative z-10 flex items-center gap-3.5">
                    <div id="src-avatar" class="trc-pill-dark flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-base font-extrabold">
                        M
                    </div>
                    <div class="min-w-0">
                        <div id="src-name" class="truncate text-lg font-bold leading-snug text-white">
                            Mata Pelajaran Baru
                        </div>
                        <div id="src-code" class="mt-0.5 truncate text-xs font-semibold tracking-wide text-white/90">
                            Kode: -
                        </div>
                    </div>
                </div>

                <div class="relative z-10 border-t border-white/20 pt-4 flex items-center justify-between gap-2">
                    <span class="text-sm font-semibold text-white">Status</span>
                    <span class="trc-pill-dark rounded-full px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider">
                        AKTIF
                    </span>
                </div>

                <div class="relative z-10 border-t border-white/20 pt-4 text-xs leading-relaxed text-white/95">
                    Data ini terhubung langsung dengan jadwal pelajaran, kelas, dan rekap kehadiran santri.
                </div>
            </div>

            <div class="trc-guide rounded-2xl bg-white p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="trc-accent text-base font-bold">Panduan Pengisian</h3>
                    <span class="trc-soft rounded-full px-3 py-0.5 text-xs font-semibold">Tips</span>
                </div>

                <ul class="space-y-3 text-sm leading-relaxed text-gray-700">
                    <li class="flex items-start gap-2.5">
                        <span class="trc-dot mt-2 h-1.5 w-1.5 shrink-0 rounded-full"></span>
                        <span>Kode mapel mempermudah penyusunan jadwal dan rekap nilai.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-sky-500"></span>
                        <span>Tuliskan nama kitab rujukan pada nama mapel jika diperlukan.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                        <span>Deskripsi bersifat opsional sebagai catatan kurikulum.</span>
                    </li>
                </ul>

                <div class="pt-3 border-t border-gray-100">
                    <a href="{{ url('/client/' . $clientSlug . '/admin/subjects') }}"
                       class="trc-soft w-full inline-flex items-center justify-center rounded-xl border px-4 py-2 text-xs font-bold transition">
                        &larr; Kembali ke Data Mata Pelajaran
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style id="subject-right-card-sync">
        [data-sisantri-theme] .trc-hero,
        .trc-hero {
            background: linear-gradient(135deg, var(--theme-primary, #881337) 0%, var(--theme-hover, #9F1239) 100%) !important;
            color: #FFFFFF !important;
            -webkit-text-fill-color: #FFFFFF !important;
        }
        [data-sisantri-theme] .trc-hero *,
        .trc-hero * {
            color: #FFFFFF !important;
            -webkit-text-fill-color: #FFFFFF !important;
        }
        .trc-deco {
            background-color: rgba(255, 255, 255, 0.14) !important;
        }
        [data-sisantri-theme] .trc-pill-dark,
        .trc-pill-dark {
            background-color: rgba(0, 0, 0, 0.28) !important;
            color: #FFFFFF !important;
            -webkit-text-fill-color: #FFFFFF !important;
            border: 1px solid rgba(255, 255, 255, 0.26) !important;
        }
        .trc-guide {
            border: 1px solid #F3F4F6 !important;
            border-left: 4px solid var(--theme-primary, #881337) !important;
        }
        [data-sisantri-theme] .trc-accent,
        .trc-accent {
            color: var(--theme-text-accent, var(--theme-primary, #881337)) !important;
            -webkit-text-fill-color: var(--theme-text-accent, var(--theme-primary, #881337)) !important;
        }
        [data-sisantri-theme] .trc-soft,
        .trc-soft {
            background-color: var(--theme-soft-bg, #FFE4E6) !important;
            color: var(--theme-text-accent, var(--theme-primary, #881337)) !important;
            -webkit-text-fill-color: var(--theme-text-accent, var(--theme-primary, #881337)) !important;
            border-color: var(--theme-border-soft, #FECDD3) !important;
        }
        .trc-dot {
            background-color: var(--theme-primary, #881337) !important;
        }
    </style>

    <script id="subject-right-card-script">
        (function () {
            const nameInput = document.querySelector('input[name="name"]');
            const codeInput = document.querySelector('input[name="code"]');

            const avatarEl = document.getElementById('src-avatar');
            const nameEl = document.getElementById('src-name');
            const codeEl = document.getElementById('src-code');

            const syncPreview = () => {
                const rawName = (nameInput && nameInput.value ? nameInput.value : '').trim();
                if (nameEl) nameEl.textContent = rawName !== '' ? rawName : 'Mata Pelajaran Baru';
                if (avatarEl) avatarEl.textContent = (rawName !== '' ? rawName : 'M').charAt(0).toUpperCase();

                const rawCode = (codeInput && codeInput.value ? codeInput.value : '').trim();
                if (codeEl) codeEl.textContent = 'Kode: ' + (rawCode !== '' ? rawCode : '-');
            };

            syncPreview();
            [nameInput, codeInput].forEach((el) => {
                if (!el) return;
                el.addEventListener('input', syncPreview);
                el.addEventListener('change', syncPreview);
            });
        })();
    </script>
</x-layouts.admin>