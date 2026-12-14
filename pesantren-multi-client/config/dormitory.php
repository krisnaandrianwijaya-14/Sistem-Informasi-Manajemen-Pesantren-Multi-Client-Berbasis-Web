<?php

return [
    'pengasuh_wa_number' => '6287818731472',

    // Daftar rekening tujuan top-up. GANTI nomor dan nama pemilik sesuai rekening pesantren.
    // Nanti dapat dipindah ke pengaturan per tenant (menunggu keputusan tim).
    'bank_accounts' => [
        'bca' => ['label' => 'BCA', 'number' => '0000000000', 'holder' => 'Yayasan Pesantren'],
        'bri' => ['label' => 'BRI', 'number' => '0000000000', 'holder' => 'Yayasan Pesantren'],
        'mandiri' => ['label' => 'Mandiri', 'number' => '0000000000', 'holder' => 'Yayasan Pesantren'],
        'bsi' => ['label' => 'BSI', 'number' => '0000000000', 'holder' => 'Yayasan Pesantren'],
    ],
];
