<?php
// ─────────────────────────────────────────────
// kandidat.php — Input Data Kandidat
// ─────────────────────────────────────────────
require_once 'app/auth.php';
$_SESSION['step'] = max($_SESSION['step'] ?? 1, 2);

$kriteria = $_SESSION['kriteria'];
$kandidat = &$_SESSION['kandidat'];
$n_krit   = count($kriteria);
$error    = '';

// ── TAMBAH KANDIDAT ──────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'tambah') {
    if (count($kandidat) < 10) {
        $kandidat[] = [
            'nama'  => 'Kandidat ' . (count($kandidat) + 1),
            'nilai' => array_fill(0, $n_krit, 0),
        ];
    }
}

// ── HAPUS KANDIDAT ────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'hapus') {
    $idx = (int)($_POST['idx'] ?? -1);
    if (count($kandidat) > 2 && isset($kandidat[$idx])) {
        array_splice($kandidat, $idx, 1);
        $kandidat = array_values($kandidat);
    }
}

// ── UPDATE DATA FORM ──────────────────────────────────────────
$update_actions = ['update', 'tambah', 'hapus', 'kembali', 'hitung'];
if (isset($_POST['action']) && in_array($_POST['action'], $update_actions)) {
    $namas  = $_POST['nama']  ?? [];
    $nilais = $_POST['nilai'] ?? [];
    foreach ($kandidat as $i => &$k) {
        if (isset($namas[$i]))  $k['nama'] = trim($namas[$i]);
        if (isset($nilais[$i])) {
            foreach ($nilais[$i] as $j => $v) {
                $k['nilai'][$j] = (float)$v;
            }
        }
    }
    unset($k);
}

// ── KEMBALI ───────────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'kembali') {
    header('Location: kriteria.php'); exit;
}

// ── HITUNG / LANJUT ───────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'hitung') {
    $empty = array_filter($kandidat, fn($k) => trim($k['nama']) === '');
    if (!empty($empty)) {
        $error = 'Nama kandidat tidak boleh kosong!';
    } else {
        $_SESSION['step'] = 3;
        header('Location: hasil.php'); exit;
    }
}

require_once 'app/header.php';
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-title">Data Kandidat</div>
    <div class="page-subtitle">Masukkan nama kandidat dan nilai masing-masing sesuai kriteria yang telah ditentukan</div>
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
    <div class="step-item current">
        <div class="step-dot">2</div>
        <div class="step-info">
            <div class="step-label">Kandidat</div>
            <div class="step-name">Kandidat</div>
        </div>
    </div>
    <div class="step-item">
        <div class="step-dot">3</div>
        <div class="step-info">
            <div class="step-label">Hasil</div>
            <div class="step-name">Hasil SAW</div>
        </div>
    </div>
</div>

