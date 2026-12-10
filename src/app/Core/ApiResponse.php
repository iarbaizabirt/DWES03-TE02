<?php

declare(strict_types = 1);

namespace App\Core;

class ApiResponse {
    public static function send(int $code, string $status, string $message, mixed $data = null): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'status' => $status,
            'code' => $code,
            'message' => $message,
            'data' => $data
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

?>