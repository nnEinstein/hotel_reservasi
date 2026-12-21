<?php
require __DIR__ . '/../config/koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $stmt = $conn->prepare('SELECT id_user, nama, password, role, is_verified FROM users WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    
    if ($user && !$user['is_verified'] && password_verify($_POST['password'], $user['password'])) {
        require_once __DIR__ . '/../includes/kirim_otp.php';
        $_SESSION['verif_id'] = $user['id_user'];
        kirimOtp($conn, $user['id_user'], $email);
        header('Location: verifikasi.php');
        exit;
    }

    if ($user && password_verify($_POST['password'], $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];
        $tujuan = $user['role'] === 'admin' ? 'admin/index.php' : 'index.php';
        header("Location: /hotel_reservasi/$tujuan");
        exit;
    }
    $error = 'Email atau password salah.';
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
$input = 'w-full rounded-lg border border-slate-200 px-4 py-2 focus:outline-emerald-600';
?>
<main class="max-w-sm mx-auto px-6 py-16">
    <h1 class="text-2xl font-semibold text-slate-900 mb-6">Masuk</h1>
    <p class="mb-4 text-sm text-red-600"><?= $error ?></p>
    <form method="post" class="space-y-4">
        <input class="<?= $input ?>" type="email" name="email" placeholder="Email" required>
        <input class="<?= $input ?>" type="password" name="password" placeholder="Password" required>
        <button class="w-full rounded-full bg-emerald-600 py-2 text-white">Masuk</button>
    </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>