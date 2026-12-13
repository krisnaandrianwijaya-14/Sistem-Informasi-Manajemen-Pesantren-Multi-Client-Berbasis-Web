<?php

use App\Concerns\ScopedToClient;
use App\Models\Room;
use App\Models\Wallet;
use App\Modules\Dormitory\Roles\Kamtib\Services\LeaveWorkflowService;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use App\Modules\Dormitory\Roles\WaliSantri\Services\WalletService;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    public string $mode = 'kamtib';
    public string $manualToken = '';

    public ?int $selectedRoomId = null;

    public ?int $scannedStudentId = null;
    public string $scannedStudentName = '';
    public int $scannedWalletBalance = 0;
    public int $purchaseAmount = 5000;
    public string $purchaseDescription = 'Jajan Kantin';

    public ?bool $scanSuccess = null;
    public string $scanMessage = '';
    public ?array $kamtibPermit = null;
    public array $biodata = [];

    public function mount(): void
    {
        $this->mode = auth()->user()?->role === 'kasir' ? 'cashier' : 'kamtib';
    }

    public function setMode(string $mode): void
    {
        $role = auth()->user()?->role;
        if (! in_array($mode, ['kamtib', 'cashier'], true) || ($role === 'kamtib' && $mode !== 'kamtib') || ($role === 'kasir' && $mode !== 'cashier')) {
            return;
        }
        $this->mode = $mode;
        $this->resetScanResult();
    }

    public function resetScanResult(): void
    {
        $this->scanSuccess = null;
        $this->scanMessage = '';
        $this->kamtibPermit = null;
        $this->biodata = [];
        $this->scannedStudentId = null;
        $this->scannedStudentName = '';
        $this->scannedWalletBalance = 0;
        $this->resetValidation();
    }

    public function selectQueueLeave(string $permitCode): void
    {
        $this->manualToken = $permitCode;
        $this->processToken();
    }

    #[On('qr-scanned')]
    public function handleCameraScan(string $token): void
    {
        $this->manualToken = trim($token);
        $this->processToken();
    }

    public function processToken(): void
    {
        $token = trim($this->manualToken);
        if ($token === '') {
            $this->addError('manualToken', 'Silakan scan QR atau tempel token QR / kode izin.');
            return;
        }

        $clientId = ScopedToClient::currentClientId();

        if ($this->mode === 'kamtib') {
            $this->handleKamtibMode($clientId, $token);
        } elseif ($this->mode === 'cashier') {
            $this->handleCashierLookup($clientId, $token);
        }
    }

    /** Biodata ringkas santri untuk ditampilkan pada hasil pemindaian. */
    private function buildBiodata(int $clientId, int $studentId, string $name, ?string $nis = null): array
    {
        $card = \App\Models\StudentCard::withoutGlobalScopes()->where('client_id', $clientId)
            ->where('student_id', $studentId)->where('status', 'active')->latest('id')->first();
        $assignment = \App\Models\RoomAssignment::withoutGlobalScopes()->where('client_id', $clientId)
            ->where('student_id', $studentId)->where('status', 'active')->with('room.dormitory')->first();
        $leave = \App\Models\LeaveRequest::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->where('student_id', $studentId)
            ->latest('id')
            ->first();
        $guardian = $leave?->guardian_user_id
            ? \App\Models\User::withoutGlobalScopes()->find($leave->guardian_user_id)
            : null;

        return [
            'name' => $name,
            'nis' => $nis ?: ($card?->student_nis_snapshot ?: '-'),
            'card_number' => $card?->card_number ?: '-',
            'dormitory' => $assignment?->room?->dormitory?->name ?: '-',
            'room' => $assignment?->room?->number ?: '-',
            'guardian' => $guardian?->name ?: '-',
        ];
    }

    private function handleKamtibMode(int $clientId, string $token): void
    {
        $result = app(LeaveWorkflowService::class)->checkPermitByTokenOrCode($clientId, $token, (int) auth()->id());
        $leave = $result['leave'];

        $this->scanSuccess = (bool) $result['valid'];
        $this->scanMessage = $result['message'];
        $this->kamtibPermit = $leave ? [
            'id' => $leave->id,
            'permit_code' => $leave->permit_code,
            'student_name' => $leave->displayStudentName(),
            'destination' => $leave->destination,
            'status' => $leave->status,
            'status_label' => $leave->statusLabel(),
            'start_at' => $leave->start_at?->format('d/m/Y H:i'),
            'end_at' => $leave->end_at?->format('d/m/Y H:i'),
            'leave_type' => str_replace('_', ' ', ucfirst((string) $leave->leave_type)),
            'reason' => $leave->reason,
            'validated_at' => $leave->validated_at?->format('d/m/Y H:i'),
            'returned_at' => $leave->returned_at?->format('d/m/Y H:i'),
            'approved_at' => $leave->approved_at?->format('d/m/Y H:i'),
            'guardian_name' => $this->buildBiodata($clientId, (int) $leave->student_id, $leave->displayStudentName(), $leave->student_nis_snapshot)['guardian'] ?? '-',
        ] : null;
        $this->biodata = $leave ? $this->buildBiodata($clientId, (int) $leave->student_id, $leave->displayStudentName(), $leave->student_nis_snapshot) : [];
    }

    public function confirmGateExit(int $leaveId): void
    {
        $this->authorize('validateKamtib', \App\Models\LeaveRequest::findOrFail($leaveId));

        try {
            $leave = app(LeaveWorkflowService::class)->validateByKamtib(
                ScopedToClient::currentClientId(),
                $leaveId,
                (int) auth()->id(),
            );
            $this->scanSuccess = true;
            $this->scanMessage = "Santri {$leave->displayStudentName()} resmi divalidasi KELUAR gerbang.";
            $this->kamtibPermit['status'] = $leave->status;
            $this->kamtibPermit['status_label'] = $leave->statusLabel();
        } catch (DomainException $e) {
            $this->scanSuccess = false;
            $this->scanMessage = $e->getMessage();
        }
    }

    public function confirmGateReturn(int $leaveId): void
    {
        $this->authorize('validateKamtib', \App\Models\LeaveRequest::findOrFail($leaveId));

        try {
            $leave = app(LeaveWorkflowService::class)->markReturned(
                ScopedToClient::currentClientId(),
                $leaveId,
                (int) auth()->id(),
            );
            $this->scanSuccess = true;
            $this->scanMessage = "Santri {$leave->displayStudentName()} tercatat KEMBALI ke pesantren.";
            $this->kamtibPermit['status'] = $leave->status;
            $this->kamtibPermit['status_label'] = $leave->statusLabel();
        } catch (DomainException $e) {
            $this->scanSuccess = false;
            $this->scanMessage = $e->getMessage();
        }
    }

    private function handleCashierLookup(int $clientId, string $token): void
    {
        $card = app(StudentQrService::class)->resolveActiveCardByToken($clientId, $token);
        if (! $card) {
            $this->scanSuccess = false;
            $this->scanMessage = 'Kartu QR tidak ditemukan atau sudah dinonaktifkan.';
            return;
        }

        $wallet = Wallet::withoutGlobalScopes()
            ->where('client_id', $clientId)
            ->where('student_id', $card->student_id)
            ->first();

        $this->scannedStudentId = (int) $card->student_id;
        $this->scannedStudentName = $card->displayStudentName();
        $this->scannedWalletBalance = (int) ($wallet?->balance ?? 0);
        $this->biodata = $this->buildBiodata($clientId, (int) $card->student_id, $this->scannedStudentName, $card->student_nis_snapshot);
        $this->scanSuccess = true;
        $this->scanMessage = "Kartu terdeteksi: {$this->scannedStudentName}. Silakan masukkan nominal belanja.";
    }

    public function submitCashierDeduction(): void
    {
        if (! $this->scannedStudentId) {
            return;
        }

        $this->validate([
            'purchaseAmount' => ['required', 'integer', 'min:500', 'max:5000000'],
            'purchaseDescription' => ['required', 'string', 'max:160'],
        ], [
            'purchaseAmount.min' => 'Nominal belanja minimal Rp 500.',
            'purchaseDescription.required' => 'Keterangan transaksi wajib diisi.',
        ]);

        $wallet = Wallet::where('student_id', $this->scannedStudentId)->first();
        if ($wallet) {
            $this->authorize('deduct', $wallet);
        }

        try {
            $tx = app(WalletService::class)->deduct(
                clientId: ScopedToClient::currentClientId(),
                studentId: $this->scannedStudentId,
                amount: $this->purchaseAmount,
                cashierUserId: (int) auth()->id(),
                description: $this->purchaseDescription,
            );

            $this->scannedWalletBalance = (int) $tx->balance_after;
            $this->scanSuccess = true;
            $this->scanMessage = 'Pembayaran berhasil! Ref: ' . $tx->reference_code . ' | Sisa Saldo: Rp ' . number_format($tx->balance_after, 0, ',', '.');
            $this->manualToken = '';
        } catch (DomainException $e) {
            $this->scanSuccess = false;
            $this->scanMessage = $e->getMessage();
        }
    }

    public function render()
    {
        $rooms = Room::with('dormitory')->orderBy('dormitory_id')->orderBy('number')->get();
        $readyToExit = $this->mode === 'kamtib'
            ? \App\Models\LeaveRequest::withoutGlobalScopes()
                ->where('tenant_id', ScopedToClient::currentClientId())
                ->where('status', \App\Models\LeaveRequest::STATUS_APPROVED)
                ->latest('id')
                ->limit(20)
                ->get()
            : collect();
        $currentlyOutside = $this->mode === 'kamtib'
            ? \App\Models\LeaveRequest::withoutGlobalScopes()
                ->where('tenant_id', ScopedToClient::currentClientId())
                ->where('status', \App\Models\LeaveRequest::STATUS_VALIDATED_KAMTIB)
                ->latest('validated_at')
                ->limit(20)
                ->get()
            : collect();

        return view('dormitory::Kamtib.Views.qr-scanner', [
            'rooms' => $rooms,
            'readyToExit' => $readyToExit,
            'currentlyOutside' => $currentlyOutside,
        ]);
    }
};
?>

