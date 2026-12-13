<x-layouts.admin title="Detail Kelas">
<div class="space-y-6">
    <div class="rounded-2xl bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-800 p-6 text-white shadow-lg flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-semibold tracking-wide">
                Detail Rombongan Belajar
            </span>
            <h1 class="mt-2 text-2xl font-bold">{{ $class->name }}</h1>
            <p class="mt-1 text-sm text-blue-100">
                Tingkat: <strong>{{ $class->level ?: '-' }}</strong> &bull;
                Tahun Ajaran: <strong>{{ $class->academic_year ?: '-' }}</strong>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ client_route('client.admin.classes.edit', [$class->id]) }}"
               class="rounded-xl bg-amber-400 px-4 py-2 text-sm font-semibold text-slate-900 hover:bg-amber-300">
                Edit Kelas
            </a>
            <a href="{{ client_route('client.admin.classes.index') }}"
               class="rounded-xl bg-white/15 px-4 py-2 text-sm font-semibold text-white hover:bg-white/25">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Daftar Santri di Kelas Ini ({{ $students->count() }})
            </h2>
        </div>

        @if($students->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                Belum ada santri yang terdaftar pada kelas ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-bold uppercase text-slate-500">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">NIS</th>
                            <th class="px-4 py-3">Nama Santri</th>
                            <th class="px-4 py-3">Jenis Kelamin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($students as $index => $student)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 text-slate-600">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $student->nis ?? '-' }}</td>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $student->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $student->gender ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
</x-layouts.admin>
