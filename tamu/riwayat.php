<?php
require __DIR__ . '/../includes/cek_tamu.php';
/** @var mysqli $conn */

$stmt = $conn->prepare('SELECT r.*, k.nomor_kamar FROM reservasi r
    JOIN kamar k ON k.id_kamar = r.id_kamar
    WHERE r.id_user = ? ORDER BY r.id_reservasi DESC');
$stmt->bind_param('i', $_SESSION['id_user']);
$stmt->execute();
$data = $stmt->get_result();

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="max-w-3xl mx-auto px-6 py-12 space-y-4">
    <h1 class="text-2xl font-semibold text-slate-900">Riwayat Reservasi</h1>
    <?php foreach ($data as $r): ?>
    <div class="rounded-2xl border border-slate-200 p-5">
        <p class="font-medium">Kamar <?= htmlspecialchars($r['nomor_kamar']) ?> · <?= $r['status'] ?></p>
        <p class="text-sm text-slate-500"><?= $r['tgl_checkin'] ?> s/d <?= $r['tgl_checkout'] ?> ·
            Rp<?= number_format($r['total_harga'], 0, ',', '.') ?></p>
        <?php if (in_array($r['status'], ['menunggu', 'dikonfirmasi'])): ?>
        <form method="post" action="batal.php" onsubmit="return confirm('Batalkan reservasi?')">
            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
            <input type="hidden" name="id" value="<?= $r['id_reservasi'] ?>">
            <button class="mt-2 text-sm text-red-600">Batalkan</button>
        </form>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>