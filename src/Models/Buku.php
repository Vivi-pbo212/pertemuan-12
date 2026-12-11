<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

class Buku
{
    public function __construct(
        private PDO $pdo,
    ) {
    }

    /** @return array<int, array<string, mixed>> */
    public function semua(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, kode_buku, judul, penulis, tahun_terbit FROM buku ORDER BY id DESC'
        );

        return $stmt->fetchAll();
    }

    /** @return array<string, mixed>|null */
    public function cariById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, kode_buku, judul, penulis, tahun_terbit FROM buku WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $data = $stmt->fetch();

        return $data !== false ? $data : null;
    }

    /** @param array{kode_buku: string, judul: string, penulis: string, tahun_terbit: int} $data */
    public function simpan(array $data): int
    {
        $sql = 'INSERT INTO buku (kode_buku, judul, penulis, tahun_terbit)
                VALUES (:kode_buku, :judul, :penulis, :tahun_terbit)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'kode_buku' => trim($data['kode_buku']),
            'judul' => trim($data['judul']),
            'penulis' => trim($data['penulis']),
            'tahun_terbit' => $data['tahun_terbit'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /** @param array{kode_buku: string, judul: string, penulis: string, tahun_terbit: int} $data */
    public function perbarui(int $id, array $data): bool
    {
        $sql = 'UPDATE buku
                SET kode_buku = :kode_buku,
                    judul = :judul,
                    penulis = :penulis,
                    tahun_terbit = :tahun_terbit
                WHERE id = :id';
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'kode_buku' => trim($data['kode_buku']),
            'judul' => trim($data['judul']),
            'penulis' => trim($data['penulis']),
            'tahun_terbit' => $data['tahun_terbit'],
        ]);
    }

    public function hapus(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM buku WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }
}
