# Modul Dormitory

## Peta Struktur Role

Setiap role memiliki folder mandiri di `app/Modules/Dormitory/Roles/<Role>/` dengan `Policies/`, `Services/`, dan `Views/`.

| Role | Fungsi utama | Policy | Service | View |
| --- | --- | --- | --- | --- |
| Admin | Gedung, kamar, kartu QR santri | `Admin/Policies/RoomPolicy.php` | `Admin/Services/` | `Admin/Views/rooms.blade.php`, `cards.blade.php` |
| WaliAsrama | Penempatan, absensi, review awal izin | `WaliAsrama/Policies/` | `RoomAssignmentService`, `DormAttendanceService` | `assignments`, `attendance` |
| Pengasuh | Persetujuan akhir dan hasil signed URL | `Pengasuh/Policies/` | `Pengasuh/Services/` | `pengasuh-approval`, `pengasuh-approval-result` |
| Kamtib | Daftar izin, scanner gerbang, QR, surat izin | `LeaveRequestPolicy`, `StudentCardPolicy` | `LeaveWorkflowService`, `StudentQrService` | `leaves`, `scanner`, `leave-print` |
| KasirKantin | POS QR/tunai, stok, omzet | `KasirKantin/Policies/` | `CashierPosService` | `KasirKantin/Views/`, POS terintegrasi scanner |
| WaliSantri | Profil anak, dompet, top-up, izin orang tua | `StudentGuardianPolicy`, `WalletPolicy` | `WalletService` | `parent-wallet`, `parent-leaves`, `wallets` |

Halaman Livewire publik berada di `resources/views/pages/dormitory/` dan dipisahkan menjadi `admin/`, `wali-asrama/`, `pengasuh/`, `kamtib/`, `kasir-kantin/`, dan `wali-santri/`.

## Route

Prefix route utama memakai `dormitory.<role>.*`:

- `dormitory.admin.*`
- `dormitory.wali-asrama.*`
- `dormitory.pengasuh.*`
- `dormitory.kamtib.*`
- `dormitory.kasir-kantin.*`
- `dormitory.wali-santri.*`

## Tabel dan Migrasi

| Tabel | Migrasi utama |
| --- | --- |
| `dormitories`, `rooms` | `2026_09_27_163617_create_dormitories_table.php`, `2026_09_27_163623_create_rooms_table.php` |
| `room_assignments` | `2026_12_09_100001_create_room_assignments_table.php`, `2026_12_10_100001_align_dormitory_core_tables.php` |
| `student_cards` | `2026_09_28_100001_create_student_cards_table.php`, `2026_12_12_100001_align_student_cards_table.php` |
| `leave_requests`, `leave_actions` | `2026_09_28_100002_create_leave_requests_and_actions_tables.php`, `2026_12_12_100003_align_leave_tables.php` |
| `wallets`, `wallet_topups`, `wallet_transactions` | `2026_09_28_100003_create_wallets_and_transactions_tables.php`, `2026_12_12_100002_align_wallet_tables.php`, `2026_12_12_100003_make_wallet_topup_proof_nullable.php` |
| `dorm_attendances` | `2026_09_28_100004_create_dorm_attendances_table.php`, `2026_12_12_100004_align_dorm_attendances_table.php` |
| `canteen_stocks` | `2026_12_13_054418_add_payment_method_and_canteen_stock_support.php` |
| `users.role` | `2026_12_08_000001_add_role_to_users_table.php` |

## Akun Demo

Password semua akun demo: `password`.

| Role | Email |
| --- | --- |
| Admin | `admin@example.com` |
| Wali Asrama | `wali_asrama@example.com` |
| Pengasuh | `pengasuh@example.com` |
| Kamtib | `kamtib@example.com` |
| Kasir Kantin | `kasir@example.com` |
| Wali Santri | `wali_santri@example.com` |

## Alur Demo End-to-End

1. Masuk sebagai Wali Santri, buka dompet anak, lakukan permintaan top-up, lalu ajukan izin.
2. Masuk sebagai Wali Asrama, review izin, ubah status ke peninjauan Pengasuh, dan verifikasi penempatan/absensi kamar bila diperlukan.
3. Buka tautan WhatsApp/signed URL yang dikirim kepada Pengasuh, lalu setujui atau tolak izin.
4. Masuk sebagai Kamtib, buka daftar izin dan scanner gerbang. Verifikasi QR/student card, catat keluar atau kembali, lalu cetak surat izin.
5. Masuk sebagai Kasir Kantin, gunakan POS mode kartu QR untuk pembayaran dompet atau mode tunai fisik untuk pencatatan penjualan.
6. Kembali ke dashboard Kasir untuk memantau omzet dan stok kantin sesuai data transaksi.
