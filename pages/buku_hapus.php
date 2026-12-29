<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
post_only();

$id = (int) ($_POST['id'] ?? 0);
$s = $conn->prepare('SELECT COUNT(*) FROM peminjaman WHERE buku_id = ?');
$s->bind_param('i', $id);
$s->execute();
if ((int) $s->get_result()->fetch_row()[0] > 0) {
    set_flash('error', 'Buku tidak bisa dihapus karena punya riwayat peminjaman.');
    redirect('pages/buku.php');
}

$s = $conn->prepare('SELECT sampul FROM buku WHERE id = ?');
$s->bind_param('i', $id);
$s->execute();
$row = $s->get_result()->fetch_assoc();

if ($row) {
    $s = $conn->prepare('DELETE FROM buku WHERE id = ?');
    $s->bind_param('i', $id);
    $s->execute();
    hapus_file_sampul($row['sampul']);
    set_flash('success', 'Buku berhasil dihapus.');
}
redirect('pages/buku.php');