<div class="space-y-6">
    @php
        $role = auth()->user()->role;
    @endphp
    <div>
        <h1 class="text-xl font-semibold text-slate-900">
            {{ match ($role) { 'kamtib' => 'Scan Izin Keluar/Masuk', 'kasir' => 'Scan Kasir Kantin', default => 'Scanner QR' } }}
        </h1>
        <p class="text-sm text-slate-500">
            {{ match ($role) {
                'kamtib' => 'Pindai kartu QR santri atau kode surat izin untuk memvalidasi santri keluar dan kembali.',
                'kasir' => 'Pindai kartu QR santri, lalu potong saldo sesuai nominal belanja.',
                default => 'Pilih mode: validasi izin (Kamtib) atau transaksi saldo (Kasir).',
            } }}
        </p>
    </div>

    @if ($mode === 'kamtib')
        <section x-data="{ tab: 'ready' }" class="overflow-hidden rounded-2xl border border-slate-200 bg-white">
            <div class="flex border-b border-slate-200">
                <button type="button" @click="tab = 'ready'" :class="tab === 'ready' ? 'border-amber-500 text-amber-800' : 'border-transparent text-slate-500'" class="min-h-[48px] flex-1 border-b-2 px-4 text-sm font-semibold">Siap Keluar <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs">{{ $readyToExit->count() }}</span></button>
                <button type="button" @click="tab = 'outside'" :class="tab === 'outside' ? 'border-emerald-600 text-emerald-800' : 'border-transparent text-slate-500'" class="min-h-[48px] flex-1 border-b-2 px-4 text-sm font-semibold">Sedang Keluar Sementara <span class="ml-1 rounded-full bg-slate-100 px-2 py-0.5 text-xs">{{ $currentlyOutside->count() }}</span></button>
            </div>
            <div x-show="tab === 'ready'" class="overflow-x-auto">
                @if ($readyToExit->isEmpty())
                    <p class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada izin yang siap keluar gerbang.</p>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Santri</th><th class="px-5 py-3">Kode Izin</th><th class="px-5 py-3">Tujuan</th><th class="px-5 py-3">Batas Kembali</th><th class="px-5 py-3">Aksi</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($readyToExit as $leave)
                                <tr><td class="px-5 py-3 font-semibold text-slate-900">{{ $leave->displayStudentName() }}</td><td class="px-5 py-3 font-mono text-xs">{{ $leave->permit_code }}</td><td class="px-5 py-3">{{ $leave->destination }}</td><td class="px-5 py-3">{{ $leave->end_at?->format('d/m/Y H:i') }}</td><td class="px-5 py-3"><button type="button" wire:click="confirmGateExit({{ $leave->id }})" class="min-h-[44px] rounded-lg bg-amber-500 px-3 font-semibold text-amber-950 hover:bg-amber-400">Konfirmasi Keluar</button></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <div x-show="tab === 'outside'" class="overflow-x-auto">
                @if ($currentlyOutside->isEmpty())
                    <p class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada santri yang sedang berada di luar pondok.</p>
                @else
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Santri</th><th class="px-5 py-3">Keluar Aktual</th><th class="px-5 py-3">Batas Kembali</th><th class="px-5 py-3">Aksi</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($currentlyOutside as $leave)
                                <tr><td class="px-5 py-3 font-semibold text-slate-900">{{ $leave->displayStudentName() }}</td><td class="px-5 py-3">{{ $leave->validated_at?->format('d/m/Y H:i') ?: '-' }}</td><td class="px-5 py-3">{{ $leave->end_at?->format('d/m/Y H:i') }}</td><td class="px-5 py-3"><div class="flex gap-2"><button type="button" wire:click="confirmGateReturn({{ $leave->id }})" class="min-h-[44px] rounded-lg bg-emerald-700 px-3 font-semibold text-white hover:bg-emerald-800">Konfirmasi Kembali</button><a href="{{ route('dormitory.kamtib.leaves.print', ['leave' => $leave->id]) }}" target="_blank" rel="noopener" class="min-h-[44px] rounded-lg border border-slate-300 px-3 py-3 font-semibold text-slate-800 hover:bg-slate-50">Cetak Surat</a></div></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </section>
    @endif

    {{-- Pilihan mode hanya untuk admin; Kamtib dan Kasir langsung memakai modenya sendiri. --}}
    @if ($role === 'admin')
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
            <button type="button" wire:click="setMode('kamtib')"
                class="min-h-[48px] rounded-xl border px-4 py-3 text-left transition {{ $mode === 'kamtib' ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-slate-200 bg-white text-slate-800 hover:bg-slate-50' }}">
                <p class="text-sm font-semibold">Mode Pos Kamtib</p>
                <p class="text-xs {{ $mode === 'kamtib' ? 'text-emerald-100' : 'text-slate-500' }}">Validasi izin keluar dan kembali</p>
            </button>
            <button type="button" wire:click="setMode('cashier')"
                class="min-h-[48px] rounded-xl border px-4 py-3 text-left transition {{ $mode === 'cashier' ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-slate-200 bg-white text-slate-800 hover:bg-slate-50' }}">
                <p class="text-sm font-semibold">Mode Kasir Kantin</p>
                <p class="text-xs {{ $mode === 'cashier' ? 'text-emerald-100' : 'text-slate-500' }}">Potong saldo dompet santri</p>
            </button>
        </div>
    @endif


    <style>
        @keyframes dormScanLine { 0% { top: 6%; } 50% { top: 92%; } 100% { top: 6%; } }
        .dorm-scan-line { position: absolute; left: 8%; right: 8%; height: 3px; border-radius: 9999px; background: #34d399; box-shadow: 0 0 14px 3px rgba(52, 211, 153, .75); animation: dormScanLine 2.2s ease-in-out infinite; }
        @keyframes dormPop { 0% { transform: scale(.92); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
        .dorm-pop { animation: dormPop .25s ease-out; }
    </style>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
        {{-- Area pemindaian besar --}}
        <div class="space-y-4 lg:col-span-3">
            <div wire:ignore class="relative overflow-hidden rounded-2xl bg-slate-950 shadow-lg" style="min-height: 460px;">
                <div id="dorm-qr-reader" class="w-full"></div>

                <div id="dorm-qr-idle" class="absolute inset-0 flex flex-col items-center justify-center gap-4 bg-slate-950 text-center text-white">
                    <svg class="size-16 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.4"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5ZM13.5 14.25h2.25v2.25H13.5v-2.25Zm4.5 0h2.25v2.25H18v-2.25Zm-4.5 4.5h2.25V21H13.5v-2.25Zm4.5 0h2.25V21H18v-2.25Z"/></svg>
                    <p class="text-lg font-semibold">Siap memindai kartu</p>
                    <button type="button" onclick="window.startDormQrCamera()" class="rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-500">Aktifkan Kamera</button>
                </div>

                <div id="dorm-qr-overlay" class="pointer-events-none absolute inset-0 hidden">
                    <div class="dorm-scan-line"></div>
                    <p class="absolute inset-x-0 bottom-4 text-center text-sm font-medium text-white drop-shadow">Arahkan QR ke dalam bingkai</p>
                </div>

                <div id="dorm-qr-paused" class="absolute inset-0 z-10 hidden flex-col items-center justify-center gap-3 bg-slate-950/80 text-white">
                    <p class="text-base font-semibold">Pemindaian dijeda</p>
                    <button type="button" wire:click="resetScanResult" onclick="window.resumeDormQr()" class="rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-500">Scan Berikutnya</button>
                </div>

                <div wire:loading.flex class="absolute inset-0 z-20 flex-col items-center justify-center gap-3 bg-slate-950/85 text-white">
                    <svg class="size-12 animate-spin text-emerald-400" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path d="M4 12a8 8 0 0 1 8-8" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                    <p class="text-sm font-medium">Memeriksa data...</p>
                </div>
            </div>

            <div class="flex items-center justify-between gap-2">
                <button type="button" onclick="window.stopDormQrCamera()" class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">Matikan Kamera</button>
                <form wire:submit="processToken" class="flex flex-1 gap-2">
                    <input type="text" wire:model="manualToken" placeholder="Atau tempel token / kode surat izin..." class="min-h-[40px] flex-1 rounded-lg border border-slate-300 px-3 font-mono text-xs focus:border-emerald-500 focus:outline-none">
                    <button type="submit" wire:loading.attr="disabled" wire:target="processToken,handleCameraScan,confirmGateExit,confirmGateReturn" class="min-h-[44px] rounded-lg bg-slate-900 px-4 text-sm font-medium text-white disabled:cursor-not-allowed disabled:opacity-60">
                        <span wire:loading.remove wire:target="processToken,handleCameraScan,confirmGateExit,confirmGateReturn">Proses</span>
                        <span wire:loading wire:target="processToken,handleCameraScan,confirmGateExit,confirmGateReturn">Memverifikasi...</span>
                    </button>
                </form>
            </div>
            @error('manualToken') <p class="text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        {{-- Hasil dan biodata --}}
        <div class="relative space-y-4 lg:col-span-2">
            <div wire:loading.flex wire:target="processToken,handleCameraScan,confirmGateExit,confirmGateReturn" class="absolute inset-0 z-30 hidden min-h-[260px] flex-col items-center justify-center rounded-2xl bg-white/95 px-6 text-center">
                <div class="mb-4 size-12 animate-spin rounded-full border-4 border-slate-200 border-t-amber-500"></div>
                <p class="font-semibold text-slate-900">Memverifikasi kartu &amp; izin santri...</p>
                <p class="mt-1 text-xs text-slate-500 animate-pulse">Memeriksa status gerbang dan jadwal izin</p>
            </div>
            @if ($scanSuccess === null)
                <div class="flex min-h-[260px] items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-400">
                    Menunggu pemindaian kartu...
                </div>
            @else
                <div class="dorm-pop overflow-hidden rounded-2xl border bg-white shadow-sm {{ $scanSuccess ? 'border-emerald-300' : 'border-rose-300' }}">
                    @php
                        $isReturned = $mode === 'kamtib' && $kamtibPermit && $kamtibPermit['status'] === 'returned';
                        $isLeaving = $mode === 'kamtib' && $kamtibPermit && in_array($kamtibPermit['status'], ['approved', 'validated_kamtib'], true);
                        $statusTone = $isReturned ? 'bg-emerald-700 text-white' : ($isLeaving ? 'bg-amber-500 text-amber-950' : ($scanSuccess ? 'bg-emerald-700 text-white' : 'bg-rose-700 text-white'));
                    @endphp
                    <div class="flex items-center gap-3 px-5 py-4 {{ $statusTone }}">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white/20 text-lg font-bold" aria-hidden="true">{{ $scanSuccess ? 'âœ“' : '!' }}</div>
                        <div>
                            <p class="text-sm font-bold leading-tight">{{ $isReturned ? 'SANTRI TELAH KEMBALI' : ($isLeaving ? 'IZIN KELUAR SEMENTARA TERVERIFIKASI' : ($scanSuccess ? ($mode === 'kamtib' ? 'Izin Valid' : 'Kartu Valid') : ($mode === 'kamtib' ? 'Izin Tidak Valid' : 'Ditolak'))) }}</p>
                            <p class="text-xs opacity-90">{{ $scanMessage }}</p>
                        </div>
                    </div>

                    @if ($biodata)
                        <div class="flex items-center gap-4 border-b border-slate-100 px-5 py-4">
                            <div class="flex size-16 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xl font-bold text-emerald-800">
                                {{ collect(explode(' ', $biodata['name']))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->join('') }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-lg font-bold text-slate-900">{{ $biodata['name'] }}</p>
                                <dl class="mt-1 grid grid-cols-[auto_1fr] gap-x-3 gap-y-0.5 text-xs text-slate-600">
                                    <dt>NIS</dt><dd class="font-medium text-slate-800">{{ $biodata['nis'] }}</dd>
                                    <dt>No. Kartu</dt><dd class="font-mono text-slate-800">{{ $biodata['card_number'] }}</dd>
                                    <dt>Asrama</dt><dd class="font-medium text-slate-800">{{ $biodata['dormitory'] }}, Kamar {{ $biodata['room'] }}</dd>
                                    <dt>Nama Wali</dt><dd class="font-medium text-slate-800">{{ $biodata['guardian'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    @endif

                    @if ($mode === 'kamtib' && $kamtibPermit)
                        <div class="space-y-3 px-5 py-4 text-sm text-slate-700">
                            <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-2">
                                <dt class="text-slate-500">Kode Izin</dt><dd class="font-mono font-semibold">{{ $kamtibPermit['permit_code'] }}</dd>
                                <dt class="text-slate-500">Jenis &amp; Tujuan</dt><dd>{{ $kamtibPermit['leave_type'] }} - {{ $kamtibPermit['destination'] }}</dd>
                                <dt class="text-slate-500">Alasan</dt><dd>{{ $kamtibPermit['reason'] }}</dd>
                                <dt class="text-slate-500">Waktu Keluar Aktual</dt><dd>{{ $kamtibPermit['validated_at'] ?: '-' }}</dd>
                                <dt class="text-slate-500">Batas Kembali</dt><dd>{{ $kamtibPermit['end_at'] }}</dd>
                                <dt class="text-slate-500">Status Pengasuh</dt><dd class="font-semibold text-emerald-700">{{ $kamtibPermit['approved_at'] ? 'Disetujui Pengasuh' : 'Belum tercatat' }}</dd>
                            </dl>
                            @if ($kamtibPermit['status'] === 'returned')
                                @php
                                    $returnedOnTime = $kamtibPermit['returned_at'] && $kamtibPermit['end_at'] && \Illuminate\Support\Carbon::createFromFormat('d/m/Y H:i', $kamtibPermit['returned_at'])->lte(\Illuminate\Support\Carbon::createFromFormat('d/m/Y H:i', $kamtibPermit['end_at']));
                                @endphp
                                <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800">{{ $returnedOnTime ? 'Tepat Waktu' : 'Terlambat' }} - Kembali {{ $kamtibPermit['returned_at'] }}</div>
                            @endif
                            <div class="flex flex-wrap gap-2 pt-3">
                                @if ($kamtibPermit['status'] === 'approved')
                                    <button type="button" wire:click="confirmGateExit({{ $kamtibPermit['id'] }})" class="min-h-[44px] flex-1 rounded-xl bg-emerald-700 px-4 text-sm font-semibold text-white hover:bg-emerald-800">Validasi Keluar Gerbang</button>
                                @elseif ($kamtibPermit['status'] === 'validated_kamtib')
                                    <button type="button" wire:click="confirmGateReturn({{ $kamtibPermit['id'] }})" class="min-h-[44px] flex-1 rounded-xl bg-emerald-700 px-4 text-sm font-semibold text-white hover:bg-emerald-800">Tandai Sudah Kembali</button>
                                @endif
                                <a href="{{ route('dormitory.kamtib.leaves.print', ['leave' => $kamtibPermit['id']]) }}" target="_blank" rel="noopener" class="min-h-[44px] flex-1 rounded-xl border border-slate-300 px-4 py-3 text-center text-sm font-semibold text-slate-800 hover:bg-slate-50">Cetak Surat Izin Fisik (QR)</a>
                            </div>
                        </div>
                    @endif

                    @if ($mode === 'cashier' && $scannedStudentId)
                        <div class="space-y-4 px-5 py-4">
                            <div class="flex items-center justify-between rounded-xl bg-emerald-50 px-4 py-3">
                                <span class="text-xs font-medium text-emerald-900">Saldo Tersedia</span>
                                <span class="font-mono text-xl font-bold text-emerald-800">Rp {{ number_format($scannedWalletBalance, 0, ',', '.') }}</span>
                            </div>
                            <form wire:submit="submitCashierDeduction" class="space-y-3">
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-700">Nominal Belanja (Rp)</label>
                                    <input type="number" min="500" step="500" wire:model="purchaseAmount" class="min-h-[48px] w-full rounded-xl border border-slate-300 px-3 font-mono text-lg">
                                    @error('purchaseAmount') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-medium text-slate-700">Keterangan</label>
                                    <input type="text" wire:model="purchaseDescription" class="min-h-[44px] w-full rounded-xl border border-slate-300 px-3 text-sm">
                                    @error('purchaseDescription') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                                </div>
                                <button type="submit" class="min-h-[48px] w-full rounded-xl bg-emerald-700 px-4 text-sm font-semibold text-white hover:bg-emerald-800">Potong Saldo</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        window.__dormQrInstance = null;
        window.__dormLastScan = { text: '', at: 0 };

        window.__dormUi = function (state) {
            const idle = document.getElementById('dorm-qr-idle');
            const overlay = document.getElementById('dorm-qr-overlay');
            const paused = document.getElementById('dorm-qr-paused');
            if (idle) idle.classList.toggle('hidden', state !== 'idle');
            if (overlay) overlay.classList.toggle('hidden', state !== 'scanning');
            if (paused) { paused.classList.toggle('hidden', state !== 'paused'); paused.classList.toggle('flex', state === 'paused'); }
        };

        window.startDormQrCamera = function () {
            if (typeof Html5Qrcode === 'undefined') {
                alert('Library kamera HTML5-QRCode belum termuat. Periksa koneksi internet.');
                return;
            }
            if (window.__dormQrInstance) {
                return;
            }

            const scanner = new Html5Qrcode('dorm-qr-reader');
            window.__dormQrInstance = scanner;

            scanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: (w, h) => { const s = Math.floor(Math.min(w, h) * 0.72); return { width: s, height: s }; } },
                (decodedText) => {
                    const now = Date.now();
                    if (decodedText === window.__dormLastScan.text && now - window.__dormLastScan.at < 3000) {
                        return;
                    }
                    window.__dormLastScan = { text: decodedText, at: now };
                    try { scanner.pause(true); } catch (e) {}
                    window.__dormUi('paused');
                    window.Livewire.dispatch('qr-scanned', { token: decodedText });
                },
                () => {}
            ).then(() => window.__dormUi('scanning')).catch((err) => {
                window.__dormQrInstance = null;
                window.__dormUi('idle');
                alert('Gagal mengakses kamera: ' + err);
            });
        };

        window.resumeDormQr = function () {
            if (window.__dormQrInstance) {
                try { window.__dormQrInstance.resume(); } catch (e) {}
                window.__dormLastScan = { text: '', at: 0 };
                window.__dormUi('scanning');
            }
        };

        window.stopDormQrCamera = function () {
            if (!window.__dormQrInstance) {
                return;
            }
            window.__dormQrInstance.stop().then(() => {
                window.__dormQrInstance.clear();
                window.__dormQrInstance = null;
                window.__dormUi('idle');
            }).catch(() => {
                window.__dormQrInstance = null;
                window.__dormUi('idle');
            });
        };
    </script>
</div>