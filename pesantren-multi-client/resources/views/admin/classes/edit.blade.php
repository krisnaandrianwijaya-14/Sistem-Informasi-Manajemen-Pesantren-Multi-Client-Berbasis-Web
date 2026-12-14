<x-layouts.admin title="Edit Kelas">
@php
    $clientParam = request()->route('client');
    $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    $displayName = $class->name ?? '';
    $displayYear = $class->academic_year ?? '';
    $displayLevel = $class->level ?? '';
    $homeroomName = $class->homeroomTeacher?->name ?? '-';
    $initial = strtoupper(substr($displayName !== '' ? $displayName : 'K', 0, 1));
@endphp

<div id="class-edit-root" class="-m-6 p-6 min-h-full bg-[#F5F5F5] space-y-5">
    <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2 text-xs">
            <a href="{{ url('/client/' . $clientSlug . '/admin/classes') }}"
               class="text-gray-500 c-theme-text font-medium transition">
                Data Kelas
            </a>
            <span class="text-gray-400">/</span>
            <span class="font-semibold text-gray-800">Edit Kelas</span>
        </div>
        <a href="{{ url('/client/' . $clientSlug . '/admin/classes') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-xs font-semibold text-gray-700 c-theme-text c-theme-border transition">
            <span>&larr;</span>
            <span>Kembali ke Data Kelas</span>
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

            <form action="{{ url('/client/' . $clientSlug . '/admin/classes/' . $class->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-14 h-14 rounded-full c-theme-soft border c-theme-border flex items-center justify-center text-lg font-extrabold c-theme-text shrink-0">
                            {{ $initial }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-bold text-gray-900 truncate">{{ $displayName !== '' ? $displayName : 'Edit Kelas' }}</h2>
                                @if ($displayYear !== '')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold c-theme-soft c-theme-text border c-theme-border">
                                        {{ $displayYear }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                Tingkat: <strong class="text-gray-700">{{ $displayLevel !== '' ? $displayLevel : '-' }}</strong>
                                @if ($homeroomName !== '-')
                                    &bull; Wali Kelas: <strong class="text-gray-700">{{ $homeroomName }}</strong>
                                @endif
                            </p>
                        </div>
                    </div>

                    <button type="submit"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold c-theme-btn c-theme-btn text-white transition cursor-pointer shrink-0">
                        Simpan Perubahan
                    </button>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs space-y-4">
                    <div class="pb-2.5 border-b border-gray-100 flex items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-gray-900">Informasi Kelas</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold c-theme-soft c-theme-text border c-theme-border">
                            01 / Profil Kelas
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Kelas *</label>
                            <input type="text" name="name" value="{{ old('name', $displayName) }}" required placeholder="Contoh: Ula 1A / Kelas 7A"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white c-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Tahun Ajaran *</label>
                            <input type="text" name="academic_year" value="{{ old('academic_year', $displayYear) }}" required placeholder="2026/2027"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white c-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Tingkat Pendidikan</label>
                            <input type="text" name="level" value="{{ old('level', $displayLevel) }}" placeholder="Ula / Wustha / Ulya"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white c-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                        <span class="text-xs text-gray-400">Periksa kembali sebelum menyimpan</span>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ url('/client/' . $clientSlug . '/admin/classes') }}"
                               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold c-theme-btn c-theme-btn text-white transition cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div id="class-summary-card"
                 style="background: linear-gradient(145deg, var(--theme-primary, #065F46) 0%, var(--theme-hover, #047857) 100%) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;"
                 class="relative overflow-hidden rounded-3xl p-6 shadow-sm">
                <div class="pointer-events-none -right-8 -top-8 absolute h-32 w-32 rounded-full"
                     style="background-color: rgba(255, 255, 255, 0.1) !important;"></div>

                <div class="relative space-y-5" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                    <div style="background-color: rgba(0, 0, 0, 0.24) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                         class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1 text-xs font-bold">
                        <span style="background-color: #ffffff !important;" class="h-2 w-2 rounded-full"></span>
                        <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">Modul Akademik</span>
                    </div>

                    <div class="flex items-center gap-3.5" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                        <div style="background-color: rgba(0, 0, 0, 0.24) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                             class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-sm font-extrabold tracking-wide">
                            <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">{{ $initial }}</span>
                        </div>
                        <div class="min-w-0" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                            <h3 style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="truncate text-base font-bold">{{ $displayName !== '' ? $displayName : 'Data Kelas' }}</h3>
                            <p style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="truncate text-xs font-semibold">Tahun Ajaran: {{ $displayYear !== '' ? $displayYear : '-' }}</p>
                        </div>
                    </div>

                    <div style="border-color: rgba(255, 255, 255, 0.25) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="space-y-3 border-t pt-4 text-xs">
                        <div class="flex items-center justify-between gap-2" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                            <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="font-semibold">Tingkat</span>
                            <span style="background-color: rgba(0, 0, 0, 0.24) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                                  class="rounded-full border px-3.5 py-1 text-[11px] font-extrabold uppercase tracking-wider">
                                {{ $displayLevel !== '' ? strtoupper($displayLevel) : '-' }}
                            </span>
                        </div>
                        <p style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="text-xs leading-relaxed pt-1">
                            Data ini terhubung langsung dengan jadwal pelajaran, kelas, dan rekap kehadiran santri.
                        </p>
                    </div>
                </div>
            </div>

            <div style="background-color: #FFFFFF !important; border-color: #E5E7EB !important; border-left: 4px solid var(--theme-primary, #065F46) !important;"
                 class="rounded-2xl border p-5 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="c-theme-text" class="text-xs font-bold uppercase tracking-wider">Panduan Pengisian</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold c-theme-soft c-theme-text border c-theme-border">Tips</span>
                </div>
                <ul class="space-y-2 text-xs text-gray-600">
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full c-theme-dot mt-1.5 shrink-0"></span>
                        <span>Gunakan penamaan kelas yang konsisten per angkatan.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 mt-1.5 shrink-0"></span>
                        <span>Pastikan format tahun ajaran seragam (misal: 2026/2027).</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-1.5 shrink-0"></span>
                        <span>Santri dapat ditambahkan ke kelas melalui menu Data Santri.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    #class-edit-root,
    #class-edit-root input,
    #class-edit-root select,
    #class-edit-root textarea {
        color: #111827 !important;
        opacity: 1 !important;
    }
    #class-edit-root input,
    #class-edit-root select,
    #class-edit-root textarea {
        background-color: #FFFFFF !important;
    }
    #class-summary-card,
    #class-summary-card * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        opacity: 1 !important;
    }
    #class-edit-root button[type="submit"] {
        background-color: var(--theme-primary, #065F46) !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }
</style>
<style id="class-edit-dynamic-theme">
.c-theme-btn {
background-color: var(--theme-primary, #065F46) !important;
color: #FFFFFF !important;
-webkit-text-fill-color: #FFFFFF !important;
}
.c-theme-btn:hover {
background-color: var(--theme-hover, #047857) !important;
}
.c-theme-soft {
background-color: var(--theme-soft-bg, #ECFDF5) !important;
}
.c-theme-text {
color: var(--theme-text-accent, #065F46) !important;
-webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
}
.c-theme-border {
border-color: var(--theme-border-soft, #A7F3D0) !important;
}
.c-theme-dot {
background-color: var(--theme-primary, #059669) !important;
}
.c-theme-input:focus {
border-color: var(--theme-primary, #059669) !important;
}
</style>
</x-layouts.admin>