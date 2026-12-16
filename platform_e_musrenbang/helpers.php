<?php
    declare(strict_types=1);

    function e(string $s): string {
        return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
    }

    function validation_kelurahan(string $nama_kelurahan, string $kode_wilayah): array {
        $error = [];

        if ($nama_kelurahan === "") {
            $error["nama_kelurahan"] = "nama kelurahan harus diisi";
        }

        if ($kode_wilayah === "") {
            $error["kode_wilayah"] = "kode wilayah wajib diisi";
        } elseif (!preg_match("/^34\.71\.13\.\d{4}$/", $kode_wilayah)) {
            $error["kode_wilayah"] = "kode wilayah tidak valid";
        }

        return $error;
    }    
?>