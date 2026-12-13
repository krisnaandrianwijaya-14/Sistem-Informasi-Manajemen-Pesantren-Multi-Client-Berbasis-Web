<x-layouts.admin title="Edit Guru">
@php
    $clientParam = request()->route('client');
    $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    $displayName = $teacher->name ?? '';
    $displayCode = $teacher->nip ?? $teacher->employee_number ?? '';
    $currentStatus = old('status', $teacher->status ?? 'active');
    $statusLabel = $currentStatus === 'inactive' ? 'Tidak Aktif' : 'Aktif';
    $initial = strtoupper(substr($displayName !== '' ? $displayName : 'G', 0, 1));
@endphp

<div id="teacher-edit-root" class="-m-6 p-6 min-h-full bg-[#F5F5F5] space-y-5">
    <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2 text-xs">
            <a href="{{ url('/client/' . $clientSlug . '/admin/teachers') }}"
               class="text-gray-500 hover:t-theme-text font-medium transition">
                Data Guru
            </a>
            <span class="text-gray-400">/</span>
            <span class="font-semibold text-gray-800">Edit Guru</span>
        </div>
        <a href="{{ url('/client/' . $clientSlug . '/admin/teachers') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:t-theme-text hover:t-theme-border transition">
            <span>&larr;</span>
            <span>Kembali ke Data Guru</span>
        </a>
    </div>

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 space-y-5">
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl text-xs space-y-1">
                    <p class="font-bold">Periksa kembali isian form:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/client/' . $clientSlug . '/admin/teachers/' . $teacher->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-14 h-14 rounded-full t-theme-soft border t-theme-border flex items-center justify-center text-lg font-extrabold t-theme-text shrink-0">
                            {{ $initial }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-bold text-gray-900 truncate">{{ $displayName !== '' ? $displayName : 'Edit Guru' }}</h2>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold t-theme-soft t-theme-text border t-theme-border">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                NIP / Kode: <strong class="text-gray-700">{{ $displayCode !== '' ? $displayCode : '-' }}</strong>
                                @if(!empty($teacher->phone))
                                    &bull; No. HP: <strong class="text-gray-700">{{ $teacher->phone }}</strong>
                                @endif
                            </p>
                        </div>
                    </div>

                    <button type="submit"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold t-theme-banner hover:t-theme-banner text-white transition cursor-pointer shrink-0">
                        Simpan Perubahan
                    </button>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs space-y-4">
                    <div class="pb-2.5 border-b border-gray-100 flex items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-gray-900">Informasi Guru</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold t-theme-soft t-theme-text border t-theme-border">
                            01 / Profil Guru
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">NIP / Kode Ustadz</label>
                            <input type="text" name="nip" value="{{ old('nip', $displayCode) }}" placeholder="Contoh: GR-202601"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white t-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Lengkap Ustadz / Guru *</label>
                            <input type="text" name="name" value="{{ old('name', $displayName) }}" required placeholder="Nama lengkap beserta gelar"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white t-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Email</label>
                            <input type="email" name="email" value="{{ old('email', $teacher->email ?? '') }}" placeholder="ustadz@pesantren.id"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white t-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">No. HP / WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone', $teacher->phone ?? '') }}" placeholder="08xxxxxxxxxx"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white t-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Bidang Keahlian / Kitab</label>
                            <input type="text" name="specialization" value="{{ old('specialization', $teacher->specialization ?? '') }}" placeholder="Contoh: Fiqih, Nahwu, Tahfidz"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white t-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Status Keaktifan</label>
                            <select name="status"
                                    class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white t-theme-input px-3.5 py-2 text-sm font-semibold text-gray-900 transition">
                                <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                            </select>
<div id="teacher-status-note-box" class="mt-2 space-y-1.5">
    <div class="flex items-center justify-between gap-2">
        <label for="teacher_status_note" class="text-[11px] font-bold uppercase tracking-wider text-gray-500">
            Keterangan Status (Bisa Diedit)
        </label>
        <button type="button" id="reset-teacher-status-note"
                class="text-[11px] font-semibold underline text-gray-600 hover:text-gray-900 cursor-pointer">
            Pakai teks bawaan
        </button>
    </div>
    <textarea id="teacher_status_note"
              name="status_note"
              rows="2"
              placeholder="Tulis keterangan status aktif atau tidak aktif guru..."
              class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white t-theme-input px-3.5 py-2 text-xs text-gray-800 transition">{{ old('status_note', $teacher->status_note ?? '') }}</textarea>
</div>
<script id="teacher-status-note-script">
(function () {
    const selectEl = document.querySelector('select[name="status"], select[name*="status" i], select[id*="status" i]');
    const noteInput = document.getElementById('teacher_status_note');
    const resetBtn = document.getElementById('reset-teacher-status-note');
    if (!noteInput) return;

    const defaultActiveNote = 'Guru aktif bertugas mengajar, dapat dijadwalkan pada KBM/mata pelajaran, dan tercatat pada rekap kehadiran.';
    const defaultInactiveNote = 'Guru sedang tidak aktif/cuti/nonaktif mengajar; riwayat data tetap tersimpan.';

    const isInactiveVal = () => {
        const val = (selectEl ? selectEl.value : '').toLowerCase().trim();
        return ['inactive', 'nonaktif', 'non-aktif', 'tidak aktif', 'tidak_aktif', 'off', '0'].includes(val);
    };

    const syncBadges = () => {
        const inactive = isInactiveVal();
        const labelText = inactive ? 'Tidak Aktif' : 'Aktif';
        document.querySelectorAll('span').forEach((sp) => {
            if (sp.closest('#teacher-status-note-box')) return;
            const rawTxt = (sp.textContent || '').trim();
            const lowerTxt = rawTxt.toLowerCase();
            if (['aktif', 'tidak aktif', 'active', 'inactive'].includes(lowerTxt)) {
                const isAllUpper = rawTxt === rawTxt.toUpperCase();
                sp.textContent = isAllUpper ? labelText.toUpperCase() : labelText;
            }
        });
    };

    // Jika masih kosong saat pertama buka form, isi saran awal yang tetap bebas diedit
    if (!noteInput.value.trim()) {
        noteInput.value = isInactiveVal() ? defaultInactiveNote : defaultActiveNote;
    }

    syncBadges();

    if (selectEl) {
        selectEl.addEventListener('change', () => {
            syncBadges();
            const current = noteInput.value.trim();
            if (!current || current === defaultActiveNote || current === defaultInactiveNote) {
                noteInput.value = isInactiveVal() ? defaultInactiveNote : defaultActiveNote;
            }
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            noteInput.value = isInactiveVal() ? defaultInactiveNote : defaultActiveNote;
            noteInput.focus();
        });
    }
})();
</script>
</div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                        <span class="text-xs text-gray-400">Periksa kembali sebelum menyimpan</span>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ url('/client/' . $clientSlug . '/admin/teachers') }}"
                               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold t-theme-banner hover:t-theme-banner text-white transition cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div id="teacher-summary-card"
             class="t-theme-banner relative overflow-hidden rounded-2xl p-6 shadow-sm"
             style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
            <div class="pointer-events-none -right-8 -top-8 absolute h-32 w-32 rounded-full"
                 style="background-color: rgba(255, 255, 255, 0.12) !important;"></div>

            <div class="relative space-y-4" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                <div style="background-color: rgba(0, 0, 0, 0.24) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.22) !important;"
                     class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1 text-xs font-bold">
                    <span style="background-color: #ffffff !important;" class="h-2 w-2 rounded-full"></span>
                    <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">Modul Akademik</span>
                </div>

                <div class="flex items-center gap-3.5" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                    <div style="background-color: rgba(0, 0, 0, 0.24) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.22) !important;"
                         class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border text-sm font-extrabold tracking-wide">
                        <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">{{ $initial }}</span>
                    </div>
                    <div class="min-w-0" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                        <h3 style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="truncate text-base font-extrabold">{{ $displayName !== '' ? $displayName : 'Data Guru' }}</h3>
                        <p style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="truncate text-xs font-semibold opacity-90">NIP: {{ $displayCode !== '' ? $displayCode : '-' }}</p>
                    </div>
                </div>

                <div style="border-color: rgba(255, 255, 255, 0.2) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="border-t pt-4">
                    <div class="flex items-center justify-between gap-2" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                        <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="text-xs font-semibold">Status</span>
                        <span style="background-color: rgba(0, 0, 0, 0.24) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.22) !important;"
                              class="rounded-xl border px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider">
                            {{ strtoupper($statusLabel) }}
                        </span>
                    </div>
                </div>

                <div style="border-color: rgba(255, 255, 255, 0.2) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="border-t pt-3.5">
                    <p style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="text-xs leading-relaxed opacity-95">
                        Data ini terhubung langsung dengan jadwal pelajaran, kelas, dan rekap kehadiran santri.
                    </p>
                </div>
            </div>
        </div>

            <div style="background-color: #FFFFFF !important; border-color: #E5E7EB !important; border-left: 4px solid var(--theme-primary, #065F46) !important;"
                 class="rounded-2xl border p-5 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="t-guide-title" class="text-xs font-bold uppercase tracking-wider">Panduan Pengisian</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold t-theme-soft t-theme-text border t-theme-border">Tips</span>
                </div>
                <ul class="space-y-2 text-xs text-gray-600">
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full t-theme-dot mt-1.5 shrink-0"></span>
                        <span>Gunakan nama lengkap beserta gelar akademik atau kepesantrenan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 mt-1.5 shrink-0"></span>
                        <span>Isi nomor WhatsApp aktif untuk koordinasi jadwal KBM.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-1.5 shrink-0"></span>
                        <span>Bidang keahlian membantu pemetaan pengampu mata pelajaran.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    #teacher-edit-root,
    #teacher-edit-root input,
    #teacher-edit-root select,
    #teacher-edit-root textarea {
        color: #111827 !important;
        opacity: 1 !important;
    }
    #teacher-edit-root input,
    #teacher-edit-root select,
    #teacher-edit-root textarea {
        background-color: #FFFFFF !important;
    }
    #teacher-summary-card,
    #teacher-summary-card * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        opacity: 1 !important;
    }
    #teacher-edit-root button[type="submit"] {
        background-color: #065F46 !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }
