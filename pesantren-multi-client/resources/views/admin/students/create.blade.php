<x-layouts.admin title="Tambah Santri">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'demo';
    @endphp

    <div class="-m-6 p-6 min-h-full bg-gradient-to-br from-[#F5F5F5] via-[#ECFDF5]/55 to-sky-50/50">
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Form Utama (Tetap Satu Kartu Menyatu) -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
                <div class="px-6 py-5 bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100/90 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#065F46] to-[#059669] text-white flex items-center justify-center shadow-2xs shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-white">Tambah Data Santri</h2>
                            <p class="text-xs text-emerald-100 mt-0.5">Lengkapi informasi santri di bawah ini dengan tepat.</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46] border border-emerald-200/80 shrink-0">
                        Data Santri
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

                    <form action="{{ client_route('client.admin.students.store', ['client' => $clientSlug]) }}" method="POST" class="space-y-6">
                        @csrf

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#065F46]">Identitas Utama</span>
                                <span class="h-px flex-1 bg-emerald-100"></span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">NIS *</label>
                                    <input type="text" name="nis" value="{{ old('nis') }}" required
                                           class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition @error('nis') border-rose-500 @enderror">
                                    @error('nis') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap *</label>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}" required
                                           class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition @error('full_name') border-rose-500 @enderror">
                                    @error('full_name') <p class="text-rose-600 text-xs mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Gender *</label>
                                    <select name="gender" required
                                            class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                                        <option value="L" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kelas</label>
                                    <select name="class_id"
                                            class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                        <option value="">- Pilih Kelas -</option>
                                        @foreach($classes as $k)
                                            <option value="{{ $k->id }}" {{ old('class_id') == $k->id ? 'selected' : '' }}>{{ $k->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-800">Kelahiran &amp; Orang Tua</span>
                                <span class="h-px flex-1 bg-sky-100"></span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tempat Lahir</label>
                                    <input type="text" name="birth_place" value="{{ old('birth_place') }}"
                                           class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                                           class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Ayah</label>
                                    <input type="text" name="father_name" value="{{ old('father_name') }}"
                                           class="w-full rounded-xl border border-amber-200/90 bg-[#FAFAFA] focus:bg-white focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Ibu</label>
                                    <input type="text" name="mother_name" value="{{ old('mother_name') }}"
                                           class="w-full rounded-xl border border-amber-200/90 bg-[#FAFAFA] focus:bg-white focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 px-3.5 py-2 text-sm transition">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-teal-500"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-teal-800">Kontak &amp; Domisili</span>
                                <span class="h-px flex-1 bg-teal-100"></span>
                            </div>

                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP</label>
                                    <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                           class="w-full rounded-xl border border-teal-200/90 bg-[#FAFAFA] focus:bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat</label>
                                    <textarea name="address" rows="3"
                                              class="w-full rounded-xl border border-teal-200/90 bg-[#FAFAFA] focus:bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 px-3.5 py-2 text-sm transition">{{ old('address') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                            <span class="text-[11px] text-gray-400">Pastikan data sudah sesuai sebelum disimpan</span>
                            <div class="flex items-center gap-2.5">
                                <a href="{{ client_route('client.admin.students.index', ['client' => $clientSlug]) }}"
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

            <!-- Panel Samping Berwarna Lembut -->
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-gradient-to-br from-[#065F46] via-[#047857] to-teal-700 rounded-2xl p-5 text-white shadow-xs space-y-3">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-emerald-50">
                        Panduan Pengisian
                    </span>
                    <h3 class="text-base font-bold">Registrasi Santri</h3>
                    <p class="text-xs text-emerald-50/95 leading-relaxed">
                        Pastikan NIS bersifat unik dan nama lengkap ditulis sesuai dokumen resmi pesantren agar memudahkan pencatatan akademik serta absensi.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-sky-100 border-t-4 border-t-sky-500 p-5 shadow-xs space-y-3 hover:shadow-sm transition-shadow">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-sky-800">Catatan Data</span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-800">Info</span>
                    </div>
                    <ul class="space-y-2 text-xs text-gray-600">
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#059669] mt-1.5 shrink-0"></span>
                            <span>Kolom bertanda <strong class="text-gray-800">*</strong> wajib diisi sebelum menyimpan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500 mt-1.5 shrink-0"></span>
                            <span>Kelas dapat dipilih sekarang atau diperbarui setelah data tersimpan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-1.5 shrink-0"></span>
                            <span>Data orang tua &amp; alamat membantu keperluan administrasi dan wali santri.</span>
                        </li>
                    </ul>

                    <div class="pt-2 border-t border-gray-100">
                        <a href="{{ client_route('client.admin.students.index', ['client' => $clientSlug]) }}"
                           class="w-full inline-flex items-center justify-center px-4 py-2 rounded-xl text-xs font-bold bg-[#ECFDF5] text-[#065F46] border border-emerald-200/80 hover:bg-[#D1FAE5] transition">
                            Lihat Daftar Santri
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>