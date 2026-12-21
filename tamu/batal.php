<?php
require __DIR__ . '/../includes/cek_tamu.php';
/** @var mysqli $conn */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $stmt = $conn->prepare("UPDATE reservasi SET status = 'batal'
        WHERE id_reservasi = ? AND id_user = ? AND status IN ('menunggu','dikonfirmasi')");
    $stmt->bind_param('ii', $id, $_SESSION['id_user']);
    $stmt->execute();
}
header('Location: riwayat.php');
exit;