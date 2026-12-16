<?php
declare(strict_types=1);

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../usulan_repo.php';

$metode = $_SERVER['REQUEST_METHOD'];
$peran = peran_dari_token($env);

if ($metode !== 'GET') {
    header('Allow: GET');
    kirim_json(['error' => 'Metode tidak didukung, gunakan GET'], 405);
}

kirim_json(['data' => usulan_rekap($pdo)]);