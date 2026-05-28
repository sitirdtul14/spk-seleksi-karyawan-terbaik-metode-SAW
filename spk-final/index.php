<?php
// index.php — Redirect ke dashboard atau login
if (session_status() === PHP_SESSION_NONE) session_start();

if (!empty($_SESSION['logged_in'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
