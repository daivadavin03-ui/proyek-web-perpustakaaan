<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$s = $conn->prepare('SELECT * FROM kategori WHERE id = ?');
$s->bind_param('i', $id);
$s->execute();
$kat = $s->get_result()->fetch_assoc();
if (!$kat) {
    set_flash('error', 'Kategori tidak ditemukan.');
    redirect('pages/kategori.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama_kategori'] ?? '');
    if ($nama === '' || mb_strlen($nama) > 50) {
        $error = 'Nama kategori wajib diisi (maks. 50 karakter).';
    } else {
        $s = $conn->prepare('SELECT id FROM kategori WHERE nama_kategori = ? AND id <> ?');
        $s->bind_param('si', $nama, $id);
        $s->execute();
        if ($s->get_result()->num_rows > 0) {
            $error = 'Nama kategori sudah dipakai.';
        } else {
            $s = $conn->prepare('UPDATE kategori SET nama_kategori = ? WHERE id = ?');
            $s->bind_param('si', $nama, $id);
            $s->execute();
            set_flash('success', 'Kategori berhasil diperbarui.');
            redirect('pages/kategori.php');
        }
    }
    $kat['nama_kategori'] = $nama;
}

$title = 'Edit Kategori';
include __DIR__ . '/../includes/header.php';
?>
<section class="card narrow">
    <h1>Edit Kategori</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Nama Kategori <input type="text" name="nama_kategori" maxlength="50" value="<?= e($kat['nama_kategori']) ?>" required></label>
        <div class="actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="<?= BASE_URL ?>pages/kategori.php" class="btn btn-light">Batal</a>
        </div>
    </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
