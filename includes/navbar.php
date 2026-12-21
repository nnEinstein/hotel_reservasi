<header class="border-b border-slate-100">
    <nav class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="/hotel_reservasi/" class="text-lg font-semibold text-slate-900">
            Hotel<span class="text-emerald-600">Ku</span>
        </a>

        <button id="menu-btn" class="md:hidden text-2xl" aria-label="Menu">☰</button>

        <div id="menu" class="hidden md:flex absolute md:static top-16 left-0 w-full md:w-auto
                    flex-col md:flex-row md:items-center gap-4 md:gap-8 bg-white p-6 md:p-0 text-sm">
            <a href="/hotel_reservasi/" class="hover:text-emerald-600">Beranda</a>
            <a href="/hotel_reservasi/#kamar" class="hover:text-emerald-600">Kamar</a>

            <?php if (isset($_SESSION['id_user'])): ?>
                <?php if ($_SESSION['role'] === 'tamu'): ?>
                    <a href="/hotel_reservasi/tamu/riwayat.php" class="hover:text-emerald-600">Riwayat</a>
                <?php else: ?>
                    <a href="/hotel_reservasi/admin/index.php" class="hover:text-emerald-600">Dashboard</a>
                <?php endif; ?>
                <a href="/hotel_reservasi/auth/logout.php" class="hover:text-emerald-600">Keluar</a>
            <?php else: ?>
                <a href="/hotel_reservasi/auth/login.php" class="hover:text-emerald-600">Masuk</a>
                <a href="/hotel_reservasi/auth/register.php"
                   class="rounded-full bg-emerald-600 px-5 py-2 text-white text-center hover:bg-emerald-700">
                    Daftar
                </a>
            <?php endif; ?>
        </div>
    </nav>
</header>