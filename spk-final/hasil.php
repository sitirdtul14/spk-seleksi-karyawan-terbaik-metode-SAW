<?php
// ─────────────────────────────────────────────
// hasil.php — Hasil & Ranking SAW
// ─────────────────────────────────────────────
require_once 'app/auth.php';
require_once 'app/saw.php';
$_SESSION['step'] = max($_SESSION['step'] ?? 1, 3);

$kriteria = $_SESSION['kriteria'];
$kandidat = $_SESSION['kandidat'];
$n_krit   = count($kriteria);
$n_kand   = count($kandidat);

// ── AKSI POST ─────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['action'] ?? '') === 'kembali') {
        header('Location: kandidat.php'); exit;
    }
    if (($_POST['action'] ?? '') === 'ulang') {
        $_SESSION['kriteria'] = default_kriteria();
        $_SESSION['kandidat'] = default_kandidat();
        $_SESSION['step']     = 1;
        header('Location: kriteria.php'); exit;
    }
}

// ── HITUNG SAW ────────────────────────────────────────────────
$hasil   = hitung_saw($kriteria, $kandidat);
$X       = $hasil['X'];
$R       = $hasil['R'];
$W       = $hasil['W'];
$V       = $hasil['V'];
$ranked  = $hasil['ranked'];

$winner   = $ranked[0];
$rank_map = [];
foreach ($ranked as $ri => $r) {
    $rank_map[$r['idx']] = $ri + 1;
}

$medals    = ['🥇', '🥈', '🥉'];
$cls       = ['gold', 'silver', 'bronze'];

require_once 'app/header.php';
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-title">Hasil &amp; Ranking SAW</div>
    <div class="page-subtitle">Hasil perhitungan Simple Additive Weighting — <?= $n_kand ?> kandidat, <?= $n_krit ?> kriteria</div>
</div>

<!-- STEP PROGRESS -->
<div class="step-progress">
    <div class="step-item done">
        <div class="step-dot">✓</div>
        <div class="step-info">
            <div class="step-label">Selesai</div>
            <div class="step-name">Kriteria</div>
        </div>
    </div>
    <div class="step-item done">
        <div class="step-dot">✓</div>
        <div class="step-info">
            <div class="step-label">Selesai</div>
            <div class="step-name">Kandidat</div>
        </div>
    </div>
    <div class="step-item current">
        <div class="step-dot">3</div>
        <div class="step-info">
            <div class="step-label">Hasil</div>
            <div class="step-name">Hasil SAW</div>
        </div>
    </div>
</div>

<!-- METRIK RINGKAS -->
<div class="metric-mini-row">
    <div class="metric-mini">
        <div class="metric-mini-val"><?= $n_krit ?></div>
        <div class="metric-mini-lbl">Jumlah Kriteria</div>
    </div>
    <div class="metric-mini">
        <div class="metric-mini-val"><?= $n_kand ?></div>
        <div class="metric-mini-lbl">Jumlah Kandidat</div>
    </div>
    <div class="metric-mini">
        <div class="metric-mini-val" style="color:var(--green);"><?= number_format($winner['skor'], 4) ?></div>
        <div class="metric-mini-lbl">Skor Tertinggi</div>
    </div>
    <div class="metric-mini">
        <div class="metric-mini-val" style="color:var(--text-sub);"><?= number_format($ranked[$n_kand-1]['skor'], 4) ?></div>
        <div class="metric-mini-lbl">Skor Terendah</div>
    </div>
</div>

<!-- WINNER BANNER -->
<div class="winner-banner" style="margin-bottom:24px;">
    <div class="winner-trophy">🏆</div>
    <div class="winner-info">
        <div class="winner-name"><?= htmlspecialchars($winner['nama']) ?></div>
        <div class="winner-desc">
            Meraih nilai SAW tertinggi dari <strong><?= $n_kand ?> kandidat</strong>
            berdasarkan <strong><?= $n_krit ?> kriteria</strong>
        </div>
        <span class="winner-score"><?= number_format($winner['skor'], 4) ?></span>
    </div>
