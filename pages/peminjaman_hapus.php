<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();
post_only();

$id = (int) ($_POST['id'] ?? 0);
$conn->begin_transaction();
try {
    $s = $conn->prepare('SELECT buku_id, status FROM peminjaman WHERE id = ? FOR UPDATE');
    $s->bind_param('i', $id);
    $s->execute();
    $p = $s->get_result()->fetch_assoc();

    if ($p) {
        // Jika buku belum dikembalikan, stok dikembalikan saat data dihapus
        if ($p['status'] === 'dipinjam') {
            $s = $conn->prepare('UPDATE buku SET stok = stok + 1 WHERE id = ?');
            $s->bind_param('i', $p['buku_id']);
            $s->execute();
        }
        $s = $conn->prepare('DELETE FROM peminjaman WHERE id = ?');
        $s->bind_param('i', $id);
        $s->execute();
    }
    $conn->commit();
    set_flash('success', 'Data peminjaman dihapus.');
} catch (Exception $ex) {
    $conn->rollback();
    set_flash('error', 'Gagal menghapus data peminjaman.');
}
redirect('pages/peminjaman.php');
