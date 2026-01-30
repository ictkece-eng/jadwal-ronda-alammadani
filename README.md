# Ronda Almadani (PHP + Bootstrap)

Aplikasi web sederhana (mobile-first) untuk informasi **jadwal ronda** dan **tabel koordinator ronda**, plus **login admin** dan **login user Almadani**.

## Jalankan di XAMPP (Windows)

1. Pastikan Apache aktif.
2. Buka folder ini via browser:
   - `http://localhost/ronda%20almadani/Ronda-Almadani/public/`

> Jika path kamu berbeda, sesuaikan dengan lokasi di `htdocs`.

## Konfigurasi Database (TiDB Cloud)
### Koneksi tanpa SSL (Non-SSL)
Jika kamu tidak ingin menggunakan SSL (misal untuk development lokal atau MySQL biasa), cukup tambahkan di file `.env`:

```
DB_SSL_REQUIRED=false
```

Dengan ini, koneksi database akan dibuat tanpa sertifikat CA (tanpa SSL). Tidak perlu mengisi DB_SSL_CA_PATH atau DB_SSL_CA_PEM.


- Edit file `.env` (jangan commit).
- Isi:
  - `DB_HOST`, `DB_PORT` (default TiDB Cloud 4000), `DB_NAME`
  - `DB_USER`, `DB_PASS`

Alternatif: isi satu variabel saja:
- `DATABASE_URL=mysql://user:pass@host:port/db`

### TLS/SSL (disarankan)
TiDB Cloud biasanya membutuhkan koneksi TLS.
- Download CA certificate dari TiDB Cloud (menu connect).
- Simpan misalnya ke `config/certs/tidb-ca.pem`
- Set `DB_SSL_CA_PATH` di `.env`

## Setup tabel
Jalankan query dari folder `database/` di client MySQL kamu:
- `database/schema.sql`
- `database/seed.sql`

Alternatif paling gampang (sekali jalan):
- `database/setup.sql` (CREATE DATABASE + schema + seed + tabel `sessions`)

Login default dari seed:
- Admin: `admin` / `admin12345`
- User Almadani: `almadani` / `almadani12345`

> Setelah login pertama, ganti password di database (seed hanya untuk dev).

## Routes
- `/` Home
- `/login` Login user Almadani
- `/admin/login` Login admin
- `/admin` Dashboard admin (butuh login admin)
- `/admin/schedules` CRUD jadwal ronda (admin)
- `/admin/coordinators` CRUD koordinator (admin)
- `/logout` Logout

## Deploy ke Vercel

Project ini sudah disiapkan untuk Vercel dengan:
- `api/index.php` (serverless entry)
- `vercel.json` (route semua request ke `api/index.php`)

Catatan penting: Vercel saat ini merekomendasikan **PHP lewat community runtime** `vercel-php` (bukan builder lama `@vercel/php`).

Jika saat buka link Vercel malah seperti **download file**, biasanya karena Vercel sempat melayani `public/index.php` sebagai file statis (bukan dieksekusi). Karena itu konfigurasi menggunakan `routes` untuk memastikan semua request masuk ke `/api/index.php`.

Yang kamu lakukan di Vercel:
1. Import repo ini ke Vercel.
2. Di Vercel Project Settings → Environment Variables, set minimal salah satu:
  - `DATABASE_URL` (disarankan)
  - atau `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`
3. TLS (untuk TiDB Cloud Serverless biasanya wajib):
  - Cara paling gampang di Vercel: set `DB_SSL_CA_PEM` lalu paste isi file CA (.pem) termasuk baris `BEGIN CERTIFICATE` sampai `END CERTIFICATE`.
  - Alternatif: `DB_SSL_CA_PATH` jika file CA ikut dideploy.
4. Untuk stabilitas login/session di serverless, set:
  - `SESSION_DRIVER=db`
  - `SESSION_TTL=1440`
  Pastikan kamu sudah menjalankan `database/schema.sql` (atau `database/setup.sql`) agar tabel `sessions` ada.

Catatan: karena Vercel itu serverless, session file bisa kurang stabil (instance bisa berganti). Project ini sudah mendukung **DB-backed sessions** via `SESSION_DRIVER=db` agar login/CSRF lebih stabil.
