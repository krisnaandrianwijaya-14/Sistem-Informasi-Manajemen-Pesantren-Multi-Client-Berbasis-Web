<?php

use App\Models\LeaveRequest;
use App\Models\StudentCard;
use App\Models\User;
use App\Modules\Dormitory\Roles\Kamtib\Services\LeaveWorkflowService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

test('leave tables use dump-compatible tenant and requested-by columns', function () {
    expect(Schema::hasColumns('leave_requests', [
        'tenant_id',
        'student_id',
        'requested_by',
        'type',
        'reason',
        'destination',
        'start_at',
        'end_at',
        'status',
    ]))->toBeTrue()
        ->and(Schema::hasColumns('leave_actions', [
            'tenant_id',
            'leave_request_id',
            'actor_id',
            'from_status',
            'to_status',
            'note',
        ]))->toBeTrue();
});

test('completes full multi-actor leave workflow with append-only audit trail', function () {
    $wali = User::factory()->create();
    $waliAsrama = User::factory()->create();
    $pengasuh = User::factory()->create();
    $kamtib = User::factory()->create(['role' => 'kamtib']);

    $service = app(LeaveWorkflowService::class);

    $leave = $service->submit(1, [
        'student_id' => 201,
        'student_name_snapshot' => 'Fauzan Hakim',
        'leave_type' => 'pulang',
        'destination' => 'Banyuwangi',
        'reason' => 'Acara keluarga penting',
        'start_at' => now()->addMinutes(10),
        'end_at' => now()->addDays(2),
    ], $wali->id);

    expect($leave->status)->toBe('submitted');

    $leave = $service->review(1, $leave->id, $waliAsrama->id, 'Berkas lengkap');
    expect($leave->status)->toBe('reviewed');

    $leave = $service->approve(1, $leave->id, $pengasuh->id, 'Diizinkan pulang');
    expect($leave->status)->toBe('approved');

    // Cek API verifikasi Kamtib
    $this->actingAs($kamtib)
        ->getJson(route('dormitory.kamtib.permits.verify', ['code' => $leave->permit_code]))
        ->assertOk()
        ->assertJsonPath('valid', true)
        ->assertJsonPath('permit.permit_code', $leave->permit_code);

    $leave = $service->validateByKamtib(1, $leave->id, $kamtib->id);
    expect($leave->status)->toBe('validated_kamtib');

    $leave = $service->markReturned(1, $leave->id, $kamtib->id);
    expect($leave->status)->toBe('returned')
        ->and($leave->actions()->count())->toBe(5);

    // Pastikan audit trail bersifat append-only
    $firstLog = $leave->actions()->first();
    expect(fn () => $firstLog->update(['notes' => 'Manipulasi']))->toThrow(LogicException::class)
        ->and(fn () => $firstLog->delete())->toThrow(LogicException::class);
});

test('prevents skipping review step and blocks overlapping leave requests', function () {
    $actor = User::factory()->create();
    $service = app(LeaveWorkflowService::class);

    $leave = $service->submit(1, [
        'student_id' => 202,
        'student_name_snapshot' => 'Rizky Ramadhan',
        'leave_type' => 'keluar_sementara',
        'destination' => 'Klinik',
        'reason' => 'Periksa gigi',
        'start_at' => now()->addHour(),
        'end_at' => now()->addHours(4),
    ], $actor->id);

    // Tidak boleh langsung approve tanpa review
    expect(fn () => $service->approve(1, $leave->id, $actor->id))
        ->toThrow(DomainException::class);

    // Tidak boleh mengajukan izin yang jadwalnya beririsan
    expect(fn () => $service->submit(1, [
        'student_id' => 202,
        'student_name_snapshot' => 'Rizky Ramadhan',
        'leave_type' => 'keluar_sementara',
        'destination' => 'Toko Buku',
        'reason' => 'Beli kitab',
        'start_at' => now()->addHours(2),
        'end_at' => now()->addHours(5),
    ], $actor->id))->toThrow(DomainException::class);
});

test('pengasuh WhatsApp link uses the configured demo number and approval message', function () {
    $reviewer = User::factory()->create();
    $service = app(LeaveWorkflowService::class);

    $leave = $service->submit(1, [
        'student_id' => 203,
        'student_name_snapshot' => 'Aulia Rahman',
        'leave_type' => 'pulang',
        'destination' => 'Rumah',
        'reason' => 'Kunjungan keluarga',
        'start_at' => now()->addHour(),
        'end_at' => now()->addDays(2),
    ], $reviewer->id);
    $leave = $service->review(1, $leave->id, $reviewer->id);

    $whatsappUrl = $service->createPengasuhWhatsAppLink(1, $leave->id);

    $message = rawurldecode(substr($whatsappUrl, strpos($whatsappUrl, 'text=') + 5));

    expect($whatsappUrl)
        ->toStartWith('https://wa.me/6287818731472?text=')
        ->not->toContain('https://wa.me/?text=')
        ->and($message)
        ->toContain('Aulia Rahman')
        ->toContain($leave->permit_code)
        ->toContain('Pulang')
        ->toContain('Rumah')
        ->toContain('Kunjungan keluarga')
        ->toContain('*PERMOHONAN PERSETUJUAN IZIN SANTRI*')
        ->toContain('• *Nama Santri:*')
        ->toContain('• *Kode Izin:*')
        ->toContain('• *Jenis & Tujuan:*')
        ->toContain('• *Alasan:*')
        ->toContain('• *Jadwal:*')
        ->toContain('_Tautan ini berlaku sementara dan dapat dibuka langsung tanpa login._')
        ->toContain('/dormitory/pengasuh/approval/');

    preg_match('/\n\n(https?:\/\/[^\n]+\/dormitory\/pengasuh\/approval\/[^\n]+)\n\n/', $message, $urlMatch);
    expect($urlMatch)->not->toBeEmpty();
});

