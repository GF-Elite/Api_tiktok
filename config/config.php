<?php
declare(strict_types=1);

define('APP_NAME', 'TikTok Downloader API');
define('APP_VERSION', '1.0.0');

define('API_KEY', 'TKAPI-CHANGE-THIS-SECRET-2026');

define('BASE_URL', 'http://127.0.0.1:8000');

define('DOWNLOAD_DIR', dirname(__DIR__) . '/storage/downloads');
define('LOG_DIR', dirname(__DIR__) . '/storage/logs');

define('YT_DLP', 'yt-dlp');

define('MAX_REQUESTS', 30);
define('RATE_WINDOW', 60);

define('MAX_DOWNLOAD_SIZE', 100 * 1024 * 1024);

date_default_timezone_set('Asia/Jakarta');
