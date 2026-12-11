<?php
// Data pembayaran. GANTI dengan data asli / integrasi payment gateway (Midtrans, Xendit, dll.) saat produksi.
return [
    // Rekening tujuan untuk transfer manual
    'bank_transfer' => [
        'bank'    => 'BCA',
        'number'  => '8830123456',
        'holder'  => 'PT Evently Indonesia',
    ],
    // Awalan nomor Virtual Account per bank (VA = awalan + 10 digit dari ID booking)
    'va_banks' => [
        'BCA'     => '39358',
        'BNI'     => '8808',
        'Mandiri' => '88908',
        'BRI'     => '26215',
    ],
    // true = tampilkan tombol "Simulasi: tandai sudah dibayar" (untuk demo tanpa gateway)
    'simulate_payment' => env('EVENTLY_SIMULATE_PAYMENT', true),
];
