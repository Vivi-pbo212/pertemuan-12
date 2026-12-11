<?php

declare(strict_types=1);

$title = htmlspecialchars((string) ($judulHalaman ?? 'PBO MVC'), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 920px; margin: 24px auto; padding: 0 16px; }
        nav { display: flex; gap: 12px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ddd; }
        nav a { text-decoration: none; color: #1d4ed8; font-weight: bold; }
        form.box { display: grid; gap: 10px; max-width: 480px; padding: 16px; border: 1px solid #ccc; border-radius: 6px; }
        input, button { padding: 8px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f3f4f6; }
        .sukses { color: #166534; background: #dcfce7; padding: 10px; border-radius: 4px; margin-bottom: 12px; }
        .error { color: #991b1b; background: #fee2e2; padding: 10px; border-radius: 4px; margin-bottom: 12px; }
        .aksi { display: flex; gap: 8px; align-items: center; }
    </style>
</head>
<body>
<nav>
    <a href="?r=/">Beranda</a>
    <a href="?r=/buku">Daftar Buku</a>
    <a href="?r=/buku/tambah">Tambah Buku</a>
</nav>
