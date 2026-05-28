<?php
// ─────────────────────────────────────────────
// cetak.php — Cetak / Download PDF Hasil SAW
// Menggunakan Print CSS + window.print()
// ─────────────────────────────────────────────
require_once 'app/auth.php';
require_once 'app/saw.php';

if (empty($_SESSION['kriteria']) || empty($_SESSION['kandidat'])) {
    header('Location: hasil.php'); exit;
}

$kriteria  = $_SESSION['kriteria'];
$kandidat  = $_SESSION['kandidat'];
$username  = $_SESSION['username'] ?? 'user';
$user_role = USER_ROLES[$username] ?? 'User';
$n_krit    = count($kriteria);
$n_kand    = count($kandidat);
$tgl_cetak = date('d F Y, H:i') . ' WIB';

$hasil   = hitung_saw($kriteria, $kandidat);
$X       = $hasil['X'];
$R       = $hasil['R'];
$W       = $hasil['W'];
$V       = $hasil['V'];
$ranked  = $hasil['ranked'];
$max_v   = $ranked[0]['skor'];

$winner   = $ranked[0];
$rank_map = [];
foreach ($ranked as $ri => $r) {
    $rank_map[$r['idx']] = $ri + 1;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil SAW — Umbrella ChemTech</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        /* ============================================
           BASE — untuk layar dan print
        ============================================ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --dark:    #0f1c35;
            --red:     #8b0000;
            --red-lt:  #c0392b;
            --purple:  #6d28d9;
            --gold:    #b45309;
            --blue:    #1d4ed8;
            --green:   #065f46;
            --gray:    #64748b;
            --border:  #cbd5e1;
            --bg-th:   #f1f5f9;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #e8ecf5;
            color: #1e293b;
            font-size: 13px;
            line-height: 1.5;
        }

        /* ── PRINT ACTION BAR (hanya di layar) ── */
        .print-bar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 56px;
            background: #0f1c35;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            z-index: 999;
            box-shadow: 0 2px 12px rgba(0,0,0,.3);
        }

        .print-bar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }

        .print-bar-left span { opacity: .6; font-weight: 400; }

        .print-bar-right {
            display: flex;
            gap: 10px;
        }

        .pb-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 20px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: none;
            transition: all .15s;
            text-decoration: none;
        }

        .pb-btn-back {
            background: rgba(255,255,255,.1);
            color: #fff;
            border: 1.5px solid rgba(255,255,255,.2);
        }

        .pb-btn-back:hover { background: rgba(255,255,255,.18); }

        .pb-btn-print {
            background: linear-gradient(135deg, #8b0000, #c0392b);
            color: #fff;
            box-shadow: 0 4px 14px rgba(139,0,0,.4);
        }

        .pb-btn-print:hover {
            box-shadow: 0 6px 20px rgba(139,0,0,.55);
            transform: translateY(-1px);
        }

        /* ── DOKUMEN WRAPPER ── */
        .doc-wrap {
            max-width: 860px;
            margin: 76px auto 40px;
            background: #fff;
            box-shadow: 0 4px 32px rgba(0,0,0,.12);
            border-radius: 4px;
        }

        /* ── KOP SURAT ── */
        .kop {
            padding: 28px 36px 24px;
            border-bottom: 3px solid var(--dark);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .kop-logo {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .kop-company {
            font-size: 20px;
            font-weight: 900;
            color: var(--dark);
            letter-spacing: -.01em;
            line-height: 1.1;
        }

        .kop-company span { color: var(--red); }

        .kop-tagline {
            font-size: 10px;
            color: var(--gray);
            letter-spacing: .12em;
            text-transform: uppercase;
            margin-top: 3px;
        }

        .kop-right {
            text-align: right;
        }

        .kop-doc-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--red);
            margin-bottom: 3px;
        }

        .kop-doc-sub {
            font-size: 12px;
            color: var(--dark);
            font-weight: 600;
        }

        .kop-date {
            font-size: 11px;
            color: var(--gray);
            margin-top: 3px;
        }

        /* Red bar di bawah kop */
        .kop-bar {
            height: 4px;
            background: linear-gradient(90deg, var(--red) 0%, #e74c3c 50%, #f39c12 100%);
        }

        /* ── KONTEN DOKUMEN ── */
        .doc-body {
            padding: 28px 36px;
        }

        /* ── SECTION TITLE ── */
        .sec-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--gray);
            padding-bottom: 8px;
            border-bottom: 1.5px solid var(--border);
            margin-bottom: 14px;
            margin-top: 28px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .sec-title:first-child { margin-top: 0; }

        .sec-title-num {
            width: 20px; height: 20px;
            background: var(--dark);
            color: #fff;
            border-radius: 50%;
            font-size: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            flex-shrink: 0;
        }

        /* ── INFO BOX PEMENANG ── */
        .winner-box {
            background: linear-gradient(135deg, #0f1c35 0%, #1a0a1e 100%);
            border-radius: 10px;
            padding: 22px 26px;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
            color: #fff;
        }

        .winner-trophy { font-size: 40px; flex-shrink: 0; }

        .winner-name-doc {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -.01em;
            margin-bottom: 4px;
        }

        .winner-desc-doc {
            font-size: 12px;
            opacity: .7;
            margin-bottom: 10px;
        }

        .winner-score-doc {
            display: inline-block;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.22);
            padding: 4px 14px;
            border-radius: 16px;
            font-family: 'DM Mono', monospace;
            font-size: 16px;
            font-weight: 700;
        }

        /* ── META INFO ── */
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 24px;
        }

        .meta-cell {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 12px 14px;
        }

        .meta-val {
            font-size: 20px;
            font-weight: 800;
            color: var(--dark);
            font-family: 'DM Mono', monospace;
            line-height: 1;
            margin-bottom: 4px;
        }

        .meta-lbl {
            font-size: 11px;
            color: var(--gray);
            font-weight: 500;
        }

        /* ── TABEL RANKING ── */
        .ranking-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
            font-size: 12.5px;
        }

        .ranking-table thead th {
            background: var(--dark);
            color: #fff;
            padding: 9px 12px;
            text-align: left;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        .ranking-table thead th:not(:last-child) {
            border-right: 1px solid rgba(255,255,255,.1);
        }

        .ranking-table tbody tr { border-bottom: 1px solid #f0f2f5; }
        .ranking-table tbody tr:nth-child(even) { background: #fafbfd; }
        .ranking-table tbody tr.tr-winner { background: #fffbeb; }

        .ranking-table tbody td {
            padding: 9px 12px;
            vertical-align: middle;
        }

        .ranking-table tbody td:not(:last-child) {
            border-right: 1px solid #f0f4f8;
        }

        .td-c  { text-align: center; }
        .td-b  { font-weight: 700; }
        .td-m  { font-family: 'DM Mono', monospace; }
        .td-w  { color: var(--gold); font-weight: 800; }
        .td-bl { color: var(--blue); font-weight: 700; }

        .rank-no {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px; height: 24px;
            border-radius: 50%;
            font-size: 11px;
            font-weight: 700;
            background: #e2e8f0;
            color: #475569;
        }

        .rank-no.r1 { background: #fde68a; color: #92400e; }
        .rank-no.r2 { background: #e2e8f0; color: #334155; }
        .rank-no.r3 { background: #fed7aa; color: #9a3412; }

        /* Bar persentase */
        .pct-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pct-bar {
            flex: 1;
            height: 6px;
            background: #e8ecf0;
            border-radius: 3px;
            overflow: hidden;
        }

        .pct-fill { height: 100%; border-radius: 3px; }
        .pct-lbl { font-size: 11px; color: var(--gray); min-width: 34px; text-align: right; }

        /* ── TABEL DETAIL KECIL ── */
        .dt {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
            margin-bottom: 6px;
        }

        .dt thead th {
            background: var(--bg-th);
            border-bottom: 1.5px solid var(--border);
            border-right: 1px solid var(--border);
            padding: 7px 10px;
            text-align: center;
            font-size: 10px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .dt thead th:first-child { text-align: left; }

        .dt tbody tr { border-bottom: 1px solid #f0f4f8; }
        .dt tbody tr:nth-child(even) { background: #fafbfd; }

        .dt tbody td {
            padding: 7px 10px;
            border-right: 1px solid #f0f4f8;
            text-align: center;
        }

        .dt tbody td:first-child { text-align: left; font-weight: 600; }

        /* ── FORMULA BOX ── */
        .formula-doc {
            background: #f0f9ff;
            border-left: 3px solid #0ea5e9;
            border-radius: 0 6px 6px 0;
            padding: 10px 14px;
            font-family: 'DM Mono', monospace;
            font-size: 11px;
            color: #0369a1;
            margin-bottom: 14px;
        }

        /* ── KRITERIA LIST ── */
        .kriteria-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 6px;
        }

        .krit-item {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 9px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .krit-code {
            font-family: 'DM Mono', monospace;
            font-size: 12px;
            font-weight: 700;
            color: var(--blue);
            flex-shrink: 0;
        }

        .krit-name { font-size: 11.5px; font-weight: 600; flex: 1; }

        .krit-meta {
            font-size: 10px;
            text-align: right;
        }

        .krit-bobot { font-weight: 700; color: var(--dark); }

        .badge-b { background: #d1fae5; color: #065f46; padding: 1px 5px; border-radius: 3px; font-size: 9px; font-weight: 700; }
        .badge-c { background: #fee2e2; color: #991b1b; padding: 1px 5px; border-radius: 3px; font-size: 9px; font-weight: 700; }

        /* ── FOOTER DOKUMEN ── */
        .doc-footer {
            margin-top: 32px;
            padding-top: 16px;
            border-top: 1.5px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 11px;
            color: var(--gray);
        }

        .ttd-box {
            text-align: center;
        }

        .ttd-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .ttd-line {
            width: 160px;
            height: 1px;
            background: var(--dark);
            margin: 48px auto 6px;
        }

        .ttd-name { font-weight: 700; color: var(--dark); }
        .ttd-role { font-size: 10px; color: var(--gray); }

        /* ============================================
           PRINT STYLES — override saat Ctrl+P / print
        ============================================ */
        @media print {
            @page {
                size: A4;
                margin: 15mm 15mm 15mm 15mm;
            }

            body {
                background: #fff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                font-size: 11px;
            }

            .print-bar { display: none !important; }

            .doc-wrap {
                max-width: 100%;
                margin: 0;
                box-shadow: none;
                border-radius: 0;
            }

            .winner-box {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .ranking-table thead {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            /* Paksa semua elemen tidak terpotong halaman */
            .meta-grid, .kriteria-grid, .winner-box { page-break-inside: avoid; }
            .sec-title { page-break-after: avoid; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }

            /* Paksa buka details accordion untuk print */
            details { display: block; }
            details[open] summary { display: none; }
        }
    </style>
</head>
<body>

<!-- ═══ ACTION BAR (hanya layar) ═══════════════════════ -->
<div class="print-bar">
    <div class="print-bar-left">
        📄 <strong>Preview Dokumen PDF</strong>
        <span>— Laporan Hasil SAW Umbrella ChemTech</span>
    </div>
    <div class="print-bar-right">
        <a href="hasil.php" class="pb-btn pb-btn-back">← Kembali</a>
        <button class="pb-btn pb-btn-print" onclick="window.print()">
            ⬇ Download / Cetak PDF
        </button>
    </div>
</div>

<!-- ═══ DOKUMEN ══════════════════════════════════════════ -->
<div class="doc-wrap">

    <!-- KOP SURAT -->
    <div class="kop">
        <div class="kop-logo">
            <!-- Logo SVG mini -->
            <svg width="48" height="48" viewBox="0 0 60 60" fill="none">
                <polygon points="30,3 55,17 55,43 30,57 5,43 5,17"
                         fill="#2d1f4e" stroke="#9b59d8" stroke-width="1.8"/>
                <path d="M30 15 Q30 11 30 11 Q16 13 16 27 Q20 23 26 25 Q30 21 30 27 Q30 21 34 25 Q40 23 44 27 Q44 13 30 11 Z"
                      fill="#c0392b"/>
                <path d="M30 15 Q27 21 27 25 Q30 21 30 27 Z" fill="rgba(255,255,255,0.7)"/>
                <path d="M30 15 Q33 21 33 25 Q30 21 30 27 Z" fill="rgba(255,255,255,0.7)"/>
                <path d="M30 27 L30 38 Q31 40 30 40 Q28 40 29 38 Z"
                      fill="#e74c3c" stroke="#e74c3c" stroke-width="0.8"/>
                <rect x="37" y="29" width="6" height="2.5" rx="1.2" fill="#e2e8ff"/>
                <path d="M37 31.5 L35 41 Q35 44.5 40 44.5 Q45 44.5 45 41 L43 31.5 Z"
                      fill="none" stroke="#e2e8ff" stroke-width="1.4"/>
                <path d="M35.8 40.5 Q40 43.5 44.2 40.5 L45 41 Q45 44.5 40 44.5 Q35 44.5 35 41 Z"
                      fill="#c0392b" opacity="0.95"/>
            </svg>

            <div>
                <div class="kop-company">Umbrella <span>Chem</span>Tech</div>
                <div class="kop-tagline">Chemicals · Lab Equipment · Innovation</div>
            </div>
        </div>

        <div class="kop-right">
            <div class="kop-doc-title">Laporan Resmi</div>
            <div class="kop-doc-sub">Hasil Seleksi Karyawan — Metode SAW</div>
            <div class="kop-date">Dicetak: <?= $tgl_cetak ?></div>
            <div class="kop-date">Oleh: <?= htmlspecialchars(ucfirst($username)) ?> (<?= htmlspecialchars($user_role) ?>)</div>
        </div>
    </div>
    <div class="kop-bar"></div>

    <!-- KONTEN -->
    <div class="doc-body">

        <!-- ① PEMENANG -->
        <div class="winner-box">
            <div class="winner-trophy">🏆</div>
            <div>
                <div style="font-size:11px;font-weight:600;opacity:.6;text-transform:uppercase;letter-spacing:.1em;margin-bottom:6px;">
                    Kandidat Terpilih
                </div>
                <div class="winner-name-doc"><?= htmlspecialchars($winner['nama']) ?></div>
                <div class="winner-desc-doc">
                    Meraih nilai SAW tertinggi dari <strong><?= $n_kand ?> kandidat</strong>
                    berdasarkan <strong><?= $n_krit ?> kriteria</strong>
                </div>
                <span class="winner-score-doc"><?= number_format($winner['skor'], 4) ?></span>
            </div>
        </div>

        <!-- ② STATISTIK RINGKAS -->
        <div class="meta-grid">
            <div class="meta-cell">
                <div class="meta-val"><?= $n_krit ?></div>
                <div class="meta-lbl">Jumlah Kriteria</div>
            </div>
            <div class="meta-cell">
                <div class="meta-val"><?= $n_kand ?></div>
                <div class="meta-lbl">Jumlah Kandidat</div>
            </div>
            <div class="meta-cell">
                <div class="meta-val" style="color:#065f46;"><?= number_format($winner['skor'], 4) ?></div>
                <div class="meta-lbl">Skor Tertinggi</div>
            </div>
            <div class="meta-cell">
                <div class="meta-val" style="color:#64748b;"><?= number_format($ranked[$n_kand-1]['skor'], 4) ?></div>
                <div class="meta-lbl">Skor Terendah</div>
            </div>
        </div>

        <!-- ③ DAFTAR KRITERIA -->
        <div class="sec-title">
            <span class="sec-title-num">1</span>
            Daftar Kriteria &amp; Bobot
        </div>
        <div class="kriteria-grid">
            <?php foreach ($kriteria as $j => $k): ?>
            <div class="krit-item">
                <div class="krit-code">C<?= $j+1 ?></div>
                <div class="krit-name"><?= htmlspecialchars($k['nama']) ?></div>
                <div class="krit-meta">
                    <div class="krit-bobot"><?= number_format($k['bobot'], 2) ?></div>
                    <div>
                        <?php if ($k['jenis'] === 'Benefit'): ?>
                        <span class="badge-b">↑ Benefit</span>
                        <?php else: ?>
                        <span class="badge-c">↓ Cost</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- ④ RANKING AKHIR -->
        <div class="sec-title" style="margin-top:24px;">
            <span class="sec-title-num">2</span>
            Ranking Akhir Kandidat
        </div>
        <table class="ranking-table">
            <thead>
                <tr>
                    <th style="width:60px;text-align:center;">Ranking</th>
                    <th>Nama Kandidat</th>
                    <th style="text-align:center;">Nilai SAW (V)</th>
                    <th style="width:180px;">Persentase</th>
                    <th style="text-align:center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ranked as $ri => $r): ?>
                <?php $pct = $max_v > 0 ? round(($r['skor'] / $max_v) * 100, 1) : 0; ?>
                <tr class="<?= $ri === 0 ? 'tr-winner' : '' ?>">
                    <td class="td-c">
                        <span class="rank-no <?= $ri < 3 ? 'r'.($ri+1) : '' ?>">
                            <?= $ri + 1 ?>
                        </span>
                    </td>
                    <td class="<?= $ri === 0 ? 'td-b td-w' : 'td-b' ?>">
                        <?= $ri === 0 ? '🏆 ' : '' ?><?= htmlspecialchars($r['nama']) ?>
                    </td>
                    <td class="td-c td-m <?= $ri === 0 ? 'td-w' : 'td-bl' ?>">
                        <?= number_format($r['skor'], 4) ?>
                    </td>
                    <td>
                        <div class="pct-wrap">
                            <div class="pct-bar">
                                <div class="pct-fill"
                                     style="width:<?= $pct ?>%;background:<?= $ri===0?'#b45309':'#1d4ed8' ?>">
                                </div>
                            </div>
                            <div class="pct-lbl"><?= $pct ?>%</div>
                        </div>
                    </td>
                    <td class="td-c">
                        <?php if ($ri === 0): ?>
                        <span style="background:#fef3c7;color:#92400e;padding:2px 8px;
                                     border-radius:10px;font-size:10px;font-weight:700;">
                            TERPILIH
                        </span>
                        <?php else: ?>
                        <span style="background:#f1f5f9;color:#64748b;padding:2px 8px;
                                     border-radius:10px;font-size:10px;">
                            Cadangan
                        </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- ⑤ DETAIL PERHITUNGAN -->
        <div class="sec-title" style="margin-top:28px;">
            <span class="sec-title-num">3</span>
            Detail Perhitungan SAW
        </div>

        <div class="formula-doc">
            Benefit: r<sub>ij</sub> = x<sub>ij</sub> ÷ max(x<sub>ij</sub>)
            &nbsp;&nbsp;|&nbsp;&nbsp;
            Cost: r<sub>ij</sub> = min(x<sub>ij</sub>) ÷ x<sub>ij</sub>
            &nbsp;&nbsp;|&nbsp;&nbsp;
            Nilai Akhir: V<sub>i</sub> = Σ (w<sub>j</sub> × r<sub>ij</sub>)
        </div>

        <!-- 3a. Matriks X -->
        <div style="font-size:11px;font-weight:700;color:#475569;margin-bottom:6px;">
            ① Matriks Keputusan (X) — Nilai Asli
        </div>
        <table class="dt" style="margin-bottom:16px;">
            <thead>
                <tr>
                    <th style="min-width:110px;">Kandidat</th>
                    <?php foreach ($kriteria as $j => $k): ?>
                    <th>C<?= $j+1 ?> <span style="font-weight:400;opacity:.7;">(<?= $k['jenis'][0] ?>)</span></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kandidat as $i => $kand): ?>
                <tr>
                    <td><?= htmlspecialchars($kand['nama']) ?></td>
                    <?php for ($j = 0; $j < $n_krit; $j++): ?>
                    <td style="font-family:'DM Mono',monospace;"><?= number_format($X[$i][$j], 1) ?></td>
                    <?php endfor; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- 3b. Matriks R -->
        <div style="font-size:11px;font-weight:700;color:#475569;margin-bottom:6px;">
            ② Matriks Normalisasi (R)
        </div>
        <table class="dt" style="margin-bottom:16px;">
            <thead>
                <tr>
                    <th style="min-width:110px;">Kandidat</th>
                    <?php foreach ($kriteria as $j => $k): ?>
                    <th>C<?= $j+1 ?> <span style="font-weight:400;opacity:.7;">(<?= $k['jenis'][0] ?>)</span></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kandidat as $i => $kand): ?>
                <tr>
                    <td><?= htmlspecialchars($kand['nama']) ?></td>
                    <?php for ($j = 0; $j < $n_krit; $j++): ?>
                    <td style="font-family:'DM Mono',monospace;"><?= number_format($R[$i][$j], 4) ?></td>
                    <?php endfor; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- 3c. Nilai Terbobot W + Ranking -->
        <div style="font-size:11px;font-weight:700;color:#475569;margin-bottom:6px;">
            ③ Nilai Terbobot (W) &amp; Nilai Akhir (V)
        </div>
        <table class="dt" style="margin-bottom:6px;">
            <thead>
                <tr>
                    <th style="min-width:110px;">Kandidat</th>
                    <?php foreach ($kriteria as $j => $k): ?>
                    <th>C<?= $j+1 ?>×<?= number_format($k['bobot'],2) ?></th>
                    <?php endforeach; ?>
                    <th style="color:#1d4ed8;">V</th>
                    <th>Rank</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kandidat as $i => $kand): ?>
                <tr>
                    <td><?= htmlspecialchars($kand['nama']) ?></td>
                    <?php for ($j = 0; $j < $n_krit; $j++): ?>
                    <td style="font-family:'DM Mono',monospace;"><?= number_format($W[$i][$j], 4) ?></td>
                    <?php endfor; ?>
                    <td style="font-family:'DM Mono',monospace;font-weight:700;color:#1d4ed8;">
                        <?= number_format($V[$i], 4) ?>
                    </td>
                    <td style="text-align:center;font-weight:700;">
                        #<?= $rank_map[$i] ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- FOOTER TANDA TANGAN -->
        <div class="doc-footer">
            <div>
                <div style="font-weight:600;color:#1e293b;margin-bottom:2px;">Umbrella ChemTech</div>
                <div>Dokumen ini digenerate secara otomatis oleh sistem SPK SAW</div>
                <div>Dicetak oleh: <?= htmlspecialchars(ucfirst($username)) ?> — <?= $tgl_cetak ?></div>
            </div>
            <div class="ttd-box">
                <div class="ttd-label">Mengetahui,</div>
                <div class="ttd-line"></div>
                <div class="ttd-name"><?= htmlspecialchars(ucfirst($username)) ?></div>
                <div class="ttd-role"><?= htmlspecialchars($user_role) ?></div>
            </div>
        </div>

    </div><!-- end doc-body -->
</div><!-- end doc-wrap -->

<script>
    // Auto open accordion untuk print (detail perhitungan)
    window.addEventListener('beforeprint', function() {
        document.querySelectorAll('details').forEach(d => d.open = true);
    });
</script>

</body>
</html>
