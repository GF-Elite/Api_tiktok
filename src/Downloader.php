<?php
declare(strict_types=1);

class Downloader
{
    private static function validateUrl(string $url): bool
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $host = strtolower(
            parse_url($url, PHP_URL_HOST) ?? ''
        );

        return $host === 'tiktok.com' ||
               $host === 'www.tiktok.com' ||
               $host === 'm.tiktok.com' ||
               $host === 'vm.tiktok.com' ||
               $host === 'vt.tiktok.com';
    }

    private static function execute(array $command): array
    {
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w']
        ];

        $process = proc_open(
            $command,
            $descriptors,
            $pipes
        );

        if (!is_resource($process)) {
            throw new RuntimeException(
                'Gagal menjalankan yt-dlp.'
            );
        }

        fclose($pipes[0]);

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);

        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = proc_close($process);

        if ($exitCode !== 0) {
            throw new RuntimeException(
                trim($stderr) ?: 'Proses downloader gagal.'
            );
        }

        return [
            'stdout' => trim($stdout),
            'stderr' => trim($stderr)
        ];
    }

    public static function info(string $url): array
    {
        if (!self::validateUrl($url)) {
            throw new InvalidArgumentException(
                'URL TikTok tidak valid.'
            );
        }

        $result = self::execute([
            YT_DLP,
            '--no-warnings',
            '--no-playlist',
            '--skip-download',
            '--dump-single-json',
            $url
        ]);

        $info = json_decode(
            $result['stdout'],
            true
        );

        if (!is_array($info)) {
            throw new RuntimeException(
                'Gagal membaca informasi video.'
            );
        }

        return [
            'id' => $info['id'] ?? null,
            'title' => $info['title'] ?? null,
            'description' => $info['description'] ?? null,
            'duration' => $info['duration'] ?? null,
            'thumbnail' => $info['thumbnail'] ?? null,
            'uploader' => $info['uploader'] ?? null,
            'view_count' => $info['view_count'] ?? null
        ];
    }

    public static function download(
        string $url,
        string $type = 'video'
    ): array {
        if (!self::validateUrl($url)) {
            throw new InvalidArgumentException(
                'URL TikTok tidak valid.'
            );
        }

        if (!in_array($type, ['video', 'audio'], true)) {
            throw new InvalidArgumentException(
                'Tipe download tidak valid.'
            );
        }

        $info = self::info($url);

        $id = preg_replace(
            '/[^a-zA-Z0-9_-]/',
            '',
            (string) $info['id']
        );

        if ($id === '') {
            throw new RuntimeException(
                'ID video tidak ditemukan.'
            );
        }

        $template = DOWNLOAD_DIR . '/' . $id . '.%(ext)s';

        $command = [
            YT_DLP,
            '--no-warnings',
            '--no-playlist',
            '--no-progress',
            '--max-filesize',
            (string) MAX_DOWNLOAD_SIZE,
            '--output',
            $template
        ];

        if ($type === 'audio') {
            $command[] = '-x';
            $command[] = '--audio-format';
            $command[] = 'mp3';
        } else {
            $command[] = '-f';
            $command[] = 'best[ext=mp4]/best';
            $command[] = '--merge-output-format';
            $command[] = 'mp4';
        }

        $command[] = '--print';
        $command[] = 'after_move:filepath';
        $command[] = $url;

        $result = self::execute($command);

        $path = $result['stdout'];

        if (!is_file($path)) {
            throw new RuntimeException(
                'File hasil download tidak ditemukan.'
            );
        }

        if (filesize($path) > MAX_DOWNLOAD_SIZE) {
            @unlink($path);

            throw new RuntimeException(
                'Ukuran file melebihi batas.'
            );
        }

        $filename = basename($path);

        return [
            'id' => $id,
            'title' => $info['title'],
            'type' => $type,
            'filename' => $filename,
            'size' => filesize($path),
            'download_url' => BASE_URL .
                '/api/file?name=' . rawurlencode($filename)
        ];
    }
}
