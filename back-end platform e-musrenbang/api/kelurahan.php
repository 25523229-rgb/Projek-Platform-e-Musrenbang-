<?php
    declare(strict_types=1);

    require __DIR__ . "/../api_helpers.php";
    require __DIR__ . "/../db.php";
    require __DIR__ . "/../crud.php";
    require __DIR__ . "/../helpers.php";

    $metode = $_SERVER["REQUEST_METHOD"];
    $peran = peran_dari_token($env);
    if ($metode !== "GET" && $peran !== "admin") {
        kirim_json(["error" => "Peran anda hanya boleh membaca"], 403);
    }
    $id = null;

    if (isset($_GET["id_kelurahan"])) {
        $id = filter_var($_GET["id_kelurahan"], FILTER_VALIDATE_INT);
        if ($id === false) {
            kirim_json(["error" => "id harus bilangan bulat"], 400);
        }
    }

    if (($metode === "PUT" || $metode === "DELETE") && $id === null) {
        kirim_json (["error" => "Parameter id_kelurahan wajib diisi"], 400);
    }

    $kelurahan = null;
    if ($id !== null) {
        $kelurahan = search_kelurahan($pdo, $id);
        if ($kelurahan === null) {
            kirim_json(["error" => "Data tidak ditemukan"], 404);
        }
    }

    function input_kelurahan(): array {
        $data = baca_json();
        $isi = [];
        foreach (["nama_kelurahan", "kode_wilayah"] as $k) {
            $isi[$k] = is_string($data[$k] ?? null) ? trim($data[$k]) : "";
        }

        $errors = validation_kelurahan($isi["nama_kelurahan"], $isi["kode_wilayah"]);
        foreach (["nama_kelurahan"] as $k) {
            if (strlen($isi[$k]) > 50) {
                $errors[$k] = "Maksimal 50 karakter";
            }
        }

        if ($errors !== []) {
            kirim_json(["error" => "Validasi gagal", "rinci" => $errors], 422);
        }

        return $isi;
    }

    switch ($metode) {
        case "GET":
            kirim_json(["data" => $kelurahan ?? all_kelurahan($pdo)]);
        
        case "POST":
            $isi = input_kelurahan();
            $baru = add_kelurahan($pdo, $isi["nama_kelurahan"], $isi["kode_wilayah"]);
            header("Location: kelurahan.php?id_kelurahan=$baru");
            kirim_json(["data" => search_kelurahan($pdo, $baru)], 201);

        case "PUT":
            $isi = input_kelurahan();
            change_kelurahan($pdo, $id, $isi["nama_kelurahan"], $isi["kode_wilayah"]);
            kirim_json(["data" => search_kelurahan($pdo, $id)]);
        
        case "DELETE":
            delete_kelurahan($pdo, $id);
            kirim_json(["pesan" => "Data dihapus"]);
        
        default:
            header("Allow: GET, POST, PUT, DELETE");
            kirim_json(["error" => "Metode tidak didukung"], 405);
    }
?>