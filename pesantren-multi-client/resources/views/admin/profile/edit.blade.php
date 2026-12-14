<style id="theme-swatch-override">
    #themePaletteOptions [data-theme-key="emerald"] span[data-theme-swatch] {
        background: linear-gradient(135deg, #065F46 0%, #34D399 100%) !important;
    }
    #themePaletteOptions [data-theme-key="teal"] span[data-theme-swatch] {
        background: linear-gradient(135deg, #0F766E 0%, #5EEAD4 100%) !important;
    }
    #themePaletteOptions [data-theme-key="sky"] span[data-theme-swatch] {
        background: linear-gradient(135deg, #0369A1 0%, #7DD3FC 100%) !important;
    }
    #themePaletteOptions [data-theme-key="rose"] span[data-theme-swatch] {
        background: linear-gradient(135deg, #9F1239 0%, #FDA4AF 100%) !important;
    }
</style>
<script id="theme-swatch-lock">
(function () {
    const SOFT_GRADIENTS = {
        emerald: 'linear-gradient(135deg, #065F46 0%, #34D399 100%)',
        teal:    'linear-gradient(135deg, #0F766E 0%, #5EEAD4 100%)',
        sky:     'linear-gradient(135deg, #0369A1 0%, #7DD3FC 100%)',
        rose:    'linear-gradient(135deg, #9F1239 0%, #FDA4AF 100%)'
    };

    function lockSoftSwatches() {
        document.querySelectorAll('#themePaletteOptions [data-theme-key]').forEach((btn) => {
            const key = btn.getAttribute('data-theme-key');
            const grad = SOFT_GRADIENTS[key];
            const dot = btn.querySelector('span[data-theme-swatch]') || btn.querySelector('span.rounded-full');
            if (grad && dot) {
                dot.style.setProperty('background', grad, 'important');
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', lockSoftSwatches);
    } else {
        lockSoftSwatches();
    }

    document.addEventListener('click', (e) => {
        if (e.target.closest('#themePaletteOptions [data-theme-key]')) {
            setTimeout(lockSoftSwatches, 0);
            setTimeout(lockSoftSwatches, 60);
        }
    });
})();
</script>
<x-layouts.admin title="Pengaturan Profil Admin">
    @php
        $clientParam = request()->route('client');
        $clientSlug  = is_object($clientParam) ? ($clientParam->slug ?? 'al-hikmah') : ($clientParam ?? 'al-hikmah');
        $adminUser   = auth()->user();
        $initial     = strtoupper(substr($adminUser->name ?? 'AD', 0, 2));
        $dashboardUrl = \Illuminate\Support\Facades\Route::has('client.admin.dashboard')
            ? route('client.admin.dashboard', ['client' => $clientSlug])
            : url('/client/' . $clientSlug . '/admin/dashboard');
    @endphp

    <div class="max-w-6xl mx-auto space-y-6 pb-8">
        <!-- Header Pengaturan -->
        <div class="bg-white rounded-2xl border border-emerald-100/90 p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div id="profileAvatarBadge"
                     class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#065F46] to-[#059669] text-white flex items-center justify-center font-bold text-base shadow-xs shrink-0 transition-all">
                    {{ $initial }}
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/70">
                            Pengaturan Akun &amp; Tampilan
                        </span>
                        <span class="text-xs text-slate-300">&bull;</span>
                        <span class="text-xs font-medium text-slate-500 truncate">{{ $adminUser->email ?? 'admin@pesantren.id' }}</span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight mt-1">
                        Pengaturan Profil &amp; Tampilan
                    </h2>
                </div>
            </div>

            <a href="{{ $dashboardUrl }}"
               class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition shrink-0">
                <span>&larr;</span>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>

        @if (session('success'))
            <div class="bg-[#ECFDF5] border border-emerald-200 text-[#065F46] px-4 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold flex items-center justify-between gap-3">
                <span>&check; {{ session('success') }}</span>
                <span class="text-[11px] font-bold uppercase tracking-wider bg-white px-2.5 py-1 rounded-lg border border-emerald-200/70 shrink-0">
                    Tersimpan
                </span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3.5 rounded-2xl text-xs">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="adminSettingsForm" action="{{ url('/client/' . $clientSlug . '/admin/profile') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf
            @method('PUT')

            <!-- Kolom Pengaturan (8 Kolom) -->
            <div class="lg:col-span-8 space-y-5">
                <!-- 01 / Profil -->
                <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-[#065F46] p-6 shadow-xs space-y-4 hover:shadow-sm transition-shadow">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Identitas Pengguna</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Nama dan alamat email utama akun pengelola.</p>
                        </div>
                        <span class="text-[11px] font-semibold text-[#059669] bg-[#ECFDF5] px-2.5 py-1 rounded-lg shrink-0">
                            01 / Profil
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                            <input id="profileNameInput" type="text" name="name" value="{{ old('name', $adminUser->name ?? '') }}" required
                                   class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] text-slate-900 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2.5 text-sm transition outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email Akun *</label>
                            <input id="profileEmailInput" type="email" name="email" value="{{ old('email', $adminUser->email ?? '') }}" required
                                   class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] text-slate-900 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2.5 text-sm transition outline-none">
                        </div>
                    </div>
                </div>

                <!-- 02 / Warna Tema Tampilan & Gaya -->
                <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-teal-600 p-6 shadow-xs space-y-5 hover:shadow-sm transition-shadow">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Warna Tema Tampilan &amp; Gaya</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Sesuaikan nuansa warna aksen, sudut kartu, dan kepadatan tata letak.</p>
                        </div>
                        <span class="text-[11px] font-semibold text-teal-800 bg-teal-50 px-2.5 py-1 rounded-lg shrink-0">
                            02 / Tampilan
                        </span>
                    </div>

                    <div class="space-y-2.5">
                        <label class="block text-xs font-semibold text-slate-700">Warna Aksen Tema</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3" id="themePaletteOptions">
                            <button type="button" data-theme-key="emerald"
                                    class="theme-choice p-3 rounded-xl border border-slate-200 bg-white hover:border-[#059669]/40 text-left transition flex items-center gap-2.5 cursor-pointer">
                                <span class="w-5 h-5 rounded-full shrink-0 shadow-2xs"
                                      data-theme-swatch="true"
                                      style="background: linear-gradient(135deg, #065F46 0%, #34D399 100%) !important;"></span>
                                <span class="text-xs font-bold text-slate-800">Emerald Soft</span>
                            </button>

                            <button type="button" data-theme-key="teal"
                                    class="theme-choice p-3 rounded-xl border border-slate-200 bg-white hover:border-[#0D9488]/40 text-left transition flex items-center gap-2.5 cursor-pointer">
                                <span class="w-5 h-5 rounded-full shrink-0 shadow-2xs"
                                      data-theme-swatch="true"
                                      style="background: linear-gradient(135deg, #0F766E 0%, #5EEAD4 100%) !important;"></span>
                                <span class="text-xs font-bold text-slate-800">Teal Soft</span>
                            </button>

                            <button type="button" data-theme-key="sky"
                                    class="theme-choice p-3 rounded-xl border border-slate-200 bg-white hover:border-[#0284C7]/40 text-left transition flex items-center gap-2.5 cursor-pointer">
                                <span class="w-5 h-5 rounded-full shrink-0 shadow-2xs"
                                      data-theme-swatch="true"
                                      style="background: linear-gradient(135deg, #0369A1 0%, #7DD3FC 100%) !important;"></span>
                                <span class="text-xs font-bold text-slate-800">Sky Soft</span>
                            </button>

                            <button type="button" data-theme-key="rose"
                                    class="theme-choice p-3 rounded-xl border border-slate-200 bg-white hover:border-[#E11D48]/40 text-left transition flex items-center gap-2.5 cursor-pointer">
                                <span class="w-5 h-5 rounded-full shrink-0 shadow-2xs"
                                      data-theme-swatch="true"
                                      style="background: linear-gradient(135deg, #9F1239 0%, #FDA4AF 100%) !important;"></span>
                                <span class="text-xs font-bold text-slate-800">Rose Soft</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 03 / Keamanan Kata Sandi -->
                <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-[#059669] p-6 shadow-xs space-y-4 hover:shadow-sm transition-shadow">
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Keamanan &amp; Kata Sandi</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Kosongkan bila tidak ingin mengubah kata sandi saat ini.</p>
                        </div>
                        <span class="text-[11px] font-semibold text-[#065F46] bg-[#ECFDF5] px-2.5 py-1 rounded-lg shrink-0">
                            03 / Keamanan
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                            <input type="password" name="password" autocomplete="new-password"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2.5 text-sm transition outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                            <input type="password" name="password_confirmation" autocomplete="new-password"
                                   placeholder="Ulangi kata sandi baru"
                                   class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2.5 text-sm transition outline-none">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <button type="button" id="resetThemeDefaultBtn"
                                class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition cursor-pointer">
                            Reset Tampilan Default
                        </button>

                        <div class="flex items-center gap-2.5">
                            <a href="{{ $dashboardUrl }}"
                               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-amber-50 text-amber-800 border border-amber-200/80 hover:bg-amber-100 transition">
                                Batal
                            </a>
                            <button type="submit" id="saveSettingsSubmitBtn"
                                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-[#047857] to-[#0D9488] text-white shadow-xs hover:from-[#047857] hover:to-[#10B981] transition cursor-pointer">
                                Simpan Pengaturan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Ringkasan & Pratinjau (4 Kolom) -->
            <div class="lg:col-span-4 space-y-5">
                <div id="sisantriProfilePreviewCard"
                     class="relative overflow-hidden rounded-[22px] p-6 text-white shadow-md space-y-5 transition-all">
                    <div class="pointer-events-none absolute -right-8 -top-8 w-28 h-28 rounded-full bg-white/10"></div>

                    <div class="relative flex items-center justify-between">
                        <span class="preview-pill inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-semibold tracking-wide">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                            Profil &amp; Gaya Aktif
                        </span>
                    </div>

                    <div class="relative flex items-center gap-3.5">
                        <div id="previewInitialCircle"
                             class="preview-avatar w-11 h-11 rounded-2xl flex items-center justify-center text-sm font-bold shrink-0">
                            {{ $initial }}
                        </div>
                        <div class="min-w-0">
                            <h3 id="previewUserName"
                                class="preview-title text-base font-bold tracking-tight leading-snug truncate">
                                {{ $adminUser->name ?? 'Admin Pesantren' }}
                            </h3>
                            <p id="previewUserEmail"
                               class="preview-subtext text-xs font-medium mt-0.5 truncate">
                                {{ $adminUser->email ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="relative pt-4 border-t border-white/20 space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-3">
                            <span class="preview-label font-medium">Palet Warna</span>
                            <span id="previewThemeLabel"
                                  class="preview-badge px-3 py-1 rounded-full text-[11px] font-bold tracking-wider uppercase">
                                EMERALD
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <span class="preview-label font-medium">Workspace</span>
                            <span class="preview-badge px-3 py-1 rounded-full text-[11px] font-semibold">
                                {{ $clientSlug }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[22px] border border-slate-200/85 p-5 shadow-xs space-y-2.5 overflow-hidden">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-4 rounded-full bg-[#047857]"></span>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-800">Catatan Tampilan</h4>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed pl-3.5">
                        Warna tema dan gaya tata letak langsung diterapkan pada browser Anda dan tetap tersimpan saat berpindah halaman.
                    </p>
                </div>
            </div>
        </form>
    </div>
</x-layouts.admin>
<style id="sisantri-profile-preview-fix">
    #sisantriProfilePreviewCard {
        background: linear-gradient(145deg, #064E3B 0%, #047857 58%, #0F766E 100%) !important;
        color: #FFFFFF !important;
    }
    #sisantriProfilePreviewCard .preview-pill {
        background: rgba(255, 255, 255, 0.16) !important;
        color: #FFFFFF !important;
        border: 1px solid rgba(255, 255, 255, 0.20) !important;
    }
    #sisantriProfilePreviewCard .preview-avatar {
        background: rgba(255, 255, 255, 0.18) !important;
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
    }
    #sisantriProfilePreviewCard .preview-title {
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
        background: transparent !important;
    }
    #sisantriProfilePreviewCard .preview-subtext {
        color: rgba(236, 253, 245, 0.92) !important;
        -webkit-text-fill-color: rgba(236, 253, 245, 0.92) !important;
        background: transparent !important;
    }
    #sisantriProfilePreviewCard .preview-label {
        color: rgba(236, 253, 245, 0.90) !important;
        -webkit-text-fill-color: rgba(236, 253, 245, 0.90) !important;
        background: transparent !important;
    }
    #sisantriProfilePreviewCard .preview-badge {
        background: rgba(255, 255, 255, 0.18) !important;
        color: #FFFFFF !important;
        -webkit-text-fill-color: #FFFFFF !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
    }
</style>
<script>
(function () {
    const THEME_META = {
        emerald: { label: 'EMERALD', grad: 'linear-gradient(145deg, #064E3B 0%, #047857 58%, #0F766E 100%)', border: '#065F46', bg: '#ECFDF5' },
        teal:    { label: 'TEAL',    grad: 'linear-gradient(145deg, #134E4A 0%, #0F766E 58%, #0E7490 100%)', border: '#0F766E', bg: '#F0FDFA' },
        sky:     { label: 'SLATE LANGIT', grad: 'linear-gradient(145deg, #0F172A 0%, #1E3A5F 58%, #0369A1 100%)', border: '#0369A1', bg: '#F0F9FF' },
        rose:    { label: 'ROSE LEMBUT',  grad: 'linear-gradient(145deg, #4C0519 0%, #881337 58%, #BE123C 100%)', border: '#9F1239', bg: '#FFF1F2' },
    };

    function bindThemeButtons() {
        const buttons = document.querySelectorAll('#themePaletteOptions .theme-choice[data-theme-key]');
        if (!buttons.length) return;
        const hiddenInput = document.querySelector('input[name="theme_color"]');
        const previewLabel = document.getElementById('previewThemeLabel');
        const previewCard = document.getElementById('sisantriProfilePreviewCard');
        const nameInput = document.getElementById('profileNameInput');
        const emailInput = document.getElementById('profileEmailInput');
        const previewName = document.getElementById('previewUserName');
        const previewEmail = document.getElementById('previewUserEmail');
        const previewCircle = document.getElementById('previewInitialCircle');
        const headerBadge = document.getElementById('profileAvatarBadge');
        const radiusSelect = document.getElementById('cardRadiusSelect');
        const densitySelect = document.getElementById('uiDensitySelect');
        const resetBtn = document.getElementById('resetThemeDefaultBtn');

        function syncSelection(activeKey) {
            const key = THEME_META[activeKey] ? activeKey : 'emerald';
            const meta = THEME_META[key];
            buttons.forEach(btn => {
                const k = btn.getAttribute('data-theme-key');
                const isSelected = k === key;
                const kMeta = THEME_META[k] || THEME_META.emerald;
                btn.classList.toggle('border-2', isSelected);
                btn.classList.toggle('border', !isSelected);
                btn.classList.toggle('border-slate-200', !isSelected);
                btn.style.borderColor = isSelected ? kMeta.border : '';
                btn.style.backgroundColor = isSelected ? kMeta.bg : '#FFFFFF';
            });
            if (hiddenInput) hiddenInput.value = key;
            if (previewLabel) previewLabel.textContent = meta.label;
            if (previewCard) previewCard.style.setProperty('background', meta.grad, 'important');
        }

        buttons.forEach(btn => {
            if (btn.dataset.themeBound === '1') return;
            btn.dataset.themeBound = '1';
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const key = this.getAttribute('data-theme-key');
                syncSelection(key);
                if (window.SisantriThemeEngine && typeof window.SisantriThemeEngine.apply === 'function') {
                    window.SisantriThemeEngine.apply({ theme_color: key });
                }
            });
        });

        if (nameInput && !nameInput.dataset.liveBound) {
            nameInput.dataset.liveBound = '1';
            nameInput.addEventListener('input', function () {
                const val = (this.value || '').trim() || 'Admin Pesantren';
                const initials = val.split(/\s+/).slice(0, 2).map(w => w[0] || '').join('').toUpperCase() || 'AD';
                if (previewName) previewName.textContent = val;
                if (previewCircle) previewCircle.textContent = initials;
                if (headerBadge) headerBadge.textContent = initials;
            });
        }

        if (emailInput && previewEmail && !emailInput.dataset.liveBound) {
            emailInput.dataset.liveBound = '1';
            emailInput.addEventListener('input', function () {
                previewEmail.textContent = (this.value || '').trim() || '-';
            });
        }

        if (resetBtn && !resetBtn.dataset.liveBound) {
            resetBtn.dataset.liveBound = '1';
            resetBtn.addEventListener('click', function () {
                if (radiusSelect) radiusSelect.value = 'rounded';
                if (densitySelect) densitySelect.value = 'comfortable';
                syncSelection('emerald');
                if (window.SisantriThemeEngine && typeof window.SisantriThemeEngine.apply === 'function') {
                    window.SisantriThemeEngine.apply({
                        theme_color: 'emerald',
                        card_radius: 'rounded',
                        ui_density: 'comfortable',
                    });
                }
            });
        }

        const currentKey = (window.SisantriThemeEngine && window.SisantriThemeEngine.getPrefs && window.SisantriThemeEngine.getPrefs().theme_color)
            || (hiddenInput && hiddenInput.value)
            || 'emerald';
        syncSelection(currentKey);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bindThemeButtons);
    } else {
        bindThemeButtons();
    }
})();
</script>
