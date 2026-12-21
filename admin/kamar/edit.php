<?php
require __DIR__ . '/../../includes/cek_login.php';
$id = (int) ($_GET['id'] ?? 0);
$error = '';

$stmt = $conn->prepare('SELECT * FROM kamar WHERE id_kamar = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$k = $stmt->get_result()->fetch_assoc();
if (!$k) exit('Kamar tidak ditemukan.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $k = $_POST;
    try {
        $stmt = $conn->prepare('UPDATE kamar SET nomor_kamar=?, tipe=?, harga_per_malam=?, kapasitas=? WHERE id_kamar=?');
        $stmt->bind_param('ssdii', $k['nomor_kamar'], $k['tipe'], $k['harga_per_malam'], $k['kapasitas'], $id);
        $stmt->execute();
        header('Location: index.php');
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = 'Gagal menyimpan. Cek apakah nomor kamar sudah dipakai.';
    }
}

$judul = 'Edit Kamar';
include __DIR__ . '/form.php';