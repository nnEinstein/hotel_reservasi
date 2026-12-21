<?php
require __DIR__ . '/../../includes/cek_login.php';
$k = ['nomor_kamar' => '', 'tipe' => 'Standard', 'harga_per_malam' => '', 'kapasitas' => ''];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $k = $_POST;
    try {
        $stmt = $conn->prepare('INSERT INTO kamar (nomor_kamar, tipe, harga_per_malam, kapasitas) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssdi', $k['nomor_kamar'], $k['tipe'], $k['harga_per_malam'], $k['kapasitas']);
        $stmt->execute();
        header('Location: index.php');
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = 'Gagal menyimpan. Cek apakah nomor kamar sudah dipakai.';
    }
}

$judul = 'Tambah Kamar';
include __DIR__ . '/form.php';