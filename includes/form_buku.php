<?php /* Partial form buku. Butuh: $data, $kategori, $errors, $judul_form */ ?>
<section class="card">
    <h1><?= e($judul_form) ?></h1>
    <?php if ($errors): ?>
        <div class="alert alert-error"><ul>
            <?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label>Judul
            <input type="text" name="judul" maxlength="150" value="<?= e($data['judul']) ?>" required>
        </label>
        <label>Penulis
            <input type="text" name="penulis" maxlength="100" value="<?= e($data['penulis']) ?>" required>
        </label>
        <div class="row">
            <label>Tahun Terbit
                <input type="number" name="tahun" min="1000" max="<?= date('Y') ?>" value="<?= e($data['tahun']) ?>" required>
            </label>
            <label>Stok
                <input type="number" name="stok" min="0" max="9999" value="<?= e($data['stok']) ?>" required>
            </label>
        </div>
        <label>Kategori
            <select name="kategori_id" required>
                <option value="">-- Pilih kategori --</option>
                <?php foreach ($kategori as $k): ?>
                    <option value="<?= (int) $k['id'] ?>" <?= (int) $data['kategori_id'] === (int) $k['id'] ? 'selected' : '' ?>>
                        <?= e($k['nama_kategori']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Sampul Buku <small>(JPG/PNG/WEBP, maks. 2 MB)</small>
            <input type="file" name="sampul" accept=".jpg,.jpeg,.png,.webp">
        </label>
        <?php if (!empty($data['sampul'])): ?>
            <img class="thumb-preview" src="<?= BASE_URL ?>assets/uploads/<?= e($data['sampul']) ?>" alt="Sampul saat ini">
        <?php endif; ?>
        <div class="actions">
            <button type="submit" class="btn">Simpan</button>
            <a href="<?= BASE_URL ?>pages/buku.php" class="btn btn-light">Batal</a>
        </div>
    </form>
</section>