</style>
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
<style id="teacher-right-panel-exact">
.t-card-hero {
position: relative;
overflow: hidden;
background: linear-gradient(145deg, var(--theme-primary, #065F46) 0%, var(--theme-hover, #047857) 100%) !important;
color: #FFFFFF !important;
border-radius: 1rem;
}
.t-card-hero::after {
content: "";
position: absolute;
top: -42px;
right: -42px;
width: 145px;
height: 145px;
border-radius: 9999px;
background: rgba(255, 255, 255, 0.10);
pointer-events: none;
}
.t-card-hero > * {
position: relative;
z-index: 1;
}
.t-card-btn {
background-color: var(--theme-primary, #065F46) !important;
color: #FFFFFF !important;
-webkit-text-fill-color: #FFFFFF !important;
}
.t-card-btn:hover {
background-color: var(--theme-hover, #047857) !important;
}
.t-theme-soft {
background-color: var(--theme-soft-bg, #ECFDF5) !important;
color: var(--theme-text-accent, #065F46) !important;
-webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
border-color: var(--theme-border-soft, #A7F3D0) !important;
}
.t-theme-text {
color: var(--theme-text-accent, #065F46) !important;
-webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
}
.t-theme-border {
border-color: var(--theme-border-soft, #A7F3D0) !important;
}
.t-theme-dot {
background-color: var(--theme-primary, #059669) !important;
}
.t-guide-card {
background-color: #FFFFFF !important;
border: 1px solid #E5E7EB !important;
border-left: 4px solid var(--theme-primary, #065F46) !important;
border-radius: 1rem;
}
.t-guide-title {
color: var(--theme-text-accent, #065F46) !important;
-webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
}
</style>
</x-layouts.admin>