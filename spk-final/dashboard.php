<?php
// ─────────────────────────────────────────────
// dashboard.php — Halaman Utama Dashboard
// ─────────────────────────────────────────────
require_once 'app/auth.php';
$_SESSION['step'] = max($_SESSION['step'] ?? 1, 1);

$n_kriteria = count($_SESSION['kriteria'] ?? []);
$n_kandidat = count($_SESSION['kandidat'] ?? []);
$username   = $_SESSION['username'] ?? 'user';
$user_role  = USER_ROLES[$username] ?? 'User';

require_once 'app/header.php';
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-title">Dashboard</div>
    <div class="page-subtitle">
        Selamat datang, <strong><?= htmlspecialchars(ucfirst($username)) ?></strong>
        (<?= htmlspecialchars($user_role) ?>) — Sistem Pendukung Keputusan Seleksi Karyawan
    </div>
</div>

<!-- STATS MINI -->
<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-card">
        <div class="stat-icon cyan">⚙️</div>
        <div>
            <div class="stat-val"><?= $n_kriteria ?></div>
            <div class="stat-lbl">Kriteria Aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">👥</div>
        <div>
            <div class="stat-val"><?= $n_kandidat ?></div>
            <div class="stat-lbl">Kandidat</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">📊</div>
        <div>
            <div class="stat-val">SAW</div>
            <div class="stat-lbl">Metode Analisis</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">🏆</div>
        <div>
            <div class="stat-val"><?= $_SESSION['step'] >= 3 ? '1' : '—' ?></div>
            <div class="stat-lbl">Kandidat Terpilih</div>
        </div>
    </div>
</div>

<!-- MENU CARDS -->
<div style="font-size:13px;font-weight:700;color:#6b7a8d;margin-bottom:12px;
            text-transform:uppercase;letter-spacing:.06em;">
    Menu Proses
</div>
<div class="menu-grid">
    <a href="kriteria.php" class="menu-card cyan">
        <div class="menu-card-text">
            <div class="menu-card-title">Data Kriteria</div>
            <div class="menu-card-sub">Kelola kriteria dan bobot penilaian</div>
        </div>
        <div class="menu-card-icon">⚙️</div>
    </a>
    <a href="kandidat.php" class="menu-card green"
       <?= $_SESSION['step'] < 2 ? 'style="opacity:.6;pointer-events:none;"' : '' ?>>
        <div class="menu-card-text">
            <div class="menu-card-title">Data Kandidat</div>
            <div class="menu-card-sub">Input nilai kandidat per kriteria</div>
        </div>
        <div class="menu-card-icon">👥</div>
    </a>
    <a href="hasil.php" class="menu-card orange"
       <?= $_SESSION['step'] < 3 ? 'style="opacity:.6;pointer-events:none;"' : '' ?>>
        <div class="menu-card-text">
            <div class="menu-card-title">Hasil Analisa</div>
            <div class="menu-card-sub">Ranking dan hasil perhitungan SAW</div>
        </div>
        <div class="menu-card-icon">📊</div>
    </a>
    <a href="kriteria.php" class="menu-card red"
       onclick="return confirm('Reset semua data ke default?') ? (window.location='?reset=1') && false : false">
        <div class="menu-card-text">
            <div class="menu-card-title">Reset Data</div>
            <div class="menu-card-sub">Mulai dari data default bawaan sistem</div>
        </div>
        <div class="menu-card-icon">🔄</div>
    </a>
</div>

<!-- INFO METODE SAW -->
<div class="card" style="margin-top:8px;">
    <div class="card-header">
        <div>
            <div class="card-title">Tentang Metode SAW</div>
            <div class="card-subtitle">Simple Additive Weighting — alur proses perhitungan</div>
        </div>
    </div>
    <div class="info-steps">
        <div class="info-step">
            <div class="info-step-num">1</div>
            <div>
                <div class="info-step-title">Identifikasi Kriteria</div>
                <div class="info-step-desc">Tentukan kriteria relevan beserta bobot dan jenisnya (Benefit / Cost)</div>
            </div>
        </div>
        <div class="info-step">
            <div class="info-step-num">2</div>
            <div>
                <div class="info-step-title">Input Data Kandidat</div>
                <div class="info-step-desc">Masukkan nilai setiap kandidat untuk masing-masing kriteria</div>
            </div>
        </div>
        <div class="info-step">
            <div class="info-step-num">3</div>
            <div>
                <div class="info-step-title">Normalisasi Matriks</div>
                <div class="info-step-desc">Benefit: r = x ÷ max(x) &nbsp;|&nbsp; Cost: r = min(x) ÷ x</div>
            </div>
        </div>
        <div class="info-step">
            <div class="info-step-num">4</div>
            <div>
                <div class="info-step-title">Nilai Akhir (V)</div>
                <div class="info-step-desc">V = Σ (bobot × r) — nilai tertinggi adalah alternatif terbaik</div>
            </div>
        </div>
    </div>
</div>

<!-- MULAI PROSES -->
<div style="margin-top:20px;">
    <a href="kriteria.php" class="btn btn-primary" style="font-size:14px;padding:11px 24px;">
        ▶ Mulai Proses SAW
    </a>
    <?php if ($_SESSION['step'] >= 3): ?>
    <a href="hasil.php" class="btn btn-success" style="margin-left:10px;font-size:14px;padding:11px 24px;">
        📊 Lihat Hasil Terakhir
    </a>
    <?php endif; ?>
</div>

<?php require_once 'app/footer.php'; ?>
