<?php
require __DIR__ . "/db.php";
require __DIR__ . "/csrf.php";
require __DIR__ . "/crud_usulan.php";
require __DIR__ . "/otp_lib.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !csrf_valid($_POST["csrf"] ?? null)) {
    http_response_code(403);
    exit("Permintaan tidak valid");
}

$nik = trim((string) ($_POST["nik"] ?? ""));
$id = (int) ($_POST["id_usulan"] ?? 0);
$st = $pdo->prepare("SELECT 1 FROM usulan WHERE id_usulan = ? AND status_verifikasi <> 'ditolak'");
$st->execute([$id]);

if (!warga_terverifikasi($pdo, $nik)) {
    $status = "nik";
} elseif (!$st->fetchColumn()) {
    $status = "gagal";
} else {
    $cek = $pdo->prepare("SELECT 1 FROM voting WHERE nik = ? AND id_usulan = ?");
    $cek->execute([$nik, $id]);
    if (!$cek->fetchColumn()) {
        mulai_otp($pdo, "vote", ["nik" => $nik, "id_usulan" => $id], $env);
    }
    $status = "sudah";
}
header("Location: ./?status=" . $status);
exit;
