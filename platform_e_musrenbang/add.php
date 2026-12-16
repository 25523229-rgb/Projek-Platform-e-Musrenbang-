<?php
    require __DIR__ . "/crud.php";
    require __DIR__ . "/db.php";
    require __DIR__ . "/csrf.php";

    $nilai = ["nama_kelurahan" => "", "kode_wilayah" => ""];
    $error = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (!csrf_valid($_POST["csrf"] ?? null)) {
            http_response_code(403);
            exit("Token CSRF tidak valid");
        }

        foreach ($nilai as $k => $_) {
            $nilai[$k] = trim($_POST[$k] ?? "");
        }

        $error = validation_kelurahan($nilai["nama_kelurahan"], $nilai["kode_wilayah"]);
        if ($error === []) {
            add_kelurahan($pdo, $nilai["nama_kelurahan"], $nilai["kode_wilayah"]);
            header("Location: kelurahan.php?status=tersimpan");
            exit;
        }
    }
?>

<!DOCTYPE html>
<html>
    <body>
        <form method="post">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <label for="nama_kelurahan">Nama kelurahan</label>
            <input type="text" name="nama_kelurahan" id="nama_kelurahan" value="<?= e($nilai["nama_kelurahan"]) ?>"> <?= e($error["nama_kelurahan"] ?? "") ?><br>

            <label for="kode_wilayah">Kode Wilayah</label>
            <input type="text" name="kode_wilayah" id="kode_wilayah" value="<?= e($nilai["kode_wilayah"]) ?>"> <?= e($error["kode_wilayah"] ?? "") ?><br>

            <button>Simpan</button>
            <a href="kelurahan.php">Batal</a>
        </form>
    </body>
</html>