<?php
    require __DIR__ . "/crud.php";
    require __DIR__ . "/db.php";
    require __DIR__ . "/csrf.php";

    if ($_SERVER ["REQUEST_METHOD"] !== "POST" || !csrf_valid($_POST["csrf"] ?? null)) {
        http_response_code(403);
        exit("Permintaan tidak valid");
    }

    $jumlah = delete_kelurahan($pdo, (int) ($_POST["id_kelurahan"] ?? 0));
    header("Location: index.php?status=" . ($jumlah > 0 ? "dihapus" : "tidak ditemukan"));
    exit;
?>