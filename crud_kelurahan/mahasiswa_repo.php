<?php
    function mhs_semua(PDO $pdo): array {
        return $pdo->query("SELECT id, nama, nim, email FROM mahasiswa ORDER BY id")->fetchAll();
    }

    function mhs_cari(PDO $pdo, int $id): ?array {
        $st = $pdo->prepare("SELECT id, nama, nim, email FROM mahasiswa WHERE id = :id");
        $st->execute([":id" => $id]);
        return $st->fetch() ?: null;
    }

    function mhs_tambah(PDO $pdo, string $nama, string $nim, string $email): int {
        $st = $pdo->prepare("INSERT INTO mahasiswa (nama, nim, email) VALUES (:nama, :nim, :email)");
        $st->execute([":nama" => $nama, ":nim" => $nim, ":email" => $email]);
        return (int) $pdo->lastInsertId();
    }

    function mhs_ubah(PDO $pdo, int $id, string $nama, string $nim, string $email): void {
        $st = $pdo->prepare("UPDATE mahasiswa SET nama = :nama, nim = :nim, email = :email WHERE id = :id");
        $st->execute([":nama" => $nama, ":nim" => $nim, ":email" => $email, ":id" => $id]);
    }

    function mhs_hapus(PDO $pdo, int $id): int {
        $st = $pdo->prepare("DELETE FROM mahasiswa WHERE id = :id");
        $st->execute([":id" => $id]);
        return $st->rowCount();
    }
?>