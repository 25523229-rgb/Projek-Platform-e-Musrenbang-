<?php
    declare(strict_types=1);
    function loadEnv(string $path): array {
        if (!is_file($path)) {
        throw new RuntimeException("Berkas .env tidak ditemukan: $path");
        }
        return parse_ini_file($path, false, INI_SCANNER_RAW);
    }
    $env = loadEnv(__DIR__ . '/.env');
?>