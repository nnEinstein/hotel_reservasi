<?php
require __DIR__ . '/../../includes/cek_login.php';
/** @var mysqli $conn */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id     = (int) $_POST['id'];
$status = $_POST['status'] ?? '';

$stmt = $conn->prepare('SELECT * FROM reservasi WHERE id_reservasi = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

$boleh = [
    'menunggu'     => ['dikonfirmasi', 'batal'],
    'dikonfirmasi' => ['checkin', 'batal'],
    'checkin'      => ['checkout'],
];

if (!$r || !in_array($status, $boleh[$r['status']] ?? [])) {
    header('Location: index.php');
    exit;
}

if ($status === 'dikonfirmasi') {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM reservasi
        WHERE id_kamar = ? AND status IN ('dikonfirmasi','checkin')
        AND tgl_checkin < ? AND tgl_checkout > ?");
    $stmt->bind_param('iss', $r['id_kamar'], $r['tgl_checkout'], $r['tgl_checkin']);
    $stmt->execute();

    if ($stmt->get_result()->fetch_row()[0] > 0) {
        header('Location: index.php?bentrok=1');
        exit;
    }
}

$stmt = $conn->prepare('UPDATE reservasi SET status = ? WHERE id_reservasi = ?');
$stmt->bind_param('si', $status, $id);
$stmt->execute();
header('Location: index.php');
exit;