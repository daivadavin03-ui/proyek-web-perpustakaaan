<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
post_only();

$id = (int) ($_POST['id'] ?? 0);
$s = $conn->prepare('SELECT COUNT(*) FROM buku WHERE kategori_id = ?');
$s->bind_param('i', $id);
$s->execute();
if ((int) $s->get_result()->fetch_row()[0] > 0) {
    set_flash('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh buku.');
} else {
    $s = $conn->prepare('DELETE FROM kategori WHERE id = ?');
    $s->bind_param('i', $id);
    $s->execute();
    set_flash('success', 'Kategori berhasil dihapus.');
}
redirect('pages/kategori.php');
