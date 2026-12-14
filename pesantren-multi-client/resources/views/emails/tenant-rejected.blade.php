<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6;">
    <h2>Pemberitahuan Pendaftaran {{ $client->name }}</h2>
    <p>Halo <strong>{{ $client->pic_name }}</strong>,</p>
    <p>Mohon maaf, pengajuan pendaftaran portal untuk <strong>{{ $client->name }}</strong> belum dapat kami setujui saat ini.</p>
    <p><strong>Alasan Penolakan:</strong><br>{{ $client->rejection_reason }}</p>
    <p>Anda dapat mengajukan pendaftaran ulang setelah melengkapi data sesuai catatan di atas.</p>
</body>
</html>
