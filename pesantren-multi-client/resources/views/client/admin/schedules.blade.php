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
<a href="{{ $detailUrl !== '#' ? $detailUrl : 'javascript:void(0)' }}" data-mapel="{{ $mapelNama }}" data-kelas="{{ $kelasNama }}" data-waktu="{{ $hariNama }} • {{ $jamTeks }}" data-guru="{{ $guruNama }}" data-ruang="{{ $ruangNama }}" onclick="if(this.getAttribute('href')==='javascript:void(0)'){event.preventDefault();sisantriOpenScheduleDetail(this);}" class="sisantri-schedule-detail-btn inline-flex items-center rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50 mr-1.5">
Detail
</a>
<x-layouts.admin title="Jadwal Pelajaran">
    <div class="max-w-6xl mx-auto">
        <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Jadwal Pelajaran</h2>
                <p class="text-sm text-gray-500 mt-1">Atur jadwal kelas dan guru pengampu.</p>
            </div>
            <a href="/client/demo/admin/schedules/create" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2 shadow-sm" style="text-decoration: none;">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Jadwal
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            @php
    $items = $schedules ?? $jadwals ?? $items ?? collect();
    $subjectsLookup = $subjectsLookup ?? \Illuminate\Support\Facades\DB::table('subjects')->pluck('name', 'id');
    $classesLookup = $classesLookup ?? \Illuminate\Support\Facades\DB::table('classes')->pluck('name', 'id');
    $teachersLookup = $teachersLookup ?? \Illuminate\Support\Facades\DB::table('teachers')->pluck('name', 'id');
@endphp

@php
$selectedClassId = trim((string) request()->query('class_id', ''));
$allClassesForFilter = \Illuminate\Support\Facades\DB::table('classes')->orderBy('name')->pluck('name', 'id');

$targetCollection = $items ?? $schedules ?? $jadwals ?? collect();
$rawList = method_exists($targetCollection, 'getCollection') ? $targetCollection->getCollection() : collect($targetCollection);

if ($selectedClassId !== '') {
    $rawList = $rawList->filter(function ($item) use ($selectedClassId) {
        $candidates = [
            data_get($item, 'class_id'),
            data_get($item, 'school_class_id'),
            data_get($item, 'kelas_id'),
            data_get($item, 'schoolClass.id'),
            data_get($item, 'class.id'),
            data_get($item, 'kelas.id'),
        ];
        foreach ($candidates as $cand) {
            if ($cand !== null && (string) $cand === $selectedClassId) {
                return true;
            }
        }
        return false;
    })->values();

    if (method_exists($targetCollection, 'setCollection')) {
        $targetCollection->setCollection($rawList);
        $items = $targetCollection;
    } else {
        $items = $rawList;
    }
}
@endphp

<form method="GET" action="{{ request()->url() }}" class="sisantri-class-filter-bar mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
<div class="flex flex-wrap items-center gap-2.5">
    <label for="filter_class_id" class="text-xs font-bold uppercase tracking-wider text-slate-700">
        Filter Kelas:
    </label>
    <select id="filter_class_id" name="class_id" onchange="this.form.submit()"
            class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm font-semibold text-slate-900 focus:border-blue-600 focus:outline-none">
        <option value="">Semua Kelas</option>
        @foreach($allClassesForFilter as $clsId => $clsName)
            <option value="{{ $clsId }}" {{ $selectedClassId === (string) $clsId ? 'selected' : '' }}>
                {{ $clsName }}
            </option>
        @endforeach
    </select>
    <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #64748b !important;opacity:1 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Terapkan</button>
    @if($selectedClassId !== '')
        <a href="{{ request()->url() }}"
           style="background-color:#ffffff;color:#1e293b;"
           class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold hover:bg-slate-100 transition">
            Reset
        </a>
    @endif
</div>

