<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$s = $conn->prepare('SELECT * FROM buku WHERE id = ?');
$s->bind_param('i', $id);
$s->execute();
$data = $s->get_result()->fetch_assoc();
if (!$data) {
    set_flash('error', 'Buku tidak ditemukan.');
    redirect('pages/buku.php');
}

$kategori = $conn->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetch_all(MYSQLI_ASSOC);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $sampulLama = $data['sampul'];
    [$input, $errors] = validasi_buku($_POST, $conn);
    $data = array_merge($data, $input);

    if (!$errors) {
        [$sampul, $errUpload] = upload_sampul($_FILES['sampul'] ?? null, $sampulLama);
        if ($errUpload) {
            $errors[] = $errUpload;
        } else {
            $s = $conn->prepare('UPDATE buku SET kategori_id = ?, judul = ?, penulis = ?, tahun = ?, stok = ?, sampul = ? WHERE id = ?');
            $s->bind_param('issiisi', $data['kategori_id'], $data['judul'], $data['penulis'], $data['tahun'], $data['stok'], $sampul, $id);
            $s->execute();
            set_flash('success', 'Buku berhasil diperbarui.');
            redirect('pages/buku.php');
        }
    }
}

$title = 'Edit Buku';
$judul_form = 'Edit Buku';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/form_buku.php';
include __DIR__ . '/../includes/footer.php';
