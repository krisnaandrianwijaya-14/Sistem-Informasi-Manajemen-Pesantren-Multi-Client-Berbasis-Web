<x-layouts.admin title="Rekap Akademik Terpadu">
@php
$rows = $recapRows ?? [
    ['class_code' => 'KLS-7A', 'class_name' => '7A Diniyah', 'schedule' => 'Senin',  'student' => 'Ahmad Fauzi',    'teacher' => 'Ust. Abdullah', 'subject' => 'Fiqih (MP-01)',  'attendance' => 'Hadir', 'time' => '07:30 - 09:00'],
    ['class_code' => 'KLS-7A', 'class_name' => '7A Diniyah', 'schedule' => 'Senin',  'student' => 'Siti Maryam',    'teacher' => 'Ust. Abdullah', 'subject' => 'Fiqih (MP-01)',  'attendance' => 'Hadir', 'time' => '07:30 - 09:00'],
    ['class_code' => 'KLS-7A', 'class_name' => '7A Diniyah', 'schedule' => 'Selasa', 'student' => 'Ahmad Fauzi',    'teacher' => 'Ust. Salim',    'subject' => 'Nahwu (MP-02)',  'attendance' => 'Izin',  'time' => '09:15 - 10:45'],
    ['class_code' => 'KLS-8B', 'class_name' => '8B Diniyah', 'schedule' => 'Rabu',   'student' => 'Muhammad Rizky', 'teacher' => 'Ust. Hasan',    'subject' => 'Tauhid (MP-03)', 'attendance' => 'Hadir', 'time' => '07:30 - 09:00'],
    ['class_code' => 'KLS-8B', 'class_name' => '8B Diniyah', 'schedule' => 'Kamis',  'student' => 'Aisyah Nur',     'teacher' => 'Ust. Mahmud',   'subject' => 'Tafsir (MP-04)', 'attendance' => 'Sakit', 'time' => '10:45 - 12:15'],
    ['class_code' => 'KLS-9A', 'class_name' => '9A Diniyah', 'schedule' => 'Jumat',  'student' => 'Zainal Abidin',  'teacher' => 'Ust. Ibrahim',  'subject' => 'Hadits (MP-05)', 'attendance' => 'Alfa',  'time' => '08:00 - 09:30'],
];

$groupedClasses = collect($rows)->groupBy('class_code');
$totalHadir = collect($rows)->where('attendance', 'Hadir')->count();
$totalNonHadir = collect($rows)->where('attendance', '!=', 'Hadir')->count();
@endphp

<div id="academic-recap-root" class="space-y-5">
<!-- Hero Banner -->
<div style="background: linear-gradient(125deg, #064E3B 0%, #047857 55%, #0D9488 100%); color: #FFFFFF;"
     class="rounded-2xl p-6 shadow-md flex flex-wrap items-center justify-between gap-4">
    <div class="space-y-2 max-w-2xl">
        <span style="background-color: #022C22; color: #ECFDF5; border: 1px solid rgba(167, 243, 208, 0.5);"
              class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold tracking-wide">
            <span style="background-color: #34D399;" class="w-2 h-2 rounded-full"></span>
            MONITORING AKADEMIK TERPADU
        </span>

        <h2 style="color: #FFFFFF;" class="text-xl sm:text-2xl font-extrabold tracking-tight">
            Rekap Terpadu Per Kelas
        </h2>

        <p style="color: #ECFDF5;" class="text-xs sm:text-sm leading-relaxed font-medium">
            Tampilan diringkas <strong style="color: #FFFFFF;">1 baris per kelas</strong>. Klik baris kelas atau tombol <strong style="color: #FFFFFF;">Lihat Semua</strong> untuk membuka seluruh data siswa, jadwal, guru, mata pelajaran, kehadiran, dan jam.
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
        <button type="button" onclick="toggleAllClasses(true)"
                style="background-color: #D1FAE5; color: #064E3B; border: 1px solid #6EE7B7;"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold hover:opacity-95 transition cursor-pointer">
            Buka Semua
        </button>

        <button type="button" onclick="toggleAllClasses(false)"
                style="background-color: #F0FDF4; color: #064E3B; border: 1px solid #BBF7D0;"
                class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold hover:opacity-95 transition cursor-pointer">
            Tutup Semua
        </button>

        <button type="button" onclick="window.print()"
                style="background-color: #FFFFFF; color: #064E3B; border: 1px solid #FFFFFF;"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold shadow-xs hover:opacity-95 transition cursor-pointer">
            Cetak Rekap
        </button>
    </div>
