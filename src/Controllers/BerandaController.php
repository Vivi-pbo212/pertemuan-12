<?php

declare(strict_types=1);

namespace App\Controllers;

class BerandaController
{
    public function index(): void
    {
        $judulHalaman = 'Beranda MVC';
        $ringkasan = 'Aplikasi CRUD sederhana dengan pola MVC (Model-View-Controller) dan Router GET/POST berbasis OOP.';

        require __DIR__ . '/../../views/beranda/index.php';
    }
}