<?php if ($error): ?>
<div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- INFO KRITERIA RINGKAS -->
<div class="card" style="margin-bottom:16px;">
    <div class="card-header">
        <div class="card-title">Ringkasan Kriteria Aktif</div>
        <a href="kriteria.php" class="btn btn-secondary btn-sm">✎ Edit Kriteria</a>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <?php foreach ($kriteria as $j => $k): ?>
        <div style="display:flex;align-items:center;gap:6px;
                    background:#f8fafc;border:1px solid var(--border);
                    border-radius:6px;padding:6px 12px;">
            <span style="font-size:12px;font-weight:700;color:var(--blue);
                         font-family:'DM Mono',monospace;">C<?= $j+1 ?></span>
            <span style="font-size:12px;color:var(--text-main);font-weight:600;">
                <?= htmlspecialchars($k['nama']) ?>
            </span>
            <span class="badge <?= $k['jenis'] === 'Benefit' ? 'badge-benefit' : 'badge-cost' ?>">
                <?= $k['jenis'] === 'Benefit' ? '↑' : '↓' ?> <?= number_format($k['bobot'], 2) ?>
            </span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- FORM KANDIDAT -->
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Tabel Nilai Kandidat</div>
            <div class="card-subtitle">Maksimal 10 kandidat. Isi nama dan nilai sesuai setiap kriteria.</div>
        </div>
        <div class="badge badge-blue"><?= count($kandidat) ?> kandidat</div>
    </div>

    <form method="POST">

    <!-- Tabel input data -->
    <div class="table-wrap">
        <table style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="background:#f8fafc;border-bottom:1.5px solid var(--border);
                               padding:10px 14px;font-size:10px;font-weight:700;
                               color:var(--text-sub);text-transform:uppercase;letter-spacing:.06em;
                               text-align:left;min-width:160px;">
                        Nama Kandidat
                    </th>
                    <?php foreach ($kriteria as $j => $k): ?>
                    <th style="background:#f8fafc;border-bottom:1.5px solid var(--border);
                               border-left:1px solid var(--border);padding:10px 10px;
                               font-size:10px;font-weight:700;color:var(--text-sub);
                               text-transform:uppercase;letter-spacing:.06em;text-align:center;
                               min-width:100px;">
                        <div style="color:var(--blue);font-family:'DM Mono',monospace;margin-bottom:2px;">
                            C<?= $j+1 ?>
                            <span class="<?= $k['jenis']==='Benefit'?'badge-benefit':'badge-cost' ?>"
                                  style="font-size:9px;padding:1px 4px;border-radius:3px;
                                         background:<?= $k['jenis']==='Benefit'?'#d1fae5':'#fee2e2' ?>;
                                         color:<?= $k['jenis']==='Benefit'?'#065f46':'#991b1b' ?>;">
                                <?= $k['jenis']==='Benefit'?'↑':'↓' ?>
                            </span>
                        </div>
                        <div style="font-size:9px;color:var(--text-muted);white-space:nowrap;overflow:hidden;
                                    text-overflow:ellipsis;max-width:90px;">
                            <?= htmlspecialchars(mb_substr($k['nama'], 0, 12)) ?><?= mb_strlen($k['nama'])>12?'…':'' ?>
                        </div>
                    </th>
                    <?php endforeach; ?>
                    <th style="background:#f8fafc;border-bottom:1.5px solid var(--border);
                               border-left:1px solid var(--border);padding:10px 10px;
                               width:70px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kandidat as $i => $kand): ?>
                <tr style="border-bottom:1px solid #f0f2f5;">
                    <td style="padding:8px 10px;">
                        <input type="text" name="nama[<?= $i ?>]"
                               value="<?= htmlspecialchars($kand['nama']) ?>"
                               placeholder="Nama kandidat…" required
                               style="min-width:140px;">
                    </td>
                    <?php for ($j = 0; $j < $n_krit; $j++): ?>
                    <td style="padding:8px 10px;border-left:1px solid #f0f2f5;">
                        <input type="number" name="nilai[<?= $i ?>][<?= $j ?>]"
                               value="<?= number_format((float)($kand['nilai'][$j] ?? 0), 0, '.', '') ?>"
                               step="0.01" min="0"
                               style="text-align:center;min-width:80px;">
                    </td>
                    <?php endfor; ?>
                    <td style="padding:8px 10px;border-left:1px solid #f0f2f5;">
                        <?php if (count($kandidat) > 2): ?>
                        <button type="submit" name="action" value="hapus"
                                onclick="document.getElementById('hapus_idx').value='<?= $i ?>'"
                                class="btn btn-danger btn-sm"
                                style="width:100%;justify-content:center;">
                            ✕
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <input type="hidden" id="hapus_idx" name="idx" value="">

    <!-- Tombol aksi -->
    <div class="btn-group">
        <button type="submit" name="action" value="kembali" class="btn btn-secondary">
            ← Kembali
        </button>
        <button type="submit" name="action" value="tambah" class="btn btn-secondary">
            + Tambah Kandidat
        </button>
        <button type="submit" name="action" value="hitung" class="btn btn-primary">
            ▶ Hitung SAW &amp; Lihat Hasil
        </button>
    </div>

    </form>
</div>

<?php require_once 'app/footer.php'; ?>
