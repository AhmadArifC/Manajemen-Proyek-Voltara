<?php
// config/app.php
// Semua angka aturan bisnis dikumpulkan di sini supaya mudah diubah tim.

return [

    'otp' => [
        'length'          => 4,      // UI memakai 4 kotak
        'ttl_seconds'     => 300,    // 5 menit, sama seperti data seed
        'max_attempts'    => 5,
        'resend_cooldown' => 48,     // sama dengan timer di verifikasi-otp.js
        'dev_mode'        => true,   // true = kode OTP ditulis ke storage/otp.log, tidak dikirim
    ],

    'fare' => [
        'rate_per_km' => 1500,       // sama dengan RATE_PER_KM di pesan-kendaraan.js
        'minimum'     => 15000,      // sama dengan MINIMUM_FARE
        'step'        => 1000,       // sama dengan FARE_STEP
        'floor_ratio' => 0.9,        // batas bawah tawaran = 90% rekomendasi
        'ceil_ratio'  => 1.5,        // ASUMSI: batas atas = 150% rekomendasi. Belum ada di JS, sepakati dengan tim
    ],

    'upload' => [
        'root'      => BASE_PATH . '/storage',
        'max_bytes' => 2 * 1024 * 1024,
        'mimes'     => ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'],
    ],

    'nearby_radius_km' => 10,         // jangkauan driver melihat pesanan
];
