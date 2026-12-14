<x-platform::layouts.admin title="Verifikasi Pendaftaran">
    <div class="space-y-6">
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Card 1: Antrean Pendaftaran --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Antrean Pendaftaran Pesantren</h2>
                <p class="text-sm text-slate-500 mt-0.5">Daftar calon mitra pesantren yang menunggu persetujuan aktivasi masa uji coba 14 hari.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3.5">Nama Pesantren</th>
                            <th class="px-6 py-3.5">Penanggung Jawab</th>
                            <th class="px-6 py-3.5">Lokasi & Santri</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($pendingClients as $item)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-6 py-4 align-top">
                                    <div class="font-semibold text-slate-900">{{ $item->name }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">/{{ $item->slug }}</div>
                                    @if ($item->nsp)
                                        <div class="text-xs text-slate-500 mt-0.5">NSP: {{ $item->nsp }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="font-medium text-slate-800">{{ $item->pic_name }}</div>
                                    <div class="text-xs text-slate-500">{{ $item->pic_position }} ΓÇó {{ $item->pic_phone }}</div>
                                    <div class="text-xs text-blue-600 mt-0.5">{{ $item->pic_email }}</div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="text-slate-700">{{ $item->city ?? '-' }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $item->estimated_students ?? 0 }} Santri</div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wide bg-amber-50 text-amber-700">
                                        Pending
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top text-right">
                                    <div class="flex flex-col items-end gap-2">
                                        <form method="POST" action="{{ route('admin.clients.approve', $item) }}">
                                            @csrf
                                            <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 transition">
                                                Terima (Trial 14 Hari)
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.clients.reject', $item) }}" class="flex items-center gap-1.5">
                                            @csrf
                                            <input type="text" name="rejection_reason" required placeholder="Alasan tolak..." class="w-40 rounded-lg border border-slate-300 px-2.5 py-1 text-xs focus:border-rose-500 focus:outline-none">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold hover:bg-rose-100 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Belum ada pendaftaran pesantren baru yang menunggu verifikasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-100 text-xs text-slate-500">
                Menampilkan {{ $pendingClients->count() }} Pengajuan menunggu verifikasi
            </div>
        </div>

        {{-- Card 2: Riwayat Tenant Terdaftar --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Riwayat Tenant Terdaftar</h2>
                <p class="text-sm text-slate-500 mt-0.5">Daftar pesantren yang telah diproses oleh administrator platform.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3.5">Nama Pesantren</th>
                            <th class="px-6 py-3.5">Kontak PIC</th>
                            <th class="px-6 py-3.5">Masa Berlaku</th>
                            <th class="px-6 py-3.5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach ($processedClients as $tenant)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-900">{{ $tenant->name }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5">/{{ $tenant->slug }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-slate-700">{{ $tenant->pic_name ?? '-' }}</div>
                                    <div class="text-xs text-blue-600 mt-0.5">{{ $tenant->pic_email ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-600">
                                    @if ($tenant->status === 'trial' && $tenant->trial_ends_at)
                                        Trial s/d {{ \Illuminate\Support\Carbon::parse($tenant->trial_ends_at)->format('d M Y') }}
                                    @elseif ($tenant->status === 'active')
                                        {{ $tenant->subscription_ends_at ? 'Aktif s/d ' . \Illuminate\Support\Carbon::parse($tenant->subscription_ends_at)->format('d M Y') : 'Aktif' }}
                                    @elseif ($tenant->status === 'rejected')
                                        <span class="text-rose-600">{{ $tenant->rejection_reason }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    @php
                                        $badgeClass = match ($tenant->status) {
                                            'active' => 'bg-emerald-50 text-emerald-700',
                                            'trial' => 'bg-blue-50 text-blue-700',
                                            'rejected', 'expired' => 'bg-rose-50 text-rose-700',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wide {{ $badgeClass }}">
                                        {{ $tenant->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-100 text-xs text-slate-500">
                Menampilkan {{ $processedClients->count() }} Riwayat tenant terdaftar
            </div>
        </div>
    </div>
</x-platform::layouts.admin>
