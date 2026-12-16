<?php
    require __DIR__ . "/crud.php";
    require __DIR__ . "/db.php";
    require __DIR__ . "/csrf.php";

    if ($_SERVER ["REQUEST_METHOD"] !== "POST" || !csrf_valid($_POST["csrf"] ?? null)) {
        http_response_code(403);
        exit("Permintaan tidak valid");
    }

    try {
        $jumlah = delete_kelurahan($pdo, (int) ($_POST["id_kelurahan"] ?? 0));
        $status = $jumlah > 0 ? "dihapus" : "tidak_ditemukan";
    } catch (PDOException $e) {
        // 23000 = melanggar foreign key: data masih dipakai tabel lain
        if ($e->getCode() !== "23000") {
            throw $e;
        }
        $status = "dipakai";
    }
    header("Location: kelurahan.php?status=" . $status);
    exit;
?>