<?php
require_once __DIR__ . '/../config/koneksi.php';
if (is_login()) redirect('pages/dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $s = $conn->prepare('SELECT id, nama, password, role FROM users WHERE username = ?');
    $s->bind_param('s', $username);
    $s->execute();
    $u = $s->get_result()->fetch_assoc();

    if ($u && password_verify($password, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => (int) $u['id'], 'nama' => $u['nama'], 'role' => $u['role']];
        set_flash('success', 'Selamat datang, ' . $u['nama'] . '!');
        redirect('pages/dashboard.php');
    }
    $error = 'Username atau password salah.';
}
$title = 'Login';
include __DIR__ . '/../includes/header.php';
?>
<section class="card narrow">
    <h1>Login</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Username <input type="text" name="username" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <button type="submit" class="btn">Masuk</button>
        <p class="muted">Belum punya akun? <a href="<?= BASE_URL ?>auth/register.php">Daftar</a></p>
    </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
