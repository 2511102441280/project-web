<?php
/* Butuh: $data, $kategori, $errors, $label_tombol */
?>
<?php if ($errors): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
    <div class="form-grup">
        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">-- Pilih kategori --</option>
            <?php foreach ($kategori as $k): ?>
                <option value="<?= (int)$k['id'] ?>"
                    <?= (string)$k['id'] === (string)$data['kategori_id'] ? 'selected' : '' ?>>
                    <?= e($k['nama']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-grup">
        <label for="nama">Nama barang</label>
        <input type="text" id="nama" name="nama" value="<?= e($data['nama']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="<?= e($data['stok']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="satuan">Satuan (pcs, unit, box, ...)</label>
        <input type="text" id="satuan" name="satuan" value="<?= e($data['satuan']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="0" value="<?= e($data['harga']) ?>" required>
    </div>
    <div class="form-grup">
        <label for="foto">Foto barang (jpg, png, webp, maks. 2 MB)</label>
        <?php if (!empty($foto_lama)): ?>
            <img class="thumb-besar" src="../assets/uploads/<?= e($foto_lama) ?>" alt="Foto saat ini">
            <small>Pilih file baru hanya jika ingin mengganti foto.</small>
    <?php endif; ?>
    <input type="file" id="foto" name="foto"
           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
</div>
    <div class="form-aksi">
        <button type="submit" class="btn"><?= e($label_tombol) ?></button>
        <a class="btn btn-abu" href="dashboard.php">Batal</a>
    </div>
</form>