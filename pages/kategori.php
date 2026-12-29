<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama_kategori'] ?? '');
    if ($nama === '' || mb_strlen($nama) > 50) {
        $error = 'Nama kategori wajib diisi (maks. 50 karakter).';
    } else {
        $s = $conn->prepare('SELECT id FROM kategori WHERE nama_kategori = ?');
        $s->bind_param('s', $nama);
        $s->execute();
        if ($s->get_result()->num_rows > 0) {
            $error = 'Kategori sudah ada.';
        } else {
            $s = $conn->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)');
            $s->bind_param('s', $nama);
            $s->execute();
            set_flash('success', 'Kategori berhasil ditambahkan.');
            redirect('pages/kategori.php');
        }
    }
}

$daftar = $conn->query('SELECT k.*, COUNT(b.id) AS jumlah FROM kategori k
    LEFT JOIN buku b ON b.kategori_id = k.id GROUP BY k.id ORDER BY k.nama_kategori');

$title = 'Kategori';
include __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <h1>Kategori Buku</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="inline-form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <input type="text" name="nama_kategori" maxlength="50" placeholder="Nama kategori baru" required>
        <button type="submit" class="btn">Tambah</button>
    </form>
    <div class="table-wrap"><table>
        <thead><tr><th>#</th><th>Nama Kategori</th><th>Jumlah Buku</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php $no = 1; foreach ($daftar as $k): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($k['nama_kategori']) ?></td>
                <td><?= (int) $k['jumlah'] ?></td>
                <td class="actions">
                    <a class="btn btn-sm" href="<?= BASE_URL ?>pages/kategori_edit.php?id=<?= (int) $k['id'] ?>">Edit</a>
                    <?php form_hapus('pages/kategori_hapus.php', (int) $k['id']); ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
