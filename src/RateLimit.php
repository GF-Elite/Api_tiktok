<?php
declare(strict_types=1);

class RateLimit
{
    public static function check(): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

        $file = LOG_DIR . '/' . hash('sha256', $ip) . '.json';

        $now = time();

        $data = [];

        if (file_exists($file)) {
            $data = json_decode(
                file_get_contents($file),
                true
            ) ?? [];
        }

        $requests = array_filter(
            $data,
            fn($time) => $time > $now - RATE_WINDOW
        );

        if (count($requests) >= MAX_REQUESTS) {
            Response::error(
                429,
                'Terlalu banyak request. Silakan coba lagi.'
            );
        }

        $requests[] = $now;

        file_put_contents(
            $file,
            json_encode(array_values($requests)),
            LOCK_EX
        );
    }
}
