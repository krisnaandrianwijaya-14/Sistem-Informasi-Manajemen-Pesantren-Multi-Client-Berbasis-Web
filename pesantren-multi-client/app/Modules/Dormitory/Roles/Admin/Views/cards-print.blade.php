<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Cetak Kartu Santri</title>
    <style>
        body { font-family: sans-serif; display: flex; flex-wrap: wrap; gap: 12px; }
        .card { border: 1px solid #000; border-radius: 8px; padding: 12px; width: 220px; text-align: center; break-inside: avoid; }
    </style>
</head>
<body onload="window.print()">
    @forelse ($cards as $card)
        <div class="card">
            <strong>{{ $card->student_name_snapshot }}</strong>
            <div>NIS: {{ $card->student_nis_snapshot ?? '-' }}</div>
            {!! preg_replace('/<\?xml.*?\?>/', '', app(\App\Modules\Dormitory\Roles\Kamtib\Services\StudentQrService::class)->renderQrSvg($card->qr_token, 160)) !!}
            <small>{{ $card->card_number }}</small>
        </div>
    @empty
        <p>Tidak ada kartu untuk dicetak.</p>
    @endforelse
</body>
</html>
