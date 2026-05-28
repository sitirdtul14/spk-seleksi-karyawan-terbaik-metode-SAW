<?php
$current_step = $_SESSION['step']     ?? 1;
$username     = $_SESSION['username'] ?? 'user';
$user_role    = USER_ROLES[$username] ?? 'User';
$user_initial = strtoupper(substr($username, 0, 2));
$current_file = basename($_SERVER['PHP_SELF']);

function nav_class(string $file, string $current): string {
    return $file === $current ? 'nav-item active' : 'nav-item';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Umbrella ChemTech — Metode SAW</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>

<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <!-- Logo SVG mini -->
        <svg width="34" height="34" viewBox="0 0 60 60" fill="none">
            <!-- Hexagon background — warna lebih terang agar kelihatan -->
            <polygon points="30,3 55,17 55,43 30,57 5,43 5,17"
                     fill="#2d1f4e" stroke="#9b59d8" stroke-width="1.8"/>
            <!-- Umbrella — merah cerah -->
            <path d="M30 15 Q30 11 30 11 Q16 13 16 27 Q20 23 26 25 Q30 21 30 27 Q30 21 34 25 Q40 23 44 27 Q44 13 30 11 Z"
                  fill="#c0392b"/>
            <!-- Segmen putih kiri -->
            <path d="M30 15 Q27 21 27 25 Q30 21 30 27 Z" fill="rgba(255,255,255,0.7)"/>
            <!-- Segmen putih kanan -->
            <path d="M30 15 Q33 21 33 25 Q30 21 30 27 Z" fill="rgba(255,255,255,0.7)"/>
            <!-- Pegangan payung -->
            <path d="M30 27 L30 38 Q31 40 30 40 Q28 40 29 38 Z"
                  fill="#e74c3c" stroke="#e74c3c" stroke-width="0.8"/>
            <!-- Flask neck -->
            <rect x="37" y="29" width="6" height="2.5" rx="1.2" fill="#e2e8ff"/>
            <!-- Flask body -->
            <path d="M37 31.5 L35 41 Q35 44.5 40 44.5 Q45 44.5 45 41 L43 31.5 Z"
                  fill="none" stroke="#e2e8ff" stroke-width="1.4"/>
            <!-- Liquid in flask -->
            <path d="M35.8 40.5 Q40 43.5 44.2 40.5 L45 41 Q45 44.5 40 44.5 Q35 44.5 35 41 Z"
                  fill="#c0392b" opacity="0.95"/>
            <!-- Bubble 1 -->
            <circle cx="38" cy="38" r="1.2" fill="white" opacity="0.55"/>
            <!-- Bubble 2 -->
            <circle cx="41" cy="36.5" r="0.9" fill="white" opacity="0.45"/>
        </svg>
        <div>
            <div class="sidebar-brand-text">Umbrella ChemTech</div>
            <div class="sidebar-brand-sub">Metode SAW</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>
        <a href="dashboard.php" class="<?= nav_class('dashboard.php', $current_file) ?>">
            <span class="nav-icon">🏠</span> Dashboard
        </a>

        <div class="nav-section-label" style="margin-top:18px;">Proses SAW</div>
        <a href="kriteria.php" class="<?= nav_class('kriteria.php', $current_file) ?>">
            <span class="nav-icon">⚙️</span> Kriteria
            <span class="nav-badge" style="background:<?= $current_step >= 1 ? '#8b0000' : '#3a4a62' ?>;">1</span>
        </a>
        <a href="<?= $current_step >= 2 ? 'kandidat.php' : '#' ?>"
           class="<?= nav_class('kandidat.php', $current_file) ?>"
           <?= $current_step < 2 ? 'style="opacity:.4;pointer-events:none;"' : '' ?>>
            <span class="nav-icon">👥</span> Kandidat
            <?php if ($current_step >= 2): ?>
            <span class="nav-badge">2</span>
            <?php endif; ?>
        </a>
        <a href="<?= $current_step >= 3 ? 'hasil.php' : '#' ?>"
           class="<?= nav_class('hasil.php', $current_file) ?>"
           <?= $current_step < 3 ? 'style="opacity:.4;pointer-events:none;"' : '' ?>>
            <span class="nav-icon">📊</span> Hasil
            <?php if ($current_step >= 3): ?>
            <span class="nav-badge">3</span>
            <?php endif; ?>
        </a>

        <div class="nav-section-label" style="margin-top:18px;">Sistem</div>
        <a href="logout.php" class="nav-item" style="color:#f87171;">
            <span class="nav-icon">🚪</span> Logout
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="sidebar-user-avatar"><?= $user_initial ?></div>
            <div>
                <div class="sidebar-user-name"><?= htmlspecialchars($username) ?></div>
                <div class="sidebar-user-role"><?= htmlspecialchars($user_role) ?></div>
            </div>
        </div>
    </div>
</aside>

<!-- HEADER -->
<header class="header">
    <div class="header-left">
        <?php
        $titles = [
            'dashboard.php' => ['Dashboard', 'Selamat datang di Sistem Pendukung Keputusan'],
            'kriteria.php'     => ['Kriteria & Bobot', 'Tentukan kriteria dan bobot penilaian'],
            'kandidat.php'     => ['Step 2 — Data Kandidat', 'Input nilai kandidat per kriteria'],
            'hasil.php'     => ['Hasil & Ranking', 'Hasil perhitungan dan ranking akhir SAW'],
        ];
        $t = $titles[$current_file] ?? ['SPK SAW', ''];
        ?>
        <div>
            <div class="header-title"><?= $t[0] ?></div>
            <div class="breadcrumb">
                <a href="dashboard.php">Dashboard</a>
                <span>›</span>
                <span><?= $t[0] ?></span>
            </div>
        </div>
    </div>
    <div class="header-right">
        <div style="text-align:right;">
            <div class="header-username"><?= htmlspecialchars(ucfirst($username)) ?></div>
            <div class="header-role"><?= htmlspecialchars($user_role) ?></div>
        </div>
        <a href="logout.php" class="btn-logout">🚪 Logout</a>
    </div>
</header>

<!-- MAIN CONTENT -->
<main class="main">
