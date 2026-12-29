<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$anggota = $conn->query("SELECT id, nama, username FROM users WHERE role = 'anggota' ORDER BY nama")->fetch_all(MYSQLI_ASSOC);
$bukuList = $conn->query('SELECT id, judul, stok FROM buku WHERE stok > 0 ORDER BY judul')->fetch_all(MYSQLI_ASSOC);
$errors = [];
$in = ['user_id' => 0, 'buku_id' => 0, 'tgl_pinjam' => date('Y-m-d')];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $in['user_id']    = (int) ($_POST['user_id'] ?? 0);
    $in['buku_id']    = (int) ($_POST['buku_id'] ?? 0);
    $in['tgl_pinjam'] = $_POST['tgl_pinjam'] ?? '';

    $tgl = DateTime::createFromFormat('Y-m-d', $in['tgl_pinjam']);
    if (!$tgl || $tgl->format('Y-m-d') !== $in['tgl_pinjam']) $errors[] = 'Tanggal pinjam tidak valid.';

    $s = $conn->prepare("SELECT id FROM users WHERE id = ? AND role = 'anggota'");
    $s->bind_param('i', $in['user_id']);
    $s->execute();
    if ($s->get_result()->num_rows === 0) $errors[] = 'Pilih anggota yang valid.';

    if (!$errors) {
        $conn->begin_transaction();
        try {
            $s = $conn->prepare('SELECT stok FROM buku WHERE id = ? FOR UPDATE');
            $s->bind_param('i', $in['buku_id']);
            $s->execute();
            $b = $s->get_result()->fetch_assoc();
            if (!$b || $b['stok'] < 1) throw new Exception('Stok buku habis atau buku tidak ditemukan.');

            $s = $conn->prepare("INSERT INTO peminjaman (user_id, buku_id, tgl_pinjam, status) VALUES (?, ?, ?, 'dipinjam')");
            $s->bind_param('iis', $in['user_id'], $in['buku_id'], $in['tgl_pinjam']);
            $s->execute();

            $s = $conn->prepare('UPDATE buku SET stok = stok - 1 WHERE id = ?');
            $s->bind_param('i', $in['buku_id']);
            $s->execute();

            $conn->commit();
            set_flash('success', 'Peminjaman berhasil dicatat.');
            redirect('pages/peminjaman.php');
        } catch (Exception $ex) {
            $conn->rollback();
            $errors[] = $ex->getMessage();
        }
    }
}

$title = 'Catat Peminjaman';
include __DIR__ . '/../includes/header.php';
?>
<section class="card narrow">
    <h1>Catat Peminjaman</h1>
    <?php if ($errors): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Anggota
            <select name="user_id" required>
                <option value="">-- Pilih anggota --</option>
                <?php foreach ($anggota as $a): ?>
                    <option value="<?= (int) $a['id'] ?>" <?= $in['user_id'] === (int) $a['id'] ? 'selected' : '' ?>><?= e($a['nama']) ?> (<?= e($a['username']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Buku
            <select name="buku_id" required>
                <option value="">-- Pilih buku --</option>
                <?php foreach ($bukuList as $b): ?>
                    <option value="<?= (int) $b['id'] ?>" <?= $in['buku_id'] === (int) $b['id'] ? 'selected' : '' ?>><?= e($b['judul']) ?> (stok <?= (int) $b['stok'] ?>)</option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Tanggal Pinjam <input type="date" name="tgl_pinjam" value="<?= e($in['tgl_pinjam']) ?>" required></label>
        <div class="actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="<?= BASE_URL ?>pages/peminjaman.php" class="btn btn-light">Batal</a>
        </div>
    </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
