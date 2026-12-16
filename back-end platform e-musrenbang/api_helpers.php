<?php
    declare (strict_types=1);

    function kirim_json(mixed $data, int $status = 200): never {
        http_response_code($status);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode ($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        exit;
    }

    function baca_json(): array {
        $jenis = $_SERVER["CONTENT_TYPE"] ?? "";
        if (!str_starts_with($jenis, "application/json")) {
            kirim_json(["error" => "Content-Type harus application/json"], 415);
        }

        $data = json_decode(file_get_contents("php://input"), true);
        if (!is_array($data)) {
            kirim_json(["error" => "Badan permintaan bukan JSON yang valid"], 400);
        }

        return $data;
    }

    set_exception_handler(function (Throwable $e): void {
        error_log($e->getMessage());
        kirim_json(["error" => "Terjadi galat di server"], 500);
    });

    function peran_dari_token(array $env): string {
        $header = $_SERVER["HTTP_AUTHORIZATION"] ?? "";
        if (!preg_match('/^Bearer (\S+)$/', $header, $cocok)) {
            header ("WWW-Authenticate: Bearer");
            kirim_json(["error" => "Token tidak ada"], 401);
        }

        $daftar = [
            "admin" => "API_TOKEN_ADMIN",
            "baca" => "API_TOKEN_BACA",
        ];

        foreach ($daftar as $peran => $kunci) {
            $token = $env[$kunci] ?? "";
            if ($token !== "" && hash_equals($token, $cocok[1])) {
                return $peran;
            }
        }
        header ("WWW-Authenticate: Bearer");
        kirim_json(["error" => "Token tidak valid"], 401);
    }
?>