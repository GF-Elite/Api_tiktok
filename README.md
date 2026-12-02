
# TikTok Downloader API

REST API untuk mengunduh video TikTok dan audio MP3 menggunakan PHP Native dan yt-dlp secara lokal di Termux Android.

Tidak menggunakan RapidAPI, API downloader berbayar, atau layanan API downloader pihak ketiga.

---

## Features

- Download video TikTok.
- Download audio MP3.
- Mendukung video MP4 jika tersedia.
- Mengambil informasi video.
- Mengambil judul video.
- Mengambil deskripsi video.
- Mengambil thumbnail.
- Mengambil nama uploader.
- Mengambil jumlah penonton jika tersedia.
- API Key Authentication.
- Rate Limiting.
- JSON Response.
- Local Storage.
- REST API.
- Mendukung Android melalui Termux.

## Technologies

| Technology | Description |
|---|---|
| PHP Native | Backend API |
| yt-dlp | Video extractor dan downloader |
| Python | Runtime yt-dlp |
| FFmpeg | Konversi audio/video |
| JSON | Format response |
| Termux | Android environment |

---

## Requirements

Persyaratan:

- Android 64-bit yang mendukung Termux.
- Termux.
- PHP 8.0 atau lebih baru.
- Python.
- yt-dlp.
- FFmpeg.
- Koneksi internet.

---

## Project Structure

```text
TikTokAPI/
│
├── config/
│   └── config.php
│
├── src/
│   ├── Auth.php
│   ├── Response.php
│   ├── RateLimit.php
│   └── Downloader.php
│
├── storage/
│   ├── downloads/
│   └── logs/
│
├── public/
│   └── index.php
│
├── .htaccess
└── README.md
```

---

# Installation

## 1. Update Termux

```bash
pkg update && pkg upgrade -y
```

## 2. Install Dependencies

```bash
pkg install php python ffmpeg git -y
```

## 3. Install yt-dlp

```bash
python -m pip install -U yt-dlp
```

Periksa instalasi:

```bash
php -v
python --version
yt-dlp --version
ffmpeg -version
```

## 4. Create Project Folder

```bash
mkdir -p ~/TikTokAPI
cd ~/TikTokAPI

mkdir -p config
mkdir -p src
mkdir -p public
mkdir -p storage/downloads
mkdir -p storage/logs
```

Masukkan semua file proyek sesuai struktur folder di atas.

---

# API Key Configuration

API ini menggunakan API Key buatan sendiri.

Tidak perlu membeli API Key dari TikTok, OpenAI, atau RapidAPI.

## 1. Generate API Key

Jalankan perintah berikut di Termux:

```bash
php -r "echo 'TKAPI-' . bin2hex(random_bytes(32)) . PHP_EOL;"
```

Contoh hasil:

```text
TKAPI-a83f92d1abcdef1234567890
```

Hasil sebenarnya akan berupa string acak yang lebih panjang.

## 2. Configure API Key

Buka file:

```bash
nano config/config.php
```

Cari:

```php
define('API_KEY', 'TKAPI-CHANGE-THIS-SECRET-2026');
```

Ganti menjadi:

```php
define('API_KEY', 'MASUKKAN_API_KEY_BUATAN_SENDIRI');
```

Simpan dengan:

- CTRL + O
- Enter
- CTRL + X

**Penting:** Jangan membagikan API Key kepada orang lain.

---

# Configuration

File konfigurasi:

```text
config/config.php
```

Pengaturan utama:

```php
define('APP_NAME', 'TikTok Downloader API');
define('APP_VERSION', '1.0.0');

define('API_KEY', 'YOUR_SECRET_API_KEY');

define('BASE_URL', 'http://127.0.0.1:8000');

define('MAX_REQUESTS', 30);
define('RATE_WINDOW', 60);

define('MAX_DOWNLOAD_SIZE', 100 * 1024 * 1024);
```

Keterangan:

