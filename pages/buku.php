<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$q   = trim($_GET['q'] ?? '');
$kat = (int) ($_GET['kategori'] ?? 0);

$sql = 'SELECT b.*, k.nama_kategori FROM buku b JOIN kategori k ON k.id = b.kategori_id WHERE 1=1';
$types = '';
$params = [];
if ($q !== '') {
    $sql .= ' AND (b.judul LIKE ? OR b.penulis LIKE ?)';
    $like = '%' . $q . '%';
    $types .= 'ss';
    array_push($params, $like, $like);
}
if ($kat > 0) {
    $sql .= ' AND b.kategori_id = ?';
    $types .= 'i';
    $params[] = $kat;
}
$sql .= ' ORDER BY b.id DESC';
$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$buku = $stmt->get_result();
$kategori = $conn->query('SELECT * FROM kategori ORDER BY nama_kategori');

$title = 'Data Buku';
include __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <div class="head-row">
        <h1>Data Buku</h1>
        <a class="btn" href="<?= BASE_URL ?>pages/buku_tambah.php">+ Tambah Buku</a>
    </div>
    <form method="get" class="filter">
        <input type="search" name="q" placeholder="Cari judul atau penulis..." value="<?= e($q) ?>">
        <select name="kategori">
            <option value="0">Semua kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= $kat === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Filter</button>
        <?php if ($q !== '' || $kat > 0): ?><a href="<?= BASE_URL ?>pages/buku.php" class="btn btn-light">Reset</a><?php endif; ?>
    </form>

    <?php if ($buku->num_rows === 0): ?>
        <p class="empty">Data buku tidak ditemukan.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th>Sampul</th><th>Judul</th><th>Penulis</th><th>Tahun</th><th>Kategori</th><th>Stok</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($buku as $b): ?>
            <tr>
                <td><?php if ($b['sampul']): ?>
                    <img class="thumb" src="<?= BASE_URL ?>assets/uploads/<?= e($b['sampul']) ?>" alt="">
                <?php else: ?><span class="muted">-</span><?php endif; ?></td>
                <td><?= e($b['judul']) ?></td>
                <td><?= e($b['penulis']) ?></td>
                <td><?= (int) $b['tahun'] ?></td>
                <td><?= e($b['nama_kategori']) ?></td>
                <td><?= (int) $b['stok'] ?></td>
                <td class="actions">
                    <a class="btn btn-sm" href="<?= BASE_URL ?>pages/buku_edit.php?id=<?= (int) $b['id'] ?>">Edit</a>
                    <?php form_hapus('pages/buku_hapus.php', (int) $b['id']); ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
