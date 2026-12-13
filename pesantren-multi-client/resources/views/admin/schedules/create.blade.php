@php
$subjectsLookup = $subjectsLookup ?? \Illuminate\Support\Facades\DB::table('subjects')->pluck('name', 'id');
$classesLookup = $classesLookup ?? \Illuminate\Support\Facades\DB::table('classes')->pluck('name', 'id');
$teachersLookup = $teachersLookup ?? \Illuminate\Support\Facades\DB::table('teachers')->pluck('name', 'id');
$rowItem = $schedule ?? $jadwal ?? $item ?? $row ?? null;

$mapelNama = data_get($rowItem, 'subject.name')
    ?? data_get($rowItem, 'mapel.name')
    ?? data_get($rowItem, 'subject_name')
    ?? ($subjectsLookup[data_get($rowItem, 'subject_id')] ?? 'Mata Pelajaran');

$kelasNama = data_get($rowItem, 'schoolClass.name')
    ?? data_get($rowItem, 'class.name')
    ?? data_get($rowItem, 'kelas.name')
    ?? data_get($rowItem, 'class_name')
    ?? ($classesLookup[data_get($rowItem, 'class_id') ?? data_get($rowItem, 'school_class_id') ?? data_get($rowItem, 'kelas_id')] ?? '-');

$guruNama = data_get($rowItem, 'teacher.name')
    ?? data_get($rowItem, 'guru.name')
    ?? data_get($rowItem, 'teacher_name')
    ?? ($teachersLookup[data_get($rowItem, 'teacher_id') ?? data_get($rowItem, 'guru_id') ?? data_get($rowItem, 'lecturer_id')] ?? '-');

$hariNama = data_get($rowItem, 'day')
    ?? data_get($rowItem, 'hari')
    ?? data_get($rowItem, 'day_of_week')
    ?? '-';

$jamMulai = substr((string) (data_get($rowItem, 'start_time') ?? data_get($rowItem, 'jam_mulai') ?? ''), 0, 5);
$jamSelesai = substr((string) (data_get($rowItem, 'end_time') ?? data_get($rowItem, 'jam_selesai') ?? ''), 0, 5);
$jamTeks = ($jamMulai || $jamSelesai)
    ? trim($jamMulai . ' - ' . $jamSelesai, ' -')
    : (data_get($rowItem, 'time') ?? data_get($rowItem, 'jam') ?? '-');

$ruangNama = data_get($rowItem, 'room')
    ?? data_get($rowItem, 'ruangan')
    ?? '-';

$rowId = data_get($rowItem, 'id');
if (\Illuminate\Support\Facades\Route::has('client.admin.schedules.show') && $rowId) {
    $detailUrl = client_route('client.admin.schedules.show', [$rowId]);
} elseif (\Illuminate\Support\Facades\Route::has('client.admin.jadwal.show') && $rowId) {
    $detailUrl = client_route('client.admin.jadwal.show', [$rowId]);
} elseif (\Illuminate\Support\Facades\Route::has('client.admin.schedules.edit') && $rowId) {
    $detailUrl = client_route('client.admin.schedules.edit', [$rowId]);
} elseif (\Illuminate\Support\Facades\Route::has('client.admin.jadwal.edit') && $rowId) {
    $detailUrl = client_route('client.admin.jadwal.edit', [$rowId]);
} else {
    $detailUrl = '#';
}
@endphp
<div class="sisantri-schedule-ket-box flex flex-wrap items-center gap-1.5 text-xs">
<span class="rounded-md bg-slate-100 px-2 py-0.5 font-semibold text-slate-800">
    Kelas: {{ $kelasNama }}
</span>
<span class="rounded-md bg-blue-50 px-2 py-0.5 font-semibold text-blue-700 border border-blue-200">
    {{ $hariNama }} &bull; {{ $jamTeks }}