| Configuration | Description |
|---|---|
| APP_NAME | Nama aplikasi |
| APP_VERSION | Versi API |
| API_KEY | Kunci autentikasi |
| BASE_URL | Alamat server |
| MAX_REQUESTS | Maksimal request |
| RATE_WINDOW | Periode rate limit |
| MAX_DOWNLOAD_SIZE | Batas ukuran file |

Default rate limit:

30 request per 60 detik per IP.

---

# Running Server

Masuk ke folder proyek:

```bash
cd ~/TikTokAPI
```

Jalankan server:

```bash
php -S 0.0.0.0:8000 -t public public/index.php
```

Server berjalan pada:

```text
http://127.0.0.1:8000
```

Untuk menghentikan server:

```text
CTRL + C
```

---

# API Authentication

Semua endpoint `/api/*` memerlukan autentikasi API Key.

Gunakan HTTP Header:

```http
Authorization: Bearer YOUR_API_KEY
```

Contoh:

```bash
curl \
-H "Authorization: Bearer YOUR_API_KEY" \
http://127.0.0.1:8000/api/info
```

Response jika API Key salah:

```json
{
  "success": false,
  "message": "API Key tidak valid."
}
```

HTTP Status:

- 401: API Key tidak ditemukan.
- 403: API Key tidak valid.
- 429: Rate limit tercapai.

---

# API Endpoints

Base URL:

```text
http://127.0.0.1:8000
```

## 1. API Status

Memeriksa apakah API berjalan.

Method:

```http
GET /
```

Authentication:

Tidak diperlukan.

Example:

```bash
curl http://127.0.0.1:8000
```

Response:

```json
{
  "success": true,
  "message": "API berjalan dengan baik.",
  "data": {
    "name": "TikTok Downloader API",
    "version": "1.0.0",
    "status": "online"
  }
}
```

## 2. Video Information

Mengambil informasi video TikTok.

Method:

```http
GET /api/info
```

Parameter:

| Parameter | Type | Required |
|---|---|---|
| url | String | Yes |

Example:

```bash
curl -G \
-H "Authorization: Bearer YOUR_API_KEY" \
--data-urlencode "url=YOUR_TIKTOK_URL" \
http://127.0.0.1:8000/api/info
```

Response:

```json
{
  "success": true,
  "message": "Informasi video berhasil diambil.",
  "data": {
    "id": "123456789",
    "title": "Contoh Video",
    "description": "Deskripsi video",
    "duration": 30,
    "thumbnail": "https://example.com/thumbnail.jpg",
    "uploader": "username",
    "view_count": 10000
  }
}
```

Nilai di atas hanya contoh. Data aktual bergantung pada informasi yang tersedia dari TikTok.

## 3. Download Video

Mengunduh video TikTok.

Method:

```http
POST /api/download
```

Headers:

```http
Authorization: Bearer YOUR_API_KEY
Content-Type: application/json
```

Request Body:

```json
{
  "url": "YOUR_TIKTOK_URL",
  "type": "video"
}
```

Example:

```bash
curl -X POST \
-H "Authorization: Bearer YOUR_API_KEY" \
-H "Content-Type: application/json" \
-d '{"url":"YOUR_TIKTOK_URL","type":"video"}' \
http://127.0.0.1:8000/api/download
```

Response:

```json
{
  "success": true,
  "message": "Video berhasil diproses.",
  "data": {
    "id": "123456789",
    "title": "Contoh Video",
    "type": "video",
    "filename": "123456789.mp4",
    "size": 1234567,
    "download_url": "http://127.0.0.1:8000/api/file?name=123456789.mp4"
  }
}
```

## 4. Download Audio MP3

Mengunduh audio dari video TikTok.

Method:

```http
POST /api/download
```

Request Body:

```json
{
  "url": "YOUR_TIKTOK_URL",
  "type": "audio"
}
```

Example:

