<?php
require __DIR__ . '/../../includes/cek_login.php';
/** @var mysqli $conn */

$data = $conn->query('SELECT r.*, u.nama, u.no_hp, k.nomor_kamar FROM reservasi r
    JOIN users u ON u.id_user = r.id_user
    JOIN kamar k ON k.id_kamar = r.id_kamar
    ORDER BY r.id_reservasi DESC');

// tombol yang muncul untuk tiap status
$aksi = [
    'menunggu'     => ['dikonfirmasi' => 'Konfirmasi', 'batal' => 'Tolak'],
    'dikonfirmasi' => ['checkin' => 'Check-in', 'batal' => 'Batalkan'],
    'checkin'      => ['checkout' => 'Check-out'],
];

include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/navbar.php';
?>
<main class="max-w-5xl mx-auto px-6 py-12">
    <h1 class="text-2xl font-semibold text-slate-900">Data Reservasi</h1>
    <p class="mt-4 text-sm text-red-600"><?= isset($_GET['bentrok']) ? 'Jadwal bentrok, tidak bisa dikonfirmasi.' : '' ?></p>
    <div class="overflow-x-auto">
    <table class="mt-4 w-full text-left text-sm">
        <tr class="border-b border-slate-200">
            <th class="py-3">Tamu</th><th>Kamar</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php foreach ($data as $r): ?>
        <tr class="border-b border-slate-100">
            <td class="py-3"><?= htmlspecialchars($r['nama']) ?><br>
                <span class="text-slate-400"><?= htmlspecialchars($r['no_hp']) ?></span></td>
            <td><?= htmlspecialchars($r['nomor_kamar']) ?></td>
            <td><?= $r['tgl_checkin'] ?> s/d <?= $r['tgl_checkout'] ?></td>
            <td>Rp<?= number_format($r['total_harga'], 0, ',', '.') ?></td>
            <td><?= $r['status'] ?></td>
            <td>
                <?php foreach ($aksi[$r['status']] ?? [] as $status => $label): ?>
                <form method="post" action="ubah_status.php" class="inline">
                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                    <input type="hidden" name="id" value="<?= $r['id_reservasi'] ?>">
                    <button name="status" value="<?= $status ?>" class="mr-2 text-emerald-600"><?= $label ?></button>
                </form>
                <?php endforeach; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>