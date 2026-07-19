<?php

return [
    'mail' => [
        'transport' => env('MAIL_TRANSPORT', 'smtp'),
    ],

    // FSD 2.1 - Payment Gateway: Midtrans (Snap API / Core API)
    // NOTE: saat ini pembayaran masih disimulasikan di Perusahaan\TransaksiController::bayar().
    // Isi kredensial sandbox di sini lalu ganti blok simulasi dengan Midtrans\Snap::getSnapToken().
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'client_key' => env('MIDTRANS_CLIENT_KEY'),
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    ],
];
