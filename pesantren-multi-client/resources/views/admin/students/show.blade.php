<x-layouts.admin title="Detail Profil Santri">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
        $displayName = $student->full_name ?? $student->name ?? 'Santri';
    @endphp

    <div class="space-y-6">
        <div class="bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] rounded-2xl p-6 text-white shadow-sm flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center text-2xl font-extrabold">
                    {{ strtoupper(substr($displayName, 0, 1)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#D1FAE5] text-[#065F46]">
                            {{ strtoupper($student->status ?? 'ACTIVE') }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-200 text-sky-900">
                            NIS: {{ $student->nis ?? '-' }}
                        </span>
                    </div>
                    <h2 class="text-2xl font-bold">{{ $displayName }}</h2>
                    <p class="text-xs text-emerald-50/95 mt-0.5">
                        Kelas: <span class="font-semibold text-white">{{ $student->schoolClass->name ?? '-' }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ url('/client/' . $clientSlug . '/admin/students') }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-bold bg-white/15 hover:bg-white/25 text-white transition">
                    &larr; Kembali ke Data Santri
                </a>
                <a href="{{ url('/client/' . $clientSlug . '/admin/students/' . $student->id . '/edit') }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold bg-amber-400 hover:bg-amber-300 text-amber-950 shadow-xs transition">
                    Edit Data
                </a>
                <form action="{{ url('/client/' . $clientSlug . '/admin/students/' . $student->id) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus data santri ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-600 text-white border border-red-700 hover:bg-red-700 hover:border-red-800 transition cursor-pointer">Hapus</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] p-6 shadow-xs space-y-4 hover:shadow-sm transition-shadow">
                <div class="flex items-center justify-between border-b border-emerald-50 pb-3">
                    <h3 class="text-sm font-bold text-[#065F46] uppercase tracking-wider">Informasi Pribadi</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#ECFDF5] text-[#065F46]">Biodata</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="p-3 rounded-xl bg-[#ECFDF5]/60 border border-emerald-100">
                        <span class="text-[11px] font-bold text-[#059669] uppercase block">NIS</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $student->nis ?? '-' }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-sky-50/70 border border-sky-100">
                        <span class="text-[11px] font-bold text-sky-700 uppercase block">Nama Lengkap</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $displayName }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-100">
                        <span class="text-[11px] font-bold text-amber-700 uppercase block">Jenis Kelamin</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $student->gender ?? '-' }}</span>
                    </div>
                    <div class="p-3 rounded-xl bg-teal-50/70 border border-teal-100">
                        <span class="text-[11px] font-bold text-teal-700 uppercase block">Tempat, Tanggal Lahir</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">
                            {{ $student->birth_place ?? '-' }}{{ !empty($student->birth_date) ? ', ' . $student->birth_date : '' }}
                        </span>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-[#F5F5F5] border border-gray-200/70">
                    <span class="text-[11px] font-bold text-gray-500 uppercase block">Alamat</span>
                    <span class="font-medium text-gray-800 mt-0.5 block">{{ $student->address ?? '-' }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-sky-100 border-t-4 border-t-sky-500 p-6 shadow-xs space-y-4 hover:shadow-sm transition-shadow">
                <div class="flex items-center justify-between border-b border-sky-50 pb-3">
                    <h3 class="text-sm font-bold text-sky-800 uppercase tracking-wider">Informasi Akademik</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-sky-100 text-sky-800">Pesantren</span>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="p-3.5 rounded-xl bg-sky-50/60 border border-sky-100 flex items-center justify-between">
                        <span class="text-xs font-bold text-sky-700 uppercase">Kelas</span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-white text-sky-800 border border-sky-200">
                            {{ $student->schoolClass->name ?? '-' }}
                        </span>
                    </div>

                    <div class="p-3.5 rounded-xl bg-[#ECFDF5]/60 border border-emerald-100 flex items-center justify-between">
                        <span class="text-xs font-bold text-[#065F46] uppercase">Status</span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46]">
                            {{ $student->status ?? 'active' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>