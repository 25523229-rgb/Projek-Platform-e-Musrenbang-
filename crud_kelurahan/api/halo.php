<?php
    declare(strict_types=1);

    header("Content-Type: application/json; charset=utf-8");

    $balasan = [
        "pesan" => "Halo dari API pertama saya",
        "waktu" => date("Y-m-d H:i:s"), 
        "topik" => ["PHP", "REST", "JSON"],
    ];

    echo json_encode($balasan);
?>