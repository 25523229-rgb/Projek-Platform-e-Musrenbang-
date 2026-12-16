<?php
require __DIR__ . "/db.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/crud_usulan.php";
require __DIR__ . "/otp_lib.php";
require __DIR__ . "/layout.php";

$kelurahan = $pdo->query("SELECT id_kelurahan, nama_kelurahan FROM kelurahan ORDER BY nama_kelurahan")->fetchAll(PDO::FETCH_KEY_PAIR);
$kategori = $pdo->query("SELECT id_kategori, nama_kategori FROM kategori_usulan ORDER BY nama_kategori")->fetchAll(PDO::FETCH_KEY_PAIR);
$nilai = ["nik" => "", "id_kelurahan" => "", "id_kategori" => "", "lokasi_detail" => "", "deskripsi_usulan" => ""];
$error = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_valid($_POST["csrf"] ?? null)) {
        http_response_code(403);
        exit("Token CSRF tidak valid");
    }
    foreach ($nilai as $k => $_) {
        $nilai[$k] = trim((string) ($_POST[$k] ?? ""));
        if ($nilai[$k] === "") $error[$k] = "Wajib diisi.";
    }
    if (!isset($error["nik"]) && !warga_terverifikasi($pdo, $nilai["nik"])) $error["nik"] = "NIK tidak terdaftar atau belum terverifikasi.";
    if (!isset($kelurahan[$nilai["id_kelurahan"]])) $error["id_kelurahan"] = "Pilih kelurahan.";
    if (!isset($kategori[$nilai["id_kategori"]])) $error["id_kategori"] = "Pilih kategori.";
    if (strlen($nilai["lokasi_detail"]) > 200) $error["lokasi_detail"] = "Maksimal 200 karakter.";

    if (!$error) {
        mulai_otp($pdo, "usul", $nilai, $env);
    }
}

halaman_atas("Kirim usulan");
?>
<form method="post">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label for="nik">NIK</label>
<input id="nik" name="nik" inputmode="numeric" maxlength="16" value="<?= e($nilai["nik"]) ?>">
<div class="salah"><?= e($error["nik"] ?? "") ?></div>
<?php foreach (["id_kelurahan" => ["Kelurahan", $kelurahan], "id_kategori" => ["Kategori", $kategori]] as $nama => [$label, $opsi]): ?>
<label for="<?= $nama ?>"><?= $label ?></label>
<select id="<?= $nama ?>" name="<?= $nama ?>">
<option value="">Pilih</option>
<?php foreach ($opsi as $id => $teks): ?>
<option value="<?= (int) $id ?>" <?= $nilai[$nama] === (string) $id ? "selected" : "" ?>><?= e($teks) ?></option>
<?php endforeach; ?>
</select>
<div class="salah"><?= e($error[$nama] ?? "") ?></div>
<?php endforeach; ?>
<label for="lokasi_detail">Lokasi detail</label>
<input id="lokasi_detail" name="lokasi_detail" maxlength="200" value="<?= e($nilai["lokasi_detail"]) ?>">
<div class="salah"><?= e($error["lokasi_detail"] ?? "") ?></div>
<label for="deskripsi_usulan">Deskripsi usulan</label>
<textarea id="deskripsi_usulan" name="deskripsi_usulan" rows="5"><?= e($nilai["deskripsi_usulan"]) ?></textarea>
<div class="salah"><?= e($error["deskripsi_usulan"] ?? "") ?></div>
<p><button>Kirim usulan</button></p>
</form>
</main></body></html>
