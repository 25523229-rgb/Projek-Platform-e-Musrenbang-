<?php
// Simpan aksi yang tertunda, buat kode, lalu pindah ke halaman isi OTP.
function mulai_otp(PDO $pdo, string $aksi, array $data, array $env): void {
    if ($env["APP_ENV"] !== "development") {
        exit("Gateway OTP belum dipasang.");
    }
    $kode = (string) random_int(100000, 999999);
    $st = $pdo->prepare("SELECT no_whatsapp FROM warga WHERE nik = ?");
    $st->execute([$data["nik"]]);
    // Nanti: kirim $kode lewat API WhatsApp gateway di sini, lalu hapus "simulasi".
    $_SESSION["otp"] = [
        "hash" => password_hash($kode, PASSWORD_DEFAULT),
        "kedaluwarsa" => time() + 300,
        "coba" => 0,
        "aksi" => $aksi,
        "data" => $data,
        "nomor" => (string) $st->fetchColumn(),
        "simulasi" => $kode,
    ];
    header("Location: otp.php");
    exit;
}
