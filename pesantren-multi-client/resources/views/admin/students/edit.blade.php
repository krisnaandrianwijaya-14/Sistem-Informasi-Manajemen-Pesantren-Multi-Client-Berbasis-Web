<x-layouts.admin :title="'Edit Data Santri'">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'demo';
    @endphp

    <div class="-m-6 p-6 min-h-full bg-gradient-to-br from-[#F5F5F5] via-[#ECFDF5]/55 to-sky-50/50 space-y-4">
        <div class="max-w-6xl mx-auto">
            <a href="{{ client_route('client.admin.students.show', ['client' => $clientParam, 'id' => $student->id]) }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-600 hover:text-[#065F46] transition">
                &larr; Kembali ke Detail Santri
            </a>
        </div>

        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 bg-white rounded-2xl border border-emerald-100 border-t-4 border-t-[#065F46] shadow-xs overflow-hidden hover:shadow-sm transition-shadow">
                <div class="px-6 py-5 bg-gradient-to-r from-[#065F46] via-[#047857] to-[#0F766E] border-b border-emerald-100/90 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-white">Edit Data Santri</h2>
                        <p class="text-xs text-emerald-100 mt-0.5">{{ $student->full_name }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#D1FAE5] text-[#065F46] border border-emerald-200/80">
                        NIS: {{ $student->nis ?? '-' }}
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

                    <form action="{{ client_route('client.admin.students.update', ['client' => $clientParam, 'id' => $student->id]) }}"
                          method="POST"
                          class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#059669]"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-[#065F46]">Identitas &amp; Status</span>
                                <span class="h-px flex-1 bg-emerald-100"></span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-emerald-100 mb-1">NIS *</label>
                                    <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" required
                                           class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-emerald-100 mb-1">Nama Lengkap *</label>
                                    <input type="text" name="full_name" value="{{ old('full_name', $student->full_name) }}" required
                                           class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-emerald-100 mb-1">Jenis Kelamin *</label>
                                    <select name="gender" required
                                            class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                                        <option value="L" {{ old('gender', $student->gender) === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                                        <option value="P" {{ old('gender', $student->gender) === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-emerald-100 mb-1">Status *</label>
                                    <select name="status" required
                                            class="w-full rounded-xl border border-emerald-200/90 bg-[#FAFAFA] focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/20 px-3.5 py-2 text-sm transition">
                                        <option value="active" {{ old('status', $student->status) === 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ old('status', $student->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-800">Kelas &amp; Kelahiran</span>
                                <span class="h-px flex-1 bg-sky-100"></span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kelas</label>
                                    <select name="class_id"
                                            class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach ($classes as $classItem)
                                            <option value="{{ $classItem->id }}" {{ (string) old('class_id', $student->class_id) === (string) $classItem->id ? 'selected' : '' }}>
                                                {{ $classItem->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tempat Lahir</label>
                                    <input type="text" name="birth_place" value="{{ old('birth_place', $student->birth_place) }}"
                                           class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                                    <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d') : '') }}"
                                           class="w-full rounded-xl border border-sky-200/90 bg-[#FAFAFA] focus:bg-white focus:border-sky-600 focus:ring-2 focus:ring-sky-500/20 px-3.5 py-2 text-sm transition">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-800">Wali, Kontak &amp; Domisili</span>
                                <span class="h-px flex-1 bg-amber-100"></span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Ayah</label>
                                    <input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}"
                                           class="w-full rounded-xl border border-amber-200/90 bg-[#FAFAFA] focus:bg-white focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Ibu</label>
                                    <input type="text" name="mother_name" value="{{ old('mother_name', $student->mother_name) }}"
                                           class="w-full rounded-xl border border-amber-200/90 bg-[#FAFAFA] focus:bg-white focus:border-amber-600 focus:ring-2 focus:ring-amber-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP / Telepon</label>
                                    <input type="text" name="phone_number" value="{{ old('phone_number', $student->phone_number) }}"
                                           class="w-full rounded-xl border border-teal-200/90 bg-[#FAFAFA] focus:bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 px-3.5 py-2 text-sm transition">
                                </div>

                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat</label>
                                    <textarea name="address" rows="3"
                                              class="w-full rounded-xl border border-teal-200/90 bg-[#FAFAFA] focus:bg-white focus:border-teal-600 focus:ring-2 focus:ring-teal-500/20 px-3.5 py-2 text-sm transition">{{ old('address', $student->address) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                            <a href="{{ client_route('client.admin.students.show', ['client' => $clientParam, 'id' => $student->id]) }}"
                               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-amber-800 bg-amber-50 border border-amber-200/80 hover:bg-amber-100 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-gradient-to-r from-[#047857] to-[#0D9488] text-white shadow-xs hover:from-[#047857] hover:to-[#10B981] text-white shadow-xs transition">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <div class="bg-gradient-to-br from-[#065F46] via-[#047857] to-teal-700 rounded-2xl p-5 text-white shadow-xs space-y-2">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white/15 text-emerald-50">
                        Ringkasan Santri
                    </span>
                    <h3 class="text-base font-bold">{{ $student->full_name }}</h3>
                    <p class="text-xs text-emerald-50/95">
                        Kelas saat ini: <strong class="text-white">{{ $student->schoolClass->name ?? '-' }}</strong>
                    </p>
                    <p class="text-xs text-emerald-50/95">
                        Status: <strong class="text-white">{{ strtoupper($student->status ?? 'ACTIVE') }}</strong>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>