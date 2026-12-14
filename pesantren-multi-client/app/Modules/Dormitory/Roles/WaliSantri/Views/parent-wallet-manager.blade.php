<?php

use App\Concerns\ScopedToClient;
use App\Models\RoomAssignment;
use App\Models\StudentCard;
use App\Models\Wallet;
use App\Modules\Dormitory\Roles\WaliSantri\Services\WalletService;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public ?int $walletId = null;
    public string $bank = '';
    public string $paymentChannel = '';
    public string $amount = '';
    public $proofFile = null;
    public ?string $message = null;
    public bool $ok = true;
    public int $successAmount = 0;
    public string $successChannel = '';

    public function mount(): void
    {
        $this->walletId = $this->myWallets()->first()?->id;
    }

    private function myWallets()
    {
        return Wallet::where('guardian_user_id', auth()->id())->orderBy('student_name_snapshot')->get();
    }

    public function submit(): void
    {
        if ($this->paymentChannel !== '') {
            $this->validate([
                'walletId' => 'required|integer',
                'paymentChannel' => 'required|string|max:40',
                'amount' => 'required|integer|min:1000',
            ]);

            $wallet = Wallet::where('guardian_user_id', auth()->id())->findOrFail($this->walletId);
            $this->authorize('requestTopUp', $wallet);

            try {
                app(WalletService::class)->instantTopUp(
                    clientId: ScopedToClient::currentClientId(),
                    studentId: $wallet->student_id,
                    amount: (int) $this->amount,
                    guardianUserId: (int) auth()->id(),
                    paymentChannel: $this->paymentChannel,
                    description: 'Top-up saldo melalui payment gateway',
                );
                $this->ok = true;
                $this->successAmount = (int) $this->amount;
                $this->successChannel = match ($this->paymentChannel) {
                    'VA_BCA' => 'Virtual Account BCA',
                    'VA_MANDIRI' => 'Virtual Account Mandiri',
                    'QRIS' => 'QRIS',
                    default => $this->paymentChannel,
                };
                $this->message = 'Top-up berhasil dan saldo langsung bertambah.';
                $this->reset('paymentChannel', 'amount');
            } catch (\DomainException $e) {
                $this->ok = false;
                $this->message = $e->getMessage();
            }

            return;
        }

        $this->validate([
            'walletId' => 'required|integer',
            'bank' => 'required|in:'.implode(',', array_keys(config('dormitory.bank_accounts'))),
            'amount' => 'required|integer|min:1000',
            'proofFile' => 'required|image|max:2048',
        ], [
            'bank.required' => 'Pilih rekening tujuan.',
            'amount.min' => 'Nominal top-up minimal Rp 1.000.',
            'proofFile.required' => 'Unggah bukti transfer.',
            'proofFile.image' => 'Bukti transfer harus berupa gambar (JPG/PNG).',
            'proofFile.max' => 'Ukuran bukti transfer maksimal 2 MB.',
        ]);

        $wallet = Wallet::where('guardian_user_id', auth()->id())->findOrFail($this->walletId);
        $this->authorize('requestTopUp', $wallet);
        \Illuminate\Support\Facades\Gate::authorize('view-santri', $wallet->student_id);
        $label = config("dormitory.bank_accounts.{$this->bank}.label");

        try {
            app(WalletService::class)->requestTopUp(
                clientId: ScopedToClient::currentClientId(),
                studentId: $wallet->student_id,
                amount: (int) $this->amount,
                guardianUserId: (int) auth()->id(),
                studentName: $wallet->student_name_snapshot,
                proofPath: $this->proofFile->store('wallet-proofs', 'public'),
                paymentMethod: 'transfer_'.$this->bank,
                description: "Transfer ke rekening {$label}",
            );
            $this->ok = true;
            $this->message = 'Top-up diajukan dan menunggu verifikasi admin.';
            $this->reset('bank', 'amount', 'proofFile');
        } catch (\DomainException $e) {
            $this->ok = false;
            $this->message = $e->getMessage();
        }
    }

    public function render()
    {
        $wallets = $this->myWallets();
        $wallet = $wallets->firstWhere('id', $this->walletId);
        $assignment = $wallet
            ? RoomAssignment::where('student_id', $wallet->student_id)->where('status', 'active')->with('room.dormitory')->first()
            : null;
        $card = $wallet
            ? StudentCard::where('student_id', $wallet->student_id)->where('status', 'active')->latest('id')->first()
            : null;

        return view('dormitory::WaliSantri.Views.parent-wallet-manager', [
            'wallets' => $wallets,
            'wallet' => $wallet,
            'assignment' => $assignment,
            'card' => $card,
            'transactions' => $wallet ? $wallet->transactions()->latest('id')->limit(20)->get() : collect(),
            'banks' => config('dormitory.bank_accounts'),
        ]);
    }
};
?>