</div>

<!-- RANKING CARDS -->
<div style="font-size:12px;font-weight:700;color:var(--text-sub);margin-bottom:12px;
            text-transform:uppercase;letter-spacing:.06em;">
    🏅 Ranking Semua Kandidat
</div>
<div class="rank-grid">
<?php
$max_v = $ranked[0]['skor'];
foreach ($ranked as $ri => $r):
    $med      = $medals[$ri] ?? '🎖️';
    $card_cls = $cls[$ri]    ?? '';
    $pct      = $max_v > 0 ? round(($r['skor'] / $max_v) * 100) : 0;
?>
<div class="rank-card <?= $card_cls ?>">
    <span class="rc-medal"><?= $med ?></span>
    <div class="rc-pos">Ranking #<?= $ri + 1 ?></div>
    <div class="rc-name"><?= htmlspecialchars($r['nama']) ?></div>
    <span class="rc-score"><?= number_format($r['skor'], 4) ?></span>
    <div style="font-size:10px;color:var(--text-muted);margin-bottom:6px;">Nilai Akhir SAW</div>
    <div class="rc-bar-bg">
        <div class="rc-bar-fill" style="width:<?= $pct ?>%"></div>
    </div>
</div>
<?php endforeach; ?>
</div>

<!-- DETAIL PERHITUNGAN -->
<details class="accordion">
    <summary>📊 Detail Perhitungan SAW — Klik untuk expand</summary>
    <div class="accordion-body">

        <div class="formula-box">
            <strong>Formula SAW:</strong>
            &nbsp; Benefit: r<sub>ij</sub> = x<sub>ij</sub> ÷ max(x<sub>ij</sub>)
            &nbsp;|&nbsp; Cost: r<sub>ij</sub> = min(x<sub>ij</sub>) ÷ x<sub>ij</sub>
            &nbsp;|&nbsp; Nilai Akhir: V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>)
        </div>

        <!-- ① Matriks Keputusan X -->
        <div class="detail-section-title">① Matriks Keputusan (X) — Nilai Asli</div>
        <div class="table-wrap" style="margin-bottom:20px;">
            <table class="dt">
                <thead>
                    <tr>
                        <th>Kandidat</th>
                        <?php foreach ($kriteria as $j => $k): ?>
                        <th class="td-center">
                            C<?= $j+1 ?>
                            <span style="font-size:9px;font-weight:400;color:var(--text-muted);display:block;">
                                <?= $k['jenis'][0] ?>
                            </span>
                        </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kandidat as $i => $kand): ?>
                    <tr>
                        <td class="td-bold"><?= htmlspecialchars($kand['nama']) ?></td>
                        <?php for ($j = 0; $j < $n_krit; $j++): ?>
                        <td class="td-center td-mono"><?= number_format($X[$i][$j], 1) ?></td>
                        <?php endfor; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- ② Matriks Normalisasi R -->
        <div class="detail-section-title">② Matriks Normalisasi (R)</div>
        <div class="table-wrap" style="margin-bottom:20px;">
            <table class="dt">
                <thead>
                    <tr>
                        <th>Kandidat</th>
                        <?php foreach ($kriteria as $j => $k): ?>
                        <th class="td-center">
                            C<?= $j+1 ?>
                            <span style="font-size:9px;font-weight:400;color:var(--text-muted);display:block;">
                                <?= $k['jenis'][0] ?>
                            </span>
                        </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kandidat as $i => $kand): ?>
                    <tr>
                        <td class="td-bold"><?= htmlspecialchars($kand['nama']) ?></td>
                        <?php for ($j = 0; $j < $n_krit; $j++): ?>
                        <td class="td-center td-mono"><?= number_format($R[$i][$j], 4) ?></td>
                        <?php endfor; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- ③ Nilai Terbobot dan Ranking -->
        <div class="detail-section-title">③ Nilai Terbobot (W) &amp; Ranking Akhir</div>
        <div class="table-wrap" style="margin-bottom:20px;">
            <table class="dt">
                <thead>
                    <tr>
                        <th>Kandidat</th>
                        <?php foreach ($kriteria as $j => $k): ?>
                        <th class="td-center">
                            C<?= $j+1 ?> × <?= number_format($k['bobot'], 2) ?>
                        </th>
                        <?php endforeach; ?>
                        <th class="td-center">V (Nilai Akhir)</th>
                        <th class="td-center">Ranking</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kandidat as $i => $kand): ?>
                    <tr>
                        <td class="td-bold"><?= htmlspecialchars($kand['nama']) ?></td>
                        <?php for ($j = 0; $j < $n_krit; $j++): ?>
                        <td class="td-center td-mono"><?= number_format($W[$i][$j], 4) ?></td>
                        <?php endfor; ?>
                        <td class="td-center td-blue td-bold td-mono"><?= number_format($V[$i], 4) ?></td>
                        <td class="td-center">
                            <span class="rank-badge <?= $rank_map[$i] <= 3 ? 'r'.$rank_map[$i] : '' ?>">
                                #<?= $rank_map[$i] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Ringkasan Ranking -->
        <div class="detail-section-title">📋 Ringkasan Ranking Akhir</div>
        <div class="table-wrap">
            <table class="dt">
                <thead>
                    <tr>
                        <th style="width:80px;">Ranking</th>
                        <th>Nama Kandidat</th>
                        <th class="td-center">Nilai SAW</th>
                        <th class="td-center">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranked as $ri => $r): ?>
                    <tr>
                        <td>
                            <span class="rank-badge <?= $ri < 3 ? 'r'.($ri+1) : '' ?>">
                                #<?= $ri + 1 ?>
                            </span>
                        </td>
                        <td class="td-bold <?= $ri === 0 ? 'td-winner' : '' ?>">
                            <?= $ri === 0 ? '🏆 ' : '' ?><?= htmlspecialchars($r['nama']) ?>
                        </td>
                        <td class="td-center td-mono" style="color:<?= $ri===0?'var(--orange)':'var(--blue)' ?>;font-weight:700;">
                            <?= number_format($r['skor'], 4) ?>
                        </td>
                        <td class="td-center">
                            <?php $pct = $max_v > 0 ? round(($r['skor'] / $max_v) * 100, 1) : 0; ?>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="flex:1;height:6px;background:#f0f2f5;border-radius:3px;overflow:hidden;">
                                    <div style="height:100%;width:<?= $pct ?>%;background:<?= $ri===0?'var(--orange)':'var(--blue)' ?>;border-radius:3px;"></div>
                                </div>
                                <span style="font-size:11px;color:var(--text-sub);min-width:36px;text-align:right;"><?= $pct ?>%</span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</details>

<!-- TOMBOL AKSI -->
<form method="POST">
    <div class="btn-group">
        <button type="submit" name="action" value="kembali" class="btn btn-secondary">
            ← Kembali ke Data Kandidat
        </button>
        <button type="submit" name="action" value="ulang" class="btn btn-secondary"
                onclick="return confirm('Reset semua data ke default? Semua perubahan akan hilang.')">
            🔄 Mulai Ulang
        </button>
        <a href="dashboard.php" class="btn btn-primary">
            🏠 Kembali ke Dashboard
        </a>
        <a href="cetak.php" target="_blank"
           style="display:inline-flex;align-items:center;gap:8px;padding:9px 20px;
                  background:linear-gradient(135deg,#8b0000,#c0392b);color:#fff;
                  border-radius:6px;font-size:13px;font-weight:700;text-decoration:none;
                  box-shadow:0 4px 14px rgba(139,0,0,.35);transition:all .15s;"
           onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 20px rgba(139,0,0,.5)'"
           onmouseout="this.style.transform='';this.style.boxShadow='0 4px 14px rgba(139,0,0,.35)'">
            ⬇ Download PDF
        </a>
    </div>
</form>

<?php require_once 'app/footer.php'; ?>
