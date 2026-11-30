<x-layouts.admin title="Tambah Jadwal">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'demo';
    @endphp

    <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Form Utama -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
            <div class="px-6 py-5 bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100/90 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#065F46] to-[#059669] text-white flex items-center justify-center font-bold text-sm shadow-2xs shrink-0">
                        JD
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">Tambah Jadwal Pelajaran</h2>
                        <p class="text-xs text-emerald-100 mt-0.5">Atur kelas, mata pelajaran, guru pengampu, hari, dan jam KBM.</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46] border border-emerald-200/80 shrink-0">
                    Jadwal KBM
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

                <form action="{{ url('/client/' . $clientSlug . '/admin/schedules') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Sub-bagian 1: Kelas, Mapel & Guru -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#065F46]">Kelas, Mapel &amp; Pengajar</span>
                            <span class="h-px flex-1 bg-emerald-100"></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Kelas *</label>
                                <select name="class_id" required
                                        class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                                    <option value="">- Pilih Kelas -</option>
                                    @foreach($classes as $k)
                                        <option value="{{ $k->id }}" {{ old('class_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Mapel *</label>
                                <select name="subject_id" required
                                        class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                                    <option value="">- Pilih Mapel -</option>
                                    @foreach($subjects as $s)
                                        <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Guru *</label>
                                <select name="teacher_id" required
                                        class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                                    <option value="">- Pilih Guru -</option>
                                    @foreach($teachers as $t)
                                        <option value="{{ $t->id }}" {{ old('teacher_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Sub-bagian 2: Hari & Waktu -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-sky-800">Hari &amp; Waktu Pelaksanaan</span>
                            <span class="h-px flex-1 bg-sky-100"></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Hari *</label>
                                <select name="day_of_week" required
                                        class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                                    @foreach(['senin','selasa','rabu','kamis','jumat','sabtu'] as $d)
                                        <option value="{{ $d }}" {{ old('day_of_week') === $d ? 'selected' : '' }}>{{ ucfirst($d) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Jam Mulai *</label>
                                <input type="time" name="start_time" value="{{ old('start_time') }}" required
                                       class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Jam Selesai *</label>
                                <input type="time" name="end_time" value="{{ old('end_time') }}" required
                                       class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                            </div>
                        </div>
                    </div>

                    <!-- Sub-bagian 3: Ruang -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-800">Lokasi / Ruang</span>
                            <span class="h-px flex-1 bg-teal-100"></span>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Ruang (opsional)</label>
                            <input type="text" name="room" value="{{ old('room') }}" placeholder="Contoh: Ruang Kitab 1 / Aula Putra"
                                   class="w-full rounded-xl border border-teal-200/90 bg-[#FAFAFA] focus:bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 px-3.5 py-2 text-sm transition shadow-2xs">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                        <span class="text-[11px] text-gray-400">Pastikan jam mulai dan jam selesai tidak tumpang tindih</span>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ url('/client/' . $clientSlug . '/admin/schedules') }}"
                               class="px-5 py-2 rounded-xl text-xs sm:text-sm font-semibold bg-amber-50 text-amber-800 border border-amber-200/80 hover:bg-amber-100 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-6 py-2 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-[#047857] to-[#0D9488] text-white shadow-xs hover:from-[#047857] hover:to-[#10B981] text-white shadow-xs transition">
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
                    Penyusunan Jadwal
                </span>
                <h3 class="text-base font-bold">Jadwal Pelajaran</h3>
                <p class="text-xs text-emerald-50/95 leading-relaxed">
                    Jadwal yang disimpan akan menjadi acuan kegiatan belajar mengajar serta pencatatan kehadiran per kelas.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-sky-100 border-t-4 border-t-sky-500 p-5 shadow-xs space-y-3 hover:shadow-sm transition-shadow">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-sky-800">Panduan Jadwal</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800">Tips</span>
                </div>
                <ul class="space-y-2 text-xs text-gray-600">
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#059669] mt-1.5 shrink-0"></span>
                        <span>Pilih kelas, mata pelajaran, dan guru pengampu yang sesuai.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 mt-1.5 shrink-0"></span>
                        <span>Periksa kembali hari serta rentang jam mulai dan selesai.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500 mt-1.5 shrink-0"></span>
                        <span>Kolom ruang bersifat opsional jika kelas sudah tetap di ruangnya.</span>
                    </li>
                </ul>
                <div class="pt-2 border-t border-gray-100">
                    <a href="{{ url('/client/' . $clientSlug . '/admin/schedules') }}"
                       class="w-full inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition">
                        &larr; Kembali ke Jadwal Pelajaran
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>