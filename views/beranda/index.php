<?php

declare(strict_types=1);

require __DIR__ . '/../layout/header.php';
?>
<h1><?= htmlspecialchars((string) $judulHalaman, ENT_QUOTES, 'UTF-8') ?></h1>
<p><?= htmlspecialchars((string) $ringkasan, ENT_QUOTES, 'UTF-8') ?></p>
<p><a href="?r=/buku">Kelola Data Buku &raquo;</a></p>
<?php
require __DIR__ . '/../layout/footer.php';
