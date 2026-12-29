<?php
require_once __DIR__ . '/../config/koneksi.php';
require_login();
$user = current_user();

$jumlah = fn(string $sql) => (int) $conn->query($sql)->fetch_row()[0];

if (is_admin()) {
    $stat = [
        'Total Judul Buku' => $jumlah('SELECT COUNT(*) FROM buku'),
        'Kategori'         => $jumlah('SELECT COUNT(*) FROM kategori'),
        'Anggota'          => $jumlah("SELECT COUNT(*) FROM users WHERE role = 'anggota'"),
        'Sedang Dipinjam'  => $jumlah("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'"),
    ];
    $terbaru = $conn->query('SELECT p.*, u.nama, b.judul FROM peminjaman p
        JOIN users u ON u.id = p.user_id JOIN buku b ON b.id = p.buku_id
        ORDER BY p.id DESC LIMIT 5');
} else {
    $s = $conn->prepare("SELECT COUNT(*) FROM peminjaman WHERE user_id = ? AND status = 'dipinjam'");
    $s->bind_param('i', $user['id']);
    $s->execute();
    $aktif = (int) $s->get_result()->fetch_row()[0];
    $stat = ['Buku Sedang Dipinjam' => $aktif];

    $s = $conn->prepare('SELECT p.*, b.judul FROM peminjaman p JOIN buku b ON b.id = p.buku_id
        WHERE p.user_id = ? ORDER BY p.id DESC LIMIT 5');
    $s->bind_param('i', $user['id']);
    $s->execute();
    $terbaru = $s->get_result();
}

$title = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<section>
    <h1>Halo, <?= e($user['nama']) ?></h1>
    <p class="muted">Login sebagai <strong><?= e($user['role']) ?></strong></p>
    <div class="stats">
        <?php foreach ($stat as $label => $nilai): ?>
            <div class="stat"><span class="stat-num"><?= $nilai ?></span><span><?= e($label) ?></span></div>
        <?php endforeach; ?>
    </div>
</section>

<section class="card">
    <h2>Peminjaman Terbaru</h2>
    <?php if ($terbaru->num_rows === 0): ?>
        <p class="empty">Belum ada data peminjaman.</p>
    <?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><?php if (is_admin()): ?><th>Anggota</th><?php endif; ?><th>Buku</th><th>Tgl Pinjam</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($terbaru as $p): ?>
            <tr>
                <?php if (is_admin()): ?><td><?= e($p['nama']) ?></td><?php endif; ?>
                <td><?= e($p['judul']) ?></td>
                <td><?= e($p['tgl_pinjam']) ?></td>
                <td><span class="badge <?= $p['status'] === 'dipinjam' ? 'badge-warn' : 'badge-ok' ?>"><?= e($p['status']) ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
