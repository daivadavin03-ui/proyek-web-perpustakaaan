<?php
require_once __DIR__ . '/../config/koneksi.php';
require_admin();

$kategori = $conn->query('SELECT * FROM kategori ORDER BY nama_kategori')->fetch_all(MYSQLI_ASSOC);
$data = ['judul' => '', 'penulis' => '', 'tahun' => date('Y'), 'stok' => 1, 'kategori_id' => 0, 'sampul' => null];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    [$input, $errors] = validasi_buku($_POST, $conn);
    $data = array_merge($data, $input);

    if (!$errors) {
        [$sampul, $errUpload] = upload_sampul($_FILES['sampul'] ?? null);
        if ($errUpload) {
            $errors[] = $errUpload;
        } else {
            $s = $conn->prepare('INSERT INTO buku (kategori_id, judul, penulis, tahun, stok, sampul) VALUES (?, ?, ?, ?, ?, ?)');
            $s->bind_param('issiis', $data['kategori_id'], $data['judul'], $data['penulis'], $data['tahun'], $data['stok'], $sampul);
            $s->execute();
            set_flash('success', 'Buku berhasil ditambahkan.');
            redirect('pages/buku.php');
        }
    }
}

$title = 'Tambah Buku';
$judul_form = 'Tambah Buku';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/form_buku.php';
include __DIR__ . '/../includes/footer.php';
