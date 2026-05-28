<?php
// ─────────────────────────────────────────────
// config.php — Konfigurasi Global
// ─────────────────────────────────────────────

// Akun login yang tersedia
define('USERS', [
    'admin'   => 'admin123',
    'hr'      => 'hr2024',
    'manajer' => 'manajer2024',
]);

// Role display per user
define('USER_ROLES', [
    'admin'   => 'Administrator',
    'hr'      => 'HR Staff',
    'manajer' => 'Manajer',
]);

// Data kriteria default
function default_kriteria() {
    return [
        ['nama' => 'Nilai Tes Tertulis',        'bobot' => 0.30, 'jenis' => 'Benefit'],
        ['nama' => 'Pengalaman Kerja (tahun)',   'bobot' => 0.25, 'jenis' => 'Benefit'],
        ['nama' => 'Usia (tahun)',               'bobot' => 0.20, 'jenis' => 'Cost'],
        ['nama' => 'Nilai Wawancara',            'bobot' => 0.15, 'jenis' => 'Benefit'],
        ['nama' => 'Jarak Rumah (km)',           'bobot' => 0.10, 'jenis' => 'Cost'],
    ];
}

// Data kandidat default
function default_kandidat() {
    return [
        ['nama' => 'Andi Saputra', 'nilai' => [80, 3, 25, 85,  5]],
        ['nama' => 'Budi Santoso', 'nilai' => [70, 5, 30, 75, 10]],
        ['nama' => 'Citra Dewi',   'nilai' => [90, 2, 23, 90,  3]],
        ['nama' => 'Deni Kusuma',  'nilai' => [75, 4, 28, 80,  7]],
        ['nama' => 'Eva Rahayu',   'nilai' => [85, 6, 27, 70, 15]],
    ];
}
