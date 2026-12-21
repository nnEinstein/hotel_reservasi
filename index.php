<?php
require __DIR__ . '/config/koneksi.php';
/** @var mysqli $conn */
include 'includes/header.php';
include 'includes/navbar.php';

$kamar = $conn->query('SELECT * FROM kamar ORDER BY nomor_kamar');
?>

<main>
    <section class="max-w-3xl mx-auto px-6 py-24 text-center">
        <h1 class="text-4xl md:text-5xl font-semibold tracking-tight text-slate-900">
            Istirahat nyaman, pesan tanpa ribet
        </h1>
        <p class="mt-5 text-slate-500">
            Pilih kamar, tentukan tanggal, lalu reservasi secara online.
        </p>
        <a href="#kamar"
           class="inline-block mt-8 rounded-full bg-emerald-600 px-8 py-3 text-white hover:bg-emerald-700">
            Lihat Kamar
        </a>
    </section>

    <section id="kamar" class="max-w-5xl mx-auto px-6 pb-24">
        <h2 class="text-2xl font-semibold text-slate-900">Pilihan Kamar</h2>

        <div class="mt-8 grid gap-6 md:grid-cols-3">
            <?php foreach ($kamar as $k): ?>
                <div class="rounded-2xl border border-slate-200 p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-medium text-slate-900">
                        <?= $k['tipe'] ?> · <?= htmlspecialchars($k['nomor_kamar']) ?>
                    </h3>
                    <p class="text-sm text-slate-500">Maksimal <?= $k['kapasitas'] ?> tamu</p>
                    <p class="mt-6 text-2xl font-semibold text-slate-900">
                        Rp<?= number_format($k['harga_per_malam'], 0, ',', '.') ?>
                        <span class="text-sm font-normal text-slate-500">/ malam</span>
                    </p>
                    <a href="tamu/pesan.php?id=<?= $k['id_kamar'] ?>"
                       class="mt-6 block rounded-full border border-emerald-600 py-2 text-center
                              text-emerald-600 hover:bg-emerald-600 hover:text-white">
                        Pesan
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>