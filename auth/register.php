<?php
require_once __DIR__ . '/../config/koneksi.php';
if (is_login()) redirect('pages/dashboard.php');

$errors = [];
$nama = $username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama     = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $konfirm  = $_POST['konfirmasi'] ?? '';

    if ($nama === '' || mb_strlen($nama) > 100) $errors[] = 'Nama wajib diisi (maks. 100 karakter).';
    if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) $errors[] = 'Username 4-30 karakter: huruf, angka, atau underscore.';
    if (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
    if ($password !== $konfirm) $errors[] = 'Konfirmasi password tidak cocok.';

    if (!$errors) {
        $s = $conn->prepare('SELECT id FROM users WHERE username = ?');
        $s->bind_param('s', $username);
        $s->execute();
        if ($s->get_result()->num_rows > 0) {
            $errors[] = 'Username sudah dipakai.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $s = $conn->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, 'anggota')");
            $s->bind_param('sss', $nama, $username, $hash);
            $s->execute();
            set_flash('success', 'Registrasi berhasil. Silakan login.');
            redirect('auth/login.php');
        }
    }
}
$title = 'Daftar';
include __DIR__ . '/../includes/header.php';
?>
<section class="card narrow">
    <h1>Daftar Anggota</h1>
    <?php if ($errors): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Nama Lengkap <input type="text" name="nama" maxlength="100" value="<?= e($nama) ?>" required></label>
        <label>Username <input type="text" name="username" maxlength="30" value="<?= e($username) ?>" required></label>
        <label>Password <input type="password" name="password" minlength="6" required></label>
        <label>Konfirmasi Password <input type="password" name="konfirmasi" minlength="6" required></label>
        <button type="submit" class="btn">Daftar</button>
        <p class="muted">Sudah punya akun? <a href="<?= BASE_URL ?>auth/login.php">Login</a></p>
    </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
