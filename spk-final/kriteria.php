<?php
// ─────────────────────────────────────────────
// kriteria.php — Input Kriteria & Bobot
// ─────────────────────────────────────────────
require_once 'app/auth.php';
$_SESSION['step'] = 1;

$kriteria = &$_SESSION['kriteria'];
$error    = '';

// ── TAMBAH KRITERIA ──────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'tambah') {
    if (count($kriteria) < 8) {
        $kriteria[] = [
            'nama'  => 'Kriteria ' . (count($kriteria) + 1),
            'bobot' => 0.00,
            'jenis' => 'Benefit',
        ];
        foreach ($_SESSION['kandidat'] as &$k) {
            $k['nilai'][] = 0;
        }
        unset($k);
    }
}

// ── HAPUS KRITERIA ────────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'hapus') {
    $idx = (int)($_POST['idx'] ?? -1);
    if (count($kriteria) > 1 && isset($kriteria[$idx])) {
        array_splice($kriteria, $idx, 1);
        foreach ($_SESSION['kandidat'] as &$k) {
            array_splice($k['nilai'], $idx, 1);
        }
        unset($k);
        $kriteria = array_values($kriteria);
    }
}

// ── UPDATE DATA FORM ──────────────────────────────────────────
$update_actions = ['tambah', 'hapus', 'lanjut', 'update'];
if (isset($_POST['action']) && in_array($_POST['action'], $update_actions)) {
    $names  = $_POST['nama']  ?? [];
    $bobots = $_POST['bobot'] ?? [];
    $jeniss = $_POST['jenis'] ?? [];
    foreach ($kriteria as $i => &$k) {
        $k['nama']  = trim($names[$i]  ?? $k['nama']);
        $k['bobot'] = (float)($bobots[$i] ?? 0);
        $k['jenis'] = in_array($jeniss[$i] ?? '', ['Benefit', 'Cost'])
                      ? $jeniss[$i] : 'Benefit';
    }
    unset($k);
}

// ── SIMPAN & LANJUT ───────────────────────────────────────────
if (isset($_POST['action']) && $_POST['action'] === 'lanjut') {
    $total = round(array_sum(array_column($kriteria, 'bobot')), 10);
    if (abs($total - 1.0) > 0.001) {
        $error = 'Total bobot harus 1.00! Saat ini: ' . number_format($total, 2);
    } elseif (in_array('', array_map(fn($k) => trim($k['nama']), $kriteria))) {
        $error = 'Nama kriteria tidak boleh kosong!';
    } else {
        $_SESSION['step'] = 2;
        header('Location: kandidat.php'); exit;
    }
}

$total = round(array_sum(array_column($kriteria, 'bobot')), 10);
$ok    = abs($total - 1.0) < 0.001;

require_once 'app/header.php';
?>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-title">Kriteria &amp; Bobot</div>
    <div class="page-subtitle">Definisikan kriteria penilaian, atur bobot (total harus = 1.00), dan jenis kriteria</div>
</div>

<!-- STEP PROGRESS -->
<div class="step-progress">
    <div class="step-item current">
        <div class="step-dot">1</div>
        <div class="step-info">
            <div class="step-label">Kriteria</div>
            <div class="step-name">Kriteria</div>
        </div>
    </div>
    <div class="step-item">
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

