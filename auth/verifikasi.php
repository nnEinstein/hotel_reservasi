<?php
require __DIR__ . '/../config/koneksi.php';
/** @var mysqli $conn */

$id = $_SESSION['verif_id'] ?? 0;
if (!$id) {
    header('Location: login.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // hitung percobaan, maksimal 5 kali
    $stmt = $conn->prepare('UPDATE users SET otp_percobaan = otp_percobaan + 1
        WHERE id_user = ? AND otp_percobaan < 5 AND otp_expired > NOW()');
    $stmt->bind_param('i', $id);
    $stmt->execute();

    if ($stmt->affected_rows === 1) {
        $stmt = $conn->prepare('SELECT otp_hash FROM users WHERE id_user = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $hash = $stmt->get_result()->fetch_row()[0];

        if (password_verify(trim($_POST['otp']), $hash)) {
            $stmt = $conn->prepare('UPDATE users SET is_verified = 1, otp_hash = NULL WHERE id_user = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            unset($_SESSION['verif_id']);
            header('Location: login.php');
            exit;
        }
        $error = 'Kode salah.';
    } else {
        $error = 'Kode kedaluwarsa atau terlalu banyak percobaan. Login lagi untuk kode baru.';
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<main class="max-w-sm mx-auto px-6 py-16">
    <h1 class="text-2xl font-semibold text-slate-900 mb-2">Verifikasi Email</h1>
    <p class="mb-4 text-sm text-slate-500">Masukkan 6 angka yang dikirim ke email kamu.</p>
    <p class="mb-4 text-sm text-red-600"><?= $error ?></p>
    <form method="post" class="space-y-4">
        <input class="w-full rounded-lg border border-slate-200 px-4 py-2 text-center text-xl tracking-widest"
               name="otp" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
        <button class="w-full rounded-full bg-emerald-600 py-2 text-white">Verifikasi</button>
    </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>