<x-layouts.admin title="Edit Mata Pelajaran">
@php
    $clientParam = request()->route('client');
    $clientSlug = is_object($clientParam) ? ($clientParam->slug ?? 'al-hikmah') : ($clientParam ?: 'al-hikmah');
    $displayName = $subject->name ?? '';
    $displayCode = $subject->code ?? '';
    $initial = strtoupper(substr($displayName !== '' ? $displayName : 'MP', 0, 2));
@endphp

<div id="subject-edit-root" class="-m-6 p-6 min-h-full bg-[#F5F5F5] space-y-5">
    <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2 text-xs">
            <a href="{{ url('/client/' . $clientSlug . '/admin/subjects') }}"
               class="text-gray-500 sub-theme-text font-medium transition">
                Mata Pelajaran
            </a>
            <span class="text-gray-400">/</span>
            <span class="font-semibold text-gray-800">Edit Mata Pelajaran</span>
        </div>
        <a href="{{ url('/client/' . $clientSlug . '/admin/subjects') }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-gray-200 text-xs font-semibold text-gray-700 sub-theme-text sub-theme-border transition">
            <span>&larr;</span>
            <span>Kembali ke Mata Pelajaran</span>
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

            <form action="{{ url('/client/' . $clientSlug . '/admin/subjects/' . $subject->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-4 min-w-0">
                        <div class="w-14 h-14 rounded-full sub-theme-soft border sub-theme-border flex items-center justify-center text-lg font-extrabold sub-theme-text shrink-0">
                            {{ $initial }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-bold text-gray-900 truncate">{{ $displayName !== '' ? $displayName : 'Edit Mata Pelajaran' }}</h2>
                                @if ($displayCode !== '')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold sub-theme-soft sub-theme-text border sub-theme-border">
                                        {{ $displayCode }}
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                Kode Mapel: <strong class="text-gray-700">{{ $displayCode !== '' ? $displayCode : '-' }}</strong>
                            </p>
                        </div>
                    </div>

                    <button type="submit"
                            class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold sub-theme-btn sub-theme-btn text-white transition cursor-pointer shrink-0">
                        Simpan Perubahan
                    </button>
                </div>

                <div class="bg-white rounded-2xl border border-gray-200/90 p-5 shadow-2xs space-y-4">
                    <div class="pb-2.5 border-b border-gray-100 flex items-center justify-between gap-2">
                        <h3 class="text-sm font-bold text-gray-900">Informasi Mata Pelajaran</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold sub-theme-soft sub-theme-text border sub-theme-border">
                            01 / Profil Mapel
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Mata Pelajaran / Kitab *</label>
                            <input type="text" name="name" value="{{ old('name', $displayName) }}" required placeholder="Contoh: Fiqih / Nahwu / Tahfidz"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white sub-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-gray-500 mb-1.5">Kode Mata Pelajaran</label>
                            <input type="text" name="code" value="{{ old('code', $displayCode) }}" placeholder="Contoh: MP-01"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50/50 focus:bg-white sub-theme-input px-3.5 py-2 text-sm text-gray-900 transition">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex items-center justify-between gap-3">
                        <span class="text-xs text-gray-400">Periksa kembali sebelum menyimpan</span>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ url('/client/' . $clientSlug . '/admin/subjects') }}"
                               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 transition">
                                Batal
                            </a>
                            <button type="submit"
                                    class="px-5 py-2 rounded-xl text-xs sm:text-sm font-bold sub-theme-btn sub-theme-btn text-white transition cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div id="subject-summary-card"
                 style="background: linear-gradient(145deg, var(--theme-primary, #065F46) 0%, var(--theme-hover, #047857) 100%) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;"
                 class="relative overflow-hidden rounded-3xl p-6 shadow-sm">
                <div class="pointer-events-none -right-8 -top-8 absolute h-32 w-32 rounded-full"
                     style="background-color: rgba(255, 255, 255, 0.1) !important;"></div>

                <div class="relative space-y-5" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                    <div style="background-color: rgba(0, 0, 0, 0.24) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                         class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1 text-xs font-bold">
                        <span style="background-color: #ffffff !important;" class="h-2 w-2 rounded-full"></span>
                        <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">Kurikulum Akademik</span>
                    </div>

                    <div class="flex items-center gap-3.5" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                        <div style="background-color: rgba(0, 0, 0, 0.24) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important; border-color: rgba(255, 255, 255, 0.35) !important;"
                             class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border text-sm font-extrabold tracking-wide">
                            <span style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">{{ $initial }}</span>
                        </div>
                        <div class="min-w-0" style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;">
                            <h3 style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="truncate text-base font-bold">{{ $displayName !== '' ? $displayName : 'Mata Pelajaran' }}</h3>
                            <p style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="truncate text-xs font-semibold">Kode: {{ $displayCode !== '' ? $displayCode : '-' }}</p>
                        </div>
                    </div>

                    <div style="border-color: rgba(255, 255, 255, 0.25) !important; color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="space-y-3 border-t pt-4 text-xs">
                        <p style="color: #ffffff !important; -webkit-text-fill-color: #ffffff !important;" class="text-xs leading-relaxed">
                            Data mata pelajaran terhubung langsung dengan jadwal pelajaran dan rekap kehadiran santri.
                        </p>
                    </div>
                </div>
            </div>

            <div style="background-color: #FFFFFF !important; border-color: #E5E7EB !important; border-left: 4px solid var(--theme-primary, #065F46) !important;"
                 class="rounded-2xl border p-5 shadow-2xs space-y-3">
                <div class="flex items-center justify-between">
                    <span class="sub-theme-text" class="text-xs font-bold uppercase tracking-wider">Panduan Pengisian</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold sub-theme-soft sub-theme-text border sub-theme-border">Tips</span>
                </div>
                <ul class="space-y-2 text-xs text-gray-600">
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full sub-theme-dot mt-1.5 shrink-0"></span>
                        <span>Gunakan nama mata pelajaran atau kitab yang jelas dan konsisten.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 mt-1.5 shrink-0"></span>
                        <span>Format kode (misalnya MP-01) memudahkan pencarian data.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    #subject-edit-root,
    #subject-edit-root input,
    #subject-edit-root select,
    #subject-edit-root textarea {
        color: #111827 !important;
        opacity: 1 !important;
    }
    #subject-edit-root input,
    #subject-edit-root select,
    #subject-edit-root textarea {
        background-color: #FFFFFF !important;
    }
    #subject-summary-card,
    #subject-summary-card * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
        opacity: 1 !important;
    }
    #subject-edit-root button[type="submit"] {
        background-color: var(--theme-primary, #065F46) !important;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff !important;
    }
</style>
<style id="subject-edit-dynamic-theme">
  .sub-theme-btn {
    background-color: var(--theme-primary, #065F46) !important;
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
  }
  .sub-theme-btn:hover {
    background-color: var(--theme-hover, #047857) !important;
  }
  .sub-theme-soft {
    background-color: var(--theme-soft-bg, #ECFDF5) !important;
  }
  .sub-theme-text {
    color: var(--theme-text-accent, #065F46) !important;
    -webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
  }
  .sub-theme-border {
    border-color: var(--theme-border-soft, #A7F3D0) !important;
  }
  .sub-theme-dot {
    background-color: var(--theme-primary, #059669) !important;
  }
  .sub-theme-input:focus {
    border-color: var(--theme-primary, #059669) !important;
  }
</style>
</x-layouts.admin>