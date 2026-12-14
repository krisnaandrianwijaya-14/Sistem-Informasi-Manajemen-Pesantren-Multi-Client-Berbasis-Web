<x-layouts.admin title="Data Santri">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    @endphp

    <div class="space-y-6">
        <div class="bg-gradient-to-r st-idx-banner rounded-2xl p-6 text-white shadow-sm flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-white/15 text-emerald-50 mb-2">
                    Direktori Santri Pesantren
                </span>
                <h2 class="text-2xl font-bold tracking-tight">Data Santri</h2>
                <p class="text-xs sm:text-sm text-emerald-50/95 mt-1">Kelola profil, NIS, kelas, dan status keaktifan seluruh santri.</p>
            </div>
            <a href="{{ client_route('client.admin.students.create', ['client' => $clientSlug]) }}"
               class="inline-flex items-center gap-2 bg-white st-idx-text hover:st-idx-soft px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-xs transition">
                <span>+ Tambah Santri</span>
            </a>
        </div>

        @if(session('success'))
            <div class="st-idx-soft border st-idx-border st-idx-text px-4 py-3 rounded-xl text-sm font-semibold">
                &#10003; {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border st-idx-border shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gradient-to-r st-idx-banner border-b st-idx-border st-idx-text font-semibold tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold st-idx-text uppercase tracking-wider st-idx-text font-semibold tracking-wider">NIS</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold st-idx-text uppercase tracking-wider st-idx-text font-semibold tracking-wider">Nama Santri</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold st-idx-text uppercase tracking-wider st-idx-text font-semibold tracking-wider">Kelas</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold st-idx-text uppercase tracking-wider st-idx-text font-semibold tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold st-idx-text uppercase tracking-wider text-right st-idx-text font-semibold tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($students as $s)
                            @php
                                $statusBadge = match ($s->status ?? 'active') {
                                    'graduated' => ['label' => 'Lulus', 'class' => 'bg-sky-100 text-sky-800'],
                                    'inactive'  => ['label' => 'Tidak Aktif', 'class' => 'bg-amber-100 text-amber-800'],
                                    default     => ['label' => 'Aktif', 'class' => 'st-idx-soft st-idx-text'],
                                };
                            @endphp
                            <tr class="hover:st-idx-soft/60 transition">
                                <td class="px-5 py-3.5 font-semibold st-idx-text">{{ $s->nis ?? $s->student_number ?? '-' }}</td>
                                <td class="px-5 py-3.5 font-bold text-gray-900">
                                    <div class="flex items-center gap-2.5">
                                        @php $__avPalette = ['bg-teal-600 text-white', 'bg-sky-500 text-white', 'bg-cyan-500 text-white', 'bg-indigo-600 text-white', 'bg-blue-600 text-white', 'bg-emerald-600 text-white', 'bg-amber-500 text-white', 'st-idx-soft0 text-white', 'bg-cyan-600 text-white', 'bg-amber-600 text-white'][$loop->index % 10]; @endphp
                                        <span class="w-8 h-8 rounded-full {{ $__avPalette }} text-xs font-bold flex items-center justify-center">
                                            {{ strtoupper(substr($s->full_name ?? $s->name ?? 'S', 0, 1)) }}
                                        </span>
                                        <span>{{ $s->full_name ?? $s->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                                        {{ ($s->classRoom?->name ?? $s->schoolClass?->name) ?? $s->class_name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $statusBadge['class'] }}">
                                        {{ $statusBadge['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ url('/client/' . $clientSlug . '/admin/students/' . $s->id) }}"
                                           class="px-3 py-1.5 rounded-lg text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 transition">
                                            Detail
                                        </a>
                                        <a href="{{ url('/client/' . $clientSlug . '/admin/students/' . $s->id . '/edit') }}"
                                           class="px-3 py-1.5 rounded-lg text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 transition">
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center st-idx-text">Belum ada data santri.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if(method_exists($students, 'links'))
            <div>{{ $students->links() }}</div>
        @endif
    </div>
<style id="student-index-theme-sync">
.st-idx-banner {
background: linear-gradient(135deg, var(--theme-primary, #065F46) 0%, var(--theme-hover, #047857) 100%) !important;
color: #FFFFFF !important;
}
.st-idx-banner h2,
.st-idx-banner p,
.st-idx-banner span {
-webkit-text-fill-color: currentColor;
}
thead.st-idx-banner th {
color: #FFFFFF !important;
-webkit-text-fill-color: #FFFFFF !important;
}
.st-idx-soft {
background-color: var(--theme-soft-bg, #ECFDF5) !important;
}
.st-idx-text {
color: var(--theme-text-accent, #065F46) !important;
-webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
}
.st-idx-border {
border-color: var(--theme-border-soft, #A7F3D0) !important;
}
tbody td.st-idx-text {
color: #374151 !important;
-webkit-text-fill-color: #374151 !important;
}
</style>
</x-layouts.admin>
