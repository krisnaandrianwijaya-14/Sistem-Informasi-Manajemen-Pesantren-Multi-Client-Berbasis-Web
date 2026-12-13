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
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Jadwal Mengajar</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Jadwal Mengajar - Ustadz Ahmad</h1>
        <a href="{{ url('/client/demo/admin/dashboard') }}" class="text-blue-500 underline">Kembali ke Admin (Test)</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full bg-white border">
        <thead class="bg-gray-200 text-emerald-950 font-semibold tracking-wider">
            <tr>
                <th class="p-2 border text-emerald-950 font-semibold tracking-wider">Hari</th>
                <th class="p-2 border text-emerald-950 font-semibold tracking-wider">Jam</th>
                <th class="p-2 border text-emerald-950 font-semibold tracking-wider">Kelas</th>
                <th class="p-2 border text-emerald-950 font-semibold tracking-wider">Mata Pelajaran</th>
                <th class="p-2 border text-emerald-950 font-semibold tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @php
                $days = [1=>'Senin',2=>'Selasa',3=>'Rabu',4=>'Kamis',5=>'Jumat',6=>'Sabtu',7=>'Minggu'];
            @endphp

            @forelse($schedules as $s)
            <tr>
                <td class="p-2 border">{{ $days[$s->day_of_week] ?? '-' }}</td>
                <td class="p-2 border">{{ $s->start_time }} - {{ $s->end_time }}</td>
                <td class="p-2 border">{{ $s->schoolClass->name ?? '-' }}</td>
                <td class="p-2 border">{{ $s->subject->name ?? '-' }}</td>
                <td class="p-2 border text-center">
                    <a href="{{ route('client.guru.attendances.create', $s->id) }}" class="bg-teal-600 text-white px-3 py-1 rounded text-sm">Isi Absensi</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="p-4 text-center border text-gray-500">Anda belum memiliki jadwal mengajar.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>