<!-- FORM KRITERIA -->
<div class="card">
    <div class="card-header">
        <div>
            <div class="card-title">Daftar Kriteria</div>
            <div class="card-subtitle">Maksimal 8 kriteria. Isi nama, bobot (desimal), dan jenis kriteria.</div>
        </div>
        <div class="badge badge-blue"><?= count($kriteria) ?> kriteria</div>
    </div>

    <form method="POST">
    <input type="hidden" name="action" id="form_action" value="update">

    <!-- Header kolom -->
    <div style="display:grid;grid-template-columns:40px 3fr 0.5fr 1.4fr 1.8fr 80px;
                gap:10px;padding:0 4px 10px;border-bottom:1.5px solid var(--border);margin-bottom:12px;">
        <span style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;">#</span>
        <span style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;">Nama Kriteria</span>
        <span style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;text-align:center;">Kode</span>
        <span style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;">Bobot (0–1)</span>
        <span style="font-size:10px;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;">Jenis</span>
        <span></span>
    </div>

    <!-- Baris kriteria -->
    <?php foreach ($kriteria as $i => $k): ?>
    <div style="display:grid;grid-template-columns:40px 3fr 0.5fr 1.4fr 1.8fr 80px;
                gap:10px;align-items:center;margin-bottom:10px;padding:0 4px;">

        <div style="font-size:12px;font-weight:600;color:var(--text-muted);text-align:center;">
            <?= $i + 1 ?>
        </div>

        <input type="text" name="nama[<?= $i ?>]"
               value="<?= htmlspecialchars($k['nama']) ?>"
               placeholder="Nama kriteria…" required>

        <div style="font-size:13px;font-weight:700;color:var(--blue);
                    font-family:'DM Mono',monospace;text-align:center;padding-top:4px;">
            C<?= $i + 1 ?>
        </div>

        <input type="number" name="bobot[<?= $i ?>]"
               value="<?= number_format($k['bobot'], 2) ?>"
               step="0.01" min="0" max="1" placeholder="0.00" required>

        <select name="jenis[<?= $i ?>]">
            <option value="Benefit" <?= $k['jenis'] === 'Benefit' ? 'selected' : '' ?>>
                ↑ Benefit (lebih tinggi lebih baik)
            </option>
            <option value="Cost" <?= $k['jenis'] === 'Cost' ? 'selected' : '' ?>>
                ↓ Cost (lebih rendah lebih baik)
            </option>
        </select>

        <?php if (count($kriteria) > 1): ?>
        <button type="submit"
                onclick="document.getElementById('hidx<?= $i ?>').value='<?= $i ?>';
                         document.getElementById('form_action').value='hapus';"
                class="btn btn-danger btn-sm" style="width:100%;justify-content:center;">
            Hapus
        </button>
        <input type="hidden" id="hidx<?= $i ?>" name="idx" value="<?= $i ?>">
        <?php else: ?>
        <div></div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>

    <!-- Indikator total bobot -->
    <div class="bobot-status" style="margin-top:16px;">
        <span class="bobot-label">Total bobot semua kriteria:</span>
        <span class="bobot-val <?= $ok ? 'ok' : 'err' ?>">
            <?= number_format($total, 2) ?>
            <?= $ok ? ' ✓ Valid' : ' ✗ Harus = 1.00' ?>
        </span>
    </div>

    <!-- Tombol aksi -->
    <div class="btn-group">
        <a href="dashboard.php" class="btn btn-secondary">← Dashboard</a>
        <button type="submit" name="action" value="tambah" class="btn btn-secondary"
                onclick="document.getElementById('form_action').value='tambah'">
            + Tambah Kriteria
        </button>
        <button type="submit" name="action" value="lanjut" class="btn btn-primary"
                onclick="document.getElementById('form_action').value='lanjut'">
            Lanjut ke Data Kandidat →
        </button>
    </div>

    </form>
</div>

<!-- INFO LEGENDA -->
<div class="card" style="margin-top:16px;">
    <div class="card-header">
        <div class="card-title">Panduan Pengisian</div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:13px;">
        <div>
            <span class="badge badge-benefit" style="margin-bottom:8px;display:inline-flex;">↑ Benefit</span>
            <p style="color:var(--text-sub);">Semakin <strong>tinggi</strong> nilainya, semakin baik untuk kandidat. Contoh: nilai tes, pengalaman kerja, nilai wawancara.</p>
        </div>
        <div>
            <span class="badge badge-cost" style="margin-bottom:8px;display:inline-flex;">↓ Cost</span>
            <p style="color:var(--text-sub);">Semakin <strong>rendah</strong> nilainya, semakin baik untuk kandidat. Contoh: usia, jarak rumah, waktu tempuh.</p>
        </div>
    </div>
</div>
<script>
function updateBobotStatus() {
    // Ambil semua input bobot
    const inputs = document.querySelectorAll('input[name^="bobot"]');
    let total = 0;

    inputs.forEach(input => {
        total += parseFloat(input.value) || 0;
    });

    // Bulatkan supaya tidak ada floating point error
    total = Math.round(total * 1000) / 1000;

    // Update tampilan status
    const statusEl = document.querySelector('.bobot-val');
    if (!statusEl) return;

    const isOk = Math.abs(total - 1.0) < 0.001;

    statusEl.textContent = total.toFixed(2) + (isOk ? ' ✓ Valid' : ' ✗ Harus = 1.00');
    statusEl.className   = 'bobot-val ' + (isOk ? 'ok' : 'err');
}

// Pasang event listener ke semua input bobot yang sudah ada
document.querySelectorAll('input[name^="bobot"]').forEach(input => {
    input.addEventListener('input', updateBobotStatus);
});
</script>

<?php require_once 'app/footer.php'; ?>
