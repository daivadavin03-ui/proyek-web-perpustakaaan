<?php
require_once __DIR__ . '/config/koneksi.php';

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
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$buku = $stmt->get_result();
$kategori = $conn->query('SELECT * FROM kategori ORDER BY nama_kategori');

$title = 'Katalog Buku';
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Katalog Perpustakaan</h1>
    <p>Cari buku berdasarkan judul, penulis, atau kategori.</p>
    <form method="get" class="filter">
        <input type="search" name="q" placeholder="Cari judul atau penulis..." value="<?= e($q) ?>">
        <select name="kategori">
            <option value="0">Semua kategori</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int) $k['id'] ?>" <?= $kat === (int) $k['id'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn">Cari</button>
        <?php if ($q !== '' || $kat > 0): ?><a href="<?= BASE_URL ?>index.php" class="btn btn-light">Reset</a><?php endif; ?>
    </form>
</section>

<section>
    <?php if ($buku->num_rows === 0): ?>
        <p class="empty">Tidak ada buku yang cocok.</p>
    <?php else: ?>
    <div class="grid">
        <?php foreach ($buku as $b): ?>
            <article class="book">
                <?php if ($b['sampul']): ?>
                    <img src="<?= BASE_URL ?>assets/uploads/<?= e($b['sampul']) ?>" alt="Sampul <?= e($b['judul']) ?>">
                <?php else: ?>
                    <div class="no-cover"><?= e(mb_strtoupper(mb_substr($b['judul'], 0, 1))) ?></div>
                <?php endif; ?>
                <div class="book-body">
                    <span class="tag"><?= e($b['nama_kategori']) ?></span>
                    <h3><?= e($b['judul']) ?></h3>
                    <p class="muted"><?= e($b['penulis']) ?> &middot; <?= (int) $b['tahun'] ?></p>
                    <p><span class="badge <?= $b['stok'] > 0 ? 'badge-ok' : 'badge-no' ?>">
                        <?= $b['stok'] > 0 ? 'Tersedia (' . (int) $b['stok'] . ')' : 'Habis' ?></span></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
