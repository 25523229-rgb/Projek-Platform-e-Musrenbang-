<?php
    function all_kelurahan(PDO $pdo): array {
        return $pdo->query("SELECT id_kelurahan, nama_kelurahan, kode_wilayah FROM kelurahan ORDER BY id_kelurahan")->fetchAll();
    }

    function search_kelurahan(PDO $pdo, int $id): ?array {
        $st = $pdo->prepare("SELECT id_kelurahan, nama_kelurahan, kode_wilayah FROM kelurahan WHERE id_kelurahan = :id_kelurahan");
        $st->execute([":id_kelurahan" => $id]);
        return $st->fetch() ?: null;
    }

    function add_kelurahan(PDO $pdo, string $nama_kelurahan, string $kode_wilayah): int {
        $st = $pdo->prepare("INSERT INTO kelurahan (nama_kelurahan, kode_wilayah) VALUES (:nama_kelurahan, :kode_wilayah)");
        $st->execute([":nama_kelurahan" => $nama_kelurahan, ":kode_wilayah" => $kode_wilayah]);
        return (int) $pdo->lastInsertId();
    }

    function change_kelurahan(PDO $pdo, int $id_kelurahan, string $nama_kelurahan, string $kode_wilayah): void {
        $st = $pdo->prepare("UPDATE kelurahan SET nama_kelurahan = :nama_kelurahan, kode_wilayah = :kode_wilayah WHERE id_kelurahan = :id_kelurahan");
        $st->execute([":nama_kelurahan" => $nama_kelurahan, ":kode_wilayah" => $kode_wilayah, ":id_kelurahan" => $id_kelurahan]);
    }

    function delete_kelurahan(PDO $pdo, int $id): int {
        $st = $pdo->prepare("DELETE FROM kelurahan WHERE id_kelurahan = :id_kelurahan");
        $st->execute(["id_kelurahan" => $id]);
        return $st->rowCount();
    }
?>