<?php
declare(strict_types=1);

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../db.php';

try {
    $metode = $_SERVER['REQUEST_METHOD'];
    $peran  = peran_dari_token($env);

    if ($metode !== 'POST') {
        header('Allow: POST');
        kirim_json(['error' => 'Metode tidak didukung, gunakan POST'], 405);
    }

    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $aksi  = $input['aksi'] ?? '';
    $nik   = trim((string)($input['nik'] ?? ''));

    if (!preg_match('/^\d{16}$/', $nik)) {
        kirim_json(['error' => 'NIK harus berupa 16 digit angka'], 422);
    }

    $stmt = $pdo->prepare('SELECT nik, nama_lengkap, no_whatsapp, status_verifikasi_otp FROM warga WHERE nik = :nik');
    $stmt->execute([':nik' => $nik]);
    $warga = $stmt->fetch();

    if (!$warga) {
        kirim_json(['error' => 'NIK tidak terdaftar sebagai warga'], 404);
    }

    if ($aksi === 'minta') {
        $kodeOtp = substr(preg_replace('/\D/', '', md5($nik . 'EMUSRENBANG_OTP')), 0, 6);
        kirim_json([
            'pesan'       => 'Kode OTP simulasi berhasil dibuat',
            'nik'         => $warga['nik'],
            'nama'        => $warga['nama_lengkap'],
            'no_whatsapp' => $warga['no_whatsapp'],
            'kode_otp'    => $kodeOtp
        ]);
    }

    if ($aksi === 'verifikasi') {
        $kodeInput = trim((string)($input['kode_otp'] ?? ''));
        $kodeBenar = substr(preg_replace('/\D/', '', md5($nik . 'EMUSRENBANG_OTP')), 0, 6);

        if ($kodeInput !== $kodeBenar) {
            kirim_json(['error' => 'Kode OTP salah atau tidak sesuai'], 422);
        }

        $update = $pdo->prepare('UPDATE warga SET status_verifikasi_otp = 1 WHERE nik = :nik');
        $update->execute([':nik' => $nik]);

        kirim_json([
            'pesan'                 => 'Verifikasi OTP berhasil, warga terverifikasi',
            'nik'                   => $nik,
            'status_verifikasi_otp' => 1
        ]);
    }

    kirim_json(['error' => 'Parameter aksi wajib diisi: "minta" atau "verifikasi"'], 422);

} catch (Throwable $e) {
    kirim_json([
        'error'  => 'Debug Error OTP',
        'detail' => $e->getMessage(),
        'baris'  => $e->getLine()
    ], 500);
}