<?php
    declare(strict_types=1);
    require __DIR__ . "/config.php";

    $dsn = "mysql:host={$env['DB_HOST']}; port={$env['DB_PORT']};" . "dbname={$env['DB_NAME']}; charset=utf8mb4";

    try {
        $pdo = new PDO($dsn, $env["DB_USER"], $env["DB_PASS"], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        error_log($e->getMessage());
        exit($env["APP_ENV"] === "development" ? "koneksi gagal : " . htmlspecialchars($e->getMessage()) : "koneksi gagal.");
    }
?>