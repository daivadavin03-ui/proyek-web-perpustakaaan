<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login();
$user = current_user();

$q      = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';

$where = ['1=1'];
$types = '';
$params = [];
if (!is_admin()) {
    $where[] = 'p.user_id = ?';
    $types .= 'i';
    $params[] = $user['id'];
}
if ($q !== '') {
    $where[] = '(b.judul LIKE ? OR u.nama LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'ss';
    array_push($params, $like, $like);
}
if (in_array($status, ['dipinjam', 'dikembalikan'], true)) {
    $where[] = 'p.status = ?';
    $types .= 's';
    $params[] = $status;
}

$sql = 'SELECT p.*, u.nama, b.judul FROM peminjaman p
        JOIN users u ON u.id = p.user_id
        JOIN buku b ON b.id = p.buku_id
        WHERE ' . implode(' AND ', $where) . ' ORDER BY p.id DESC';
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$data = $stmt->get_result();

$title = is_admin() ? 'Peminjaman' : 'Riwayat Saya';
include __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <div class="head-row">
        <h1><?= is_admin() ? 'Data Peminjaman' : 'Riwayat Peminjaman Saya' ?></h1>
        <?php if (is_admin()): ?><a class="btn" href="<?= BASE_URL ?>pages/peminjaman_tambah.php">+ Catat Peminjaman</a><?php endif; ?>
    </div>
    <form method="get" class="filter">
        <input type="search" name="q" placeholder="Cari judul<?= is_admin() ? ' atau nama anggota' : '' ?>..." value="<?= e($q) ?>">
        <select name="status">
            <option value="">Semua status</option>
            <option value="dipinjam" <?= $status === 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
            <option value="dikembalikan" <?= $status === 'dikembalikan' ? 'selected' : '' ?>>Dikembalikan</option>
        </select>
        <button type="submit" class="btn">Filter</button>
        <?php if ($q !== '' || $status !== ''): ?><a href="<?= BASE_URL ?>pages/peminjaman.php" class="btn btn-light">Reset</a><?php endif; ?>
    </form>

    <?php if ($data->num_rows === 0): ?>
        <p class="empty">Belum ada data peminjaman.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr>
            <?php if (is_admin()): ?><th>Anggota</th><?php endif; ?>
            <th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th>
            <?php if (is_admin()): ?><th>Aksi</th><?php endif; ?>
        </tr></thead>
        <tbody>
        <?php foreach ($data as $p): ?>
            <tr>
                <?php if (is_admin()): ?><td><?= e($p['nama']) ?></td><?php endif; ?>
                <td><?= e($p['judul']) ?></td>
                <td><?= e($p['tgl_pinjam']) ?></td>
                <td><?= e($p['tgl_kembali'] ?? '-') ?></td>
                <td><span class="badge <?= $p['status'] === 'dipinjam' ? 'badge-warn' : 'badge-ok' ?>"><?= e($p['status']) ?></span></td>
                <?php if (is_admin()): ?>
                <td class="actions">
                    <?php if ($p['status'] === 'dipinjam'): ?>
                        <form method="post" action="<?= BASE_URL ?>pages/peminjaman_kembali.php" class="inline">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                            <button type="submit" class="btn btn-sm">Kembalikan</button>
                        </form>
                    <?php endif; ?>
                    <?php form_hapus('pages/peminjaman_hapus.php', (int) $p['id']); ?>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
