<x-layouts.admin title="Detail Profil Santri">
    <livewire:academic::student-detail :id="$id" />
</x-layouts.admin>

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
