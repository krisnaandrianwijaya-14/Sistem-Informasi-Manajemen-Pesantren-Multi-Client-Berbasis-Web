<?php

use App\Concerns\ScopedToClient;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Modules\Dormitory\Roles\WaliSantri\Services\WalletService;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

new class extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $activeTab = 'wallets';
    public string $search = '';

    public bool $isTopUpModalOpen = false;
    public ?int $studentId = null;
    public string $studentNameSnapshot = '';
    public int $topUpAmount = 50000;
    public string $paymentMethod = 'transfer_bank';
    public string $topUpNotes = '';
    public $proofFile = null;

    public ?int $rejectingTxId = null;
    public string $rejectionReason = '';

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function openTopUpModal(?int $presetStudentId = null, string $presetName = ''): void
    {
        $this->resetValidation();
        $this->studentId = $presetStudentId;
        $this->studentNameSnapshot = $presetName;
        $this->topUpAmount = 50000;
        $this->paymentMethod = 'transfer_bank';
        $this->topUpNotes = '';
        $this->proofFile = null;
        $this->isTopUpModalOpen = true;
    }

    public function closeTopUpModal(): void
    {
        $this->isTopUpModalOpen = false;
        $this->proofFile = null;
    }

    public function submitTopUp(WalletService $walletService): void
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'admin_pesantren', 'client_admin', 'super_admin'], true), 403);

        $validated = $this->validate([
            'studentId' => ['required', 'integer', 'min:1'],
            'studentNameSnapshot' => ['required', 'string', 'max:120'],
            'topUpAmount' => ['required', 'integer', 'min:5000', 'max:10000000'],
            'paymentMethod' => ['required', 'in:transfer_bank,tunai'],
            'topUpNotes' => ['nullable', 'string', 'max:200'],
            'proofFile' => ['nullable', 'image', 'max:2048'],
        ], [
            'studentId.required' => 'ID Santri wajib diisi.',
            'studentNameSnapshot.required' => 'Nama santri wajib diisi.',
            'topUpAmount.min' => 'Nominal top-up minimal Rp 5.000.',
            'proofFile.image' => 'Bukti transfer harus berupa berkas gambar (JPG/PNG).',
            'proofFile.max' => 'Ukuran bukti transfer maksimal 2 MB.',
        ]);

        $proofPath = $this->proofFile
            ? $this->proofFile->store('wallet-proofs', 'public')
            : null;

        try {
            $walletService->requestTopUp(
                clientId: ScopedToClient::currentClientId(),
                studentId: (int) $validated['studentId'],
                amount: (int) $validated['topUpAmount'],
                guardianUserId: (int) auth()->id(),
                studentName: $validated['studentNameSnapshot'],
                proofPath: $proofPath,
                paymentMethod: $validated['paymentMethod'],
                description: $validated['topUpNotes'] ?: null,
            );

            session()->flash('wallet_success', 'Pengajuan top-up berhasil dikirim dan menunggu verifikasi Admin.');
            $this->closeTopUpModal();
            $this->activeTab = 'pending_topups';
        } catch (DomainException $e) {
            $this->addError('topUpAmount', $e->getMessage());
        }
    }

    public function approveTopUp(int $transactionId, WalletService $walletService): void
    {
        $this->authorize('verifyTopUp', \App\Models\Wallet::findOrFail(\App\Models\WalletTransaction::findOrFail($transactionId)->wallet_id));

        try {
            $walletService->approveTopUp(ScopedToClient::currentClientId(), $transactionId, (int) auth()->id());
            session()->flash('wallet_success', 'Top-up berhasil diverifikasi dan saldo santri telah bertambah.');
        } catch (DomainException $e) {
            session()->flash('wallet_error', $e->getMessage());
        }
    }

    public function openRejectModal(int $transactionId): void
    {
        $this->resetValidation();
        $this->rejectingTxId = $transactionId;
        $this->rejectionReason = '';
    }

    public function closeRejectModal(): void
    {
        $this->rejectingTxId = null;
        $this->rejectionReason = '';
    }

    public function confirmRejectTopUp(WalletService $walletService): void
    {
        if (! $this->rejectingTxId) {
            return;
        }

        $this->authorize('verifyTopUp', \App\Models\Wallet::findOrFail(\App\Models\WalletTransaction::findOrFail($this->rejectingTxId)->wallet_id));

        $this->validate([
            'rejectionReason' => ['required', 'string', 'min:3', 'max:255'],
        ], [
            'rejectionReason.required' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            $walletService->rejectTopUp(
                ScopedToClient::currentClientId(),
                $this->rejectingTxId,
                (int) auth()->id(),
                $this->rejectionReason,
            );
            session()->flash('wallet_success', 'Pengajuan top-up ditolak.');
            $this->closeRejectModal();
        } catch (DomainException $e) {
            $this->addError('rejectionReason', $e->getMessage());
        }
    }

    public function render()
    {
        $wallets = Wallet::query()
            ->when(trim($this->search) !== '', function ($q): void {
                $term = '%' . trim($this->search) . '%';
                $q->where('student_name_snapshot', 'like', $term)
                    ->orWhere('student_nis_snapshot', 'like', $term);
            })
            ->orderByDesc('balance')
            ->get();

        $pendingTopUps = WalletTransaction::with(['wallet', 'creator'])
            ->where('type', 'topup')
            ->where('status', 'pending')
            ->latest('id')
            ->get();

        $transactions = WalletTransaction::with(['wallet'])
            ->when(trim($this->search) !== '', function ($q): void {
                $term = '%' . trim($this->search) . '%';
                $q->where('reference_code', 'like', $term)
                    ->orWhereHas('wallet', fn ($wq) => $wq->where('student_name_snapshot', 'like', $term));
            })
            ->latest('id')
            ->paginate(12);

        return view('dormitory::WaliSantri.Views.wallet-manager', [
            'wallets' => $wallets,
            'pendingTopUps' => $pendingTopUps,
            'transactions' => $transactions,
        ]);
    }
};
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">E-Wallet & Dompet Digital Santri</h1>
            <p class="text-sm text-slate-500">Top-up saldo wali santri, verifikasi bukti transfer admin, dan riwayat transaksi kantin.</p>
        </div>

        <button
            type="button"
            wire:click="openTopUpModal"
            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
        >
            + Ajukan Top-Up Saldo
        </button>
    </div>

    @if (session()->has('wallet_success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('wallet_success') }}
        </div>
    @endif

    @if (session()->has('wallet_error'))
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ session('wallet_error') }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-3">
        <div class="flex flex-wrap gap-1.5">
            <button
                type="button"
                wire:click="setTab('wallets')"
                class="min-h-[38px] rounded-lg px-3 py-1.5 text-xs font-medium {{ $activeTab === 'wallets' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
            >
                Saldo Dompet ({{ $wallets->count() }})
            </button>
            <button
                type="button"
                wire:click="setTab('pending_topups')"
                class="min-h-[38px] rounded-lg px-3 py-1.5 text-xs font-medium {{ $activeTab === 'pending_topups' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
            >
                Verifikasi Top-Up ({{ $pendingTopUps->count() }})
            </button>
            <button
                type="button"
                wire:click="setTab('history')"
                class="min-h-[38px] rounded-lg px-3 py-1.5 text-xs font-medium {{ $activeTab === 'history' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
            >
                Riwayat Transaksi & Jajan
            </button>
        </div>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Cari nama santri / kode referensi..."
            class="min-h-[38px] w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm sm:w-64"
        >
    </div>

    @if ($activeTab === 'wallets')
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Santri</th>
                            <th class="px-4 py-3">Saldo Aktif</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($wallets as $wallet)
                            <tr wire:key="wallet-{{ $wallet->id }}" class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-900">{{ $wallet->displayStudentName() }}</p>
                                    <p class="text-xs text-slate-500">ID Santri #{{ $wallet->student_id }}</p>
                                </td>
                                <td class="px-4 py-3 font-mono text-sm font-bold text-emerald-700">
                                    Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $wallet->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                        {{ $wallet->is_active ? 'Aktif' : 'Dibekukan' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button
                                        type="button"
                                        wire:click="openTopUpModal({{ $wallet->student_id }}, '{{ addslashes($wallet->displayStudentName()) }}')"
                                        class="min-h-[36px] rounded-md bg-emerald-600 px-3 text-xs font-medium text-white hover:bg-emerald-700"
                                    >
                                        + Isi Saldo
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">
                                    Belum ada dompet santri. Klik <span class="font-medium text-slate-700">+ Ajukan Top-Up Saldo</span> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($activeTab === 'pending_topups')
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Kode & Waktu</th>
                            <th class="px-4 py-3">Santri</th>
                            <th class="px-4 py-3">Nominal Top-Up</th>
                            <th class="px-4 py-3">Bukti Transfer</th>
                            <th class="px-4 py-3 text-right">Verifikasi Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($pendingTopUps as $tx)
                            <tr wire:key="pending-{{ $tx->id }}" class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <p class="font-mono text-xs font-semibold text-slate-900">{{ $tx->reference_code }}</p>
                                    <p class="text-xs text-slate-500">{{ $tx->created_at?->format('d/m/Y H:i') }}</p>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $tx->wallet?->displayStudentName() ?? '-' }}
                                </td>
                                <td class="px-4 py-3 font-mono font-semibold text-emerald-700">
                                    Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    @if ($tx->proof_path)
                                        <a href="{{ asset('storage/' . $tx->proof_path) }}" target="_blank" class="font-medium text-sky-700 underline">Lihat Bukti</a>
                                    @else
                                        <span class="text-slate-400">Tanpa lampiran ({{ $tx->payment_method }})</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex gap-2">
                                        <button
                                            type="button"
                                            wire:click="approveTopUp({{ $tx->id }})"
                                            wire:confirm="Setujui top-up Rp {{ number_format($tx->amount, 0, ',', '.') }}?"
                                            class="min-h-[36px] rounded-md bg-emerald-600 px-3 text-xs font-medium text-white hover:bg-emerald-700"
                                        >
                                            Setujui
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="openRejectModal({{ $tx->id }})"
                                            class="min-h-[36px] rounded-md px-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50"
                                        >
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                                    Tidak ada pengajuan top-up yang menunggu verifikasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if ($activeTab === 'history')
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-600">
                        <tr>
                            <th class="px-4 py-3">Referensi & Waktu</th>
                            <th class="px-4 py-3">Santri</th>
                            <th class="px-4 py-3">Keterangan</th>
                            <th class="px-4 py-3">Nominal</th>
                            <th class="px-4 py-3">Saldo Akhir</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($transactions as $tx)
                            <tr wire:key="tx-{{ $tx->id }}" class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <p class="font-mono text-xs font-semibold text-slate-900">{{ $tx->reference_code }}</p>
                                    <p class="text-xs text-slate-500">{{ $tx->created_at?->format('d/m/Y H:i') }}</p>
                                </td>
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $tx->wallet?->displayStudentName() ?? '-' }}
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-600">
                                    {{ $tx->description }}
                                </td>
                                <td class="px-4 py-3 font-mono text-xs font-semibold {{ $tx->type === 'purchase' ? 'text-rose-600' : 'text-emerald-700' }}">
                                    {{ $tx->type === 'purchase' ? '-' : '+' }} Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-700">
                                    Rp {{ number_format($tx->balance_after, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                        {{ ucfirst($tx->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">
                                    Belum ada riwayat transaksi e-wallet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($transactions->hasPages())
                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    @endif

    @if ($isTopUpModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-900">Ajukan Top-Up Saldo E-Wallet</h3>

                <form wire:submit="submitTopUp" class="mt-4 space-y-3">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">ID Santri</label>
                            <input type="number" min="1" wire:model="studentId" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('studentId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Nama Santri</label>
                            <input type="text" wire:model="studentNameSnapshot" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('studentNameSnapshot') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Nominal Top-Up (Rp)</label>
                        <input type="number" min="5000" step="1000" wire:model="topUpAmount" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('topUpAmount') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Metode Pembayaran</label>
                        <select wire:model="paymentMethod" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="transfer_bank">Transfer Bank</option>
                            <option value="tunai">Setor Tunai ke Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Unggah Bukti Transfer (Opsional)</label>
                        <input type="file" accept="image/*" wire:model="proofFile" class="w-full text-xs text-slate-600">
                        @error('proofFile') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Catatan (Opsional)</label>
                        <input type="text" wire:model="topUpNotes" placeholder="Contoh: Uang saku bulan ini" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="closeTopUpModal" class="min-h-[42px] rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Batal</button>
                        <button type="submit" class="min-h-[42px] rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Kirim Top-Up</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($rejectingTxId)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-900">Tolak Pengajuan Top-Up</h3>
                <form wire:submit="confirmRejectTopUp" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Alasan Penolakan</label>
                        <input type="text" wire:model="rejectionReason" placeholder="Contoh: Bukti transfer buram / nominal tidak sesuai" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('rejectionReason') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" wire:click="closeRejectModal" class="min-h-[42px] rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Batal</button>
                        <button type="submit" class="min-h-[42px] rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700">Tolak Top-Up</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>