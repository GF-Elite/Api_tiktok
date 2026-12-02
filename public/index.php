<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

require_once __DIR__ . '/../src/Response.php';
require_once __DIR__ . '/../src/Auth.php';
require_once __DIR__ . '/../src/RateLimit.php';
require_once __DIR__ . '/../src/Downloader.php';

header('X-Content-Type-Options: nosniff');

foreach ([DOWNLOAD_DIR, LOG_DIR] as $directory) {
    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($method === 'GET' && $path === '/') {
    Response::success([
        'name' => APP_NAME,
        'version' => APP_VERSION,
        'status' => 'online',
        'endpoints' => [
            '/api/info',
            '/api/download',
            '/api/file'
        ]
    ], 'API berjalan dengan baik.');

}

if (!str_starts_with($path, '/api/')) {
    Response::error(404, 'Endpoint tidak ditemukan.');
}

Auth::check();
RateLimit::check();

try {
    if ($method === 'GET' && $path === '/api/info') {
        $url = trim($_GET['url'] ?? '');

        if ($url === '') {
            Response::error(400, 'Parameter url diperlukan.');
        }

        $data = Downloader::info($url);

        Response::success($data, 'Informasi video berhasil diambil.');
    }

    if ($method === 'POST' && $path === '/api/download') {
        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            Response::error(400, 'JSON tidak valid.');
        }

        $url = trim($input['url'] ?? '');
        $type = $input['type'] ?? 'video';

        if ($url === '') {
            Response::error(400, 'URL diperlukan.');
        }

        $data = Downloader::download($url, $type);

        Response::success(
            $data,
            'Video berhasil diproses.'
        );
    }

    if ($method === 'GET' && $path === '/api/file') {
        $name = $_GET['name'] ?? '';

        if (
            $name === '' ||
            basename($name) !== $name ||
            !preg_match('/^[a-zA-Z0-9_.-]+$/', $name)
        ) {
            Response::error(400, 'Nama file tidak valid.');
        }

        $file = DOWNLOAD_DIR . '/' . $name;

        if (!is_file($file)) {
            Response::error(404, 'File tidak ditemukan.');
        }

        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        $mime = match ($extension) {
            'mp4' => 'video/mp4',
            'mp3' => 'audio/mpeg',
            'webm' => 'video/webm',
            default => 'application/octet-stream'
        };

        header('Content-Type: ' . $mime);
        header('Content-Length: ' . filesize($file));
        header('Content-Disposition: attachment; filename="' . $name . '"');

        readfile($file);
        exit;
    }

    Response::error(404, 'Endpoint tidak ditemukan.');

} catch (InvalidArgumentException $e) {
    Response::error(400, $e->getMessage());

} catch (Throwable $e) {
    error_log(
        date('c') . ' ' . $e->getMessage() . PHP_EOL,
        3,
        LOG_DIR . '/error.log'
    );

    Response::error(
        500,
        'Terjadi kesalahan saat memproses permintaan.'
    );
}
