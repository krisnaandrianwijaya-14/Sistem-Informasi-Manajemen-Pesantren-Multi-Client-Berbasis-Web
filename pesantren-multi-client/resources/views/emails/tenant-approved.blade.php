<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6;">
    <h2>Selamat, Pendaftaran {{ $client->name }} Disetujui!</h2>
    <p>Halo <strong>{{ $client->pic_name }}</strong>,</p>
    <p>Pengajuan pendaftaran portal pesantren Anda telah diverifikasi dan disetujui oleh tim SiSantri. Anda mendapatkan akses <strong>Masa Uji Coba (Trial) selama 14 hari</strong> hingga <strong>{{ \Illuminate\Support\Carbon::parse($client->trial_ends_at)->format('d M Y H:i') }}</strong>.</p>
    <p>Silakan masuk ke dashboard pesantren menggunakan email <strong>{{ $client->pic_email }}</strong> dan password yang Anda daftarkan melalui tautan berikut:</p>
    <p>
        <a href="{{ url('/' . $client->slug . '/dashboard') }}" style="display: inline-block; padding: 10px 20px; background-color: #059669; color: #ffffff; text-decoration: none; border-radius: 6px;">
            Buka Dashboard Pesantren
        </a>
    </p>
    <p style="font-size: 12px; color: #64748b;">Jika tombol di atas tidak berfungsi, salin alamat ini ke browser: {{ url('/' . $client->slug . '/dashboard') }}</p>
</body>
</html>
