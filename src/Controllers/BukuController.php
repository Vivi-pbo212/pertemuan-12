<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Buku;
use InvalidArgumentException;
use Throwable;

class BukuController
{
    public function __construct(
        private Buku $modelBuku,
    ) {
    }

    public function index(string $pesan = '', string $error = ''): void
    {
        $judulHalaman = 'Daftar Buku';
        $daftarBuku = $this->modelBuku->semua();

        require __DIR__ . '/../../views/buku/index.php';
    }

    public function formTambah(string $error = '', array $input = []): void
    {
        $judulHalaman = 'Tambah Buku';
        $mode = 'tambah';
        $buku = array_merge([
            'id' => 0,
            'kode_buku' => '',
            'judul' => '',
            'penulis' => '',
            'tahun_terbit' => 2026,
        ], $input);

        require __DIR__ . '/../../views/buku/form.php';
    }

    public function simpan(): void
    {
        try {
            $data = $this->validasiInput($_POST);
            $this->modelBuku->simpan($data);
            $this->index('Data buku berhasil ditambahkan.');
        } catch (Throwable $e) {
            $this->formTambah($e->getMessage(), $_POST);
        }
    }

    public function formUbah(string $error = '', array $input = []): void
    {
        $id = isset($input['id']) ? (int) $input['id'] : (int) ($_GET['id'] ?? 0);
        $dataLama = $this->modelBuku->cariById($id);

        if ($dataLama === null) {
            $this->index('', 'Data buku tidak ditemukan.');
            return;
        }

        $judulHalaman = 'Ubah Buku';
        $mode = 'ubah';
        $buku = array_merge($dataLama, $input);

        require __DIR__ . '/../../views/buku/form.php';
    }

    public function perbarui(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $data = $this->validasiInput($_POST);
            if ($id <= 0) {
                throw new InvalidArgumentException('ID buku tidak valid.');
            }
            $this->modelBuku->perbarui($id, $data);
            $this->index('Data buku berhasil diperbarui.');
        } catch (Throwable $e) {
            $this->formUbah($e->getMessage(), $_POST);
        }
    }

    public function hapus(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        try {
            if ($id <= 0) {
                throw new InvalidArgumentException('ID buku tidak valid.');
            }
            $this->modelBuku->hapus($id);
            $this->index('Data buku berhasil dihapus.');
        } catch (Throwable $e) {
            $this->index('', $e->getMessage());
        }
    }

    /**
     * @param array<string, mixed> $post
     * @return array{kode_buku: string, judul: string, penulis: string, tahun_terbit: int}
     */
    private function validasiInput(array $post): array
    {
        $kodeBuku = trim((string) ($post['kode_buku'] ?? ''));
        $judul = trim((string) ($post['judul'] ?? ''));
        $penulis = trim((string) ($post['penulis'] ?? ''));
        $tahunTerbit = (int) ($post['tahun_terbit'] ?? 0);

        if ($kodeBuku === '' || $judul === '' || $penulis === '' || $tahunTerbit < 1900 || $tahunTerbit > 2100) {
            throw new InvalidArgumentException('Semua kolom wajib diisi dengan nilai yang valid.');
        }

        return [
            'kode_buku' => $kodeBuku,
            'judul' => $judul,
            'penulis' => $penulis,
            'tahun_terbit' => $tahunTerbit,
        ];
    }
}
