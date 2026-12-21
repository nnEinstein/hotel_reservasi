<?php
require __DIR__ . '/../config/koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $no_hp = trim($_POST['no_hp']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare('INSERT INTO users (nama, email, password, no_hp) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $nama, $email, $pass, $no_hp);
        $stmt->execute();
                require_once __DIR__ . '/../includes/kirim_otp.php';
        $_SESSION['verif_id'] = $conn->insert_id;
        kirimOtp($conn, $_SESSION['verif_id'], $email);
        header('Location: verifikasi.php');
        exit;
    } catch (mysqli_sql_exception $e) {
        $error = $e->getCode() === 1062 ? 'Email sudah terdaftar.' : 'Pendaftaran gagal.';
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
$input = 'w-full rounded-lg border border-slate-200 px-4 py-2 focus:outline-emerald-600';
?>
<main class="max-w-sm mx-auto px-6 py-16">
    <h1 class="text-2xl font-semibold text-slate-900 mb-6">Daftar</h1>
    <p class="mb-4 text-sm text-red-600"><?= $error ?></p>
    <form method="post" class="space-y-4">
        <input class="<?= $input ?>" name="nama" placeholder="Nama lengkap" required>
        <input class="<?= $input ?>" type="email" name="email" placeholder="Email" required>
        <input class="<?= $input ?>" name="no_hp" placeholder="No. HP" required>
        <input class="<?= $input ?>" type="password" name="password" placeholder="Password" minlength="8" required>
        <button class="w-full rounded-full bg-emerald-600 py-2 text-white">Daftar</button>
    </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>