test('pengasuh signed approval link approves only for the matching tenant and expires', function () {
    $reviewer = User::factory()->create();
    $service = app(LeaveWorkflowService::class);

    $leave = $service->submit(1, [
        'student_id' => 204,
        'student_name_snapshot' => 'Akhmad Fikri',
        'leave_type' => 'pulang',
        'destination' => 'Rumah',
        'reason' => 'Kunjungan keluarga',
        'start_at' => now()->addHour(),
        'end_at' => now()->addDays(2),
    ], $reviewer->id);
    $leave = $service->review(1, $leave->id, $reviewer->id);

    $url = $service->createPengasuhApprovalLink(1, $leave->id, 1);
    $this->get($url)->assertOk()->assertSee('Persetujuan Pengasuh');

    $this->post($url, [
        'decision' => 'approve',
        'notes' => 'Disetujui melalui WhatsApp',
    ])->assertOk()->assertSee('Izin telah disetujui');
    $leave = $leave->fresh();
    expect($leave->status)->toBe(LeaveRequest::STATUS_APPROVED)
        ->and($leave->actions()->where('action', 'approved')->first()?->actor_role)->toBe('pengasuh')
        ->and($leave->actions()->where('action', 'approved')->first()?->actor_id)->toBeNull();

    $this->get($url)->assertStatus(410);
    $this->post($url, ['decision' => 'approve'])->assertStatus(410);

    $unsignedUrl = url('/dormitory/pengasuh/approval/1/'.$leave->id);
    $this->get($unsignedUrl)->assertForbidden();
    $this->post($unsignedUrl, ['decision' => 'approve'])->assertForbidden();

    $tamperedUrl = str_replace('/1/'.$leave->id, '/2/'.$leave->id, $url);
    $this->get($tamperedUrl)->assertForbidden();

    $crossTenantUrl = URL::temporarySignedRoute(
        'dormitory.pengasuh.approval.show',
        now()->addHour(),
        ['tenant' => 2, 'leave' => $leave->id],
    );
    $this->get($crossTenantUrl)->assertNotFound();

    $expiredUrl = URL::temporarySignedRoute(
        'dormitory.pengasuh.approval.show',
        now()->subMinute(),
        ['tenant' => 1, 'leave' => $leave->id],
    );
    $this->get($expiredUrl)->assertForbidden();
});

test('matches approved card qr to leave queue and records gate exit and return', function () {
    app()->instance('current_client_id', 1);

    $kamtib = User::factory()->create(['role' => 'kamtib', 'client_id' => 1]);
    $service = app(LeaveWorkflowService::class);
    $leave = $service->submit(1, [
        'student_id' => 205,
        'student_name_snapshot' => 'Hasan Basri',
        'leave_type' => 'keluar_sementara',
        'destination' => 'Klinik',
        'reason' => 'Pemeriksaan kesehatan',
        'start_at' => now()->subHour(),
        'end_at' => now()->addHours(3),
    ]);
    $leave = $service->review(1, $leave->id, $kamtib->id);
    $leave = $service->approve(1, $leave->id, $kamtib->id);

    $card = StudentCard::withoutGlobalScopes()->create([
        'client_id' => 1,
        'tenant_id' => 1,
        'student_id' => 205,
        'student_name_snapshot' => 'Hasan Basri',
        'student_nis_snapshot' => 'NIS-205',
        'card_number' => 'KRT-205',
        'qr_token' => 'SNT-1-HASAN-TEST',
        'status' => 'active',
    ]);

    $result = $service->checkPermitByTokenOrCode(1, $card->qr_token);
    expect($result['valid'])->toBeTrue()
        ->and((int) $result['student_id'])->toBe(205)
        ->and($result['leave']->id)->toBe($leave->id);

    $leave->refresh();
    expect($leave->status)->toBe(LeaveRequest::STATUS_VALIDATED_KAMTIB);

    $returnResult = $service->checkPermitByTokenOrCode(1, $card->qr_token, $kamtib->id);
    expect($returnResult['valid'])->toBeTrue()
        ->and($returnResult['leave']->status)->toBe(LeaveRequest::STATUS_RETURNED);

    $leave->refresh();
    expect($leave->actions()->count())->toBe(5);
});

test('approved leave can open printable permit with qr and student biodata', function () {
    app()->instance('current_client_id', 1);
    $admin = User::factory()->create(['role' => 'admin', 'client_id' => 1]);
    $service = app(LeaveWorkflowService::class);

    $leave = $service->submit(1, [
        'student_id' => 206,
        'student_name_snapshot' => 'Zaidan Rahman',
        'student_nis_snapshot' => 'NIS-206',
        'leave_type' => 'pulang',
        'destination' => 'Malang',
        'reason' => 'Izin keluarga',
        'start_at' => now()->addHour(),
        'end_at' => now()->addDay(),
    ]);
    $leave = $service->review(1, $leave->id, $admin->id);
    $leave = $service->approve(1, $leave->id, $admin->id);

    $this->actingAs($admin)
        ->get(route('dormitory.kamtib.leaves.print', ['leave' => $leave->id]))
        ->assertOk()
        ->assertSee('Surat Izin')
        ->assertSee('Zaidan Rahman')
        ->assertSee($leave->permit_code)
        ->assertSee('<svg', false);
});
