<?php

use App\Models\Room;
use App\Models\RoomAssignment;
use App\Modules\Dormitory\Roles\WaliAsrama\Services\RoomAssignmentService;
use Livewire\Component;

new class extends Component
{
    public ?int $roomId = null;
    public string $studentId = '';
    public string $studentName = '';
    public ?int $moveToRoomId = null;
    public ?string $message = null;
    public bool $ok = true;

    public function assign(): void
    {
        $this->validate(['roomId' => 'required|integer', 'studentId' => 'required|integer|min:1', 'studentName' => 'required|string|max:120']);
        $this->run(fn () => app(RoomAssignmentService::class)->assign($this->roomId, (int) $this->studentId, $this->studentName, (int) auth()->id()), 'Santri berhasil ditempatkan.');
        $this->reset('studentId', 'studentName');
    }

    public function move(int $studentId): void
    {
        $this->run(fn () => app(RoomAssignmentService::class)->move($studentId, (int) $this->moveToRoomId, (int) auth()->id()), 'Santri berhasil dipindahkan.');
    }

    public function release(int $assignmentId): void
    {
        $this->run(fn () => app(RoomAssignmentService::class)->release($assignmentId), 'Santri dikeluarkan dari kamar.');
    }

    private function run(callable $fn, string $success): void
    {
        try {
            $fn();
            $this->ok = true;
            $this->message = $success;
        } catch (DomainException $e) {
            $this->ok = false;
            $this->message = $e->getMessage();
        }
    }

    public function render()
    {
        return view('dormitory::WaliAsrama.Views.room-assignment-manager', [
            'rooms' => Room::with('dormitory')->withCount('activeAssignments')->orderBy('dormitory_id')->orderBy('number')->get(),
            'occupants' => $this->roomId ? RoomAssignment::where('room_id', $this->roomId)->where('status', 'active')->orderBy('student_name_snapshot')->get() : collect(),
        ]);
    }
};
?>

<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-900">Penempatan Santri ke Kamar</h1>
        <p class="text-sm text-slate-500">Satu santri hanya dapat menempati satu kamar aktif; jumlah penghuni tidak boleh melebihi kapasitas.</p>
    </div>

    @if ($message)
        <div class="rounded-lg border px-4 py-3 text-sm {{ $ok ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-red-200 bg-red-50 text-red-800' }}">{{ $message }}</div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white p-5 space-y-3">
        <label class="block text-xs font-medium text-slate-700">Kamar</label>
        <select wire:model.live="roomId" class="min-h-[42px] w-full rounded-lg border border-slate-300 px-3 text-sm">
            <option value="">-- Pilih kamar --</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}">{{ $room->dormitory?->name }} - {{ $room->number }} ({{ $room->active_assignments_count }}/{{ $room->capacity }})</option>
            @endforeach
        </select>

        @if ($roomId)
            <div class="grid gap-3 sm:grid-cols-3">
                <input type="number" wire:model="studentId" placeholder="ID santri" class="min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                <input type="text" wire:model="studentName" placeholder="Nama santri" class="min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
                <button type="button" wire:click="assign" class="min-h-[42px] rounded-lg bg-emerald-800 px-4 text-sm font-semibold text-white">Tempatkan</button>
            </div>
            @error('studentId') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
            @error('studentName') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
        @endif
    </div>

    @if ($roomId)
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="text-sm font-semibold text-slate-800">Penghuni aktif</h2>
            <div class="mt-2 flex items-center gap-2 text-xs">
                <span>Pindahkan ke:</span>
                <select wire:model="moveToRoomId" class="rounded-lg border border-slate-300 px-2 py-1">
                    <option value="">-- kamar tujuan --</option>
                    @foreach ($rooms as $room)
                        @if ($room->id !== $roomId)<option value="{{ $room->id }}">{{ $room->dormitory?->name }} - {{ $room->number }}</option>@endif
                    @endforeach
                </select>
            </div>
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @forelse ($occupants as $o)
                    <li wire:key="occ-{{ $o->id }}" class="flex items-center justify-between py-2">
                        <span>{{ $o->student_name_snapshot }} <span class="text-xs text-slate-400">(ID {{ $o->student_id }})</span></span>
                        <span class="flex gap-2">
                            <button type="button" wire:click="move({{ $o->student_id }})" class="rounded border border-slate-300 px-2 py-1 text-xs">Pindah</button>
                            <button type="button" wire:click="release({{ $o->id }})" wire:confirm="Keluarkan santri dari kamar ini?" class="rounded border border-red-300 px-2 py-1 text-xs text-red-700">Keluarkan</button>
                        </span>
                    </li>
                @empty
                    <li class="py-3 text-slate-400">Kamar masih kosong.</li>
                @endforelse
            </ul>
        </div>
    @endif
</div>
