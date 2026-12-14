<?php

namespace App\Modules\Dormitory\Roles\Kamtib\Services;

use App\Models\StudentCard;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StudentQrService
{
    public function issueCard(
        int $clientId,
        int $studentId,
        ?string $studentName = null,
        ?string $studentNis = null,
        ?string $expiresAt = null,
    ): StudentCard {
        return DB::transaction(function () use ($clientId, $studentId, $studentName, $studentNis, $expiresAt): StudentCard {
            StudentCard::withoutGlobalScopes()
                ->where('tenant_id', $clientId)
                ->where('student_id', $studentId)
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                    'revoked_reason' => 'Digantikan kartu baru',
                ]);

            $token = $this->generateSecureToken($clientId, $studentId);

            return StudentCard::withoutGlobalScopes()->create([
                'client_id' => $clientId,
                'tenant_id' => $clientId,
                'student_id' => $studentId,
                'student_name_snapshot' => $studentName,
                'student_nis_snapshot' => $studentNis,
                'card_number' => $this->generateCardNumber($clientId, $studentId),
                'qr_code' => $token,
                'qr_token' => $token,
                'issued_at' => now(),
                'expires_at' => $expiresAt,
            ]);
        });
    }

    public function regenerateToken(int $clientId, int $cardId): StudentCard
    {
        $card = StudentCard::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->findOrFail($cardId);

        $token = $this->generateSecureToken($clientId, (int) $card->student_id);
        $card->update([
            'qr_code' => $token,
            'qr_token' => $token,
            'issued_at' => now(),
            'revoked_at' => null,
            'revoked_reason' => null,
        ]);

        return $card->fresh();
    }

    public function revokeCard(int $clientId, int $cardId, string $reason = 'Dinonaktifkan oleh pengurus'): StudentCard
    {
        $card = StudentCard::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->findOrFail($cardId);

        $card->update([
            'revoked_at' => now(),
            'revoked_reason' => $reason,
        ]);

        return $card->fresh();
    }

    public function resolveActiveCardByToken(int $clientId, string $rawToken): ?StudentCard
    {
        $token = trim($rawToken);
        if ($token === '') {
            return null;
        }

        $card = StudentCard::withoutGlobalScopes()
            ->where('tenant_id', $clientId)
            ->where('qr_code', $token)
            ->first();

        if (! $card || ! $card->isUsable()) {
            return null;
        }

        return $card;
    }

    public function renderQrSvg(string $payload, int $size = 180): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd
        );

        return (new Writer($renderer))->writeString($payload);
    }

    private function generateCardNumber(int $clientId, int $studentId): string
    {
        return sprintf(
            'KRT-%s-C%d-S%d-%s',
            now()->format('Y'),
            $clientId,
            $studentId,
            strtoupper(Str::random(4))
        );
    }

    private function generateSecureToken(int $clientId, int $studentId): string
    {
        $entropy = bin2hex(random_bytes(16));
        $signature = substr(
            hash_hmac('sha256', "{$clientId}|{$studentId}|{$entropy}", (string) config('app.key')),
            0,
            24
        );

        return "SNT-{$clientId}-{$entropy}-{$signature}";
    }
}
