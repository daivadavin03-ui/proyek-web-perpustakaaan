<?php
// Konfigurasi koneksi database (mysqli)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';            // default XAMPP kosong
$db_name = 'perpustakaan';

try {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Koneksi database gagal. Pastikan MySQL aktif dan database.sql sudah diimpor.');
}

require_once __DIR__ . '/../includes/fungsi.php';
