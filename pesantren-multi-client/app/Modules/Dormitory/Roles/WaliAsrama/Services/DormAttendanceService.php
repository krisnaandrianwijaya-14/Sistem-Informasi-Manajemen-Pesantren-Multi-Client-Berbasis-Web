<?php

namespace App\Modules\Dormitory\Roles\WaliAsrama\Services;

use App\Models\DormAttendance;
use App\Models\Room;
use App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService;
use DomainException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class DormAttendanceService
{
    public function __construct(
        private readonly StudentQrService $qrService
    ) {}

    public function recordByQrToken(
        int $clientId,
        string $qrToken,
        string $session = 'malam',
        string $status = 'present',
        ?int $roomId = null,
        ?int $recordedBy = null,
        ?string $notes = null,
    ): DormAttendance {
        $card = $this->qrService->resolveActiveCardByToken($clientId, $qrToken);

        if (! $card) {
            throw new DomainException('Kartu QR tidak ditemukan atau sudah dinonaktifkan.');
        }

        return DormAttendance::withoutGlobalScopes()->updateOrCreate(
            [
                'tenant_id' => $clientId,
                'client_id' => $clientId,
                'student_id' => $card->student_id,
                'session' => $session,
                'date' => now()->toDateString(),
            ],
            [
                'student_name_snapshot' => $card->displayStudentName(),
                'room_id' => $roomId,
                'status' => $status,
                'notes' => $notes,
                'recorded_by' => $recordedBy,
            ]
        );
    }

    public function recapitulateByStudent(
        int $clientId,
        string $startDate,
        string $endDate,
        ?int $roomId = null,
        ?int $studentId = null,
    ): array {
        [$start, $end] = $this->validatePeriod($startDate, $endDate);

        $query = $this->tenantQuery($clientId)
            ->whereBetween('date', [$start, $end])
            ->when($roomId !== null, fn (Builder $query) => $query->where('room_id', $roomId))
            ->when($studentId !== null, fn (Builder $query) => $query->where('student_id', $studentId));

        return $this->aggregate($query->get(), 'student_id', $clientId);
    }

    public function recapitulateByRoom(
        int $clientId,
        string $startDate,
        string $endDate,
        ?int $roomId = null,
    ): array {
        [$start, $end] = $this->validatePeriod($startDate, $endDate);

        $query = $this->tenantQuery($clientId)
            ->whereBetween('date', [$start, $end])
            ->when($roomId !== null, fn (Builder $query) => $query->where('room_id', $roomId));

        return $this->aggregate($query->get(), 'room_id', $clientId);
    }

    private function tenantQuery(int $clientId): Builder
    {
        $query = DormAttendance::withoutGlobalScopes();
        $tenantColumn = Schema::hasColumn((new DormAttendance)->getTable(), 'tenant_id')
            ? 'tenant_id'
            : 'client_id';

        return $query->where($tenantColumn, $clientId);
    }

    private function validatePeriod(string $startDate, string $endDate): array
    {
        try {
            $start = Carbon::createFromFormat('Y-m-d', $startDate)->startOfDay();
            $end = Carbon::createFromFormat('Y-m-d', $endDate)->startOfDay();
        } catch (\Throwable) {
            throw new DomainException('Rentang tanggal rekap tidak valid.');
        }

        if ($start->format('Y-m-d') !== $startDate
            || $end->format('Y-m-d') !== $endDate
            || $start->greaterThan($end)) {
            throw new DomainException('Rentang tanggal rekap tidak valid.');
        }

        return [$start->toDateString(), $end->toDateString()];
    }

    private function aggregate($records, string $groupColumn, int $clientId): array
    {
        $totals = [];

        foreach ($records as $record) {
            $groupId = (int) $record->{$groupColumn};
            $roomLabel = null;
            if ($groupColumn === 'room_id') {
                $room = Room::withoutGlobalScopes()
                    ->where(Schema::hasColumn('rooms', 'tenant_id') ? 'tenant_id' : 'client_id', $clientId)
                    ->find($groupId);
                $roomLabel = $room ? 'Kamar '.$room->number : 'Kamar #'.$groupId;
            }

            $totals[$groupId] ??= [
                $groupColumn => $groupId,
                'label' => $groupColumn === 'student_id'
                    ? $record->displayStudentName()
                    : $roomLabel,
                'hadir' => 0,
                'terlambat' => 0,
                'izin' => 0,
                'sakit' => 0,
                'alpa' => 0,
                'total' => 0,
            ];

            $totals[$groupId]['total']++;

            match ($record->status) {
                'present' => $totals[$groupId]['hadir']++,
                'late' => $totals[$groupId]['terlambat']++,
                'permission' => $totals[$groupId]['izin']++,
                'sick' => $totals[$groupId]['sakit']++,
                'absent' => $totals[$groupId]['alpa']++,
                default => null,
            };
        }

        ksort($totals);

        return array_values($totals);
    }
}
