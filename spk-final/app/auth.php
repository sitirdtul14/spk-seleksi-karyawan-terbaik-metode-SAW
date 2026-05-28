<?php
// app/auth.php — Session guard, cek login sebelum masuk halaman
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config.php';

if (empty($_SESSION['logged_in'])) {
    header('Location: ../login.php');
    exit;
}
