<?php

declare(strict_types=1);

require __DIR__ . '/../layout/header.php';

$actionUrl = $mode === 'ubah' ? '?r=/buku/perbarui' : '?r=/buku/simpan';
?>
<h1><?= htmlspecialchars((string) $judulHalaman, ENT_QUOTES, 'UTF-8') ?></h1>

<?php if ($error !== ''): ?>
    <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<form class="box" method="POST" action="<?= htmlspecialchars($actionUrl, ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($mode === 'ubah'): ?>
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $buku['id'], ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>

    <label>
        Kode Buku:
        <input type="text" name="kode_buku" required value="<?= htmlspecialchars((string) $buku['kode_buku'], ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
        Judul Buku:
        <input type="text" name="judul" required value="<?= htmlspecialchars((string) $buku['judul'], ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
        Penulis:
        <input type="text" name="penulis" required value="<?= htmlspecialchars((string) $buku['penulis'], ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <label>
        Tahun Terbit:
        <input type="number" name="tahun_terbit" min="1900" max="2100" required value="<?= htmlspecialchars((string) $buku['tahun_terbit'], ENT_QUOTES, 'UTF-8') ?>">
    </label>

    <button type="submit"><?= $mode === 'ubah' ? 'Simpan Perubahan' : 'Simpan Data' ?></button>
</form>

<p><a href="?r=/buku">&laquo; Kembali ke Daftar Buku</a></p>
<?php
require __DIR__ . '/../layout/footer.php';