</div>

<!-- Ringkasan Cepat -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
    <div class="bg-white rounded-2xl border border-gray-200/90 p-4 shadow-2xs">
        <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Kelas</p>
        <p class="mt-1 text-2xl font-extrabold text-[#065F46]">{{ $groupedClasses->count() }}</p>
        <p class="text-xs text-gray-500 mt-0.5">Kelompok kelas aktif</p>
    </div>
    <div class="bg-white rounded-2xl border border-gray-200/90 p-4 shadow-2xs">
        <p class="text-[11px] font-bold uppercase tracking-wider text-gray-500">Total Entri Rekap</p>
        <p class="mt-1 text-2xl font-extrabold text-gray-900">{{ count($rows) }}</p>
        <p class="text-xs text-gray-500 mt-0.5">Gabungan jadwal &amp; siswa</p>
    </div>
    <div class="bg-white rounded-2xl border border-emerald-200/80 p-4 shadow-2xs">
        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Kehadiran Hadir</p>
        <p class="mt-1 text-2xl font-extrabold text-emerald-700">{{ $totalHadir }}</p>
        <p class="text-xs text-gray-500 mt-0.5">Santri hadir tepat waktu</p>
    </div>
    <div class="bg-white rounded-2xl border border-amber-200/80 p-4 shadow-2xs">
        <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Izin / Sakit / Alfa</p>
        <p class="mt-1 text-2xl font-extrabold text-amber-700">{{ $totalNonHadir }}</p>
        <p class="text-xs text-gray-500 mt-0.5">Perlu tindak lanjut wali kelas</p>
    </div>
</div>

<!-- Filter & Pencarian -->
<div class="bg-white rounded-2xl border border-gray-200/90 p-4 shadow-2xs flex flex-wrap items-center justify-between gap-3">
    <div class="flex flex-wrap items-center gap-2.5 flex-1 min-w-[260px]">
        <input type="text" id="recapSearch" onkeyup="filterClassGroups()"
               placeholder="Cari kelas, siswa, guru, atau mapel..."
               style="color: #111827; background-color: #F9FAFB;"
               class="w-full sm:w-80 rounded-xl border border-gray-300 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-xs sm:text-sm font-medium transition">

        <select id="recapClassFilter" onchange="filterClassGroups()"
                style="color: #111827; background-color: #F9FAFB;"
                class="rounded-xl border border-gray-300 focus:bg-white focus:border-[#059669] px-3.5 py-2 text-xs sm:text-sm font-semibold">
            <option value="">Semua Kelas</option>
            @foreach ($groupedClasses as $code => $items)
                <option value="{{ $code }}">{{ $code }} — {{ $items->first()['class_name'] ?? '' }}</option>
            @endforeach
        </select>
    </div>

    <span id="recapCountBadge"
          style="background-color: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;"
          class="px-3.5 py-1.5 rounded-full text-xs font-extrabold">
        {{ $groupedClasses->count() }} Kelas • {{ count($rows) }} Data
    </span>
</div>

