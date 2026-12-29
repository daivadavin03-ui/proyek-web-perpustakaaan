<?php
$user  = current_user();
$judul = isset($title) ? $title . ' | Perpustakaan' : 'Perpustakaan';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container bar">
        <a class="brand" href="<?= BASE_URL ?>index.php">📚 Perpustakaan</a>
        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="menu-btn" aria-label="Buka menu">☰</label>
        <nav>
            <a href="<?= BASE_URL ?>index.php">Katalog</a>
            <?php if ($user): ?>
                <a href="<?= BASE_URL ?>pages/dashboard.php">Dashboard</a>
                <?php if (is_admin()): ?>
                    <a href="<?= BASE_URL ?>pages/kategori.php">Kategori</a>
                    <a href="<?= BASE_URL ?>pages/buku.php">Buku</a>
                    <a href="<?= BASE_URL ?>pages/peminjaman.php">Peminjaman</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>pages/peminjaman.php">Riwayat Saya</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>auth/logout.php" class="btn btn-sm btn-light">Logout (<?= e($user['nama']) ?>)</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>auth/login.php">Login</a>
                <a href="<?= BASE_URL ?>auth/register.php" class="btn btn-sm btn-light">Daftar</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash[0]) ?>"><?= e($flash[1]) ?></div>
<?php endif; ?>
