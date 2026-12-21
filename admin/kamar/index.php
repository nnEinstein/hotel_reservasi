<?php
require __DIR__ . '/../../includes/cek_login.php';
$data = $conn->query('SELECT * FROM kamar ORDER BY nomor_kamar');
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/navbar.php';
?>
<main class="max-w-5xl mx-auto px-6 py-12">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-slate-900">Data Kamar</h1>
        <a href="tambah.php" class="rounded-full bg-emerald-600 px-5 py-2 text-sm text-white">+ Tambah</a>
    </div>
    <p class="mt-4 text-sm text-red-600"><?= isset($_GET['gagal']) ? 'Kamar sudah punya reservasi, tidak bisa dihapus.' : '' ?></p>
    <div class="overflow-x-auto">
    <table class="mt-4 w-full text-left text-sm">
        <tr class="border-b border-slate-200">
            <th class="py-3">Nomor</th><th>Tipe</th><th>Harga/malam</th><th>Kapasitas</th><th>Aksi</th>
        </tr>
        <?php foreach ($data as $k): ?>
        <tr class="border-b border-slate-100">
            <td class="py-3"><?= htmlspecialchars($k['nomor_kamar']) ?></td>
            <td><?= $k['tipe'] ?></td>
            <td>Rp<?= number_format($k['harga_per_malam'], 0, ',', '.') ?></td>
            <td><?= $k['kapasitas'] ?></td>
            <td class="flex gap-3 py-3">
                <a href="edit.php?id=<?= $k['id_kamar'] ?>" class="text-emerald-600">Edit</a>
                <form method="post" action="hapus.php" onsubmit="return confirm('Hapus kamar ini?')">
                    <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                    <input type="hidden" name="id" value="<?= $k['id_kamar'] ?>">
                    <button class="text-red-600">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    </div>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>