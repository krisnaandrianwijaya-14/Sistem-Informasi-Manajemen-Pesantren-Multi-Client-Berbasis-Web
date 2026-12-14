<?php

namespace App\Modules\Dormitory\Roles\WaliAsrama\Services;

use App\Models\Room;
use App\Models\RoomAssignment;
use DomainException;
use Illuminate\Support\Facades\DB;

class RoomAssignmentService
{
    /** Menempatkan santri; satu santri hanya boleh punya satu kamar aktif. */
    public function assign(int $roomId, int $studentId, ?string $studentName = null, ?int $actorId = null): RoomAssignment
    {
        return DB::transaction(function () use ($roomId, $studentId, $studentName, $actorId): RoomAssignment {
            $room = $this->lockRoom($roomId);

            $current = RoomAssignment::where('student_id', $studentId)->where('status', RoomAssignment::STATUS_ACTIVE)->first();
            if ($current) {
                throw new DomainException($current->room_id === $room->id
                    ? 'Santri sudah menempati kamar ini.'
                    : 'Santri masih menempati kamar lain. Gunakan fitur pindah kamar.');
            }

            return $this->place($room, $studentId, $studentName, $actorId);
        });
    }

    /** Memindahkan santri: penempatan lama ditutup dan yang baru dibuat dalam satu transaksi. */
    public function move(int $studentId, int $toRoomId, ?int $actorId = null): RoomAssignment
    {
        return DB::transaction(function () use ($studentId, $toRoomId, $actorId): RoomAssignment {
            $current = RoomAssignment::where('student_id', $studentId)
                ->where('status', RoomAssignment::STATUS_ACTIVE)->lockForUpdate()->first();
            if (! $current) {
                throw new DomainException('Santri belum menempati kamar manapun.');
            }
            if ($current->room_id === $toRoomId) {
                throw new DomainException('Santri sudah berada di kamar tersebut.');
            }

            $room = $this->lockRoom($toRoomId);
            $this->assertCapacity($room);

            $fromRoomId = $current->room_id;
            $current->update(['status' => RoomAssignment::STATUS_ENDED, 'end_date' => today()]);
            $new = $this->place($room, $studentId, $current->student_name_snapshot, $actorId);
            $this->syncStatus(Room::find($fromRoomId));

            return $new;
        });
    }

    public function release(int $assignmentId): RoomAssignment
    {
        return DB::transaction(function () use ($assignmentId): RoomAssignment {
            $a = RoomAssignment::where('status', RoomAssignment::STATUS_ACTIVE)->lockForUpdate()->findOrFail($assignmentId);
            $a->update(['status' => RoomAssignment::STATUS_ENDED, 'end_date' => today()]);
            $this->syncStatus(Room::find($a->room_id));

            return $a;
        });
    }

    public function deleteRoom(int $roomId): void
    {
        DB::transaction(function () use ($roomId): void {
            $room = $this->lockRoomForDelete($roomId);
            $room->delete();
        });
    }

    private function lockRoomForDelete(int $roomId): Room
    {
        $room = Room::lockForUpdate()->find($roomId);
        if (! $room) {
            throw new DomainException('Kamar tidak ditemukan.');
        }
        if ($room->activeAssignments()->exists()) {
            throw new DomainException(
                "Kamar {$room->number} masih memiliki santri aktif dan tidak boleh dihapus."
            );
        }

        return $room;
    }

    private function place(Room $room, int $studentId, ?string $name, ?int $actorId): RoomAssignment
    {
        $this->assertCapacity($room);
        $a = RoomAssignment::create([
            'student_id' => $studentId,
            'student_name_snapshot' => $name,
            'room_id' => $room->id,
            'status' => RoomAssignment::STATUS_ACTIVE,
            'start_date' => today(),
            'assigned_by' => $actorId,
        ]);
        $this->syncStatus($room);

        return $a;
    }

    private function lockRoom(int $roomId): Room
    {
        $room = Room::lockForUpdate()->find($roomId);
        if (! $room) {
            throw new DomainException('Kamar tidak ditemukan.');
        }
        if ($room->status === 'maintenance') {
            throw new DomainException('Kamar sedang dalam perbaikan.');
        }

        return $room;
    }

    private function assertCapacity(Room $room): void
    {
        if ($room->activeAssignments()->count() >= $room->capacity) {
            throw new DomainException("Kamar {$room->number} sudah penuh (kapasitas {$room->capacity}).");
        }
    }

    private function syncStatus(?Room $room): void
    {
        if (! $room || $room->status === 'maintenance') {
            return;
        }
        $room->update(['status' => $room->activeAssignments()->count() >= $room->capacity ? 'full' : 'available']);
    }
}
