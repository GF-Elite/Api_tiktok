<?php
declare(strict_types=1);

class Response
{
    public static function json(
        int $status,
        array $data
    ): void {
        http_response_code($status);

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES |
            JSON_PRETTY_PRINT
        );

        exit;
    }

    public static function success(
        array $data = [],
        string $message = 'Success'
    ): void {
        self::json(200, [
            'success' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    public static function error(
        int $status,
        string $message
    ): void {
        self::json($status, [
            'success' => false,
            'message' => $message
        ]);
    }
}
