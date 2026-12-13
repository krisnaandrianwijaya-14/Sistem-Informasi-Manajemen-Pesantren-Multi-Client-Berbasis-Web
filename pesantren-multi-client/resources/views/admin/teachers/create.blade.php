<x-layouts.admin title="Tambah Guru">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    @endphp

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Form Utama -->
        <div class="lg:col-span-8 bg-white rounded-2xl border t-theme-border border-t-4 t-theme-top shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
            <div class="px-6 py-5 bg-gradient-to-r t-theme-banner border-b t-theme-border flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br t-theme-banner text-white flex items-center justify-center font-bold text-sm shadow-2xs shrink-0">
                        {{ strtoupper(substr('Guru', 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Tambah Guru</h2>
                        <p class="text-xs t-theme-text mt-0.5">Kelola informasi Data Guru secara terstruktur.</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold t-theme-soft t-theme-text border t-theme-border shrink-0">
                    Data Guru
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

                <form action="{{ url('/client/' . $clientSlug . '/admin/teachers') }}" method="POST" class="space-y-6">
                    @csrf
                    

                    <div class="space-y-4">

                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full t-theme-dot"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider t-theme-text">Informasi Guru</span>
                            <span class="h-px flex-1 t-theme-soft"></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">NIP / Kode Ustadz</label>
                        <input type="text" name="nip" value="{{ old('nip') }}"  placeholder="Contoh: GR-202601"
                               class="w-full rounded-xl border t-theme-border bg-[#FAFAFA] focus:bg-white t-theme-input px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap Ustadz / Guru *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap beserta gelar"
                               class="w-full rounded-xl border t-theme-border bg-[#FAFAFA] focus:bg-white t-theme-input px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"  placeholder="ustadz@pesantren.id"
                               class="w-full rounded-xl border t-theme-border bg-[#FAFAFA] focus:bg-white t-theme-input px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}"  placeholder="08xxxxxxxxxx"
                               class="w-full rounded-xl border t-theme-border bg-[#FAFAFA] focus:bg-white t-theme-input px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Bidang Keahlian / Kitab</label>
                        <input type="text" name="specialization" value="{{ old('specialization') }}"  placeholder="Contoh: Fiqih, Nahwu, Tahfidz"
                               class="w-full rounded-xl border t-theme-border bg-[#FAFAFA] focus:bg-white t-theme-input px-3.5 py-2 text-sm transition">
                    </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                        <span class="text-[11px] text-gray-600 tc-form-note">Periksa kembali sebelum menyimpan</span>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ url('/client/' . $clientSlug . '/admin/teachers') }}"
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
        <section id="trc-hero-card" class="relative overflow-hidden rounded-2xl p-6 shadow-sm space-y-5"
                 style="background: linear-gradient(135deg, var(--theme-primary, #881337) 0%, var(--theme-hover, #9F1239) 100%) !important; color: #FFFFFF !important;">
            <i class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full"
               style="background-color: rgba(255, 255, 255, 0.14) !important;"></i>

            <p class="relative z-10 m-0 flex items-center gap-2" style="background: transparent !important; background-color: transparent !important;">
                <span id="trc-top-pill" class="inline-flex items-center gap-2 whitespace-nowrap rounded-full px-3.5 py-1 text-xs font-semibold"
                      style="display:inline-flex !important; width:auto !important; min-width:fit-content !important; background-color:rgba(0,0,0,0.35) !important; background-image:none !important; color:#FFFFFF !important; -webkit-text-fill-color:#FFFFFF !important; border:1px solid rgba(255,255,255,0.25) !important;">
                    <i class="inline-block h-2 w-2 shrink-0 rounded-full" style="background-color:#FFFFFF !important;"></i>
                    Modul Akademik
                </span>
            </p>

            <header class="relative z-10 flex items-center gap-3.5" style="background: transparent !important; background-color: transparent !important;">
                <strong id="trc-avatar" class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-base font-extrabold"
                        style="background-color: rgba(0, 0, 0, 0.35) !important; background-image:none !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                    G
                </strong>
                <hgroup class="min-w-0" style="background: transparent !important; background-color: transparent !important;">
                    <p id="trc-name" class="m-0 truncate text-lg font-bold leading-snug"
                       style="background: transparent !important; background-color: transparent !important; background-image: none !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important;">
                        Calon Guru / Ustadz
                    </p>
                    <p id="trc-code" class="m-0 mt-0.5 truncate text-xs font-semibold tracking-wide"
                       style="background: transparent !important; background-color: transparent !important; background-image: none !important; color: rgba(255, 255, 255, 0.92) !important; -webkit-text-fill-color: rgba(255, 255, 255, 0.92) !important;">
                        NIP: -
                    </p>
                </hgroup>
            </header>

            <p class="relative z-10 m-0 pt-4 flex items-center justify-between gap-2"
               style="background: transparent !important; background-color: transparent !important; border-top: 1px solid rgba(255, 255, 255, 0.22) !important;">
                <strong class="text-sm font-semibold"
                        style="background: transparent !important; background-color: transparent !important; background-image: none !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important;">
                    Status
                </strong>
                <small id="trc-status-badge" class="rounded-full px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider"
                       style="background-color: rgba(0, 0, 0, 0.35) !important; background-image: none !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                    AKTIF
                </small>
            </p>

            <p class="relative z-10 m-0 pt-4 text-xs leading-relaxed"
               style="background: transparent !important; background-color: transparent !important; background-image: none !important; border-top: 1px solid rgba(255, 255, 255, 0.22) !important; color: rgba(255, 255, 255, 0.95) !important; -webkit-text-fill-color: rgba(255, 255, 255, 0.95) !important;">
                Data ini terhubung langsung dengan jadwal pelajaran, kelas, dan rekap kehadiran santri.
            </p>
        </section>

        <div class="rounded-2xl bg-white p-6 shadow-xs space-y-4"
             style="border: 1px solid #F3F4F6; border-left: 4px solid var(--theme-primary, #881337);">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-base font-bold"
                    style="color: var(--theme-text-accent, var(--theme-primary, #881337)); -webkit-text-fill-color: var(--theme-text-accent, var(--theme-primary, #881337));">
                    Panduan Pengisian
                </h3>
                <span class="rounded-full px-3 py-0.5 text-xs font-semibold"
                      style="background-color: var(--theme-soft-bg, #FFE4E6); color: var(--theme-text-accent, var(--theme-primary, #881337)); -webkit-text-fill-color: var(--theme-text-accent, var(--theme-primary, #881337));">
                    Tips
                </span>
            </div>

            <ul class="space-y-3 text-sm leading-relaxed" style="color: #374151; -webkit-text-fill-color: #374151;">
                <li class="flex items-start gap-2.5">
                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full"
                          style="background-color: var(--theme-primary, #881337);"></span>
                    <span>Gunakan nama lengkap beserta gelar akademik atau kepesantrenan.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-sky-500"></span>
                    <span>Isi nomor WhatsApp aktif untuk koordinasi jadwal KBM.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                    <span>Bidang keahlian membantu pemetaan pengampu mata pelajaran.</span>
                </li>
            </ul>

            <div class="pt-3 border-t border-gray-100">
                <a href="{{ url('/client/' . $clientSlug . '/admin/teachers') }}"
                   class="w-full inline-flex items-center justify-center rounded-xl border px-4 py-2 text-xs font-bold transition"
                   style="background-color: var(--theme-soft-bg, #FFE4E6); color: var(--theme-text-accent, var(--theme-primary, #881337)); -webkit-text-fill-color: var(--theme-text-accent, var(--theme-primary, #881337)); border-color: var(--theme-border-soft, #FECDD3);">
                    &larr; Kembali ke Data Guru
                </a>
            </div>
        </div>
    </div>
</div>

<script id="teacher-right-card-script">
    (function () {
        const nameInput = document.querySelector('input[name="name"]');
        const codeInput = document.querySelector('input[name="nip"], input[name="employee_number"]');

        const avatarEl = document.getElementById('trc-avatar');
        const nameEl = document.getElementById('trc-name');
        const codeEl = document.getElementById('trc-code');

        const syncPreview = () => {
            const rawName = (nameInput && nameInput.value ? nameInput.value : '').trim();
            const displayName = rawName !== '' ? rawName : 'Calon Guru / Ustadz';
            if (nameEl) nameEl.textContent = displayName;
            if (avatarEl) avatarEl.textContent = (rawName !== '' ? rawName : 'G').charAt(0).toUpperCase();

            const rawCode = (codeInput && codeInput.value ? codeInput.value : '').trim();
            if (codeEl) codeEl.textContent = 'NIP: ' + (rawCode !== '' ? rawCode : '-');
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