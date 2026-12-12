<x-platform::layouts.tenant :client="$client" title="Tagihan & Langganan">
    <div class="space-y-6">
        @if (session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if (session('info'))
            <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-sm">
                {{ session('info') }}
            </div>
        @endif

        {{-- Status Langganan Saat Ini --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Status Langganan Pesantren</h2>
                    <p class="text-sm text-slate-500 mt-1">Pilih paket sewa di bawah untuk mengaktifkan atau memperpanjang masa aktif portal {{ $client->name }}.</p>
                </div>
                <div>
                    @if ($client->status === 'active')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                            Aktif sampai {{ $client->subscription_ends_at ? \Illuminate\Support\Carbon::parse($client->subscription_ends_at)->format('d M Y') : 'Selamanya' }}
                        </span>
                    @elseif ($client->status === 'trial')
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                            Masa Uji Coba sampai {{ \Illuminate\Support\Carbon::parse($client->trial_ends_at)->format('d M Y H:i') }}
                        </span>
                    @else
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-700">
                            Masa Aktif Habis (Expired)
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Pilihan Paket Langganan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($plans as $plan)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col justify-between hover:border-emerald-400 transition">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">{{ $plan->name }}</h3>
                        <p class="text-2xl font-extrabold text-emerald-600 mt-3">
                            Rp {{ number_format($plan->price, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-slate-500 mt-1">Masa aktif {{ $plan->duration_days }} hari</p>
                        <p class="text-sm text-slate-600 mt-4">{{ $plan->description }}</p>
                    </div>

                    <form method="POST" action="{{ route('client.billing.checkout', ['client' => $client->slug, 'plan' => $plan->id]) }}" class="mt-6">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition">
                            Pilih & Bayar Sekarang
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        {{-- Riwayat Tagihan & Pembayaran --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-base font-bold text-slate-900">Riwayat Tagihan & Pembayaran</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3">No. Invoice</th>
                            <th class="px-6 py-3">Paket</th>
                            <th class="px-6 py-3">Nominal</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($payments ?? [] as $payment)
                            <tr>
                                <td class="px-6 py-3.5 font-mono text-xs text-slate-800">{{ $payment->invoice_number }}</td>
                                <td class="px-6 py-3.5 text-slate-700">{{ $payment->plan?->name ?? '-' }}</td>
                                <td class="px-6 py-3.5 font-semibold text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-3.5">
                                    @php
                                        $statusBadge = match ($payment->status) {
                                            'paid' => 'bg-emerald-50 text-emerald-700',
                                            'pending' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-rose-50 text-rose-700',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase {{ $statusBadge }}">
                                        {{ $payment->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    @if ($payment->status === 'pending')
                                        <div class="inline-flex items-center gap-2">
                                            @if ($payment->payment_url)
                                                <a href="{{ $payment->payment_url }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">
                                                    Lanjutkan Bayar
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('client.billing.sync', ['client' => $client->slug, 'payment' => $payment->id]) }}">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200">
                                                    Cek Status
                                                </button>
                                            </form>
                                        </div>
                                    @elseif ($payment->status === 'paid')
                                        <span class="text-xs text-slate-500">
                                            Lunas {{ $payment->paid_at ? \Illuminate\Support\Carbon::parse($payment->paid_at)->format('d M Y H:i') : '' }}
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">
                                    Belum ada riwayat transaksi pembayaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-platform::layouts.tenant>
