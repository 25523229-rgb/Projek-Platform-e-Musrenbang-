<?php
require __DIR__ . "/db.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/layout.php";

$otp = $_SESSION["otp"] ?? null;
if (!$otp || $env["APP_ENV"] !== "development") {
    header("Location: ./");
    exit;
}

function selesai(string $status): void {
    unset($_SESSION["otp"]);
    header("Location: ./?status=" . $status);
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!csrf_valid($_POST["csrf"] ?? null)) {
        http_response_code(403);
        exit("Token CSRF tidak valid");
    }
    if (time() > $otp["kedaluwarsa"]) {
        selesai("otp");
    }
    if (password_verify(trim((string) ($_POST["kode"] ?? "")), $otp["hash"])) {
        if ($otp["aksi"] === "vote") {
            try {
                $pdo->prepare("INSERT INTO voting (status_otp, nik, id_usulan) VALUES (1, :nik, :id_usulan)")->execute($otp["data"]);
            } catch (PDOException $e) {
                if ($e->getCode() !== "23000") {
                    throw $e;
                }
                selesai("sudah");
            }
            selesai("didukung");
        }
        $pdo->prepare("INSERT INTO usulan (nik, id_kelurahan, id_kategori, lokasi_detail, deskripsi_usulan, tanggal_usulan)
            VALUES (:nik, :id_kelurahan, :id_kategori, :lokasi_detail, :deskripsi_usulan, CURDATE())")->execute($otp["data"]);
        selesai("terkirim");
    }
    if (++$_SESSION["otp"]["coba"] >= 3) {
        selesai("otp");
    }
    $error = "Kode salah, coba lagi.";
}

halaman_atas("Masukkan kode OTP");
?>
<p>Kode untuk nomor berakhiran <?= e(substr($otp["nomor"], -4)) ?>, berlaku 5 menit.</p>
<p class="pesan">Mode simulasi, kode kamu: <strong><?= e($otp["simulasi"]) ?></strong></p>
<form method="post">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label for="kode">Kode 6 angka</label>
<input id="kode" name="kode" inputmode="numeric" maxlength="6" autocomplete="one-time-code" required>
<div class="salah"><?= e($error) ?></div>
<p><button>Verifikasi</button></p>
</form>
</main></body></html>
