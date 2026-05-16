# 📋 Sistem Absensi SMA

Aplikasi web untuk manajemen absensi siswa SMA berbasis Laravel 11, dengan antarmuka modern menggunakan Bootstrap 5.

## Fitur

- **Multi-role** — Admin dan Guru dengan hak akses berbeda (Spatie Permission)
- **Master Data** — CRUD Kelas, Guru, Siswa, Mata Pelajaran, dan Jadwal
- **Input Absensi** — Guru dapat mencatat kehadiran siswa (Hadir / Sakit / Izin / Alpa) per jadwal dan tanggal
- **Riwayat Absensi** — Filter riwayat berdasarkan jadwal dan tanggal
- **Laporan Rekap** — Rekap kehadiran per kelas per bulan dilengkapi persentase kehadiran

## Tech Stack

| Layer       | Teknologi                                  |
| ----------- | ------------------------------------------ |
| Backend     | Laravel 11                                 |
| Auth & Role | Laravel Breeze + Spatie Laravel Permission |
| Frontend    | Bootstrap 5.3, Bootstrap Icons, Inter Font |
| Database    | MySQL                                      |
| Build Tool  | Vite                                       |

## Persyaratan

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL

## Instalasi

```bash
# Clone repository
git clone <url-repo> absen
cd absen

# Install dependensi PHP
composer install

# Install dependensi JS
npm install

# Salin file environment
cp .env.example .env

# Generate app key
php artisan key:generate
```

Sesuaikan konfigurasi database di file `.env`:

```env
DB_DATABASE=absen
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# Jalankan migrasi dan seeder
php artisan migrate --seed

# Build asset
npm run build
```

## Menjalankan Aplikasi

```bash
php artisan serve
```

Akses di `http://localhost:8000`

## Akun Default

| Role  | Email            | Password |
| ----- | ---------------- | -------- |
| Admin | admin@sma.sch.id | password |

## Struktur Role

- **Admin** — Mengelola seluruh master data (kelas, guru, siswa, mapel, jadwal) dan melihat laporan
- **Guru** — Input absensi sesuai jadwal mengajar dan melihat riwayat absensi

## Lisensi

[MIT](https://opensource.org/licenses/MIT)

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
