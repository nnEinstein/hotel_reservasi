<?php
require_once __DIR__ . '/../config/koneksi.php';

if (($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /hotel_reservasi/auth/login.php');
    exit;
}

$_SESSION['token'] ??= bin2hex(random_bytes(16));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
    exit('Permintaan tidak valid.');
}
