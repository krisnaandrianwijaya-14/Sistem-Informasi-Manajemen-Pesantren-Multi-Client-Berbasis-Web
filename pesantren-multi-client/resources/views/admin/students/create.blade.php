<x-layouts.admin title="Tambah Santri">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'demo';
    @endphp

    <div class="-m-6 p-6 min-h-full bg-gradient-to-br from-[#F5F5F5] via-[#ECFDF5]/55 to-sky-50/50">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Form Utama (Tetap Satu Kartu Menyatu) -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
                <div class="px-6 py-5 bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100/90 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#065F46] to-[#059669] text-white flex items-center justify-center shadow-2xs shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-white">Tambah Data Santri</h2>
                            <p class="text-xs text-emerald-100 mt-0.5">Lengkapi informasi santri di bawah ini dengan tepat.</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46] border border-emerald-200/80 shrink-0">
                        Data Santri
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

                    <form action="{{ client_route('client.admin.students.store', ['client' => $clientSlug]) }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#065F46]">Identitas Utama</span>
                                <span class="h-px flex-1 bg-emerald-100"></span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">NIS *</label>
                                    <input type="text" name="nis" value="{{ old('nis') }}" required
                                           class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition @error('nis') border-rose-500 @enderror">
                                    @error('nis') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap *</label>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}" required
                                           class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition @error('full_name') border-rose-500 @enderror">
                                    @error('full_name') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Gender *</label>
                                    <select name="gender" required
                                            class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                                        <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kelas</label>
                                    <select name="class_id"
                                            class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                        <option value="">- Pilih Kelas -</option>
                                        @foreach($classes as $k)
                                            <option value="{{ $k->id }}" {{ old('class_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-800">Kelahiran &amp; Orang Tua</span>
                                <span class="h-px flex-1 bg-sky-100"></span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tempat Lahir</label>
                                    <input type="text" name="birth_place" value="{{ old('birth_place') }}"
                                           class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                                           class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Ayah</label>
                                    <input type="text" name="father_name" value="{{ old('father_name') }}"
                                           class="w-full rounded-xl border border-amber-200/90 bg-[#FAFAFA] focus:bg-white focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Ibu</label>
                                    <input type="text" name="mother_name" value="{{ old('mother_name') }}"
                                           class="w-full rounded-xl border border-amber-200/90 bg-[#FAFAFA] focus:bg-white focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 px-3.5 py-2 text-sm transition">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-teal-800">Kontak &amp; Domisili</span>
                                <span class="h-px flex-1 bg-teal-100"></span>
                            </div>

                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP</label>
                                    <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                           class="w-full rounded-xl border border-teal-200/90 bg-[#FAFAFA] focus:bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat</label>
                                    <textarea name="address" rows="3"
                                              class="w-full rounded-xl border border-teal-200/90 bg-[#FAFAFA] focus:bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 px-3.5 py-2 text-sm transition">{{ old('address') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                            <span class="text-[11px] text-gray-400">Pastikan data sudah sesuai sebelum disimpan</span>
                            <div class="flex items-center gap-2.5">
                                <a href="{{ client_route('client.admin.students.index', ['client' => $clientSlug]) }}"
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
        <section id="stc-hero-card" class="relative overflow-hidden rounded-2xl p-6 shadow-sm space-y-5"
                 style="background: linear-gradient(135deg, var(--theme-primary, #881337) 0%, var(--theme-hover, #9F1239) 100%) !important; color: #FFFFFF !important;">
            <i class="pointer-events-none absolute -right-8 -top-8 h-32 w-32 rounded-full"
               style="background-color: rgba(255, 255, 255, 0.14) !important;"></i>

            <p class="relative z-10 m-0 flex items-center gap-2" style="background: transparent !important; background-color: transparent !important;">
                <span id="stc-top-pill" class="inline-flex items-center gap-2 whitespace-nowrap rounded-full px-3.5 py-1 text-xs font-semibold" style="display:inline-flex !important; width:auto !important; min-width:fit-content !important; background-color:rgba(0,0,0,0.35) !important; background-image:none !important; color:#FFFFFF !important; -webkit-text-fill-color:#FFFFFF !important; border:1px solid rgba(255,255,255,0.25) !important;"><i class="inline-block h-2 w-2 shrink-0 rounded-full" style="background-color:#FFFFFF !important;"></i>Panduan Pengisian</span>
            </p>

            <header class="relative z-10 flex items-center gap-3.5" style="background: transparent !important; background-color: transparent !important;">
                <strong id="stc-avatar" class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-base font-extrabold"
                        style="background-color: rgba(0, 0, 0, 0.35) !important; background-image: none !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                    S
                </strong>
                <hgroup class="min-w-0" style="background: transparent !important; background-color: transparent !important;">
                    <p id="stc-name" class="m-0 truncate text-lg font-bold leading-snug"
                       style="background: transparent !important; background-color: transparent !important; background-image: none !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important;">
                        Calon Santri Baru
                    </p>
                    <p id="stc-meta" class="m-0 mt-0.5 truncate text-xs font-semibold tracking-wide"
                       style="background: transparent !important; background-color: transparent !important; background-image: none !important; color: rgba(255, 255, 255, 0.92) !important; -webkit-text-fill-color: rgba(255, 255, 255, 0.92) !important;">
                        NIS: - • Kelas belum dipilih
                    </p>
                </hgroup>
            </header>

            <p class="relative z-10 m-0 pt-4 flex items-center justify-between gap-2"
               style="background: transparent !important; background-color: transparent !important; border-top: 1px solid rgba(255, 255, 255, 0.22) !important;">
                <strong class="text-sm font-semibold"
                        style="background: transparent !important; background-color: transparent !important; background-image: none !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important;">
                    Status
                </strong>
                <small id="stc-status-badge" class="rounded-full px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider"
                       style="background-color: rgba(0, 0, 0, 0.35) !important; background-image: none !important; color: #FFFFFF !important; -webkit-text-fill-color: #FFFFFF !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                    AKTIF
                </small>
            </p>

            <p class="relative z-10 m-0 pt-4 text-xs leading-relaxed"
               style="background: transparent !important; background-color: transparent !important; background-image: none !important; border-top: 1px solid rgba(255, 255, 255, 0.22) !important; color: rgba(255, 255, 255, 0.95) !important; -webkit-text-fill-color: rgba(255, 255, 255, 0.95) !important;">
                Pastikan NIS bersifat unik dan nama lengkap ditulis sesuai dokumen resmi pesantren agar memudahkan pencatatan akademik serta absensi.
            </p>
        </section>

        <div class="rounded-2xl bg-white p-6 shadow-xs space-y-4"
             style="border: 1px solid #F3F4F6; border-left: 4px solid var(--theme-primary, #881337);">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-base font-bold"
                    style="color: var(--theme-text-accent, var(--theme-primary, #881337)); -webkit-text-fill-color: var(--theme-text-accent, var(--theme-primary, #881337));">
                    Catatan Data
                </h3>
                <span class="rounded-full px-3 py-0.5 text-xs font-semibold"
                      style="background-color: var(--theme-soft-bg, #FFE4E6); color: var(--theme-text-accent, var(--theme-primary, #881337)); -webkit-text-fill-color: var(--theme-text-accent, var(--theme-primary, #881337));">
                    Info
                </span>
            </div>

            <ul class="space-y-3 text-sm leading-relaxed" style="color: #374151; -webkit-text-fill-color: #374151;">
                <li class="flex items-start gap-2.5">
                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full"
                          style="background-color: var(--theme-primary, #881337);"></span>
                    <span>Kolom bertanda * wajib diisi sebelum menyimpan.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-sky-500"></span>
                    <span>Kelas dapat dipilih sekarang atau diperbarui setelah data tersimpan.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                    <span>Data orang tua &amp; alamat membantu keperluan administrasi dan wali santri.</span>
                </li>
            </ul>

            <div class="pt-3 border-t border-gray-100">
                <a href="{{ url('/client/' . $clientSlug . '/admin/students') }}"
                   class="w-full inline-flex items-center justify-center rounded-xl border px-4 py-2 text-xs font-bold transition"
                   style="background-color: var(--theme-soft-bg, #FFE4E6); color: var(--theme-text-accent, var(--theme-primary, #881337)); -webkit-text-fill-color: var(--theme-text-accent, var(--theme-primary, #881337)); border-color: var(--theme-border-soft, #FECDD3);">
                    &larr; Lihat Daftar Santri
                </a>
            </div>
        </div>
    </div>
</div>

<script id="student-right-card-script">
    (function () {
        const heroCard = document.getElementById('stc-hero-card');
        if (heroCard) {
            heroCard.querySelectorAll('p, header, hgroup, strong, small, span').forEach((el) => {
                const isPill = el.id === 'stc-avatar' || el.id === 'stc-status-badge' || el.tagName === 'SMALL';
                if (!isPill) {
                    el.style.setProperty('background', 'transparent', 'important');
                    el.style.setProperty('background-color', 'transparent', 'important');
                    el.style.setProperty('background-image', 'none', 'important');
                } else {
                    el.style.setProperty('background-color', 'rgba(0, 0, 0, 0.35)', 'important');
                    el.style.setProperty('background-image', 'none', 'important');
                }
                el.style.setProperty('color', '#FFFFFF', 'important');
                el.style.setProperty('-webkit-text-fill-color', '#FFFFFF', 'important');
            });
        }

        const nameInput = document.querySelector('input[name="full_name"], input[name="name"]');
        const nisInput = document.querySelector('input[name="nis"]');
        const classSelect = document.querySelector('select[name="class_id"]');

        const avatarEl = document.getElementById('stc-avatar');
        const nameEl = document.getElementById('stc-name');
        const metaEl = document.getElementById('stc-meta');

        const syncPreview = () => {
            const rawName = (nameInput && nameInput.value ? nameInput.value : '').trim();
            const displayName = rawName !== '' ? rawName : 'Calon Santri Baru';
            if (nameEl) nameEl.textContent = displayName;
            if (avatarEl) avatarEl.textContent = (rawName !== '' ? rawName : 'S').charAt(0).toUpperCase();

            const rawNis = (nisInput && nisInput.value ? nisInput.value : '').trim();
            let classTxt = 'Kelas belum dipilih';
            if (classSelect && classSelect.value) {
                const opt = classSelect.options[classSelect.selectedIndex];
                const label = (opt ? opt.textContent : '').trim();
                if (label && !label.startsWith('-')) classTxt = label;
            }

            if (metaEl) {
                metaEl.textContent = 'NIS: ' + (rawNis !== '' ? rawNis : '-') + ' • ' + classTxt;
            }
        };

        syncPreview();
        [nameInput, nisInput, classSelect].forEach((el) => {
            if (!el) return;
            el.addEventListener('input', syncPreview);
            el.addEventListener('change', syncPreview);
        });
    })();
</script>
</x-layouts.admin>