<?php
// ─────────────────────────────────────────────
// functions/saw.php — Kalkulasi Metode SAW
// Simple Additive Weighting
// ─────────────────────────────────────────────

function hitung_saw(array $kriteria, array $kandidat): array {
    $n_krit = count($kriteria);
    $n_kand = count($kandidat);

    // ① Buat matriks keputusan X
    $X = [];
    foreach ($kandidat as $i => $kand) {
        for ($j = 0; $j < $n_krit; $j++) {
            $X[$i][$j] = (float)($kand['nilai'][$j] ?? 0);
        }
    }

    // ② Hitung max/min per kolom kriteria
    $col_max = [];
    $col_min = [];
    for ($j = 0; $j < $n_krit; $j++) {
        $col = array_column($X, $j);
        $col_max[$j] = max($col);
        $col_min[$j] = min($col);
    }

    // ③ Normalisasi matriks R
    $R = [];
    for ($i = 0; $i < $n_kand; $i++) {
        for ($j = 0; $j < $n_krit; $j++) {
            $xij = $X[$i][$j];
            if ($kriteria[$j]['jenis'] === 'Benefit') {
                $R[$i][$j] = ($col_max[$j] != 0) ? ($xij / $col_max[$j]) : 0;
            } else {
                // Cost: min(x) / x
                $R[$i][$j] = ($xij != 0) ? ($col_min[$j] / $xij) : 0;
            }
        }
    }

    // ④ Hitung nilai terbobot W dan nilai akhir V
    $W = [];
    $V = [];
    for ($i = 0; $i < $n_kand; $i++) {
        $total = 0;
        for ($j = 0; $j < $n_krit; $j++) {
            $W[$i][$j] = $R[$i][$j] * $kriteria[$j]['bobot'];
            $total += $W[$i][$j];
        }
        $V[$i] = $total;
    }

    // ⑤ Buat ranking
    $ranked = [];
    foreach ($kandidat as $i => $kand) {
        $ranked[] = [
            'idx'  => $i,
            'nama' => $kand['nama'],
            'skor' => $V[$i],
        ];
    }
    usort($ranked, fn($a, $b) => $b['skor'] <=> $a['skor']);

    return [
        'X'       => $X,
        'R'       => $R,
        'W'       => $W,
        'V'       => $V,
        'ranked'  => $ranked,
        'col_max' => $col_max,
        'col_min' => $col_min,
    ];
}
