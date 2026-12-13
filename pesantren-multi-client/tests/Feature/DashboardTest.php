<?php

use App\Models\LeaveRequest;
use App\Models\User;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('dashboard shows quick action and operational labels for staff roles', function (string $role, string $action) {
    $user = User::factory()->create([
        'role' => $role,
        'client_id' => 1,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee($action)
        ->assertSee('Ringkasan Operasional');
})->with([
    'wali asrama' => ['wali_asrama', 'Input Absensi Kamar'],
    'pengasuh' => ['pengasuh', 'Tinjau Pengajuan Izin'],
    'kamtib' => ['kamtib', 'Buka Scanner Gerbang'],
    'kasir' => ['kasir', 'Buka POS Kantin'],
    'admin' => ['admin', 'Kelola Kamar & Kartu QR'],
]);

test('dashboard shows parent-specific summary and stays isolated by tenant', function () {
    $parent = User::factory()->create([
        'role' => 'wali_santri',
        'client_id' => 2,
    ]);

    LeaveRequest::create([
        'client_id' => 1,
        'tenant_id' => 1,
        'student_id' => 900,
        'student_name_snapshot' => 'Santri Rahasia Tenant Satu',
        'guardian_user_id' => $parent->id,
        'permit_code' => 'SECRET-TENANT-ONE',
        'leave_type' => 'keluar_sementara',
        'destination' => 'Kota',
        'reason' => 'Keperluan keluarga',
        'start_at' => now(),
        'end_at' => now()->addDay(),
        'status' => LeaveRequest::STATUS_SUBMITTED,
    ]);

    $this->actingAs($parent)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Ringkasan Anak')
        ->assertSee('Sisa Saldo Dompet')
        ->assertDontSee('Santri Rahasia Tenant Satu');
});

test('cashier dashboard only shows canteen operations', function () {
    $user = User::factory()->create([
        'role' => 'kasir',
        'client_id' => 1,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Progres Penjualan Hari Ini')
        ->assertSee('Jumlah Transaksi Hari Ini')
        ->assertSee('Item / Porsi Terjual Hari Ini')
        ->assertSee('Rincian Metode Bayar')
        ->assertSee('Stok & Ketersediaan Menu Kantin Hari Ini')
        ->assertSee('Paket Makan & Lauk')
        ->assertSee('Riwayat Transaksi Kantin Terbaru Hari Ini')
        ->assertDontSee('Ringkasan Aktivitas Dompet Santri')
        ->assertDontSee('Total Saldo Dompet Santri Aktif')
        ->assertDontSee('Okupansi Kamar Asrama')
        ->assertDontSee('Absensi Kamar Hari Ini')
        ->assertDontSee('Antrian & Status Izin Terbaru');
});

test('gate officer dashboard only shows gate movement', function () {
    $user = User::factory()->create([
        'role' => 'kamtib',
        'client_id' => 1,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Siap Keluar (Disetujui)')
        ->assertSee('Sedang Keluar Sementara')
        ->assertSee('Kembali Hari Ini')
        ->assertSee('Melewati Batas Kembali')
        ->assertSee('Daftar Santri di Luar Pondok')
        ->assertSee('Log Scan Gerbang Terbaru')
        ->assertDontSee('Omzet Kantin Hari Ini')
        ->assertDontSee('Okupansi Kamar Asrama');
});
