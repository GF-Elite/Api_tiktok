<?php
declare(strict_types=1);

class Auth
{
    public static function check(): void
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

        if (!$header && function_exists('getallheaders')) {
            $headers = getallheaders();
            $header = $headers['Authorization'] ??
                      $headers['authorization'] ?? '';
        }

        if (!preg_match('/^Bearer\s+(.+)$/i', $header, $match)) {
            Response::error(401, 'API Key diperlukan.');
        }

        $key = trim($match[1]);

        if (!hash_equals(API_KEY, $key)) {
            Response::error(403, 'API Key tidak valid.');
        }
    }
}
