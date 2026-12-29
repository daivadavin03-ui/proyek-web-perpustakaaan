<?php
// Fungsi bantu: URL dasar, escaping, session, CSRF, upload, validasi

// BASE_URL dihitung otomatis dari lokasi folder proyek terhadap document root
$__root = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$__proj = str_replace('\\', '/', (string) realpath(__DIR__ . '/..'));
define('BASE_URL', rtrim(substr($__proj, strlen($__root)), '/') . '/');

function e($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . BASE_URL . $path);
    exit;
}

function set_flash(string $tipe, string $pesan): void
{
    $_SESSION['flash'] = [$tipe, $pesan];
}

function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_login(): bool
{
    return isset($_SESSION['user']);
}

function is_admin(): bool
{
    return is_login() && $_SESSION['user']['role'] === 'admin';
}

function require_login(): void
{
    if (!is_login()) {
        set_flash('error', 'Silakan login terlebih dahulu.');
        redirect('auth/login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        die('Akses ditolak: halaman ini hanya untuk admin.');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void
{
    $kirim = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $kirim)) {
        http_response_code(403);
        die('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

function post_only(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Metode tidak diizinkan.');
    }
    csrf_check();
}

function form_hapus(string $url, int $id): void
{
    echo '<form method="post" action="' . e(BASE_URL . $url) . '" class="inline" '
        . 'onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">'
        . '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'
        . '<input type="hidden" name="id" value="' . $id . '">'
        . '<button type="submit" class="btn btn-sm btn-danger">Hapus</button></form>';
}

/**
 * Upload sampul buku. Mengembalikan [nama_file, pesan_error].
 * Validasi: ekstensi, MIME asli, dan ukuran maksimal 2 MB.
 */
function upload_sampul(?array $file, ?string $lama = null): array
{
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return [$lama, null];
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [$lama, 'Upload gagal (kode error ' . $file['error'] . ').'];
    }
    if ($file['size'] > 2 * 1024 * 1024) {
        return [$lama, 'Ukuran gambar maksimal 2 MB.'];
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        return [$lama, 'Format gambar harus JPG, JPEG, PNG, atau WEBP.'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
        return [$lama, 'Isi file bukan gambar yang valid.'];
    }
    $dir = __DIR__ . '/../assets/uploads/';
    $nama = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . $nama)) {
        return [$lama, 'Gagal menyimpan file. Cek izin folder assets/uploads.'];
    }
    if ($lama && is_file($dir . $lama)) {
        unlink($dir . $lama);
    }
    return [$nama, null];
}

function hapus_file_sampul(?string $nama): void
{
    $path = __DIR__ . '/../assets/uploads/' . $nama;
    if ($nama && is_file($path)) {
        unlink($path);
    }
}

/** Validasi input buku. Mengembalikan [data, daftar_error]. */
function validasi_buku(array $post, mysqli $conn): array
{
    $d = [
        'judul'       => trim($post['judul'] ?? ''),
        'penulis'     => trim($post['penulis'] ?? ''),
        'tahun'       => (int) ($post['tahun'] ?? 0),
        'stok'        => (int) ($post['stok'] ?? 0),
        'kategori_id' => (int) ($post['kategori_id'] ?? 0),
    ];
    $err = [];
    if ($d['judul'] === '' || mb_strlen($d['judul']) > 150) $err[] = 'Judul wajib diisi (maks. 150 karakter).';
    if ($d['penulis'] === '' || mb_strlen($d['penulis']) > 100) $err[] = 'Penulis wajib diisi (maks. 100 karakter).';
    if ($d['tahun'] < 1000 || $d['tahun'] > (int) date('Y')) $err[] = 'Tahun terbit tidak valid.';
    if ($d['stok'] < 0 || $d['stok'] > 9999) $err[] = 'Stok harus 0 sampai 9999.';
    $s = $conn->prepare('SELECT id FROM kategori WHERE id = ?');
    $s->bind_param('i', $d['kategori_id']);
    $s->execute();
    if ($s->get_result()->num_rows === 0) $err[] = 'Pilih kategori yang valid.';
    return [$d, $err];
}
