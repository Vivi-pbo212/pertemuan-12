<?php

declare(strict_types=1);

require __DIR__ . '/../layout/header.php';
?>
<h1><?= htmlspecialchars((string) $judulHalaman, ENT_QUOTES, 'UTF-8') ?></h1>

<?php if ($pesan !== ''): ?>
    <div class="sukses"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<p><a href="?r=/buku/tambah">+ Tambah Buku Baru</a></p>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Kode Buku</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($daftarBuku === []): ?>
            <tr>
                <td colspan="6">Belum ada data buku.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($daftarBuku as $item): ?>
                <?php $idItem = (int) $item['id']; ?>
                <tr>
                    <td><?= htmlspecialchars((string) $idItem, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['kode_buku'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['judul'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['penulis'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $item['tahun_terbit'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <div class="aksi">
                            <a href="?r=/buku/ubah&amp;id=<?= htmlspecialchars((string) $idItem, ENT_QUOTES, 'UTF-8') ?>">Ubah</a>
                            <form method="POST" action="?r=/buku/hapus" onsubmit="return confirm('Hapus data ini?');">
                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $idItem, ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php
require __DIR__ . '/../layout/footer.php';
