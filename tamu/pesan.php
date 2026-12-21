<?php
require __DIR__ . '/../includes/cek_tamu.php';
/** @var mysqli $conn */
date_default_timezone_set('Asia/Jakarta');

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM kamar WHERE id_kamar = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$k = $stmt->get_result()->fetch_assoc();
if (!$k) exit('Kamar tidak ditemukan.');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $in   = DateTime::createFromFormat('!Y-m-d', $_POST['checkin'] ?? '');
    $out  = DateTime::createFromFormat('!Y-m-d', $_POST['checkout'] ?? '');
    $tamu = (int) ($_POST['jumlah_tamu'] ?? 0);

    if (!$in || !$out || $in < new DateTime('today') || $out <= $in) {
        $error = 'Tanggal tidak valid.';
    } elseif ($tamu < 1 || $tamu > $k['kapasitas']) {
        $error = 'Jumlah tamu melebihi kapasitas atau tidak valid.';
    } else {
        $checkin  = $in->format('Y-m-d');
        $checkout = $out->format('Y-m-d');

        $stmt = $conn->prepare("SELECT COUNT(*) FROM reservasi
            WHERE id_kamar = ? AND status IN ('dikonfirmasi','checkin')
            AND tgl_checkin < ? AND tgl_checkout > ?");
        $stmt->bind_param('iss', $id, $checkout, $checkin);
        $stmt->execute();

        if ($stmt->get_result()->fetch_row()[0] > 0) {
            $error = 'Kamar sudah terisi pada tanggal tersebut.';
        } else {
            $total = $in->diff($out)->days * $k['harga_per_malam'];
            $stmt = $conn->prepare('INSERT INTO reservasi
                (id_user, id_kamar, tgl_checkin, tgl_checkout, jumlah_tamu, total_harga)
                VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('iissid', $_SESSION['id_user'], $id, $checkin, $checkout, $tamu, $total);
            $stmt->execute();
            header('Location: riwayat.php');
            exit;
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
$input = 'w-full rounded-lg border border-slate-200 px-4 py-2';
?>
<main class="max-w-sm mx-auto px-6 py-12">
    <h1 class="text-2xl font-semibold text-slate-900">Pesan Kamar <?= htmlspecialchars($k['nomor_kamar']) ?></h1>
    <p class="mb-6 text-slate-500"><?= $k['tipe'] ?> · Rp<?= number_format($k['harga_per_malam'], 0, ',', '.') ?> / malam</p>
    <p class="mb-4 text-sm text-red-600"><?= $error ?></p>
    <form method="post" class="space-y-4">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <label class="block text-sm">Check-in
            <input class="<?= $input ?>" type="date" name="checkin" min="<?= date('Y-m-d') ?>" required></label>
        <label class="block text-sm">Check-out
            <input class="<?= $input ?>" type="date" name="checkout" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required></label>
        <label class="block text-sm">Jumlah tamu
            <input class="<?= $input ?>" type="number" name="jumlah_tamu" min="1" max="<?= $k['kapasitas'] ?>" required></label>
        <button class="w-full rounded-full bg-emerald-600 py-2 text-white">Pesan</button>
    </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>