</span>
<span class="rounded-md bg-amber-50 px-2 py-0.5 font-medium text-amber-800 border border-amber-200">
    Guru: {{ $guruNama }}
</span>
@if($ruangNama !== '-')
    <span class="rounded-md bg-emerald-50 px-2 py-0.5 font-medium text-emerald-700 border border-emerald-200">
        Ruang: {{ $ruangNama }}
    </span>
@endif
</div>
<a href="{{ $detailUrl }}" class="sisantri-schedule-detail-btn inline-flex items-center rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50 mr-1.5">
Detail
</a>
<x-layouts.admin title="Tambah Jadwal">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'demo';
    @endphp

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Form Utama -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
            <div class="px-6 py-5 bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100/90 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#065F46] to-[#059669] text-white flex items-center justify-center font-bold text-sm shadow-2xs shrink-0">
                        JD
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Tambah Jadwal Pelajaran</h2>
                        <p class="text-xs text-emerald-100 mt-0.5">Atur kelas, mata pelajaran, guru pengampu, hari, dan jam KBM.</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46] border border-emerald-200/80 shrink-0">
                    Jadwal KBM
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

                <form action="{{ url('/client/' . $clientSlug . '/admin/schedules') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Sub-bagian 1: Kelas, Mapel & Guru -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#065F46]">Kelas, Mapel &amp; Pengajar</span>
                            <span class="h-px flex-1 bg-emerald-100"></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Kelas *</label>
                                <select name="class_id" required
                                        class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                                    <option value="">- Pilih Kelas -</option>
                                    @foreach($classes as $k)
                                        <option value="{{ $k->id }}" {{ old('class_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Mapel *</label>
                                <select name="subject_id" required
                                        class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                                    <option value="">- Pilih Mapel -</option>
                                    @foreach($subjects as $s)
                                        <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Guru *</label>
                                <select name="teacher_id" required
                                        class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                                    <option value="">- Pilih Guru -</option>
                                    @foreach($teachers as $t)
                                        <option value="{{ $t->id }}" {{ old('teacher_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Sub-bagian 2: Hari & Waktu -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-sky-800">Hari &amp; Waktu Pelaksanaan</span>
                            <span class="h-px flex-1 bg-sky-100"></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Hari *</label>
                                <select name="day_of_week" required
                                        class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                                    @foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $d)
                                        <option value="{{ $d }}" {{ old('day_of_week') === $d ? 'selected' : '' }}>{{ ucfirst($d) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Jam Mulai *</label>
                                <input type="time" name="start_time" value="{{ old('start_time') }}" required
                                       class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Jam Selesai *</label>
                                <input type="time" name="end_time" value="{{ old('end_time') }}" required
                                       class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                            </div>
                        </div>
                    </div>

                    <!-- Sub-bagian 3: Ruang -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-800">Lokasi / Ruang</span>
                            <span class="h-px flex-1 bg-teal-100"></span>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Ruang (opsional)</label>
                            <input type="text" name="room" value="{{ old('room') }}" placeholder="Contoh: Ruang Kitab 1 / Aula Putra"
                                   class="w-full rounded-xl border border-teal-200/90 bg-[#FAFAFA] focus:bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                        <span class="text-[11px] text-gray-400">Pastikan jam mulai dan jam selesai tidak tumpang tindih</span>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ url('/client/' . $clientSlug . '/admin/schedules') }}"
                               class="px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-amber-50 text-amber-800 border border-amber-200/80 hover:bg-amber-100 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-6 py-2 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-[#047857] to-[#0D9488] text-white shadow-xs hover:from-[#047857] hover:to-[#10B981] text-white shadow-xs transition">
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
                        <span>Penyusunan Jadwal</span>
                    </span>
                </div>

                <div class="relative z-10 flex items-center gap-3.5">
                    <div id="src-jd-avatar" class="trc-pill-dark flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-base font-extrabold">
                        J
                    </div>
                    <div class="min-w-0">
                        <div id="src-jd-title" class="truncate text-lg font-bold leading-snug text-white">
                            Jadwal Pelajaran Baru
                        </div>
                        <div id="src-jd-meta" class="mt-0.5 truncate text-xs font-semibold tracking-wide text-white/90">
                            Senin • Waktu belum diatur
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
                    Jadwal yang disimpan akan menjadi acuan kegiatan belajar mengajar serta pencatatan kehadiran per kelas.
                </div>
            </div>

            <div class="trc-guide rounded-2xl bg-white p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="trc-accent text-base font-bold">Panduan Jadwal</h3>
                    <span class="trc-soft rounded-full px-3 py-0.5 text-xs font-semibold">Tips</span>
                </div>

                <ul class="space-y-3 text-sm leading-relaxed text-gray-700">
                    <li class="flex items-start gap-2.5">
                        <span class="trc-dot mt-2 h-1.5 w-1.5 shrink-0 rounded-full"></span>
                        <span>Pilih kelas, mata pelajaran, dan guru pengampu yang sesuai.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-sky-500"></span>
                        <span>Periksa kembali hari serta rentang jam mulai dan selesai.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-amber-400"></span>
                        <span>Kolom ruang bersifat opsional jika kelas sudah tetap di ruangnya.</span>
                    </li>
                </ul>

                <div class="pt-3 border-t border-gray-100">
                    <a href="{{ url('/client/' . $clientSlug . '/admin/schedules') }}"
                       class="trc-soft w-full inline-flex items-center justify-center rounded-xl border px-4 py-2 text-xs font-bold transition">
                        &larr; Kembali ke Jadwal Pelajaran
                    </a>
                </div>
            </div>
        </div>
    </div>

    <style id="schedule-right-card-sync">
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

    <script id="schedule-right-card-script">
        (function () {
            const classSelect = document.querySelector('select[name*="class" i], select[id*="class" i]');
            const subjectSelect = document.querySelector('select[name*="subject" i], select[id*="subject" i]');
            const daySelect = document.querySelector('select[name*="day" i], select[name*="hari" i]');
            const startInput = document.querySelector('input[name*="start" i], input[name*="mulai" i]');
            const endInput = document.querySelector('input[name*="end" i], input[name*="selesai" i]');

            const avatarEl = document.getElementById('src-jd-avatar');
            const titleEl = document.getElementById('src-jd-title');
            const metaEl = document.getElementById('src-jd-meta');

            const selectedText = (sel) => {
                if (!sel || !sel.value) return '';
                const opt = sel.options[sel.selectedIndex];
                const txt = (opt ? opt.textContent : '').trim();
                return txt.startsWith('-') ? '' : txt;
            };

            const syncPreview = () => {
                const subjTxt = selectedText(subjectSelect);
                const clsTxt = selectedText(classSelect);
                const dayTxt = selectedText(daySelect) || 'Senin';
                const startTxt = (startInput && startInput.value ? startInput.value : '').trim();
                const endTxt = (endInput && endInput.value ? endInput.value : '').trim();

                const heading = subjTxt || clsTxt || 'Jadwal Pelajaran Baru';
                if (titleEl) titleEl.textContent = heading;
                if (avatarEl) avatarEl.textContent = heading.charAt(0).toUpperCase() || 'J';

                const timePart = (startTxt || endTxt)
                    ? ((startTxt || '--:--') + ' - ' + (endTxt || '--:--'))
                    : 'Waktu belum diatur';
                const clsPart = clsTxt ? (' • ' + clsTxt) : '';
                if (metaEl) metaEl.textContent = dayTxt + ' • ' + timePart + clsPart;
            };

            syncPreview();
            [classSelect, subjectSelect, daySelect, startInput, endInput].forEach((el) => {
                if (!el) return;
                el.addEventListener('input', syncPreview);
                el.addEventListener('change', syncPreview);
            });
        })();
    </script>
</x-layouts.admin>
