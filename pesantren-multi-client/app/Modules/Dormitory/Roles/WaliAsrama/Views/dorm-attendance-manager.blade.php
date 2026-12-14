<?php

use App\Models\DormAttendance;
use App\Models\Room;
use App\Models\RoomAssignment;
use Livewire\Component;

new class extends Component
{
    public ?int $roomId = null;
    public string $session = 'malam';
    public array $status = [];
    public ?string $message = null;

    public function updatedRoomId(): void
    {
        $this->status = [];
        if (! $this->roomId) {
            return;
        }
        $ids = RoomAssignment::where('room_id', $this->roomId)->where('status', 'active')->pluck('student_id');
        $saved = DormAttendance::whereDate('date', today())->where('session', $this->session)->whereIn('student_id', $ids)->pluck('status', 'student_id');
        foreach ($ids as $id) {
            $this->status[$id] = $saved[$id] ?? 'present';
        }
    }

    public function updatedSession(): void
    {
        $this->updatedRoomId();
    }

    public function save(): void
    {
        $students = RoomAssignment::where('room_id', $this->roomId)->where('status', 'active')->get()->keyBy('student_id');
        foreach ($this->status as $studentId => $st) {
            if (! $students->has($studentId) || ! in_array($st, ['present', 'late', 'absent', 'permission', 'sick'], true)) {
                continue;
            }
            DormAttendance::updateOrCreate(
                ['student_id' => $studentId, 'session' => $this->session, 'date' => today()->toDateString()],
                ['student_name_snapshot' => $students[$studentId]->student_name_snapshot, 'room_id' => $this->roomId, 'status' => $st, 'recorded_by' => auth()->id()],
            );
        }
        $this->message = 'Absensi tersimpan untuk '.count($this->status).' santri.';
    }

    public function render()
    {
        return view('dormitory::WaliAsrama.Views.dorm-attendance-manager', [
            'rooms' => Room::with('dormitory')->orderBy('dormitory_id')->orderBy('number')->get(),
            'students' => $this->roomId ? RoomAssignment::where('room_id', $this->roomId)->where('status', 'active')->orderBy('student_name_snapshot')->get() : collect(),
        ]);
    }
};
?>

<div class="space-y-6">
    <div>
        <h1 class="text-xl font-semibold text-slate-900">Absensi Asrama</h1>
        <p class="text-sm text-slate-500">Catat kehadiran santri per kamar secara manual.</p>
    </div>
    @if ($message)<div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ $message }}</div>@endif
    <div class="grid gap-3 sm:grid-cols-2">
        <select wire:model.live="roomId" class="min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
            <option value="">-- Pilih kamar --</option>
            @foreach ($rooms as $room)<option value="{{ $room->id }}">{{ $room->dormitory?->name }} - {{ $room->number }}</option>@endforeach
        </select>
        <select wire:model.live="session" class="min-h-[42px] rounded-lg border border-slate-300 px-3 text-sm">
            @foreach (['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya', 'malam'] as $s)<option value="{{ $s }}">{{ ucfirst($s) }}</option>@endforeach
        </select>
    </div>
    @if ($roomId)
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <ul class="divide-y divide-slate-100 text-sm">
                @forelse ($students as $s)
                    <li wire:key="st-{{ $s->student_id }}" class="flex items-center justify-between py-2">
                        <span>{{ $s->student_name_snapshot }}</span>
                        <select wire:model="status.{{ $s->student_id }}" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                            <option value="present">Hadir</option><option value="late">Terlambat</option><option value="permission">Izin</option><option value="sick">Sakit</option><option value="absent">Alpa</option>
                        </select>
                    </li>
                @empty
                    <li class="py-3 text-slate-400">Belum ada penghuni di kamar ini.</li>
                @endforelse
            </ul>
            @if ($students->isNotEmpty())<button type="button" wire:click="save" class="mt-4 min-h-[42px] rounded-lg bg-emerald-800 px-4 text-sm font-semibold text-white">Simpan Absensi</button>@endif
        </div>
    @endif
</div>
