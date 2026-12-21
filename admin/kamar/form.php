<?php
include __DIR__ . '/../../includes/header.php';
include __DIR__ . '/../../includes/navbar.php';
$input = 'w-full rounded-lg border border-slate-200 px-4 py-2';
?>
<main class="max-w-sm mx-auto px-6 py-12">
    <h1 class="text-2xl font-semibold text-slate-900 mb-6"><?= $judul ?></h1>
    <p class="mb-4 text-sm text-red-600"><?= $error ?></p>
    <form method="post" class="space-y-4">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
        <input class="<?= $input ?>" name="nomor_kamar" placeholder="Nomor kamar" maxlength="10"
               value="<?= htmlspecialchars($k['nomor_kamar']) ?>" required>
        <select class="<?= $input ?>" name="tipe">
            <?php foreach (['Standard', 'Deluxe', 'Suite'] as $t): ?>
                <option <?= $k['tipe'] === $t ? 'selected' : '' ?>><?= $t ?></option>
            <?php endforeach; ?>
        </select>
        <input class="<?= $input ?>" type="number" name="harga_per_malam" placeholder="Harga per malam" min="0"
               value="<?= htmlspecialchars($k['harga_per_malam']) ?>" required>
        <input class="<?= $input ?>" type="number" name="kapasitas" placeholder="Kapasitas" min="1"
               value="<?= htmlspecialchars($k['kapasitas']) ?>" required>
        <button class="w-full rounded-full bg-emerald-600 py-2 text-white">Simpan</button>
    </form>
</main>
<?php include __DIR__ . '/../../includes/footer.php'; ?>