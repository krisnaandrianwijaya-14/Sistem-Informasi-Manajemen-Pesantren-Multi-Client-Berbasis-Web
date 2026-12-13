<?php

use App\Concerns\ScopedToClient;
use App\Models\LeaveRequest;
use App\Models\Wallet;
use App\Modules\Dormitory\Roles\Kamtib\Services\LeaveWorkflowService;
use Livewire\Component;

new class extends Component
{
    public ?int $studentId = null;
    public string $leaveType = 'keluar_sementara';
    public string $destination = '';
    public string $reason = '';
    public string $startAt = '';
    public string $endAt = '';
    public ?string $message = null;
    public bool $ok = true;

    public function mount(): void
    {
        $this->studentId = $this->children()->first()?->student_id;
    }

    private function children()
    {
        return Wallet::where('guardian_user_id', auth()->id())->orderBy('student_name_snapshot')->get();
    }

    public function submit(): void
    {
        $this->validate([
            'studentId' => 'required|integer',
            'leaveType' => 'required|in:pulang,keluar_sementara,sakit,kegiatan_luar',
            'destination' => 'required|string|max:255',
            'reason' => 'required|string|min:5',
            'startAt' => 'required|date|after:now',
            'endAt' => 'required|date|after:startAt',
        ], [
            'startAt.after' => 'Waktu mulai harus setelah sekarang.',
            'endAt.after' => 'Waktu selesai harus setelah waktu mulai.',
        ]);

        $child = $this->children()->firstWhere('student_id', $this->studentId);
        abort_unless($child, 403);
        \Illuminate\Support\Facades\Gate::authorize('view-santri', $child->student_id);

        try {
            app(LeaveWorkflowService::class)->submit(ScopedToClient::currentClientId(), [
                'student_id' => $child->student_id,
                'student_name_snapshot' => $child->student_name_snapshot,
                'student_nis_snapshot' => $child->student_nis_snapshot,
                'guardian_user_id' => auth()->id(),
                'leave_type' => $this->leaveType,
                'destination' => $this->destination,
                'reason' => $this->reason,
                'start_at' => $this->startAt,
                'end_at' => $this->endAt,
            ], (int) auth()->id());
            $this->ok = true;
            $this->message = 'Pengajuan izin terkirim dan menunggu review Wali Asrama.';
            $this->reset('destination', 'reason', 'startAt', 'endAt');
        } catch (DomainException $e) {
            $this->ok = false;
            $this->message = $e->getMessage();
        }
    }

    public function render()
    {
        return view('dormitory::WaliSantri.Views.parent-leave-manager', [
            'children' => $this->children(),
            'leaves' => LeaveRequest::with('actions')->where('guardian_user_id', auth()->id())->latest('id')->limit(10)->get(),
        ]);
    }
};
?>

<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-900">Izin Keluar Pesantren</h1>
        <p class="text-sm text-slate-500">Ajukan izin untuk santri Anda dan pantau statusnya.</p>
    </div>

    @if ($children->isEmpty())
        <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm text-slate-500">Belum ada santri yang tertaut ke akun Anda. Hubungi admin pesantren.</div>
    @else
        @if ($message)
            <div class="rounded-lg border px-4 py-3 text-sm {{ $ok ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-red-200 bg-red-50 text-red-800' }}">{{ $message }}</div>
        @endif

        <form wire:submit="submit" class="grid gap-3 rounded-xl border border-slate-200 bg-white p-5 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-medium text-slate-700">Santri</label>
                <select wire:model="studentId" class="mt-1 min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                    @foreach ($children as $c)<option value="{{ $c->student_id }}">{{ $c->student_name_snapshot }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700">Jenis izin</label>
                <select wire:model="leaveType" class="mt-1 min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                    <option value="keluar_sementara">Keluar sementara</option><option value="pulang">Pulang</option><option value="sakit">Sakit</option><option value="kegiatan_luar">Kegiatan luar</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700">Mulai</label>
                <input type="datetime-local" wire:model="startAt" class="mt-1 min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                @error('startAt')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700">Selesai</label>
                <input type="datetime-local" wire:model="endAt" class="mt-1 min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                @error('endAt')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-700">Tujuan</label>
                <input type="text" wire:model="destination" class="mt-1 min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
                @error('destination')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-700">Alasan</label>
                <textarea wire:model="reason" rows="3" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                @error('reason')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div class="sm:col-span-2"><button type="submit" class="min-h-[42px] rounded-lg bg-emerald-800 px-5 text-sm font-semibold text-white">Kirim Pengajuan</button></div>
        </form>

        <div class="space-y-4">
            <h2 class="text-sm font-semibold text-slate-800">Status Pengajuan</h2>
            @forelse ($leaves as $l)
                <div wire:key="lv-{{ $l->id }}" class="rounded-xl border border-slate-200 bg-white p-5">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">{{ $l->displayStudentName() }} &middot; {{ $l->destination }}</p>
                            <p class="text-xs text-slate-500">{{ $l->start_at?->format('d M Y H:i') }} &ndash; {{ $l->end_at?->format('d M Y H:i') }} &middot; Kode {{ $l->permit_code }}</p>
                        </div>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-800">{{ $l->statusLabel() }}</span>
                    </div>
                    @if ($l->status === 'rejected' && $l->rejection_reason)<p class="mt-2 text-xs text-red-600">Alasan penolakan: {{ $l->rejection_reason }}</p>@endif
                    <ol class="mt-3 space-y-2 border-l-2 border-emerald-200 pl-4 text-xs">
                        @foreach ($l->actions->sortBy('id') as $a)
                            <li wire:key="ac-{{ $a->id }}">
                                <span class="font-medium text-slate-800">{{ ucfirst(str_replace('_', ' ', $a->actor_role)) }}</span>: {{ $a->notes ?: $a->action }}
                                <span class="block text-slate-400">{{ $a->created_at?->format('d M Y H:i') }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @empty
                <p class="text-sm text-slate-400">Belum ada pengajuan izin.</p>
            @endforelse
        </div>
    @endif
</div>