@if($selectedClassId !== '' && isset($allClassesForFilter[$selectedClassId]))
    <div class="text-xs text-slate-700">
        Menampilkan kelas: <strong class="text-slate-900">{{ $allClassesForFilter[$selectedClassId] }}</strong>
    </div>
@endif
</form>
<div class="sisantri-split-schedule-table overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-4 py-3 w-14">No</th>
                <th class="px-4 py-3">Mata Pelajaran</th>
                <th class="px-4 py-3">Kelas</th>
                <th class="px-4 py-3">Hari &amp; Jam</th>
                <th class="px-4 py-3">Guru</th>
                <th class="px-4 py-3">Ruang</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 bg-white">
            @forelse($items as $idx => $row)
                @php
                    $rowNum = method_exists($items, 'firstItem') && $items->firstItem()
                        ? $items->firstItem() + $idx
                        : $idx + 1;

                    $mapelNama = data_get($row, 'subject.name')
                        ?? data_get($row, 'mapel.name')
                        ?? data_get($row, 'subject_name')
                        ?? ($subjectsLookup[data_get($row, 'subject_id')] ?? null)
                        ?? data_get($row, 'name')
                        ?? data_get($row, 'title')
                        ?? '-';

                    $kodeMapel = strtoupper(substr((string) $mapelNama, 0, 2));

                    $kelasNama = data_get($row, 'schoolClass.name')
                        ?? data_get($row, 'class.name')
                        ?? data_get($row, 'kelas.name')
                        ?? data_get($row, 'class_name')
                        ?? ($classesLookup[data_get($row, 'class_id') ?? data_get($row, 'school_class_id') ?? data_get($row, 'kelas_id')] ?? '-');

                    $hariNama = data_get($row, 'day')
                        ?? data_get($row, 'hari')
                        ?? data_get($row, 'day_of_week')
                        ?? '-';

                    $jamMulai = substr((string) (data_get($row, 'start_time') ?? data_get($row, 'jam_mulai') ?? ''), 0, 5);
                    $jamSelesai = substr((string) (data_get($row, 'end_time') ?? data_get($row, 'jam_selesai') ?? ''), 0, 5);
                    $jamTeks = ($jamMulai || $jamSelesai)
                        ? trim($jamMulai . ' - ' . $jamSelesai, ' -')
                        : (data_get($row, 'time') ?? data_get($row, 'jam') ?? '-');

                    $guruNama = data_get($row, 'teacher.name')
                        ?? data_get($row, 'guru.name')
                        ?? data_get($row, 'teacher_name')
                        ?? ($teachersLookup[data_get($row, 'teacher_id') ?? data_get($row, 'guru_id') ?? data_get($row, 'lecturer_id')] ?? '-');

                    $ruangNama = data_get($row, 'room')
                        ?? data_get($row, 'ruangan')
                        ?? '-';

                    $rowId = data_get($row, 'id');
                    $detailUrl = (\Illuminate\Support\Facades\Route::has('client.admin.schedules.show') && $rowId)
                        ? client_route('client.admin.schedules.show', [$rowId])
                        : ((\Illuminate\Support\Facades\Route::has('client.admin.schedules.edit') && $rowId)
                            ? client_route('client.admin.schedules.edit', [$rowId])
                            : '#');

                    $deleteUrl = (\Illuminate\Support\Facades\Route::has('client.admin.schedules.destroy') && $rowId)
                        ? client_route('client.admin.schedules.destroy', [$rowId])
                        : '#';
                @endphp
                <tr class="hover:bg-slate-50 align-middle">
                    <td class="px-4 py-3 font-medium text-slate-600">{{ $rowNum }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-sky-100 text-xs font-bold text-sky-700">
                                {{ $kodeMapel }}
                            </span>
                            <span class="font-bold text-slate-900">{{ $mapelNama }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex rounded-full bg-sky-100 px-2.5 py-1 text-xs font-semibold text-sky-800">
                            {{ $kelasNama }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-800">
                            {{ $hariNama }} &bull; {{ $jamTeks }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-xs font-semibold text-amber-900">
                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-1">
                            {{ $guruNama }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex rounded-full bg-teal-100 px-2.5 py-1 text-xs font-semibold text-teal-800">
                            {{ $ruangNama }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1.5">
                            <a href="{{ $detailUrl !== '#' ? $detailUrl : 'javascript:void(0)' }}" data-mapel="{{ $mapelNama }}" data-kelas="{{ $kelasNama }}" data-waktu="{{ $hariNama }} • {{ $jamTeks }}" data-guru="{{ $guruNama }}" data-ruang="{{ $ruangNama }}" onclick="if(this.getAttribute('href')==='javascript:void(0)'){event.preventDefault();sisantriOpenScheduleDetail(this);}"
                               class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                Detail
                            </a>
                            @if($rowId)
                                <form action="{{ $deleteUrl }}" method="POST" class="inline"
                                      onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background-color:#ffffff !important;color:#0f172a !important;border:1px solid #94a3b8 !important;" class="rounded-lg px-3.5 py-1.5 text-xs font-bold hover:bg-slate-100 transition cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-sm text-slate-500">
                        Belum ada data jadwal pelajaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
        </div>
    </div>
</x-layouts.admin>


<div id="sisantriScheduleDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 p-4" onclick="if(event.target===this){sisantriCloseScheduleDetail();}">
    <div class="w-full max-w-lg rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
            <div>
                <span class="inline-block rounded-full bg-blue-50 px-2.5 py-0.5 text-[11px] font-bold text-blue-700">Rincian Jadwal</span>
                <h3 id="sdmMapel" class="mt-1 text-lg font-bold text-slate-900">-</h3>
            </div>
            <button type="button" onclick="sisantriCloseScheduleDetail()" class="rounded-lg px-2 py-1 text-sm font-bold text-slate-500 hover:bg-slate-100 hover:text-slate-800 cursor-pointer">&#10005;</button>
        </div>
        <dl class="mt-4 space-y-2.5 text-sm">
            <div class="flex justify-between gap-4 border-b border-slate-50 pb-2">
                <dt class="font-semibold text-slate-500">Kelas</dt>
                <dd id="sdmKelas" class="font-bold text-slate-900 text-right">-</dd>
            </div>
            <div class="flex justify-between gap-4 border-b border-slate-50 pb-2">
                <dt class="font-semibold text-slate-500">Hari &amp; Jam</dt>
                <dd id="sdmWaktu" class="font-bold text-slate-900 text-right">-</dd>
            </div>
            <div class="flex justify-between gap-4 border-b border-slate-50 pb-2">
                <dt class="font-semibold text-slate-500">Guru / Pengajar</dt>
                <dd id="sdmGuru" class="font-bold text-slate-900 text-right">-</dd>
            </div>
            <div class="flex justify-between gap-4">
                <dt class="font-semibold text-slate-500">Ruang</dt>
                <dd id="sdmRuang" class="font-bold text-slate-900 text-right">-</dd>
            </div>
        </dl>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" onclick="sisantriCloseScheduleDetail()" class="rounded-lg border border-slate-300 bg-white px-4 py-1.5 text-xs font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">Tutup</button>
        </div>
    </div>
</div>
<script>
function sisantriOpenScheduleDetail(el) {
    const d = el.dataset;
    document.getElementById('sdmMapel').textContent = d.mapel || '-';
    document.getElementById('sdmKelas').textContent = d.kelas || '-';
    document.getElementById('sdmWaktu').textContent = d.waktu || '-';
    document.getElementById('sdmGuru').textContent = d.guru || '-';
    document.getElementById('sdmRuang').textContent = d.ruang || '-';
    const modal = document.getElementById('sisantriScheduleDetailModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}
function sisantriCloseScheduleDetail() {
    const modal = document.getElementById('sisantriScheduleDetailModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>
