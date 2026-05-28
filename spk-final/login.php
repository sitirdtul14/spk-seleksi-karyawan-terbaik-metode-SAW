<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config.php';

if (!empty($_SESSION['logged_in'])) {
    header('Location: dashboard.php'); exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (isset(USERS[$user]) && USERS[$user] === $pass) {
        $_SESSION['logged_in']  = true;
        $_SESSION['username']   = $user;
        $_SESSION['kriteria']   = default_kriteria();
        $_SESSION['kandidat']   = default_kandidat();
        $_SESSION['step']       = 1;
        header('Location: dashboard.php'); exit;
    } else {
        $error = 'Username atau password salah. Silakan coba lagi.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SPK Umbrella ChemTech</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
</head>
<body class="login-body">

<div class="login-wrapper">

    <!-- KIRI: Form Login -->
    <div class="login-left">
        <div class="login-form-box">

            <div class="login-form-logo">
                <!-- SVG Logo Umbrella ChemTech -->
                <svg width="52" height="52" viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="26,4 48,18 48,42 26,48 4,42 4,18" fill="#1a1a2e" stroke="#8b0000" stroke-width="2"/>
                    <!-- Umbrella shape -->
                    <path d="M26 14 Q26 10 26 10 Q12 12 12 24 Q16 20 22 22 Q26 18 26 24 Q26 18 30 22 Q36 20 40 24 Q40 12 26 10 Z" fill="#8b0000"/>
                    <path d="M26 14 Q26 10 26 10 Q12 12 12 24 Q16 20 22 22 Q26 18 26 24 Q26 18 30 22 Q36 20 40 24 Q40 12 26 10 Z" fill="none" stroke="#fff" stroke-width="0.5" opacity="0.3"/>
                    <!-- Umbrella segments alternate white -->
                    <path d="M26 14 Q22 18 22 22 Q26 18 26 24 Z" fill="#ddd" opacity="0.7"/>
                    <path d="M26 14 Q30 18 30 22 Q26 18 26 24 Z" fill="#ddd" opacity="0.7"/>
                    <path d="M26 24 L26 34 Q27 36 26 36 Q24 36 25 34 Z" fill="#8b0000" stroke="#8b0000" stroke-width="0.5"/>
                    <!-- Flask -->
                    <rect x="33" y="28" width="5" height="2" rx="1" fill="#ddd" opacity="0.8"/>
                    <path d="M33 30 L31 38 Q31 40 35 40 Q39 40 39 38 L37 30 Z" fill="none" stroke="#ddd" stroke-width="1.2" opacity="0.8"/>
                    <ellipse cx="35" cy="38" rx="2.5" ry="1.5" fill="#8b0000" opacity="0.9"/>
                    <circle cx="33.5" cy="36" r="0.8" fill="#ddd" opacity="0.6"/>
                    <circle cx="35.5" cy="37.5" r="0.6" fill="#ddd" opacity="0.5"/>
                </svg>
            </div>

            <div class="login-form-title">Selamat Datang</div>
            <div class="login-form-sub">Masuk ke sistem analisis & seleksi karyawan terbaik</div>

            <?php if ($error): ?>
            <div class="login-alert-error">
                <span>⚠</span> <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <div class="login-field">
                    <label>Username</label>
                    <div class="login-input-wrap">
                        <span class="login-input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <input type="text" name="username"
                               placeholder="Masukkan username"
                               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                               required autofocus>
                    </div>
                </div>
                <div class="login-field">
                    <label>Password</label>
                    <div class="login-input-wrap">
                        <span class="login-input-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input type="password" name="password"
                               placeholder="Masukkan password"
                               required>
                    </div>
                </div>
                <button type="submit" class="login-btn">Login</button>
            </form>


        </div>
    </div>

    <!-- KANAN: Branding -->
    <div class="login-right">
        <div class="login-right-overlay"></div>
        <div class="login-right-content">

            <!-- Logo Besar SVG -->
            <div class="login-big-logo">
                <svg width="110" height="110" viewBox="0 0 110 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Hexagon -->
                    <polygon points="55,6 100,30 100,80 55,104 10,80 10,30" fill="rgba(139,0,0,0.15)" stroke="rgba(255,255,255,0.25)" stroke-width="1.5"/>
                    <!-- Umbrella -->
                    <path d="M55 28 Q55 22 55 22 Q27 25 27 50 Q34 44 46 47 Q55 41 55 50 Q55 41 64 47 Q76 44 83 50 Q83 25 55 22 Z" fill="#8b0000"/>
                    <path d="M55 28 Q50 41 50 47 Q55 41 55 50 Z" fill="rgba(255,255,255,0.55)"/>
                    <path d="M55 28 Q60 41 60 47 Q55 41 55 50 Z" fill="rgba(255,255,255,0.55)"/>
                    <path d="M55 28 Q42 36 46 47 Q50 41 55 47 Z" fill="rgba(255,255,255,0.18)"/>
                    <path d="M55 28 Q68 36 64 47 Q60 41 55 47 Z" fill="rgba(255,255,255,0.18)"/>
                    <!-- Umbrella handle -->
                    <path d="M55 50 L55 72 Q56 75 55 75 Q52 75 53 72" fill="none" stroke="#8b0000" stroke-width="3" stroke-linecap="round"/>
                    <!-- Flask body -->
                    <rect x="67" y="54" width="10" height="4" rx="2" fill="rgba(255,255,255,0.75)"/>
                    <path d="M67 58 L63 76 Q63 82 72 82 Q81 82 81 76 L77 58 Z" fill="none" stroke="rgba(255,255,255,0.75)" stroke-width="2"/>
                    <!-- Flask liquid -->
                    <path d="M64.5 74 Q72 80 79.5 74 L79.5 76 Q79.5 80 72 80 Q64.5 80 64.5 76 Z" fill="#8b0000" opacity="0.85"/>
                    <!-- Bubbles -->
                    <circle cx="69" cy="70" r="1.8" fill="rgba(255,255,255,0.5)"/>
                    <circle cx="73" cy="73" r="1.3" fill="rgba(255,255,255,0.4)"/>
                    <circle cx="77" cy="69" r="1.5" fill="rgba(255,255,255,0.45)"/>
                </svg>
            </div>

            <div class="login-right-title">UMBRELLA CHEMTECH</div>
            <div class="login-right-tagline">Chemicals · Lab Equipment · Innovation</div>

            <div class="login-right-divider"></div>

            <div class="login-right-system">
                SISTEM PENDUKUNG KEPUTUSAN<br>
                <strong>PEMILIHAN KARYAWAN TERBAIK</strong>
            </div>

            <div class="login-right-method">Menggunakan Metode Simple Additive Weighting (SAW)</div>

            <!-- Decorative dots -->
            <div class="login-dots">
                <span></span><span></span><span></span>
            </div>
        </div>
    </div>

</div>

</body>
</html>
