<x-layouts.admin title="Edit Guru">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    @endphp

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Form Utama -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
            <div class="px-6 py-5 bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100/90 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#065F46] to-[#059669] text-white flex items-center justify-center font-bold text-sm shadow-2xs shrink-0">
                        {{ strtoupper(substr('Guru', 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Edit Guru</h2>
                        <p class="text-xs text-emerald-100 mt-0.5">Kelola informasi Data Guru secara terstruktur.</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46] border border-emerald-200/80 shrink-0">
                    Data Guru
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

                <form action="{{ url('/client/' . $clientSlug . '/admin/teachers/' . $teacher->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#065F46]">Informasi Guru</span>
                            <span class="h-px flex-1 bg-emerald-100"></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">NIP / Kode Ustadz</label>
                        <input type="text" name="nip" value="{{ old('nip', $teacher->nip ?? '') }}"  placeholder="Contoh: GR-202601"
                               class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap Ustadz / Guru *</label>
                        <input type="text" name="name" value="{{ old('name', $teacher->name ?? '') }}" required placeholder="Nama lengkap beserta gelar"
                               class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $teacher->email ?? '') }}"  placeholder="ustadz@pesantren.id"
                               class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $teacher->phone ?? '') }}"  placeholder="08xxxxxxxxxx"
                               class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Bidang Keahlian / Kitab</label>
                        <input type="text" name="specialization" value="{{ old('specialization', $teacher->specialization ?? '') }}"  placeholder="Contoh: Fiqih, Nahwu, Tahfidz"
                               class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                    </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                        <span class="text-[11px] text-gray-400">Periksa kembali sebelum menyimpan</span>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ url('/client/' . $clientSlug . '/admin/teachers') }}"
                               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-amber-50 text-amber-800 border border-amber-200/80 hover:bg-amber-100 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-[#047857] to-[#0D9488] text-white shadow-xs hover:from-[#047857] hover:to-[#10B981] text-white shadow-xs transition">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Panel Samping -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-gradient-to-br from-[#065F46] via-[#047857] to-teal-700 rounded-2xl p-5 text-white shadow-xs space-y-2.5">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-emerald-50">
                    Modul Akademik
                </span>
                <h3 class="text-base font-bold">Data Guru</h3>
                <p class="text-xs text-emerald-50/95 leading-relaxed">
                    Data ini terhubung langsung dengan jadwal pelajaran, kelas, dan rekap kehadiran santri.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-sky-100 border-t-4 border-t-sky-500 p-5 shadow-xs space-y-3 hover:shadow-sm transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-sky-800">Panduan Pengisian</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800">Tips</span>
                </div>
                <ul class="space-y-2 text-xs text-gray-600">
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#059669] mt-1.5 shrink-0"></span>
                            <span>Gunakan nama lengkap beserta gelar akademik atau kepesantrenan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500 mt-1.5 shrink-0"></span>
                            <span>Isi nomor WhatsApp aktif untuk koordinasi jadwal KBM.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-1.5 shrink-0"></span>
                            <span>Bidang keahlian membantu pemetaan pengampu mata pelajaran.</span>
                        </li>
                </ul>
                <div class="pt-2 border-t border-gray-100">
                    <a href="{{ url('/client/' . $clientSlug . '/admin/teachers') }}"
                       class="w-full inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition">
                        &larr; Kembali ke Data Guru
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>