# LMS Adhivasindo - Backend API (Laravel)

## Tech Stack

- **Framework:** Laravel 11
- **Database:** MySQL
- **Authentication:** JWT (php-open-source-saver/jwt-auth)
- **PHP:** 8.3

## Persyaratan

- PHP >= 8.2
- Composer
- MySQL

## Instalasi

### 1. Clone repository
\```bash
git clone https://github.com/AdytDwiPutra/TesAdhivasindo.git
cd lms
\```

### 2. Install dependencies
\```bash
composer install
\```

### 3. Copy environment file
\```bash
cp .env.example .env
\```

### 4. Setup database di `.env`
\```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms_adhivasindo
DB_USERNAME=root
DB_PASSWORD=
\```

### 5. Generate key & JWT secret
\```bash
php artisan key:generate
php artisan jwt:secret
\```

### 6. Migrasi & seeder
\```bash
php artisan migrate --seed
\```

### 7. Storage link
\```bash
php artisan storage:link
\```

### 8. Jalankan server
\```bash
php artisan serve --host=0.0.0.0 --port=8100
\```

API berjalan di `http://localhost:8100`

### Demo Akun (Username dan Password)

- **Admin** — admin@lms.com / password
- **Pemateri** — pemateri@lms.com / password
- **Peserta** — peserta@lms.com / password

## Endpoints

### Auth
- `POST /api/auth/register` — Registrasi user baru
- `POST /api/auth/login` — Login & dapat token
- `POST /api/auth/logout` — Logout
- `POST /api/auth/refresh` — Refresh token
- `GET  /api/auth/me` — Data user login

### Modules
- `GET    /api/modules` — List modul
- `POST   /api/modules` — Buat modul baru
- `GET    /api/modules/{id}` — Detail modul
- `PUT    /api/modules/{id}` — Update modul
- `DELETE /api/modules/{id}` — Hapus modul

### Contents
- `GET    /api/contents` — List materi
- `POST   /api/contents` — Buat materi baru
- `GET    /api/contents/{id}` — Detail materi
- `PUT    /api/contents/{id}` — Update materi
- `DELETE /api/contents/{id}` — Hapus materi

### Users
- `GET    /api/users` — List user
- `POST   /api/users` — Tambah user
- `PUT    /api/users/{id}` — Update user
- `DELETE /api/users/{id}` — Hapus user
- `GET    /api/users/pemateri-list` — List pemateri

### Lainnya
- `GET /api/dashboard` — Data dashboard
- `GET /api/schedules` — List jadwal

## Struktur Database

- **users** — Data pengguna (admin, pemateri, peserta)
- **modules** — Modul kompetensi
- **contents** — Materi dalam modul
- **enrollments** — Pendaftaran peserta ke modul
- **schedules** — Jadwal sesi pemateri
- **scores** — Nilai peserta