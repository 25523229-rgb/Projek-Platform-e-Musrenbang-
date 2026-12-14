<?php
    declare(strict_types=1);

    require __DIR__ . "/../api_helpers.php";
    require __DIR__ . "/../db.php";
    require __DIR__ . "/../mahasiswa_repo.php";
    require __DIR__ . "/../helpers.php";

    $metode = $_SERVER["REQUEST_METHOD"];
    $id = null;

    if (isset($_GET["id"])) {
        $id = filter_var($_GET["id"], FILTER_VALIDATE_INT);
        if ($id === false) {
            kirim_json(["error" => "id harus bilangan bulat"], 400);
        }
    }

    $mhs = null;
    if ($id !== null) {
        $mhs = mhs_cari($pdo, $id);
        if ($mhs === null) {
            kirim_json(["error" => "Data tidak ditemukan"], 404);
        }
    }

    kirim_json(["data" => $mhs ?? mhs_semua($pdo)]);
?>