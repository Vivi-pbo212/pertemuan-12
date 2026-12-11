<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Core/Database.php';
require_once __DIR__ . '/../src/Core/Router.php';
require_once __DIR__ . '/../src/Models/Buku.php';
require_once __DIR__ . '/../src/Controllers/BerandaController.php';
require_once __DIR__ . '/../src/Controllers/BukuController.php';

use App\Controllers\BerandaController;
use App\Controllers\BukuController;
use App\Core\Database;
use App\Core\Router;
use App\Models\Buku;

$pdo = Database::getConnection();
$modelBuku = new Buku($pdo);

$berandaController = new BerandaController();
$bukuController = new BukuController($modelBuku);

$router = new Router();

// Route GET
$router->get('/', fn() => $berandaController->index());
$router->get('/buku', fn() => $bukuController->index());
$router->get('/buku/tambah', fn() => $bukuController->formTambah());
$router->get('/buku/ubah', fn() => $bukuController->formUbah());

// Route POST
$router->post('/buku/simpan', fn() => $bukuController->simpan());
$router->post('/buku/perbarui', fn() => $bukuController->perbarui());
$router->post('/buku/hapus', fn() => $bukuController->hapus());

$route = (string) ($_GET['r'] ?? '/');
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $route);
