<?php

use App\Concerns\ScopedToClient;
use App\Models\StudentCard;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'active';
    public array $selectedCardIds = [];

    public bool $isIssueModalOpen = false;
    public ?int $studentId = null;
    public string $studentNameSnapshot = '';
    public string $studentNisSnapshot = '';
    public string $expiresAt = '';

    public ?int $previewCardId = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function openIssueModal(): void
    {
        $this->resetValidation();
        $this->studentId = null;
        $this->studentNameSnapshot = '';
        $this->studentNisSnapshot = '';
        $this->expiresAt = '';
        $this->isIssueModalOpen = true;
    }

    public function closeIssueModal(): void
    {
        $this->isIssueModalOpen = false;
        $this->resetValidation();
    }

    public function issueCard(StudentQrService $qrService): void
    {
        $this->authorize('create', \App\Models\StudentCard::class);

        $clientId = ScopedToClient::currentClientId();

        $validated = $this->validate([
            'studentId' => ['required', 'integer', 'min:1'],
            'studentNameSnapshot' => ['required', 'string', 'max:120'],
            'studentNisSnapshot' => ['nullable', 'string', 'max:40'],
            'expiresAt' => ['nullable', 'date', 'after:today'],
        ], [
            'studentId.required' => 'ID Santri wajib diisi.',
            'studentNameSnapshot.required' => 'Nama santri wajib diisi.',
            'expiresAt.after' => 'Tanggal kedaluwarsa harus setelah hari ini.',
        ]);

        $name = $validated['studentNameSnapshot'];
        $nis = $validated['studentNisSnapshot'] ?: null;

        if (class_exists(\App\Models\Student::class)) {
            $student = \App\Models\Student::find((int) $validated['studentId']);
            if ($student) {
                $name = $student->name ?? $name;
                $nis = $student->nis ?? $nis;
            }
        }

        $qrService->issueCard(
            clientId: $clientId,
            studentId: (int) $validated['studentId'],
            studentName: $name,
            studentNis: $nis,
            expiresAt: $validated['expiresAt'] ?: null,
        );

        session()->flash('card_success', "Kartu QR baru untuk {$name} berhasil diterbitkan.");
        $this->closeIssueModal();
    }

    public function regenerateToken(int $cardId, StudentQrService $qrService): void
    {
        $this->authorize('update', \App\Models\StudentCard::findOrFail($cardId));
        $qrService->regenerateToken(ScopedToClient::currentClientId(), $cardId);
        session()->flash('card_success', 'Token QR berhasil diperbarui. Kartu lama tidak lagi berlaku.');
    }

    public function revokeCard(int $cardId, StudentQrService $qrService): void
    {
        $this->authorize('revoke', \App\Models\StudentCard::findOrFail($cardId));
        $qrService->revokeCard(ScopedToClient::currentClientId(), $cardId);
        session()->flash('card_success', 'Kartu QR santri berhasil dinonaktifkan.');
    }

    public function openPreview(int $cardId): void
    {
        $this->previewCardId = $cardId;
    }

    public function closePreview(): void
    {
        $this->previewCardId = null;
    }

    public function render(StudentQrService $qrService)
    {
        $cards = StudentCard::query()
            ->when($this->statusFilter !== 'all', fn ($q) => $q->where('status', $this->statusFilter))
            ->when(trim($this->search) !== '', function ($q): void {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($sub) use ($term): void {
                    $sub->where('card_number', 'like', $term)
                        ->orWhere('student_name_snapshot', 'like', $term)
                        ->orWhere('student_nis_snapshot', 'like', $term);
                });
            })
            ->latest('id')
            ->paginate(12);

        $previewCard = $this->previewCardId ? StudentCard::find($this->previewCardId) : null;
        $previewSvg = $previewCard ? $qrService->renderQrSvg($previewCard->qr_token, 210) : null;

        return view('dormitory::Admin.Views.student-card-manager', [
            'cards' => $cards,
            'previewCard' => $previewCard,
            'previewSvg' => $previewSvg,
        ]);
    }
};
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">Kartu QR Santri</h1>
            <p class="text-sm text-slate-500">Terbitkan token QR unik untuk absensi asrama, validasi izin Kamtib, dan e-wallet kantin.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            @if (count($selectedCardIds) > 0)
                <a
                    href="{{ route('dormitory.admin.cards.print', ['ids' => implode(',', $selectedCardIds)]) }}"
                    target="_blank"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-emerald-600 bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700 hover:bg-emerald-100"
                >
                    Cetak Terpilih ({{ count($selectedCardIds) }})
                </a>
            @endif
            <a
                href="{{ route('dormitory.admin.cards.print') }}"
                target="_blank"
                class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
            >
                Cetak Semua Aktif
            </a>
            <button
                type="button"
                wire:click="openIssueModal"
                class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
            >
                + Terbitkan Kartu QR
            </button>
        </div>
    </div>

    @if (session()->has('card_success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('card_success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-white p-4 sm:grid-cols-3">
        <div>
            <label class="mb-1 block text-xs font-medium text-slate-600">Status Kartu</label>
            <select
                wire:model.live="statusFilter"
                class="min-h-[44px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none"
            >
                <option value="active">Aktif</option>
                <option value="revoked">Dinonaktifkan (Revoked)</option>
                <option value="expired">Kedaluwarsa</option>
                <option value="all">Semua Status</option>
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="mb-1 block text-xs font-medium text-slate-600">Cari Nomor Kartu / Nama / NIS</label>
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Contoh: KRT-2026 atau Ahmad..."
                class="min-h-[44px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none"
            >
        </div>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Pilih</th>
                        <th class="px-4 py-3">Nomor Kartu</th>
                        <th class="px-4 py-3">Santri</th>
                        <th class="px-4 py-3">Token QR (Hash)</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($cards as $card)
                        <tr wire:key="card-{{ $card->id }}" class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <input
                                    type="checkbox"
                                    value="{{ $card->id }}"
                                    wire:model.live="selectedCardIds"
                                    class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                >
                            </td>
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-900">
                                {{ $card->card_number }}
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-900">{{ $card->displayStudentName() }}</p>
                                <p class="text-xs text-slate-500">NIS: {{ $card->displayStudentNis() }} &middot; ID #{{ $card->student_id }}</p>
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-500">
                                {{ \Illuminate\Support\Str::limit($card->qr_token, 20) }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($card->status === 'active')
                                    <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800">Aktif</span>
                                @elseif ($card->status === 'revoked')
                                    <span class="rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-medium text-rose-800">Revoked</span>
                                @else
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-medium text-amber-800">{{ ucfirst($card->status) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        wire:click="openPreview({{ $card->id }})"
                                        class="min-h-[36px] rounded-md border border-slate-300 px-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Lihat QR
                                    </button>
                                    <a
                                        href="{{ route('dormitory.admin.cards.print', ['ids' => $card->id]) }}"
                                        target="_blank"
                                        class="inline-flex min-h-[36px] items-center rounded-md border border-slate-300 px-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        PDF
                                    </a>
                                    @if ($card->status === 'active')
                                        <button
                                            type="button"
                                            wire:click="regenerateToken({{ $card->id }})"
                                            wire:confirm="Perbarui token QR kartu ini? QR lama akan otomatis hangus."
                                            class="min-h-[36px] rounded-md px-2.5 text-xs font-medium text-amber-700 hover:bg-amber-50"
                                        >
                                            Reset Token
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="revokeCard({{ $card->id }})"
                                            wire:confirm="Nonaktifkan kartu QR ini?"
                                            class="min-h-[36px] rounded-md px-2.5 text-xs font-medium text-rose-600 hover:bg-rose-50"
                                        >
                                            Nonaktifkan
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">
                                Belum ada kartu QR santri. Klik <span class="font-medium text-slate-700">+ Terbitkan Kartu QR</span> untuk membuat kartu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($cards->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $cards->links() }}
            </div>
        @endif
    </div>

    @if ($isIssueModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-900">Terbitkan Kartu QR Santri</h3>
                <p class="mt-1 text-xs text-slate-500">Kartu aktif lama milik santri yang sama akan otomatis dinonaktifkan.</p>

                <form wire:submit="issueCard" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">ID Santri</label>
                        <input
                            type="number"
                            min="1"
                            wire:model="studentId"
                            placeholder="Contoh: 101"
                            class="min-h-[44px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none"
                        >
                        @error('studentId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap Santri</label>
                        <input
                            type="text"
                            wire:model="studentNameSnapshot"
                            placeholder="Contoh: Muhammad Fauzan"
                            class="min-h-[44px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none"
                        >
                        @error('studentNameSnapshot') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">NIS (Opsional)</label>
                        <input
                            type="text"
                            wire:model="studentNisSnapshot"
                            placeholder="Contoh: 20260101"
                            class="min-h-[44px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none"
                        >
                        @error('studentNisSnapshot') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">Masa Berlaku Hingga (Opsional)</label>
                        <input
                            type="date"
                            wire:model="expiresAt"
                            class="min-h-[44px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none"
                        >
                        @error('expiresAt') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button
                            type="button"
                            wire:click="closeIssueModal"
                            class="min-h-[44px] rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="min-h-[44px] rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
                        >
                            Generate Kartu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($previewCard && $previewSvg)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-sm rounded-xl bg-white p-6 text-center shadow-xl">
                <h3 class="text-base font-semibold text-slate-900">{{ $previewCard->displayStudentName() }}</h3>
                <p class="font-mono text-xs text-slate-500">{{ $previewCard->card_number }}</p>

                <div class="my-4 inline-block rounded-xl border border-slate-200 bg-slate-50 p-3">
                    {!! $previewSvg !!}
                </div>

                <p class="break-all rounded bg-slate-100 p-2 font-mono text-[10px] text-slate-600">
                    {{ $previewCard->qr_token }}
                </p>

                <div class="mt-4 flex justify-center gap-2">
                    <a
                        href="{{ route('dormitory.admin.cards.print', ['ids' => $previewCard->id]) }}"
                        target="_blank"
                        class="min-h-[40px] rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
                    >
                        Cetak PDF
                    </a>
                    <button
                        type="button"
                        wire:click="closePreview"
                        class="min-h-[40px] rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>