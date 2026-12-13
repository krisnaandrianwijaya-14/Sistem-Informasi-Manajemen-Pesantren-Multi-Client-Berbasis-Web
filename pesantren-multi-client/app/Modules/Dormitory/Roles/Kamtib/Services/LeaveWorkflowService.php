<?php

namespace App\Modules\Dormitory\Roles\Kamtib\Services;

use App\Models\LeaveAction;
use App\Models\LeaveRequest;
use DomainException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class LeaveWorkflowService
{
    public function __construct(
        private readonly StudentQrService $qrService
    ) {}

    public function submit(int $clientId, array $data, ?int $actorId = null): LeaveRequest
    {
        return DB::transaction(function () use ($clientId, $data, $actorId): LeaveRequest {
            $overlapExists = LeaveRequest::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('student_id', $data['student_id'])
                ->whereIn('status', [
                    LeaveRequest::STATUS_SUBMITTED,
                    LeaveRequest::STATUS_REVIEWED,
                    LeaveRequest::STATUS_APPROVED,
                    LeaveRequest::STATUS_VALIDATED_KAMTIB,
                ])
                ->where('start_at', '<', $data['end_at'])
                ->where('end_at', '>', $data['start_at'])
                ->exists();

            if ($overlapExists) {
                throw new DomainException('Santri masih memiliki pengajuan izin aktif yang beririsan pada rentang waktu tersebut.');
            }

            $leave = LeaveRequest::withoutGlobalScopes()->create([
                'client_id' => $clientId,
                'tenant_id' => $clientId,
                'requested_by' => $actorId ?: ($data['guardian_user_id'] ?? null),
                'type' => $data['leave_type'] ?? 'keluar_sementara',
                'student_id' => $data['student_id'],
                'student_name_snapshot' => $data['student_name_snapshot'] ?? null,
                'student_nis_snapshot' => $data['student_nis_snapshot'] ?? null,
                'guardian_user_id' => $data['guardian_user_id'] ?? $actorId,
                'permit_code' => $this->generatePermitCode($clientId),
                'leave_type' => $data['leave_type'] ?? 'keluar_sementara',
                'destination' => $data['destination'],
                'reason' => $data['reason'],
                'start_at' => $data['start_at'],
                'end_at' => $data['end_at'],
                'status' => LeaveRequest::STATUS_SUBMITTED,
            ]);

            $this->recordAction($leave, $actorId, 'wali_santri', 'submitted', null, LeaveRequest::STATUS_SUBMITTED, 'Pengajuan izin dibuat');

            return $leave;
        });
    }

    public function review(int $clientId, int $leaveId, int $actorId, ?string $notes = null): LeaveRequest
    {
        return DB::transaction(function () use ($clientId, $leaveId, $actorId, $notes): LeaveRequest {
            $leave = $this->findForClientForUpdate($clientId, $leaveId);

            if ($leave->status !== LeaveRequest::STATUS_SUBMITTED) {
                throw new DomainException('Hanya pengajuan berstatus Diajukan Wali yang dapat direview.');
            }

            $from = $leave->status;
            $leave->update([
                'status' => LeaveRequest::STATUS_REVIEWED,
                'reviewed_by' => $actorId,
                'reviewed_at' => now(),
            ]);

            $this->recordAction($leave, $actorId, 'wali_asrama', 'reviewed', $from, LeaveRequest::STATUS_REVIEWED, $notes ?: 'Direview oleh Wali Asrama');

            return $leave->fresh();
        });
    }

    public function createPengasuhApprovalLink(int $clientId, int $leaveId, int $expiresInHours = 72): string
    {
        $leave = LeaveRequest::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->where('id', $leaveId)
            ->firstOrFail();

        if ($leave->status !== LeaveRequest::STATUS_REVIEWED) {
            throw new DomainException('Tautan persetujuan hanya tersedia setelah izin direview Wali Asrama.');
        }

        return URL::temporarySignedRoute(
            'dormitory.pengasuh.approval.show',
            now()->addHours(max(1, $expiresInHours)),
            [
                'tenant' => $clientId,
                'leave' => $leaveId,
            ],
        );
    }

    public function createPengasuhWhatsAppLink(int $clientId, int $leaveId, int $expiresInHours = 72): string
    {
        $approvalUrl = $this->createPengasuhApprovalLink($clientId, $leaveId, $expiresInHours);
        $leave = LeaveRequest::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->where('id', $leaveId)
            ->firstOrFail();
        $number = preg_replace('/\D+/', '', (string) config('dormitory.pengasuh_wa_number', '6287818731472'));
        $number = $number ?: '6287818731472';

        $leaveType = str_replace('_', ' ', ucfirst((string) $leave->leave_type));
        $schedule = sprintf(
            '%s s.d. %s',
            $leave->start_at?->format('d/m/Y H:i') ?? '-',
            $leave->end_at?->format('d/m/Y H:i') ?? '-',
        );

        $message = implode("\n", [
            '*PERMOHONAN PERSETUJUAN IZIN SANTRI*',
            "Assalamu'alaikum, Bapak/Ibu Pengasuh.",
            '',
            '• *Nama Santri:* '.$leave->displayStudentName(),
            '• *Kode Izin:* '.$leave->permit_code,
            '• *Jenis & Tujuan:* '.$leaveType.' - '.$leave->destination,
            '• *Alasan:* '.$leave->reason,
            '• *Jadwal:* '.$schedule,
            '',
            'Silakan buka tautan persetujuan berikut:',
            '',
            $approvalUrl,
            '',
            '_Tautan ini berlaku sementara dan dapat dibuka langsung tanpa login._',
        ]);

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }

    public function processPengasuhApproval(int $clientId, int $leaveId, string $decision, ?string $notes = null): LeaveRequest
    {
        if (! in_array($decision, ['approve', 'reject'], true)) {
            throw new DomainException('Keputusan persetujuan tidak dikenali.');
        }

        if ($decision === 'approve') {
            return $this->approve($clientId, $leaveId, null, $notes ?: 'Disetujui Pengasuh melalui tautan WhatsApp');
        }

        if (trim((string) $notes) === '') {
            throw new DomainException('Catatan penolakan wajib diisi.');
        }

        return $this->reject(
            $clientId,
            $leaveId,
            null,
            'pengasuh',
            trim($notes),
        );
    }

    public function approve(int $clientId, int $leaveId, ?int $actorId, ?string $notes = null): LeaveRequest
    {
        return DB::transaction(function () use ($clientId, $leaveId, $actorId, $notes): LeaveRequest {
            $leave = $this->findForClientForUpdate($clientId, $leaveId);

            if ($leave->status !== LeaveRequest::STATUS_REVIEWED) {
                throw new DomainException('Pengajuan harus direview Wali Asrama sebelum disetujui Pengasuh.');
            }

            $from = $leave->status;
            $leave->update([
                'status' => LeaveRequest::STATUS_APPROVED,
                'approved_by' => $actorId,
                'approved_at' => now(),
            ]);

            $this->recordAction($leave, $actorId, 'pengasuh', 'approved', $from, LeaveRequest::STATUS_APPROVED, $notes ?: 'Disetujui final oleh Pengasuh');

            return $leave->fresh();
        });
    }

    public function validateByKamtib(int $clientId, int $leaveId, int $actorId, ?string $notes = null): LeaveRequest
    {
        return DB::transaction(function () use ($clientId, $leaveId, $actorId, $notes): LeaveRequest {
            $leave = $this->findForClientForUpdate($clientId, $leaveId);

            if ($leave->status !== LeaveRequest::STATUS_APPROVED) {
                throw new DomainException('Izin belum disetujui final oleh Pengasuh sehingga tidak dapat divalidasi Kamtib.');
            }

            $from = $leave->status;
            $leave->update([
                'status' => LeaveRequest::STATUS_VALIDATED_KAMTIB,
                'validated_by' => $actorId,
                'validated_at' => now(),
            ]);

            $this->recordAction($leave, $actorId, 'kamtib', 'validated_kamtib', $from, LeaveRequest::STATUS_VALIDATED_KAMTIB, $notes ?: 'Divalidasi Kamtib di gerbang keluar');

            return $leave->fresh();
        });
    }

    public function markReturned(int $clientId, int $leaveId, int $actorId, ?string $notes = null): LeaveRequest
    {
        return DB::transaction(function () use ($clientId, $leaveId, $actorId, $notes): LeaveRequest {
            $leave = $this->findForClientForUpdate($clientId, $leaveId);

            if ($leave->status !== LeaveRequest::STATUS_VALIDATED_KAMTIB) {
                throw new DomainException('Santri belum tercatat keluar gerbang (validated_kamtib).');
            }

            $from = $leave->status;
            $leave->update([
                'status' => LeaveRequest::STATUS_RETURNED,
                'returned_at' => now(),
            ]);

            $this->recordAction($leave, $actorId, 'kamtib', 'returned', $from, LeaveRequest::STATUS_RETURNED, $notes ?: 'Santri telah kembali ke pesantren');

            return $leave->fresh();
        });
    }

    public function reject(int $clientId, int $leaveId, ?int $actorId, string $actorRole, string $reason): LeaveRequest
    {
        return DB::transaction(function () use ($clientId, $leaveId, $actorId, $actorRole, $reason): LeaveRequest {
            $leave = $this->findForClientForUpdate($clientId, $leaveId);

            if (! in_array($leave->status, [LeaveRequest::STATUS_SUBMITTED, LeaveRequest::STATUS_REVIEWED], true)) {
                throw new DomainException('Pengajuan pada tahap ini tidak dapat ditolak.');
            }

            $from = $leave->status;
            $leave->update([
                'status' => LeaveRequest::STATUS_REJECTED,
                'rejection_reason' => $reason,
            ]);

            $this->recordAction($leave, $actorId, $actorRole, 'rejected', $from, LeaveRequest::STATUS_REJECTED, $reason);

            return $leave->fresh();
        });
    }

    public function checkPermitByTokenOrCode(int $clientId, string $codeOrToken, ?int $actorId = null): array
    {
        $input = trim($codeOrToken);
        $studentId = null;
        $studentName = null;
        $wasCardScan = str_starts_with($input, 'SNT-');

        if ($wasCardScan) {
            $card = $this->qrService->resolveActiveCardByToken($clientId, $input);
            if (! $card) {
                return [
                    'valid' => false,
                    'message' => 'Kartu QR santri tidak valid atau sudah dinonaktifkan.',
                    'student_id' => null,
                    'student_name' => null,
                    'leave' => null,
                ];
            }

            $studentId = (int) $card->student_id;
            $studentName = $card->displayStudentName();

            $leave = LeaveRequest::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('student_id', $studentId)
                ->whereIn('status', [LeaveRequest::STATUS_APPROVED, LeaveRequest::STATUS_VALIDATED_KAMTIB])
                ->latest('id')
                ->first();
        } else {
            $leave = LeaveRequest::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('permit_code', $input)
                ->first();

            $studentId = $leave?->student_id;
            $studentName = $leave?->displayStudentName();
        }

        if (! $leave) {
            return [
                'valid' => false,
                'message' => 'Tidak ditemukan surat izin aktif yang disetujui untuk kode/kartu ini.',
                'student_id' => $studentId,
                'student_name' => $studentName,
                'leave' => null,
            ];
        }

        if ($wasCardScan) {
            $leave = DB::transaction(function () use ($clientId, $leave, $actorId): LeaveRequest {
                $leave = $this->findForClientForUpdate($clientId, (int) $leave->id);

                if ($leave->status === LeaveRequest::STATUS_APPROVED && $leave->isValidForGateExit()) {
                    $from = $leave->status;
                    $leave->update([
                        'status' => LeaveRequest::STATUS_VALIDATED_KAMTIB,
                        'validated_by' => $actorId,
                        'validated_at' => now(),
                    ]);
                    $this->recordAction($leave, $actorId, 'kamtib', 'validated_kamtib', $from, LeaveRequest::STATUS_VALIDATED_KAMTIB, 'Keluar gerbang dicatat otomatis melalui kartu QR santri');
                } elseif ($leave->status === LeaveRequest::STATUS_VALIDATED_KAMTIB) {
                    $from = $leave->status;
                    $leave->update([
                        'status' => LeaveRequest::STATUS_RETURNED,
                        'returned_at' => now(),
                    ]);
                    $this->recordAction($leave, $actorId, 'kamtib', 'returned', $from, LeaveRequest::STATUS_RETURNED, 'Kepulangan dicatat otomatis melalui kartu QR santri');
                }

                return $leave->fresh();
            });
        }

        $isValid = $wasCardScan
            ? (
                ($leave->status === LeaveRequest::STATUS_APPROVED && $leave->isValidForGateExit())
                || in_array($leave->status, [
                    LeaveRequest::STATUS_VALIDATED_KAMTIB,
                    LeaveRequest::STATUS_RETURNED,
                ], true)
            )
            : $leave->isValidForGateExit();

        $message = $isValid
            ? 'Izin Valid. Santri memiliki persetujuan resmi aktif.'
            : "IZIN TIDAK VALID. Status saat ini: {$leave->statusLabel()} atau di luar jadwal izin.";

        if ($wasCardScan && $leave->status === LeaveRequest::STATUS_VALIDATED_KAMTIB) {
            $message = 'IZIN KELUAR SEMENTARA TERVERIFIKASI.';
        } elseif ($wasCardScan && $leave->status === LeaveRequest::STATUS_RETURNED) {
            $message = 'SANTRI TELAH KEMBALI.';
        }

        return [
            'valid' => $isValid,
            'message' => $message,
            'student_id' => (int) $leave->student_id,
            'student_name' => $leave->displayStudentName(),
            'leave' => $leave,
        ];
    }

    private function findForClientForUpdate(int $clientId, int $leaveId): LeaveRequest
    {
        return LeaveRequest::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->where('id', $leaveId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    private function recordAction(
        LeaveRequest $leave,
        ?int $actorId,
        string $actorRole,
        string $action,
        ?string $fromStatus,
        string $toStatus,
        ?string $notes = null,
    ): void {
        LeaveAction::withoutGlobalScopes()->create([
            'client_id' => $leave->client_id,
            'tenant_id' => $leave->tenant_id ?: $leave->client_id,
            'leave_request_id' => $leave->id,
            'actor_id' => $actorId,
            'actor_role' => $actorRole,
            'action' => $action,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'notes' => $notes,
            'note' => $notes,
            'created_at' => now(),
        ]);
    }

    private function generatePermitCode(int $clientId): string
    {
        return sprintf('IZN-%s-C%d-%s', now()->format('Ymd'), $clientId, strtoupper(Str::random(5)));
    }
}
