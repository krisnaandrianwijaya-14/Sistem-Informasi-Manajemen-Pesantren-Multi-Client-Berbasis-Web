<?php

use App\Concerns\ScopedToClient;
use App\Models\LeaveRequest;
use App\Modules\Dormitory\Roles\Kamtib\Services\LeaveWorkflowService;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    public string $activeTab = 'all';

    public function mount(): void
    {
        // Tab awal mengikuti tugas masing-masing peran.
        $this->activeTab = match (auth()->user()?->role) {
            'pengasuh' => 'reviewed',
            'kamtib' => 'approved',
            default => 'all',
        };
    }
    public string $search = '';

    public bool $isCreateModalOpen = false;
    public ?int $studentId = null;
    public string $studentNameSnapshot = '';
    public string $studentNisSnapshot = '';
    public string $leaveType = 'keluar_sementara';
    public string $destination = '';
    public string $reason = '';
    public string $startAt = '';
    public string $endAt = '';

    public bool $isActionModalOpen = false;
    public ?int $selectedLeaveId = null;
    public string $pendingAction = '';
    public string $actionNotes = '';

    public ?int $auditLeaveId = null;
    public array $approvalLinks = [];

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatedStudentId($value): void
    {
        if (! $value) {
            $this->studentNameSnapshot = '';
            $this->studentNisSnapshot = '';
            return;
        }

        $student = \App\Models\Student::withoutGlobalScopes()->find((int) $value);
        if ($student) {
            $this->studentNameSnapshot = (string) ($student->full_name ?? $student->name ?? '');
            $this->studentNisSnapshot = (string) ($student->nis ?? '');
        }
    }

    public function openCreateModal(): void
    {
        $this->resetValidation();
        $this->studentId = null;
        $this->studentNameSnapshot = '';
        $this->studentNisSnapshot = '';
        $this->leaveType = 'keluar_sementara';
        $this->destination = '';
        $this->reason = '';
        $this->startAt = now()->format('Y-m-d\TH:i');
        $this->endAt = now()->addHours(5)->format('Y-m-d\TH:i');
        $this->isCreateModalOpen = true;
    }

    public function closeCreateModal(): void
    {
        $this->isCreateModalOpen = false;
    }

    public function submitLeave(LeaveWorkflowService $service): void
    {
        $this->authorize('create', \App\Models\LeaveRequest::class);

        if ($this->studentId && trim($this->studentNameSnapshot) === '') {
            $st = \App\Models\Student::withoutGlobalScopes()->find((int) $this->studentId);
            if ($st) {
                $this->studentNameSnapshot = (string) ($st->full_name ?? $st->name ?? '');
                $this->studentNisSnapshot = (string) ($st->nis ?? '');
            }
        }

        $validated = $this->validate([
            'studentId' => ['required', 'integer', 'min:1'],
            'studentNameSnapshot' => ['required', 'string', 'max:120'],
            'studentNisSnapshot' => ['nullable', 'string', 'max:40'],
            'leaveType' => ['required', 'in:pulang,keluar_sementara,sakit,kegiatan_luar'],
            'destination' => ['required', 'string', 'max:160'],
            'reason' => ['required', 'string', 'min:5'],
            'startAt' => ['required', 'date'],
            'endAt' => ['required', 'date', 'after:startAt'],
        ], [
            'studentId.required' => 'ID Santri wajib diisi.',
            'studentNameSnapshot.required' => 'Nama santri wajib diisi.',
            'destination.required' => 'Tujuan izin wajib diisi.',
            'reason.required' => 'Alasan izin wajib diisi.',
            'endAt.after' => 'Waktu kembali harus setelah waktu berangkat.',
        ]);

        try {
            $service->submit(
                clientId: ScopedToClient::currentClientId(),
                data: [
                    'student_id' => $validated['studentId'],
                    'student_name_snapshot' => $validated['studentNameSnapshot'],
                    'student_nis_snapshot' => $validated['studentNisSnapshot'],
                    'leave_type' => $validated['leaveType'],
                    'destination' => $validated['destination'],
                    'reason' => $validated['reason'],
                    'start_at' => $validated['startAt'],
                    'end_at' => $validated['endAt'],
                ],
                actorId: (int) auth()->id(),
            );

            session()->flash('leave_success', 'Pengajuan izin berhasil dikirim (Status: Diajukan Wali).');
            $this->closeCreateModal();
        } catch (DomainException $e) {
            $this->addError('startAt', $e->getMessage());
        }
    }

    public function openActionModal(int $leaveId, string $action): void
    {
        $this->resetValidation();
        $this->selectedLeaveId = $leaveId;
        $this->pendingAction = $action;
        $this->actionNotes = '';
        $this->isActionModalOpen = true;
    }

    public function closeActionModal(): void
    {
        $this->isActionModalOpen = false;
        $this->selectedLeaveId = null;
        $this->pendingAction = '';
        $this->actionNotes = '';
    }

    public function processDecision(LeaveWorkflowService $service): void
    {
        if (! $this->selectedLeaveId) {
            return;
        }

        $this->authorize(['review' => 'review', 'approve' => 'approve', 'reject' => 'reject'][$this->pendingAction] ?? 'view', \App\Models\LeaveRequest::findOrFail($this->selectedLeaveId));

        if ($this->pendingAction === 'reject') {
            $this->validate([
                'actionNotes' => ['required', 'string', 'min:3'],
            ], [
                'actionNotes.required' => 'Alasan penolakan wajib diisi.',
            ]);
        }

        $clientId = ScopedToClient::currentClientId();
        $actorId = (int) auth()->id();

        try {
            if ($this->pendingAction === 'review') {
                $service->review($clientId, $this->selectedLeaveId, $actorId, $this->actionNotes);
                $this->approvalLinks[$this->selectedLeaveId] = [
                    'approval' => $service->createPengasuhApprovalLink($clientId, $this->selectedLeaveId),
                    'whatsapp' => $service->createPengasuhWhatsAppLink($clientId, $this->selectedLeaveId),
                ];
                session()->flash('leave_success', 'Izin telah direview oleh Wali Asrama.');
            } elseif ($this->pendingAction === 'approve') {
                $service->approve($clientId, $this->selectedLeaveId, $actorId, $this->actionNotes);
                session()->flash('leave_success', 'Izin telah disetujui final oleh Pengasuh/Admin.');
            } elseif ($this->pendingAction === 'reject') {
                $service->reject($clientId, $this->selectedLeaveId, $actorId, 'reviewer', $this->actionNotes);
                session()->flash('leave_success', 'Pengajuan izin telah ditolak.');
            }

            $this->closeActionModal();
        } catch (DomainException $e) {
            $this->addError('actionNotes', $e->getMessage());
        }
    }

    public function validateKamtib(int $leaveId, LeaveWorkflowService $service): void
    {
        $this->authorize('validateKamtib', \App\Models\LeaveRequest::findOrFail($leaveId));

        try {
            $service->validateByKamtib(ScopedToClient::currentClientId(), $leaveId, (int) auth()->id());
            session()->flash('leave_success', 'Izin berhasil divalidasi oleh Kamtib (Santri keluar gerbang).');
        } catch (DomainException $e) {
            session()->flash('leave_error', $e->getMessage());
        }
    }

    public function openAuditTrail(int $leaveId): void
    {
        $this->auditLeaveId = $leaveId;
    }

    public function closeAuditTrail(): void
    {
        $this->auditLeaveId = null;
    }

    public function preparePengasuhLink(int $leaveId, LeaveWorkflowService $service): void
    {
        $clientId = ScopedToClient::currentClientId();
        $this->approvalLinks[$leaveId] = [
            'approval' => $service->createPengasuhApprovalLink($clientId, $leaveId),
            'whatsapp' => $service->createPengasuhWhatsAppLink($clientId, $leaveId),
        ];
    }

    public function render()
    {
        $leaves = LeaveRequest::query()
            ->when($this->activeTab !== 'all', fn ($q) => $q->where('status', $this->activeTab))
            ->when(trim($this->search) !== '', function ($q): void {
                $term = '%' . trim($this->search) . '%';
                $q->where(function ($sub) use ($term): void {
                    $sub->where('permit_code', 'like', $term)
                        ->orWhere('student_name_snapshot', 'like', $term)
                        ->orWhere('destination', 'like', $term);
                });
            })
            ->latest('id')
            ->paginate(10);

        $auditLeave = $this->auditLeaveId
            ? LeaveRequest::with(['actions.actor'])->find($this->auditLeaveId)
            : null;

        $students = \App\Models\Student::query()
            ->orderBy('full_name')
            ->get(['id', 'nis', 'full_name']);

        return view('dormitory::Kamtib.Views.leave-workflow-manager', [
            'leaves' => $leaves,
            'auditLeave' => $auditLeave,
            'students' => $students,
        ]);
    }
};
?>

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold text-slate-900">Perizinan Santri Multi-Aktor</h1>
            <p class="text-sm text-slate-500">Alur berjenjang: Diajukan Wali &rarr; Direview Wali Asrama &rarr; Disetujui Pengasuh &rarr; Divalidasi Kamtib.</p>
        </div>
        @can('create', \App\Models\LeaveRequest::class)
        <button
            type="button"
            wire:click="openCreateModal"
            class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700"
        >
            + Ajukan Izin (Wali Santri)
        </button>
        @endcan
    </div>

    @if (session()->has('leave_success'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('leave_success') }}
        </div>
    @endif

    @if (session()->has('leave_error'))
        <div class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            {{ session('leave_error') }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white p-3">
        <div class="flex flex-wrap gap-1.5">
            @php
                $tabs = [
                    'all' => 'Semua',
                    'submitted' => '1. Antrian Wali Asrama',
                    'reviewed' => '2. Antrian Pengasuh',
                    'approved' => '3. Siap Validasi Kamtib',
                    'validated_kamtib' => '4. Sedang Keluar',
                ];
            @endphp
            @foreach ($tabs as $key => $label)
                <button
                    type="button"
                    wire:click="setTab('{{ $key }}')"
                    class="min-h-[38px] rounded-lg px-3 py-1.5 text-xs font-medium transition {{ $activeTab === $key ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Cari kode izin / nama santri..."
            class="min-h-[38px] w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-emerald-500 focus:outline-none sm:w-64"
        >
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-600">
                    <tr>
                        <th class="px-4 py-3">Kode & Santri</th>
                        <th class="px-4 py-3">Jenis & Tujuan</th>
                        <th class="px-4 py-3">Jadwal Izin</th>
                        <th class="px-4 py-3">Status Workflow</th>
                        <th class="px-4 py-3 text-right">Aksi Aktor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($leaves as $leave)
                        <tr wire:key="leave-{{ $leave->id }}" class="hover:bg-slate-50">
                            <td class="px-4 py-3">
                                <p class="font-mono text-xs font-semibold text-emerald-700">{{ $leave->permit_code }}</p>
                                <p class="font-medium text-slate-900">{{ $leave->displayStudentName() }}</p>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-slate-800">{{ ucfirst(str_replace('_', ' ', $leave->leave_type)) }} &rarr; {{ $leave->destination }}</p>
                                <p class="text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($leave->reason, 55) }}</p>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-600">
                                <p>Mulai: {{ $leave->start_at?->format('d/m/Y H:i') }}</p>
                                <p>Kembali: {{ $leave->end_at?->format('d/m/Y H:i') }}</p>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badgeClass = match ($leave->status) {
                                        'submitted' => 'bg-amber-100 text-amber-800',
                                        'reviewed' => 'bg-sky-100 text-sky-800',
                                        'approved' => 'bg-emerald-100 text-emerald-800',
                                        'validated_kamtib' => 'bg-indigo-100 text-indigo-800',
                                        'returned' => 'bg-slate-200 text-slate-800',
                                        'rejected' => 'bg-rose-100 text-rose-800',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium {{ $badgeClass }}">
                                    {{ $leave->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    @if ($leave->status === 'submitted')
                                        @can('review', $leave)
<button
                                            type="button"
                                            wire:click="openActionModal({{ $leave->id }}, 'review')"
                                            class="min-h-[34px] rounded-md bg-sky-600 px-2.5 text-xs font-medium text-white hover:bg-sky-700"
                                        >
                                            Review (Wali Asrama)
                                        </button>
@endcan
                                        @can('reject', $leave)
<button
                                            type="button"
                                            wire:click="openActionModal({{ $leave->id }}, 'reject')"
                                            class="min-h-[34px] rounded-md px-2 text-xs font-medium text-rose-600 hover:bg-rose-50"
                                        >
                                            Tolak
                                        </button>
@endcan
                                    @elseif ($leave->status === 'reviewed')
                                        @can('approve', $leave)
                                        <button
                                            type="button"
                                            wire:click="openActionModal({{ $leave->id }}, 'approve')"
                                            class="min-h-[34px] rounded-md bg-emerald-600 px-2.5 text-xs font-medium text-white hover:bg-emerald-700"
                                        >
                                            Setujui (Pengasuh)
                                        </button>
                                        @endcan
                                        @if (! isset($approvalLinks[$leave->id]))
                                            <button
                                                type="button"
                                                wire:click="preparePengasuhLink({{ $leave->id }})"
                                                class="min-h-[34px] rounded-md border border-emerald-300 px-2.5 text-xs font-medium text-emerald-700 hover:bg-emerald-50"
                                            >
                                                Buat Tautan WhatsApp
                                            </button>
                                        @else
                                            <a
                                                href="{{ $approvalLinks[$leave->id]['whatsapp'] }}"
                                                target="_blank"
                                                rel="noopener"
                                                class="inline-flex min-h-[34px] items-center rounded-md bg-emerald-700 px-2.5 text-xs font-medium text-white hover:bg-emerald-800"
                                            >
                                                Kirim WhatsApp
                                            </a>
                                            <button
                                                type="button"
                                                x-on:click="navigator.clipboard.writeText(@js($approvalLinks[$leave->id]['approval']))"
                                                class="min-h-[34px] rounded-md border border-slate-300 px-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                            >
                                                Salin Tautan
                                            </button>
                                        @endif
                                        @can('reject', $leave)
<button
                                            type="button"
                                            wire:click="openActionModal({{ $leave->id }}, 'reject')"
                                            class="min-h-[34px] rounded-md px-2 text-xs font-medium text-rose-600 hover:bg-rose-50"
                                        >
                                            Tolak
                                        </button>
@endcan
                                    @elseif ($leave->status === 'approved')
                                        @can('validateKamtib', $leave)
<button
                                            type="button"
                                            wire:click="validateKamtib({{ $leave->id }})"
                                            class="min-h-[34px] rounded-md bg-indigo-600 px-2.5 text-xs font-medium text-white hover:bg-indigo-700"
                                        >
                                            Validasi Kamtib
                                        </button>
@endcan
                                    @endif

                                    @if (in_array($leave->status, ['approved', 'validated_kamtib', 'returned'], true))
                                        <a
                                            href="{{ route('dormitory.kamtib.leaves.print', $leave) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="inline-flex min-h-[34px] items-center rounded-md border border-slate-300 px-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                        >
                                            Cetak Surat
                                        </a>
                                    @endif

                                    <button
                                        type="button"
                                        wire:click="openAuditTrail({{ $leave->id }})"
                                        class="min-h-[34px] rounded-md border border-slate-300 px-2.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Riwayat ({{ $leave->actions()->count() }})
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">
                                Belum ada data pengajuan izin pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($leaves->hasPages())
            <div class="border-t border-slate-200 px-4 py-3">
                {{ $leaves->links() }}
            </div>
        @endif
    </div>

    @if ($isCreateModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-900">Form Pengajuan Izin Santri</h3>

                <form wire:submit="submitLeave" class="mt-4 space-y-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Pilih Santri</label>
                        <select wire:model.live="studentId" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="">-- Pilih Santri --</option>
                            @foreach (($students ?? \App\Models\Student::query()->orderBy('full_name')->get(['id', 'nis', 'full_name'])) as $st)
                                <option value="{{ $st->id }}">{{ $st->full_name }} (NIS: {{ $st->nis ?? '-' }})</option>
                            @endforeach
                        </select>
                        @error('studentId') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Jenis Izin</label>
                            <select wire:model="leaveType" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                <option value="keluar_sementara">Keluar Sementara</option>
                                <option value="pulang">Pulang ke Rumah</option>
                                <option value="sakit">Berobat / Sakit</option>
                                <option value="kegiatan_luar">Kegiatan Luar</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Tujuan</label>
                            <input type="text" wire:model="destination" placeholder="Contoh: Rumah Wali / RSUD" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('destination') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Waktu Berangkat</label>
                            <input type="datetime-local" wire:model="startAt" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('startAt') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-slate-700">Estimasi Kembali</label>
                            <input type="datetime-local" wire:model="endAt" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error('endAt') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-medium text-slate-700">Alasan / Keterangan</label>
                        <textarea rows="3" wire:model="reason" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        @error('reason') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" wire:click="closeCreateModal" class="min-h-[42px] rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Batal</button>
                        <button type="submit" class="min-h-[42px] rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">Kirim Pengajuan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($isActionModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                <h3 class="text-lg font-semibold text-slate-900">
                    @if ($pendingAction === 'review')
                        Konfirmasi Review Wali Asrama
                    @elseif ($pendingAction === 'approve')
                        Persetujuan Final Pengasuh
                    @else
                        Tolak Pengajuan Izin
                    @endif
                </h3>

                <form wire:submit="processDecision" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1 block text-sm font-medium text-slate-700">
                            {{ $pendingAction === 'reject' ? 'Alasan Penolakan (Wajib)' : 'Catatan Tambahan (Opsional)' }}
                        </label>
                        <textarea rows="3" wire:model="actionNotes" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        @error('actionNotes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" wire:click="closeActionModal" class="min-h-[42px] rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700">Batal</button>
                        <button
                            type="submit"
                            class="min-h-[42px] rounded-lg px-4 py-2 text-sm font-medium text-white {{ $pendingAction === 'reject' ? 'bg-rose-600 hover:bg-rose-700' : 'bg-emerald-600 hover:bg-emerald-700' }}"
                        >
                            Simpan Keputusan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($auditLeave)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4">
            <div class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Audit Trail Perizinan</h3>
                        <p class="font-mono text-xs text-emerald-700">{{ $auditLeave->permit_code }} &middot; {{ $auditLeave->displayStudentName() }}</p>
                    </div>
                    <button type="button" wire:click="closeAuditTrail" class="text-sm text-slate-500 hover:text-slate-800">Tutup</button>
                </div>

                <ol class="mt-5 space-y-4 border-l-2 border-emerald-200 pl-4">
                    @foreach ($auditLeave->actions as $log)
                        <li wire:key="audit-{{ $log->id }}" class="relative">
                            <span class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full bg-emerald-600"></span>
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span class="font-semibold uppercase text-slate-700">
                                    {{ str_replace('_', ' ', $log->action) }} ({{ $log->actor_role }})
                                </span>
                                <span>{{ $log->created_at?->format('d/m/Y H:i:s') }}</span>
                            </div>
                            <p class="mt-0.5 text-xs font-medium text-emerald-700">
                                Status: {{ $log->from_status ?? 'awal' }} &rarr; {{ $log->to_status }}
                            </p>
                            <p class="mt-1 text-xs text-slate-600">
                                Pelaku: {{ $log->actor?->name ?? 'User #' . ($log->actor_id ?? '-') }} &mdash; {{ $log->notes }}
                            </p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    @endif
</div>