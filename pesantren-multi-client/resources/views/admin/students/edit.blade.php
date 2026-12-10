<x-layouts.admin :title="'Edit Data Santri'">
    @php
        $clientParam = request()->route('client');
        $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
        $displayName = $student->full_name ?? $student->name ?? '';
        $displayNis = $student->nis ?? $student->student_number ?? '';
        $currentStatus = old('status', $student->status ?? 'active');
        $defaultNotes = [
            'active' => 'Santri terdaftar aktif dan mengikuti kegiatan belajar serta administrasi pesantren.',
            'inactive' => 'Santri sedang tidak aktif mengikuti kegiatan (misalnya cuti, izin panjang, atau berhenti sementara).',
            'graduated' => 'Santri telah menyelesaikan masa pendidikan / dinyatakan lulus dari pesantren.',
        ];
        $currentNote = old('status_note', $student->status_note ?? ($defaultNotes[$currentStatus] ?? $defaultNotes['active']));
        $statusLabel = match ($currentStatus) {
            'graduated' => 'Lulus',
            'inactive'  => 'Tidak Aktif',
            default     => 'Aktif',
        };
        $className = $student->schoolClass->name ?? $student->classRoom->name ?? '-';
        $initial = strtoupper(substr($displayName !== '' ? $displayName : 'S', 0, 2));
    @endphp

    <div id="student-edit-root" class="-m-6 p-6 min-h-full bg-[#F5F5F5] space-y-5">
        <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2 text-xs">
                <a href="{{ client_route('client.admin.students.index', ['client' => $clientParam]) }}"
                   class="text-gray-500 hover:text-[#065F46] font-medium transition">
                    Data Santri
                </a>
                <span class="text-gray-400">/</span>
                <span class="font-semibold text-gray-800">Edit Data Santri</span>
            </div>
            <a href="{{ client_route('client.admin.students.show', ['client' => $clientParam, 'id' => $student->id]) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-xs font-semibold text-gray-700 hover:text-[#065F46] hover:border-emerald-300 transition">
                <span>&larr;</span>
                <span>Kembali ke Detail Santri</span>
            </a>
        </div>

        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-8 space-y-5">
                @if ($errors->any())
                    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-2xl text-xs space-y-1">
                        <p class="font-bold">Periksa kembali isian form:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ client_route('client.admin.students.update', ['client' => $clientParam, 'id' => $student->id]) }}"
                      method="POST"
                      class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-14 h-14 rounded-full bg-emerald-50 border border-emerald-200 flex items-center justify-center text-lg font-extrabold text-[#065F46] shrink-0">
                                {{ substr($initial, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-lg font-bold text-gray-900 truncate">{{ $displayName !== '' ? $displayName : 'Santri' }}</h2>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-[#065F46] border border-emerald-200">
                                        {{ $statusLabel }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">
                                    NIS: <strong class="text-gray-700">{{ $displayNis !== '' ? $displayNis : '-' }}</strong>
                                    &bull; Kelas: <strong class="text-gray-700">{{ $className }}</strong>
                                </p>
                            </div>
                        </div>

                        <button type="submit"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold bg-[#065F46] hover:bg-[#047857] text-white transition cursor-pointer shrink-0">
                            Simpan Perubahan
                        </button>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs space-y-4">
                        <div class="pb-2.5 border-b border-gray-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-gray-900">Identitas, Status &amp; Keterangan</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-[#065F46] border border-emerald-200">
                                01 / Identitas &amp; Status
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">NIS *</label>
                                <input type="text" name="nis" value="{{ old('nis', $displayNis) }}" required
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Lengkap *</label>
                                <input type="text" name="full_name" value="{{ old('full_name', $displayName) }}" required
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Jenis Kelamin *</label>
                                <select name="gender" required
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                                    <option value="L" {{ old('gender', $student->gender ?? 'L') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                                    <option value="P" {{ old('gender', $student->gender ?? 'L') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                                </select>
                            </div>

                            <div>
                                <label for="status" class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Status Santri *</label>
                                <select id="status" name="status" required
                                        onchange="onStatusChange(this.value)"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm font-semibold text-gray-900 transition">
                                    <option value="active" {{ $currentStatus === 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ $currentStatus === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                    <option value="graduated" {{ $currentStatus === 'graduated' ? 'selected' : '' }}>Lulus</option>
                                </select>
                            </div>

                            <div class="md:col-span-2 space-y-2 pt-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label for="status_note" class="block text-[11px] font-bold uppercase tracking-wider text-gray-500">
                                        Keterangan Status (Dapat Diedit)
                                    </label>
                                    <button type="button" onclick="resetStatusNote()"
                                            class="text-xs font-semibold text-[#047857] hover:underline cursor-pointer">
                                        Isi keterangan bawaan status
                                    </button>
                                </div>
                                <textarea id="status_note" name="status_note" rows="2"
                                          oninput="syncSummary()"
                                          class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition"
                                          placeholder="Tuliskan keterangan status santri...">{{ $currentNote }}</textarea>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-1">
                                    <button type="button" onclick="selectStatusPreset('active')"
                                            class="text-left rounded-xl border border-gray-200 hover:border-emerald-300 bg-gray-50/60 hover:bg-emerald-50/50 p-3 transition cursor-pointer">
                                        <span class="block text-xs font-bold text-[#065F46]">Aktif</span>
                                        <span class="block text-[11px] text-gray-500 mt-0.5 leading-snug">Masih aktif belajar &amp; tercatat pada kelas/kegiatan berjalan.</span>
                                    </button>
                                    <button type="button" onclick="selectStatusPreset('inactive')"
                                            class="text-left rounded-xl border border-gray-200 hover:border-amber-300 bg-gray-50/60 hover:bg-amber-50/50 p-3 transition cursor-pointer">
                                        <span class="block text-xs font-bold text-amber-800">Tidak Aktif</span>
                                        <span class="block text-[11px] text-gray-500 mt-0.5 leading-snug">Nonaktif sementara atau berhenti tanpa kelulusan.</span>
                                    </button>
                                    <button type="button" onclick="selectStatusPreset('graduated')"
                                            class="text-left rounded-xl border border-gray-200 hover:border-sky-300 bg-gray-50/60 hover:bg-sky-50/50 p-3 transition cursor-pointer">
                                        <span class="block text-xs font-bold text-sky-800">Lulus</span>
                                        <span class="block text-[11px] text-gray-500 mt-0.5 leading-snug">Telah menuntaskan program pendidikan / lulus.</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs space-y-4">
                        <div class="pb-2.5 border-b border-gray-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-gray-900">Kelas &amp; Kelahiran</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-[#065F46] border border-emerald-200">
                                02 / Akademik
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Kelas</label>
                                <select name="class_id" id="class_id" onchange="syncSummary()"
                                        class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                                    <option value="">-- Pilih Kelas --</option>
                                    @foreach ($classes as $classItem)
                                        <option value="{{ $classItem->id }}" {{ (string) old('class_id', $student->class_id) === (string) $classItem->id ? 'selected' : '' }}>
                                            {{ $classItem->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Tempat Lahir</label>
                                <input type="text" name="birth_place" value="{{ old('birth_place', $student->birth_place) }}"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Tanggal Lahir</label>
                                <input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('Y-m-d') : '') }}"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs space-y-4">
                        <div class="pb-2.5 border-b border-gray-100 flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-gray-900">Informasi Wali, Kontak &amp; Domisili</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-[#065F46] border border-emerald-200">
                                03 / Keluarga
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Ayah</label>
                                <input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Ibu</label>
                                <input type="text" name="mother_name" value="{{ old('mother_name', $student->mother_name) }}"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">No. HP / Telepon</label>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $student->phone_number) }}"
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">
                            </div>

                            <div class="md:col-span-3">
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Alamat</label>
                                <textarea name="address" rows="3"
                                          class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white focus:border-[#059669] focus:ring-2 focus:ring-emerald-500/15 px-3.5 py-2 text-sm text-gray-900 transition">{{ old('address', $student->address) }}</textarea>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                            <a href="{{ client_route('client.admin.students.show', ['client' => $clientParam, 'id' => $student->id]) }}"
                               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold bg-[#065F46] hover:bg-[#047857] text-white transition cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-4 space-y-4">
                <div id="student-summary-card"
                     style="background: linear-gradient(135deg, #065F46 0%, #047857 55%, #064E3B 100%) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;"
                     class="relative overflow-hidden rounded-3xl p-6 shadow-sm">
                    <div class="pointer-events-none -right-8 -top-8 absolute h-32 w-32 rounded-full"
                         style="background-color: rgba(255, 255, 255, 0.1) !important;"></div>

                    <div class="relative space-y-5" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                        <div style="background-color: rgba(2, 44, 34, 0.72) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                             class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1 text-xs font-bold">
                            <span style="background-color: #ffffff !important;" class="h-2 w-2 rounded-full"></span>
                            <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">Profil &amp; Status Santri</span>
                        </div>

                        <div class="flex items-center gap-3.5" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                            <div style="background-color: rgba(2, 44, 34, 0.72) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                                 class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-sm font-extrabold tracking-wide">
                                <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">{{ $initial }}</span>
                            </div>
                            <div class="min-w-0" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                                <h3 style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="truncate text-base font-bold">{{ $displayName !== '' ? $displayName : '-' }}</h3>
                                <p style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="truncate text-xs font-semibold">NIS: {{ $displayNis !== '' ? $displayNis : '-' }}</p>
                            </div>
                        </div>

                        <div style="border-color: rgba(255, 255, 255, 0.25) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="space-y-3 border-t pt-4 text-xs">
                            <div class="flex items-center justify-between gap-2" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                                <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="font-semibold">Status Santri</span>
                                <span id="summary-status-badge"
                                      style="background-color: rgba(2, 44, 34, 0.72) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                                      class="rounded-full border px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider">
                                    {{ strtoupper($statusLabel) }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between gap-2" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                                <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="font-semibold">Kelas</span>
                                <span id="summary-class-badge"
                                      style="background-color: rgba(2, 44, 34, 0.72) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                                      class="rounded-full border px-3.5 py-1 text-[11px] font-bold">
                                    {{ $className }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="background-color: #FFFFFF !important; border-color: #E5E7EB !important; border-left: 4px solid #047857 !important;"
                     class="rounded-2xl border p-5 shadow-2xs space-y-1.5">
                    <p style="color: #065F46 !important;" class="text-[11px] font-bold uppercase tracking-wider">
                        Keterangan Status
                    </p>
                    <p id="summary-note-text" style="color: #1F2937 !important;" class="text-xs leading-relaxed">
                        {{ $currentNote }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const defaultNotes = {
            active: 'Santri terdaftar aktif dan mengikuti kegiatan belajar serta administrasi pesantren.',
            inactive: 'Santri sedang tidak aktif mengikuti kegiatan (misalnya cuti, izin panjang, atau berhenti sementara).',
            graduated: 'Santri telah menyelesaikan masa pendidikan / dinyatakan lulus dari pesantren.'
        };

        const statusLabels = {
            active: 'AKTIF',
            inactive: 'TIDAK AKTIF',
            graduated: 'LULUS'
        };

        let userEditedNote = false;
        const noteEl = document.getElementById('status_note');
        const statusEl = document.getElementById('status');
        const classEl = document.getElementById('class_id');
        const summaryStatusEl = document.getElementById('summary-status-badge');
        const summaryClassEl = document.getElementById('summary-class-badge');
        const summaryNoteEl = document.getElementById('summary-note-text');

        if (noteEl) {
            noteEl.addEventListener('input', () => {
                userEditedNote = true;
                syncSummary();
            });
        }

        function syncSummary() {
            if (summaryStatusEl && statusEl) {
                summaryStatusEl.textContent = statusLabels[statusEl.value] || 'AKTIF';
            }
            if (summaryClassEl && classEl) {
                const selectedText = classEl.value ? classEl.options[classEl.selectedIndex].text.trim() : '-';
                summaryClassEl.textContent = selectedText;
            }
            if (summaryNoteEl && noteEl) {
                summaryNoteEl.textContent = noteEl.value.trim() !== '' ? noteEl.value.trim() : '-';
            }
        }

        function onStatusChange(val) {
            if (!noteEl) return;
            const allDefaults = Object.values(defaultNotes);
            if (!userEditedNote || noteEl.value.trim() === '' || allDefaults.includes(noteEl.value.trim())) {
                noteEl.value = defaultNotes[val] || defaultNotes.active;
                userEditedNote = false;
            }
            syncSummary();
        }

        function selectStatusPreset(val) {
            if (!statusEl) return;
            statusEl.value = val;
            onStatusChange(val);
        }

        function resetStatusNote() {
            if (!noteEl || !statusEl) return;
            noteEl.value = defaultNotes[statusEl.value] || defaultNotes.active;
            userEditedNote = false;
            syncSummary();
        }
    </script>

    <style>
        #student-edit-root,
        #student-edit-root input,
        #student-edit-root select,
        #student-edit-root textarea {
            color: #111827 !important;
            opacity: 1 !important;
        }
        #student-edit-root input,
        #student-edit-root select,
        #student-edit-root textarea {
            background-color: #FFFFFF !important;
        }
        #student-summary-card,
        #student-summary-card * {
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
            opacity: 1 !important;
        }
        #student-edit-root button[type="submit"] {
            background-color: #065F46 !important;
            color: #ffffff !important;
            -webkit-text-fill-color: #ffffff !important;
        }
    </style>
</x-layouts.admin>