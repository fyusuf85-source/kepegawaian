# Panduan Operasional Harian — Aplikasi Kepegawaian PIS

Suplemen praktis untuk `docs/DEPLOYMENT_GUIDE.md`. Fokus pada rutinitas operasional, verifikasi antrean/scheduler, dan rilis aset frontend.

## 1. Ringkasan Layanan

| Komponen | Konfigurasi | Catatan |
| --- | --- | --- |
| PHP | 8.4 (CLI `php` atau `.tools/php/php.exe` lokal) | Ekstensi: mbstring, pdo_mysql, gd, zip, xml, bcmath, intl, fileinfo |
| Database | MySQL 8.4 | Port dev lokal 3308 (`pis_kepegawaian`), port test 3307 (`pis_kepegawaian_test`) |
| Queue | `QUEUE_CONNECTION=database` | Worker belum wajib sampai ada job `ShouldQueue`; siapkan untuk notifikasi massal |
| Scheduler | `schedule:run` tiap menit | `backup:db` 02:00, `contracts:remind` 07:00, `hr:remind` 07:15 (Asia/Jakarta) |
| Aset frontend | Vite + Tailwind 4 | Output `public/build` (gitignored); selalu jalankan `npm run build` saat rilis |

## 2. Rutinitas Harian

1. Pastikan MySQL berjalan.
2. Pastikan cron/scheduler server aktif:
   ```cron
   * * * * * cd /var/www/aplikasi-kepegawaian && php artisan schedule:run >> /dev/null 2>&1
   ```
3. Jalankan worker antrean bila dibutuhkan:
   ```powershell
   .\scripts\start-queue-worker.ps1 -Php "php"
   # atau background:
   .\scripts\start-queue-worker.ps1 -Php "php" -Background
   ```
   Di server Linux gunakan Supervisor sesuai `docs/DEPLOYMENT_GUIDE.md`.
4. Verifikasi operasional:
   ```powershell
   .\scripts\verify-operations.ps1 -Php "php"
   ```
   Skrip menampilkan koneksi queue, daftar jadwal, job gagal, dan 3 backup terakhir.

## 3. Backup Database

Perintah artisan `backup:db` membaca kredensial dari `.env` aktif dan memakai `mysqldump` (dapat diatur lewat `MYSQLDUMP_PATH`). Hasil disimpan di `storage/backups` dan backup lebih dari 7 hari dihapus otomatis.

Skrip manual `scripts/backup-db.ps1` memiliki parameter default port 3307; untuk instance produksi lokal (port 3308) jalankan dengan parameter eksplisit:

```powershell
.\scripts\backup-db.ps1 -Port 3308 -DbName pis_kepegawaian
```

## 4. Rilis / Deploy

Gunakan `scripts/deploy-build.ps1` di server (sesuaikan path `php`, `composer`, `npm`):

```powershell
.\scripts\deploy-build.ps1 -Php "php" -Composer "composer" -Npm "npm"
```

Langkah setara secara manual:

```bash
composer install --no-dev --optimize-autoloader --no-interaction
npm ci
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Setelah deploy: restart queue worker, lalu verifikasi `public/build/manifest.json` cocok dengan aset yang tampil di halaman login (cek hash file CSS/JS di HTML).

## 5. Pengujian Sebelum Rilis

```powershell
& .tools\php\php.exe artisan config:clear
& .tools\php\php.exe artisan test
& .tools\php\php.exe artisan config:cache
```

- Test suite menggunakan database `pis_kepegawaian_test` pada port 3307 (lihat `phpunit.xml`).
- `config:clear` wajib sebelum tes karena cache konfigurasi dapat memuat `APP_ENV=production`.
- Setelah tes selesai, pulihkan cache produksi dengan `config:cache` (dan `route:cache`, `view:cache` bila diperlukan).
- CI GitHub Actions (`.github/workflows/ci.yml`) menjalankan PHPUnit dengan MySQL 8.4, `npm run build`, dan `python3 scripts/check_docs.py`.

## 6. Keamanan Operasional

- Jangan commit `.env`; rotasi `APP_KEY`, kredensial DB, dan `ATTENDANCE_DEVICE_TOKEN` sesuai kebijakan.
- Ganti sandi akun default (`admin`, akun `*.demo`) sebelum go-live.
- Pastikan `SESSION_SECURE_COOKIE=true` hanya digunakan di belakang HTTPS.
- Akses administrator ke menu payroll sengaja ditolak (403) sesuai keputusan bisnis; jangan diubah tanpa persetujuan.
- Kebijakan payroll yang belum ditetapkan tercatat sebagai pertanyaan `K-xx` di `docs/CLARIFICATIONS.md` dan harus diputuskan pemilik bisnis.
