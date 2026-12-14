<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-xl font-bold mb-2">Form Absensi Kelas</h1>
        <div class="mb-4 text-gray-600">
            <p>Kelas: <strong>{{ $schedule->classRoom->name ?? '-' }}</strong> | Mapel: <strong>{{ $schedule->subject->name ?? '-' }}</strong></p>
            <p>Tanggal: <strong>{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</strong></p>
        </div>

        <form action="{{ route('client.guru.attendances.store', $schedule->id) }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date }}">
            <table class="w-full border mb-4">
                <thead class="bg-gray-200 text-emerald-950 font-semibold tracking-wider">
                    <tr>
                        <th class="p-2 border w-12 text-emerald-950 font-semibold tracking-wider">No</th>
                        <th class="p-2 border text-left text-emerald-950 font-semibold tracking-wider">Nama Santri</th>
                        <th class="p-2 border text-emerald-950 font-semibold tracking-wider" colspan="4">Status Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $student)
                    @php
                        $existing = $existingAttendances->get($student->id);
                        $currentStatus = $existing ? $existing->status : 'hadir';
                    @endphp
                    <tr>
                        <td class="p-2 border text-center">{{ $index + 1 }}</td>
                        <td class="p-2 border">{{ $student->full_name }}</td>
                        @foreach(['hadir', 'sakit', 'izin', 'alpa'] as $st)
                        <td class="p-2 border text-center">
                            <label><input type="radio" name="attendance[{{ $student->id }}]" value="{{ $st }}" {{ $currentStatus == $st ? 'checked' : '' }}> {{ ucfirst($st) }}</label>
                        </td>
                        @endforeach
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-4 text-center border">Belum ada santri di kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex justify-between">
                <a href="{{ route('client.guru.attendances.index') }}" class="text-gray-500 hover:underline">Kembali</a>
                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>