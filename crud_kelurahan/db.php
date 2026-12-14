<?php
    declare(strict_types=1);
    require __DIR__ . "/config.php";

    $dsn = "mysql:host={$env['DB_HOST']}; port={$env['DB_PORT']};" . "dbname={$env['DB_NAME']}; charset=utf8mb4";

    $pdo = new PDO ($dsn, $env["DB_USER"], $env["DB_PASS"], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
?>