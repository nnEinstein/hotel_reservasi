<?php
require __DIR__ . '/../../includes/cek_login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = (int) $_POST['id'];
        $stmt = $conn->prepare('DELETE FROM kamar WHERE id_kamar = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
    } catch (mysqli_sql_exception $e) {
        header('Location: index.php?gagal=1');
        exit;
    }
}
header('Location: index.php');
exit;