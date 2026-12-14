<x-layouts.admin title="Detail Profil Santri">
@php
    $clientParam = request()->route('client');
    $clientSlug = $clientParam?->slug ?? $clientParam ?? 'al-hikmah';
    $displayName = $student->full_name ?? $student->name ?? 'Santri';
    $className = $student->classRoom?->name ?? $student->schoolClass?->name ?? '-';
    $initial = mb_strtoupper(mb_substr(trim($displayName), 0, 1, 'UTF-8') ?: 'S', 'UTF-8');
@endphp

<style id="student-show-theme-sync">
    .st-show-hero {
        background: linear-gradient(135deg, var(--theme-primary, #065F46) 0%, var(--theme-hover, #047857) 100%) !important;
        color: #FFFFFF !important;
    }
    .st-show-hero,
    .st-show-hero h2,
    .st-show-hero p,
    .st-show-hero span,
    .st-show-hero div {
        -webkit-text-fill-color: currentColor;
    }
    .st-show-soft {
        background-color: var(--theme-soft-bg, #ECFDF5) !important;
        color: var(--theme-text-accent, #065F46) !important;
        -webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
        border-color: var(--theme-border-soft, #A7F3D0) !important;
    }
    .st-show-text {
        color: var(--theme-text-accent, #065F46) !important;
        -webkit-text-fill-color: var(--theme-text-accent, #065F46) !important;
    }
    .st-show-top {
        border-top-color: var(--theme-primary, #065F46) !important;
    }
</style>

<div class="space-y-6">
    <div class="st-show-hero rounded-2xl p-6 text-white shadow-sm flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl border border-white/30 flex items-center justify-center text-2xl font-extrabold shrink-0"
                 style="background-color: rgba(0, 0, 0, 0.22); color: #FFFFFF; -webkit-text-fill-color: #FFFFFF;">
                {{ $initial }}
            </div>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-white text-gray-900"
                          style="color: #111827; -webkit-text-fill-color: #111827;">
                        {{ strtoupper($student->status ?? 'ACTIVE') }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-200 text-sky-900"
                          style="color: #0C4A6E; -webkit-text-fill-color: #0C4A6E;">
                        NIS: {{ $student->nis ?? '-' }}
                    </span>
                </div>
                <h2 class="text-2xl font-bold text-white" style="color: #FFFFFF; -webkit-text-fill-color: #FFFFFF;">
                    {{ $displayName }}
                </h2>
                <p class="text-xs font-medium mt-0.5" style="color: rgba(255, 255, 255, 0.95); -webkit-text-fill-color: rgba(255, 255, 255, 0.95);">
                    Kelas: <span class="font-bold text-white" style="color: #FFFFFF; -webkit-text-fill-color: #FFFFFF;">{{ $className }}</span>
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ url('/client/' . $clientSlug . '/admin/students') }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold border border-white/25 hover:opacity-90 transition"
               style="background-color: rgba(0, 0, 0, 0.22); color: #FFFFFF; -webkit-text-fill-color: #FFFFFF;">
                &larr; Kembali ke Data Santri
            </a>
            <a href="{{ url('/client/' . $clientSlug . '/admin/students/' . $student->id . '/edit') }}"
               class="px-4 py-2 rounded-xl text-xs font-bold bg-amber-400 hover:bg-amber-300 text-amber-950 shadow-xs transition"
               style="color: #451A03; -webkit-text-fill-color: #451A03;">
                Edit Data
            </a>
            <form action="{{ url('/client/' . $clientSlug . '/admin/students/' . $student->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus data santri ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold bg-red-600 text-white border border-red-700 hover:bg-red-700 hover:border-red-800 transition cursor-pointer"
                        style="color: #FFFFFF; -webkit-text-fill-color: #FFFFFF;">Hapus</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-gray-200 border-t-4 st-show-top p-6 shadow-xs space-y-4 hover:shadow-sm transition-shadow">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-bold st-show-text uppercase tracking-wider">Informasi Pribadi</h3>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold st-show-soft border">Biodata</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div class="p-3 rounded-xl st-show-soft border">
                    <span class="text-[11px] font-bold st-show-text uppercase block">NIS</span>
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
                <div class="p-3 rounded-xl bg-sky-50/70 border border-sky-100">
                    <span class="text-[11px] font-bold text-sky-700 uppercase block">Tempat, Tanggal Lahir</span>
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
                        {{ $className }}
                    </span>
                </div>

                <div class="p-3.5 rounded-xl st-show-soft border flex items-center justify-between">
                    <span class="text-xs font-bold st-show-text uppercase">Status</span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-white st-show-text border">
                        {{ $student->status ?? 'active' }}
                    </span>
                
@php
    $stObj = $student ?? $item ?? null;
    $rawStatus = strtolower(trim((string) data_get($stObj, 'status', 'active')));
    $isAktif = in_array($rawStatus, ['active', 'aktif', '1', 'true', 'yes', 'ya'], true);
    $customReason = trim((string) (
        data_get($stObj, 'status_reason')
        ?? data_get($stObj, 'status_note')
        ?? data_get($stObj, 'keterangan_status')
        ?? data_get($stObj, 'notes')
        ?? ''
    ));
    $keteranganStatus = $customReason !== ''
        ? $customReason
        : ($isAktif
            ? 'Santri tercatat aktif mengikuti kegiatan belajar mengajar dan administrasi pesantren.'
            : 'Santri berstatus tidak aktif (cuti, pindah, lulus, atau non-aktif pada periode berjalan).');
@endphp
<div class="sisantri-status-reason-box mt-3 rounded-xl border p-3.5 {{ $isAktif ? 'border-emerald-200 bg-emerald-50/70 text-emerald-950' : 'border-rose-200 bg-rose-50/70 text-rose-950' }}">
    <div class="flex items-center justify-between gap-2 mb-1">
        <span class="text-[11px] font-bold uppercase tracking-wider {{ $isAktif ? 'text-emerald-700' : 'text-rose-700' }}">
            Keterangan Status ({{ $isAktif ? 'Aktif' : 'Tidak Aktif' }})
        </span>
    </div>
    <p class="text-xs leading-relaxed">
        {{ $keteranganStatus }}
    </p>
</div>
</div>
            </div>
        </div>
    </div>
</div>
</x-layouts.admin>
