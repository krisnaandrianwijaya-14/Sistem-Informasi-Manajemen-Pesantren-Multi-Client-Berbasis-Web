<?php

use App\Models\Dormitory;
use App\Models\LeaveRequest;
use App\Models\Room;
use App\Models\RoomAssignment;
use App\Models\StudentCard;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTopup;
use App\Models\WalletTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function walletFor(User $wali, int $studentId, string $name): Wallet
{
    return Wallet::create(['client_id' => 1, 'student_id' => $studentId, 'student_name_snapshot' => $name, 'guardian_user_id' => $wali->id, 'balance' => 0]);
}

test('parent pays an instant top-up and balance increases immediately', function () {
    $wali = User::factory()->create(['role' => 'wali_santri']);
    $wallet = walletFor($wali, 1, 'Ahmad');

    Livewire::actingAs($wali)->test('pages::dormitory.wali-santri.parent-wallet')
        ->set('paymentChannel', 'VA_BCA')->set('amount', '50000')
        ->call('submit')->assertHasNoErrors()->assertSet('ok', true)
        ->assertSet('successAmount', 50000)
        ->assertSet('successChannel', 'Virtual Account BCA');

    $tx = WalletTransaction::first();
    expect($tx->status)->toBe('completed')
        ->and($tx->payment_method)->toBe('VA_BCA')
        ->and($tx->reference_code)->toStartWith('PG-')
        ->and($tx->proof_path)->toBeNull()
        ->and($wallet->fresh()->balance)->toEqual(50000);

    $topup = WalletTopup::withoutGlobalScopes()->findOrFail($tx->topup_id);
    expect($topup->status)->toBe('approved');
});

test('instant top-up requires payment channel and valid amount', function () {
    $wali = User::factory()->create(['role' => 'wali_santri']);
    walletFor($wali, 1, 'Ahmad');

    Livewire::actingAs($wali)->test('pages::dormitory.wali-santri.parent-wallet')
        ->set('amount', '500')->call('submit')
        ->assertHasErrors(['paymentChannel', 'amount']);
});

test('parent cannot top up or see another parents child', function () {
    $a = User::factory()->create(['role' => 'wali_santri']);
    $b = User::factory()->create(['role' => 'wali_santri']);
    walletFor($a, 1, 'Anak A');
    $other = walletFor($b, 2, 'Anak B');

    $c = Livewire::actingAs($a)->test('pages::dormitory.wali-santri.parent-wallet');
    $c->assertSee('Anak A')->assertDontSee('Anak B');

    try {
        $c->set('walletId', $other->id)->set('paymentChannel', 'QRIS')->set('amount', '5000')
            ->call('submit');
    } catch (Throwable) {
        // ditolak: bukan dompet milik wali ini
    }
    expect(WalletTransaction::count())->toBe(0);
});

test('parent submits leave and sees only their own with timeline', function () {
    $a = User::factory()->create(['role' => 'wali_santri']);
    $b = User::factory()->create(['role' => 'wali_santri']);
    walletFor($a, 1, 'Anak A');
    walletFor($b, 2, 'Anak B');

    Livewire::actingAs($b)->test('pages::dormitory.wali-santri.parent-leaves')
        ->set('destination', 'Surabaya')->set('reason', 'Acara keluarga')
        ->set('startAt', now()->addDay()->format('Y-m-d\TH:i'))->set('endAt', now()->addDays(2)->format('Y-m-d\TH:i'))
        ->call('submit')->assertHasNoErrors();

    Livewire::actingAs($a)->test('pages::dormitory.wali-santri.parent-leaves')
        ->set('destination', 'Malang')->set('reason', 'Periksa dokter')
        ->set('startAt', now()->addDay()->format('Y-m-d\TH:i'))->set('endAt', now()->addDays(2)->format('Y-m-d\TH:i'))
        ->call('submit')->assertHasNoErrors()
        ->assertSee('Malang')->assertSee('Diajukan Wali')->assertDontSee('Surabaya');

    expect(LeaveRequest::count())->toBe(2);
});

test('parent pages are only for wali santri', function () {
    $wali = User::factory()->create(['role' => 'wali_santri']);
    $asrama = User::factory()->create(['role' => 'wali_asrama']);

    $this->actingAs($wali)->get(route('dormitory.wali-santri.wallet'))->assertOk();
    $this->actingAs($wali)->get(route('dormitory.wali-santri.parent-leaves'))->assertOk();
    $this->actingAs($asrama)->get(route('dormitory.wali-santri.wallet'))->assertForbidden();
});