<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-900">Dompet Santri</h1>
        <p class="text-sm text-slate-500">Isi saldo dengan transfer ke rekening pesantren, lalu unggah bukti transfer.</p>
    </div>

    @if ($wallets->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-500">Belum ada santri yang tertaut ke akun Anda. Hubungi admin pesantren.</div>
    @else
        @if ($message)
            <div class="rounded-lg border px-4 py-3 text-sm {{ $ok ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-red-200 bg-red-50 text-red-800' }}">{{ $message }}</div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <label class="block text-xs font-medium text-slate-700">Santri</label>
                <select wire:model.live="walletId" class="mt-1 min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                    @foreach ($wallets as $w)<option value="{{ $w->id }}">{{ $w->student_name_snapshot }}</option>@endforeach
                </select>
                <p class="mt-4 text-xs text-slate-500">Saldo saat ini</p>
                <p class="text-2xl font-bold text-emerald-800">Rp {{ number_format((int) $wallet?->balance, 0, ',', '.') }}</p>
            </div>

            <form wire:submit="submit" class="space-y-3 rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="text-sm font-semibold text-slate-800">Ajukan Top-up</h2>
                @if ($errors->any())
                    <div class="rounded-lg border border-red-200 bg-red-50 p-3 text-xs text-red-700">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div>
                    <label class="block text-xs font-medium text-slate-700">Rekening tujuan</label>
                    <select wire:model.live="bank" class="mt-1 min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                        <option value="">-- Pilih bank --</option>
                        @foreach ($banks as $key => $b)<option value="{{ $key }}">{{ $b['label'] }}</option>@endforeach
                    </select>
                    @error('bank')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                    @if ($bank && isset($banks[$bank]))
                        <p class="mt-2 rounded-lg bg-slate-50 p-3 text-xs text-slate-700">{{ $banks[$bank]['label'] }} &middot; <strong>{{ $banks[$bank]['number'] }}</strong><br>a.n. {{ $banks[$bank]['holder'] }}</p>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Nominal (Rp)</label>
                    <input type="number" wire:model="amount" class="mt-1 min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                    @error('amount')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700">Bukti transfer (JPG/PNG, maks. 2 MB)</label>
                    <input type="file" wire:model="proofFile" accept="image/png,image/jpeg"
                           class="mt-1 block w-full text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-800 hover:file:bg-emerald-100">
                    <div wire:loading wire:target="proofFile" class="mt-1 text-xs text-emerald-700">Mengunggah gambar...</div>
                    @error('proofFile')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <button type="submit" wire:loading.attr="disabled" wire:target="proofFile,submit" class="min-h-[42px] w-full rounded-lg bg-emerald-800 px-4 text-sm font-semibold text-white hover:bg-emerald-900 disabled:opacity-50"><span wire:loading.remove wire:target="proofFile,submit">Kirim Pengajuan</span><span wire:loading wire:target="proofFile,submit">Memproses...</span></button>
            </form>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="text-sm font-semibold text-slate-800">Biodata Santri</h2>
            <dl class="mt-3 grid gap-3 sm:grid-cols-2">
                <div><dt class="text-xs text-slate-500">Nama</dt><dd class="font-semibold text-slate-900">{{ $wallet->student_name_snapshot ?: '-' }}</dd></div>
                <div><dt class="text-xs text-slate-500">NIS</dt><dd class="font-semibold text-slate-900">{{ $card?->student_nis_snapshot ?: '-' }}</dd></div>
                <div><dt class="text-xs text-slate-500">Gedung</dt><dd class="font-semibold text-slate-900">{{ $assignment?->room?->dormitory?->name ?: '-' }}</dd></div>
                <div><dt class="text-xs text-slate-500">Kamar</dt><dd class="font-semibold text-slate-900">{{ $assignment?->room?->number ?: '-' }}</dd></div>
            </dl>
            @if ($card)
                <p class="mt-3 text-sm font-semibold text-emerald-800">Kartu QR Aktif</p>
            @endif
            <p class="mt-2 text-xs font-semibold text-slate-600">Tanggungan Administrasi</p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="text-sm font-semibold text-slate-800">Riwayat Saldo dan Jajan</h2>
            <ul class="mt-2 divide-y divide-slate-100 text-sm">
                @forelse ($transactions as $t)
                    <li wire:key="tx-{{ $t->id }}" class="flex items-center justify-between py-2">
                        <span>
                            {{ $t->type === 'topup' ? 'Top-up' : 'Pembelian' }}
                            <span class="block text-xs text-slate-400">{{ $t->created_at?->format('d M Y H:i') }} &middot; {{ $t->description }}</span>
                            @if ($t->status === 'rejected' && $t->rejection_reason)<span class="block text-xs text-red-600">Alasan: {{ $t->rejection_reason }}</span>@endif
                        </span>
                        <span class="text-right">
                            <span class="font-medium {{ $t->type === 'topup' ? 'text-emerald-700' : 'text-slate-800' }}">{{ $t->type === 'topup' ? '+' : '-' }}Rp {{ number_format((int) $t->amount, 0, ',', '.') }}</span>
                            <span class="block text-xs text-slate-400">{{ ['pending' => 'Menunggu verifikasi', 'completed' => 'Berhasil', 'rejected' => 'Ditolak'][$t->status] ?? $t->status }}</span>
                        </span>
                    </li>
                @empty
                    <li class="py-3 text-slate-400">Belum ada transaksi.</li>
                @endforelse
            </ul>
        </div>
    @endif
</div>