<!-- Tabel Utama 1 Baris Per Kelas -->
<div class="bg-white rounded-2xl border border-gray-200/90 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table id="classRecapTable" class="w-full text-left border-collapse">
            <thead>
                <tr style="background-color: #F8FAFC; color: #374151;"
                    class="border-b border-gray-200 text-[11px] font-extrabold uppercase tracking-wider">
                    <th class="px-4 py-3.5">Kode Kelas</th>
                    <th class="px-4 py-3.5">Kelas</th>
                    <th class="px-4 py-3.5">Jadwal &amp; Jam</th>
                    <th class="px-4 py-3.5">Jumlah Data</th>
                    <th class="px-4 py-3.5">Guru &amp; Mapel</th>
                    <th class="px-4 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-xs sm:text-sm text-gray-800">
                @foreach ($groupedClasses as $code => $items)
                    @php
                        $first = $items->first();
                        $className = $first['class_name'] ?? $code;
                        $schedules = $items->map(fn($r) => $r['schedule'] . ' (' . $r['time'] . ')')->unique()->implode(' • ');
                        $teachersSubjects = $items->map(fn($r) => $r['teacher'] . ' — ' . $r['subject'])->unique()->implode(' • ');
                        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '_', $code);
                        $searchBlob = strtolower($code . ' ' . $className . ' ' . $items->map(fn($r) => implode(' ', $r))->implode(' '));
                    @endphp

                    <!-- Baris Utama Per Kelas -->
                    <tr onclick="toggleClassDetail('{{ $safeId }}')"
                        data-class="{{ $code }}"
                        data-search="{{ $searchBlob }}"
                        class="class-summary-row hover:bg-emerald-50/60 transition cursor-pointer select-none">
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span style="background-color: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;"
                                  class="px-2.5 py-1 rounded-lg text-xs font-extrabold">
                                {{ $code }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-extrabold text-gray-900 whitespace-nowrap">
                            {{ $className }}
                        </td>
                        <td class="px-4 py-4 text-gray-700 font-medium">
                            {{ $schedules }}
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span style="background-color: #F1F5F9; color: #1E293B;"
                                  class="px-2.5 py-1 rounded-full text-xs font-bold">
                                {{ $items->count() }} Data
                            </span>
                        </td>
                        <td class="px-4 py-4 text-gray-700 font-medium">
                            {{ $teachersSubjects }}
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap">
                            <button type="button" id="btn-{{ $safeId }}"
                                    onclick="event.stopPropagation(); toggleClassDetail('{{ $safeId }}')"
                                    style="background-color: #065F46; color: #FFFFFF;"
                                    class="px-3.5 py-1.5 rounded-lg text-xs font-bold hover:opacity-90 transition cursor-pointer">
                                Lihat Semua ({{ $items->count() }})
                            </button>
                        </td>
                    </tr>

                    <!-- Baris Rincian Lengkap Kelas -->
                    <tr id="detail-{{ $safeId }}" data-parent-class="{{ $code }}" style="background-color: #F0FDF4;" class="class-detail-row hidden">
                        <td colspan="6" class="px-4 py-4">
                            <div class="bg-white rounded-xl border border-emerald-200 shadow-2xs overflow-hidden">
                                <div style="background-color: #ECFDF5; border-bottom: 1px solid #D1FAE5;"
                                     class="px-4 py-2.5 flex items-center justify-between">
                                    <span style="color: #065F46;" class="text-xs font-extrabold">
                                        Rincian Lengkap Kelas {{ $code }} — {{ $className }}
                                    </span>
                                    <span class="text-xs font-bold text-gray-600">
                                        {{ $items->count() }} baris data
                                    </span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr style="background-color: #F8FAFC; color: #4B5563;"
                                                class="border-b border-gray-200 text-[11px] font-bold uppercase">
                                                <th class="px-3.5 py-2.5">Kode Kelas</th>
                                                <th class="px-3.5 py-2.5">Kelas</th>
                                                <th class="px-3.5 py-2.5">Jadwal</th>
                                                <th class="px-3.5 py-2.5">Siswa</th>
                                                <th class="px-3.5 py-2.5">Guru</th>
                                                <th class="px-3.5 py-2.5">Mata Pelajaran</th>
                                                <th class="px-3.5 py-2.5">Kehadiran</th>
                                                <th class="px-3.5 py-2.5">Jam</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100 text-xs text-gray-800">
                                            @foreach ($items as $item)
                                                @php
                                                    $st = $item['attendance'] ?? 'Hadir';
                                                    $stStyle = match ($st) {
                                                        'Hadir' => 'background-color: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;',
                                                        'Izin'  => 'background-color: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE;',
                                                        'Sakit' => 'background-color: #FFFBEB; color: #B45309; border: 1px solid #FDE68A;',
                                                        default => 'background-color: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA;',
                                                    };
                                                @endphp
                                                <tr class="hover:bg-emerald-50/40">
                                                    <td class="px-3.5 py-2.5 font-extrabold text-[#065F46] whitespace-nowrap">{{ $item['class_code'] }}</td>
                                                    <td class="px-3.5 py-2.5 font-bold text-gray-900 whitespace-nowrap">{{ $item['class_name'] }}</td>
                                                    <td class="px-3.5 py-2.5 whitespace-nowrap">{{ $item['schedule'] }}</td>
                                                    <td class="px-3.5 py-2.5 font-semibold text-gray-900 whitespace-nowrap">{{ $item['student'] }}</td>
                                                    <td class="px-3.5 py-2.5 whitespace-nowrap">{{ $item['teacher'] }}</td>
                                                    <td class="px-3.5 py-2.5 whitespace-nowrap">{{ $item['subject'] }}</td>
                                                    <td class="px-3.5 py-2.5 whitespace-nowrap">
                                                        <span style="{{ $stStyle }}" class="px-2.5 py-0.5 rounded-full text-[11px] font-bold">
                                                            {{ $st }}
                                                        </span>
                                                    </td>
                                                    <td class="px-3.5 py-2.5 font-mono font-semibold text-gray-700 whitespace-nowrap">{{ $item['time'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>

<script>
function toggleClassDetail(safeId) {
    const detailRow = document.getElementById('detail-' + safeId);
    const btn = document.getElementById('btn-' + safeId);
    if (!detailRow) return;

    const willOpen = detailRow.classList.contains('hidden');
    detailRow.classList.toggle('hidden', !willOpen);

    if (btn) {
        const countText = btn.textContent.match(/\(\d+\)/)?.[0] || '';
        btn.textContent = willOpen ? ('Tutup ' + countText).trim() : ('Lihat Semua ' + countText).trim();
    }
}

function toggleAllClasses(open) {
    document.querySelectorAll('#classRecapTable tbody tr.class-detail-row').forEach((row) => {
        if (row.style.display === 'none' && open) return;
        row.classList.toggle('hidden', !open);
    });

    document.querySelectorAll('#classRecapTable tbody tr.class-summary-row button[id^="btn-"]').forEach((btn) => {
        const countText = btn.textContent.match(/\(\d+\)/)?.[0] || '';
        btn.textContent = open ? ('Tutup ' + countText).trim() : ('Lihat Semua ' + countText).trim();
    });
}

function filterClassGroups() {
    const keyword = document.getElementById('recapSearch').value.toLowerCase().trim();
    const classFilter = document.getElementById('recapClassFilter').value;
    const summaryRows = document.querySelectorAll('#classRecapTable tbody tr.class-summary-row');
    let visibleGroups = 0;

    summaryRows.forEach((row) => {
        const rowClass = row.getAttribute('data-class') || '';
        const searchBlob = row.getAttribute('data-search') || '';
        const detailRow = row.nextElementSibling;

        const matchClass = !classFilter || rowClass === classFilter;
        const matchKeyword = !keyword || searchBlob.includes(keyword);
        const show = matchClass && matchKeyword;

        row.style.display = show ? '' : 'none';
        if (detailRow && detailRow.classList.contains('class-detail-row')) {
            if (!show) {
                detailRow.style.display = 'none';
            } else {
                detailRow.style.display = '';
                if (keyword || classFilter) {
                    detailRow.classList.remove('hidden');
                }
            }
        }

        if (show) {
            visibleGroups++;
        }
    });

    document.getElementById('recapCountBadge').textContent = visibleGroups + ' Kelas Ditampilkan';
}
</script>
</x-layouts.admin>