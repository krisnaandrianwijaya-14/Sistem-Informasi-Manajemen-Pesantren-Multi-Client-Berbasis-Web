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
    <div class="max-w-3xl mx-auto">
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
                <ul class="list-disc pl-5 mt-2">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Tambah Jadwal Pelajaran</h2>
                <p class="text-sm text-gray-500 mt-1">Atur jadwal kelas dan guru pengampu.</p>
            </div>
            <a href="{{ url('/client/demo/admin/schedules') }}" class="text-gray-500 hover:text-gray-800 text-sm font-medium">&larr; Kembali</a>
        </div>

        <form action="{{ url('/client/demo/admin/schedules') }}" method="POST" class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Hari</label>
                    <select name="day" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $d)
                            <option value="{{ $d }}" {{ old('day') == $d ? 'selected' : '' }}>{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai</label>
                        <input type="time" name="start_time" value="{{ old('start_time') }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai</label>
                        <input type="time" name="end_time" value="{{ old('end_time') }}" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                    <select name="class_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
    <option value="">Pilih Kelas</option>
    <option value="1">Kelas 1A - Ula</option>
    <option value="2">Kelas 2B - Wustho</option>
</select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                    <select name="subject_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
    <option value="">Pilih Mapel</option>
    <option value="1">Fiqih - Safinatun Najah</option>
    <option value="2">Bahasa Arab - Jurumiyah</option>
</select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Guru Pengampu</label>
                    <select name="teacher_id" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
    <option value="">Pilih Guru</option>
    <option value="1">Ustadz Ahmad</option>
</select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ url('/client/demo/admin/schedules') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 shadow-sm">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</x-layouts.admin>
