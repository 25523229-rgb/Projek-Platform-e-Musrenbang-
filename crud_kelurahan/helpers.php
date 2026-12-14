<?php
    declare(strict_types=1);

    function e(string $s): string {
        return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
    }

    function validasi_mhs(string $nama, string $nim, string $email) {
        $error = [];

        if ($nama === "") {
            $error["nama"] = "nama harus diisi";
        }

        if (!ctype_digit ($nim) || strlen ($nim) !== 8) {
            $error["nim"] = "nim harus 8 digit";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error["email"] = "format email tidak valid";
        }

        return $error;
    }    
?>