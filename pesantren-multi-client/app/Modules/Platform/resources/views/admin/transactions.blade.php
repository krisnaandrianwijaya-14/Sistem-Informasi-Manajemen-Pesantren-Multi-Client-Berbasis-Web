<x-platform::layouts.admin title="Riwayat Transaksi Langganan">
    <div class="space-y-6">
        {{-- Ringkasan Pemasukan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pemasukan Lunas</div>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-2xl font-bold text-slate-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700">Paid</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Transaksi Berhasil</div>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-2xl font-bold text-slate-900">{{ $paidCount }}</span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700">Invoice</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Menunggu Pembayaran</div>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-2xl font-bold text-slate-900">{{ $pendingCount }}</span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-amber-50 text-amber-700">Pending</span>
                </div>
            </div>
        </div>

        {{-- Tabel Seluruh Transaksi Langganan --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Log Pembayaran Sewa Portal</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Seluruh riwayat transaksi paket berlangganan dari semua pesantren terdaftar.</p>
                </div>

                <form method="GET" action="{{ route('admin.transactions.index') }}" class="flex flex-wrap items-center gap-2">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari invoice / pesantren..."
                        class="rounded-xl border border-slate-300 px-3.5 py-2 text-xs focus:border-emerald-600 focus:outline-none">

                    <select name="status" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 px-3 py-2 text-xs text-slate-700 focus:border-emerald-600 focus:outline-none">
                        <option value="">Semua Status</option>
                        <option value="paid" @selected($currentStatus === 'paid')>Paid (Lunas)</option>
                        <option value="pending" @selected($currentStatus === 'pending')>Pending</option>
                        <option value="expired" @selected($currentStatus === 'expired')>Expired</option>
                        <option value="failed" @selected($currentStatus === 'failed')>Failed</option>
                    </select>

                    <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-semibold hover:bg-emerald-800 transition">
                        Filter
                    </button>

                    @if ($search !== '' || $currentStatus)
                        <a href="{{ route('admin.transactions.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="px-6 py-3.5">No. Invoice</th>
                            <th class="px-6 py-3.5">Pesantren</th>
                            <th class="px-6 py-3.5">Paket Langganan</th>
                            <th class="px-6 py-3.5">Nominal</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-6 py-4 align-top">
                                    <div class="font-mono text-xs font-semibold text-slate-900">{{ $payment->invoice_number }}</div>
                                    <div class="text-[11px] text-slate-400 uppercase mt-0.5">
                                        {{ $payment->payment_gateway ?? 'xendit' }}
                                        @if ($payment->payment_method)
                                            ΓÇó {{ $payment->payment_method }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="font-semibold text-slate-900">{{ $payment->client?->name ?? 'Tenant Dihapus' }}</div>
                                    @if ($payment->client)
                                        <div class="text-xs text-slate-400 mt-0.5">/{{ $payment->client->slug }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 align-top">
                                    <div class="text-slate-800">{{ $payment->plan?->name ?? '-' }}</div>
                                    @if ($payment->plan)
                                        <div class="text-xs text-slate-500 mt-0.5">{{ $payment->plan->duration_days }} hari</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 align-top font-semibold text-slate-900">
                                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 align-top">
                                    @php
                                        $badgeClass = match ($payment->status) {
                                            'paid' => 'bg-emerald-50 text-emerald-700',
                                            'pending' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-rose-50 text-rose-700',
                                        };
                                    @endphp
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold uppercase tracking-wide {{ $badgeClass }}">
                                        {{ $payment->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 align-top text-right text-xs text-slate-600">
                                    @if ($payment->status === 'paid' && $payment->paid_at)
                                        <div class="font-medium text-emerald-700">Lunas</div>
                                        <div>{{ $payment->paid_at->format('d M Y, H:i') }}</div>
                                    @else
                                        <div class="text-slate-400">Dibuat</div>
                                        <div>{{ $payment->created_at?->format('d M Y, H:i') }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                    Belum ada data transaksi langganan yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
                <span>Menampilkan {{ $payments->count() }} dari {{ $payments->total() }} transaksi langganan</span>
                <div>{{ $payments->links() }}</div>
            </div>
        </div>
    </div>
</x-platform::layouts.admin>
