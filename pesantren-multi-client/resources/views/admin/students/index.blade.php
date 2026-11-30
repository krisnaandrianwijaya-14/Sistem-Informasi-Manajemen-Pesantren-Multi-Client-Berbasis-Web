<x-layouts.admin title="Data Santri">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    @endphp

    <div class="space-y-6">
        <div class="bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] rounded-2xl p-6 text-white shadow-sm flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-white/15 text-emerald-50 mb-2">
                    Direktori Santri Pesantren
                </span>
                <h2 class="text-2xl font-bold tracking-tight">Data Santri</h2>
                <p class="text-xs sm:text-sm text-emerald-50/95 mt-1">Kelola profil, NIS, kelas, dan status keaktifan seluruh santri.</p>
            </div>
            <a href="{{ client_route('client.admin.students.create', ['client' => $clientSlug]) }}"
               class="inline-flex items-center gap-2 bg-white text-[#065F46] hover:bg-emerald-50 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-xs transition">
                <span>+ Tambah Santri</span>
            </a>
        </div>

        @if(session('success'))
            <div class="bg-[#D1FAE5] border border-emerald-300 text-[#065F46] px-4 py-3 rounded-xl text-sm font-semibold">
                &#10003; {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-emerald-100 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100 text-emerald-950 font-semibold tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">NIS</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">Nama Santri</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">Kelas</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-emerald-950 font-semibold tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold text-[#065F46] uppercase tracking-wider text-right text-emerald-950 font-semibold tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse($students as $s)
                            <tr class="hover:bg-[#ECFDF5]/60 transition">
                                <td class="px-5 py-3.5 font-semibold text-emerald-100">{{ $s->nis ?? '-' }}</td>
                                <td class="px-5 py-3.5 font-bold text-gray-900">
                                    <div class="flex items-center gap-2.5">
                                        @php $__avPalette = ['bg-teal-600 text-white', 'bg-sky-500 text-white', 'bg-cyan-500 text-white', 'bg-indigo-600 text-white', 'bg-blue-600 text-white', 'bg-emerald-600 text-white', 'bg-amber-500 text-white', 'bg-emerald-500 text-white', 'bg-cyan-600 text-white', 'bg-amber-600 text-white'][$loop->index % 10]; @endphp
<span class="w-8 h-8 rounded-full {{ $__avPalette }} text-xs font-bold flex items-center justify-center">
                                            {{ strtoupper(substr($s->full_name ?? $s->name ?? 'S', 0, 1)) }}
                                        </span>
                                        <span>{{ $s->full_name ?? $s->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
                                        {{ $s->schoolClass->name ?? $s->class_name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46]">
                                        {{ $s->status ?? 'active' }}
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
                                        <form action="{{ url('/client/' . $clientSlug . '/admin/students/' . $s->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Hapus data santri ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-600 text-white border border-red-700 hover:bg-red-700 hover:border-red-800 transition cursor-pointer">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-emerald-100">Belum ada data santri.</td>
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
</x-layouts.admin>