test('parent sees own child biodata room and wallet summary', function () {
    $wali = User::factory()->create(['role' => 'wali_santri', 'client_id' => 1]);
    $wallet = walletFor($wali, 101, 'Ahmad Zaid');
    $wallet->update(['tenant_id' => 1, 'student_nis_snapshot' => 'NIS-101', 'balance' => 125000]);

    StudentCard::create([
        'tenant_id' => 1,
        'client_id' => 1,
        'student_id' => 101,
        'student_name_snapshot' => 'Ahmad Zaid',
        'student_nis_snapshot' => 'NIS-101',
        'card_number' => 'QR-101',
        'qr_token' => 'QR-TOKEN-101',
        'status' => 'active',
    ]);

    $dormitory = Dormitory::create([
        'client_id' => 1,
        'name' => 'Al-Ghazali',
        'code' => 'GZL',
        'gender' => 'putra',
    ]);
    $room = Room::create([
        'client_id' => 1,
        'dormitory_id' => $dormitory->id,
        'number' => '12',
        'capacity' => 4,
    ]);
    RoomAssignment::create([
        'client_id' => 1,
        'student_id' => 101,
        'student_name_snapshot' => 'Ahmad Zaid',
        'room_id' => $room->id,
        'status' => RoomAssignment::STATUS_ACTIVE,
        'start_date' => today(),
    ]);

    Livewire::actingAs($wali)->test('pages::dormitory.wali-santri.parent-wallet')
        ->assertSee('Biodata Santri')
        ->assertSee('Ahmad Zaid')
        ->assertSee('NIS-101')
        ->assertSee('Al-Ghazali')
        ->assertSee('12')
        ->assertSee('Kartu QR Aktif')
        ->assertSee('Rp 125.000')
        ->assertSee('Tanggungan Administrasi');
});

test('parent cannot access another guardian or another tenant student', function () {
    $own = User::factory()->create(['role' => 'wali_santri', 'client_id' => 1]);
    $otherGuardian = User::factory()->create(['role' => 'wali_santri', 'client_id' => 1]);
    $crossTenant = User::factory()->create(['role' => 'wali_santri', 'client_id' => 2]);

    walletFor($own, 201, 'Anak Sendiri');
    walletFor($otherGuardian, 202, 'Anak Wali Lain');
    Wallet::create([
        'tenant_id' => 2,
        'client_id' => 2,
        'student_id' => 203,
        'student_name_snapshot' => 'Anak Tenant Lain',
        'guardian_user_id' => $crossTenant->id,
        'balance' => 90000,
    ]);

    expect($own->can('view-santri', 201))->toBeTrue()
        ->and($own->can('view-santri', 202))->toBeFalse()
        ->and($own->can('view-santri', 203))->toBeFalse();

    Livewire::actingAs($own)->test('pages::dormitory.wali-santri.parent-wallet')
        ->assertSee('Anak Sendiri')
        ->assertDontSee('Anak Wali Lain')
        ->assertDontSee('Anak Tenant Lain');
});

test('instant top-up stays isolated between guardians and tenants', function () {
    $guardianA = User::factory()->create(['role' => 'wali_santri', 'client_id' => 1]);
    $guardianB = User::factory()->create(['role' => 'wali_santri', 'client_id' => 1]);
    $walletA = walletFor($guardianA, 301, 'Santri A');
    $walletB = walletFor($guardianB, 302, 'Santri B');

    Livewire::actingAs($guardianA)->test('pages::dormitory.wali-santri.parent-wallet')
        ->set('paymentChannel', 'QRIS')
        ->set('amount', '75000')
        ->call('submit')
        ->assertHasNoErrors();

    expect($walletA->fresh()->balance)->toBe(75000)
        ->and($walletB->fresh()->balance)->toBe(0)
        ->and(WalletTransaction::count())->toBe(1);

    $walletC = Wallet::create([
        'tenant_id' => 2,
        'client_id' => 2,
        'student_id' => 303,
        'student_name_snapshot' => 'Santri Tenant 2',
        'guardian_user_id' => $guardianA->id,
        'balance' => 10000,
    ]);

    expect($walletC->fresh()->tenant_id)->toBe(2)
        ->and(WalletTransaction::withoutGlobalScopes()->count())->toBe(1);
});