```bash
curl -X POST \
-H "Authorization: Bearer YOUR_API_KEY" \
-H "Content-Type: application/json" \
-d '{"url":"YOUR_TIKTOK_URL","type":"audio"}' \
http://127.0.0.1:8000/api/download
```

Audio MP3 membutuhkan FFmpeg.

## 5. Download File

Mengambil file yang sudah tersimpan di server.

Method:

```http
GET /api/file
```

Parameter:

| Parameter | Description |
|---|---|
| name | Nama file |

Example:

```bash
curl \
-H "Authorization: Bearer YOUR_API_KEY" \
-o video.mp4 \
"http://127.0.0.1:8000/api/file?name=123456789.mp4"
```

File harus tersedia di:

```text
storage/downloads/
```

---

# Error Responses

| HTTP Code | Description |
|---|---|
| 200 | Request berhasil |
| 400 | Parameter atau URL tidak valid |
| 401 | API Key diperlukan |
| 403 | API Key tidak valid |
| 404 | Endpoint atau file tidak ditemukan |
| 429 | Terlalu banyak request |
| 500 | Kesalahan server |

---

# Storage

File hasil download:

```text
storage/downloads/
```

Log error:

```text
storage/logs/error.log
```

Log rate limit:

```text
storage/logs/
```

---

# Troubleshooting

## yt-dlp not found

Periksa:

```bash
which yt-dlp
```

Jika tidak ditemukan:

```bash
python -m pip install -U yt-dlp
```

Jika lokasi executable berbeda, sesuaikan konfigurasi `YT_DLP` di `config/config.php`.

## FFmpeg not found

Jalankan:

```bash
pkg install ffmpeg -y
```

## PHP server tidak berjalan

Periksa:

```bash
php -v
php -m
```

Kemudian jalankan ulang:

```bash
php -S 0.0.0.0:8000 -t public public/index.php
```

## TikTok video unavailable

Kemungkinan penyebab:

- Video sudah dihapus.
- Video bersifat privat.
- Video dibatasi berdasarkan wilayah atau usia.
- TikTok mengubah sistemnya.
- yt-dlp membutuhkan pembaruan.

Perbarui yt-dlp:

```bash
python -m pip install -U yt-dlp
```

## API Key invalid

Periksa konfigurasi:

```bash
nano config/config.php
```

Pastikan API Key yang digunakan pada request sama dengan konfigurasi server.

---

# Security

- Jangan membagikan API Key.
- Jangan menyimpan API Key di repository publik.
- Gunakan HTTPS untuk deployment publik.
- Jangan membuka folder storage secara langsung.
- Gunakan pembatasan request.
- Batasi ukuran file download.
- Gunakan API hanya untuk konten yang boleh diunduh.
- Jangan mengaktifkan layanan publik tanpa pengamanan tambahan.

---

# Limitations

- API berjalan menggunakan yt-dlp lokal.
- Kompatibilitas bergantung pada perubahan TikTok dan yt-dlp.
- Tidak menjamin semua video dapat diunduh tanpa watermark.
- Proses download bersifat sinkron.
- Belum tersedia dashboard admin.
- Belum tersedia multi API Key.
- Belum tersedia antrean download.
- Belum tersedia penghapusan otomatis file lama.
- Penyimpanan menggunakan filesystem lokal, bukan database.

---

# Future Development

Rencana pengembangan:

- [ ] Dashboard Admin
- [ ] API Key Generator
- [ ] Multi API Key
- [ ] Download Statistics
- [ ] Download History
- [ ] Auto Delete Files
- [ ] Swagger API Documentation
- [ ] Download Queue
- [ ] API Usage Monitoring
- [ ] User Management

---

# License

MIT License.

Gunakan proyek ini secara bertanggung jawab dan hormati hak cipta serta ketentuan layanan TikTok.

---

**TikTok Downloader API**

Built with PHP Native + yt-dlp.

Running locally on Termux Android.
