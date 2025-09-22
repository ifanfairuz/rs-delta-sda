# RS. Delta Surya

mini project dari RS Delta Surya untuk proses rekrutmen.

## Installation

```bash
composer install
```

## Configuration

-   copy `.env.example` to `.env` and edit it

### Database

project ini menggunakan database postgresql, untuk mengkonfigurasi database, edit file `.env` dan ubah `DB_CONNECTION` ke `pgsql`.

### Data Seeding

Setelah database sudah dibuat, jalankan perintah berikut untuk mengimpor data.

```bash
php artisan migrate --seed
```

### DeltaSurya API

setting environment variable berikut pada `.env` file.

| Key                         | Description                  | Default                                   |
| --------------------------- | ---------------------------- | ----------------------------------------- |
| DELTASURYA_API_URL          | URL DeltaSurya API           | `http://recruitment.rsdeltasurya.com/api` |
| DELTASURYA_API_EMAIL        | Email Pengguna DeltaSurya    | ``                                        |
| DELTASURYA_API_PASSWORD     | Password Pengguna DeltaSurya | ``                                        |
| DELTASURYA_API_CACHE        | Cache DeltaSurya API         | `true`                                    |
| DELTASURYA_API_CACHE_TTL    | Cache TTL DeltaSurya API     | `60`                                      |
| DELTASURYA_API_CACHE_PREFIX | Cache Prefix DeltaSurya API  | `deltasurya`                              |

## Running

```bash
composer dev
```

## User Testing

| Username                  | Password | Role       |
| ------------------------- | -------- | ---------- |
| admin@rsdeltasurya.com    | password | `admin`    |
| dokter@rsdeltasurya.com   | password | `dokter`   |
| apoteker@rsdeltasurya.com | password | `apoteker` |
