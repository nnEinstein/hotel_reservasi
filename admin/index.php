<?php
require __DIR__ . '/../includes/cek_login.php';
$jumlah = $conn->query('SELECT COUNT(*) FROM kamar')->fetch_row()[0];
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="max-w-5xl mx-auto px-6 py-12">
    <h1 class="text-2xl font-semibold text-slate-900">Dashboard Admin</h1>
    <a href="kamar/index.php" class="mt-6 block max-w-xs rounded-2xl border border-slate-200 p-6 hover:shadow-lg">
        <p class="text-sm text-slate-500">Total kamar</p>
        <p class="text-3xl font-semibold text-slate-900"><?= $jumlah ?></p>
    </a>
    <a href="reservasi/index.php" class="mt-4 block max-w-xs rounded-2xl border border-slate-200 p-6 hover:shadow-lg">
        <p class="text-slate-900 font-medium">Kelola Reservasi →</p>
    </a>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>