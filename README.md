# PIS HRIS

Sistem informasi kepegawaian untuk **Pesantren Imam Syafi'i**, Sukamakmur, Aceh Besar.

**Versi aplikasi 1.2.0** · [Catatan rilis](docs/CHANGELOG.md) · [Riwayat commit](docs/COMMIT_HISTORY.md) · [Semua commit GitHub](https://github.com/fyusuf85-source/kepegawaian/commits/main)

## Fitur utama

| Area | Cakupan |
|---|---|
| Kepegawaian | Data pegawai, struktur organisasi, keluarga, pendidikan, dokumen, riwayat penempatan |
| Administrasi HRD | Rekrutmen, kontrak, SK, mutasi, surat, persetujuan berjenjang |
| Kehadiran | Presensi GPS dan selfie, jadwal, kalender, izin/cuti, koreksi, dispensasi |
| Penggajian | Periode payroll, komponen, penyesuaian, BPJS, PPh 21, slip PDF |
| Kinerja | KPI, penilaian, dan pembinaan |
| Laporan | Dashboard sesuai peran, grafik kehadiran, rekap presensi dan payroll, ekspor Excel/PDF |
| Tampilan | Layout responsif, kartu tabel di HP, mode gelap, tab profil, validasi bahasa Indonesia |

## Ruang HR

Panduan fitur tugas, siklus pegawai, biodata, pelatihan, analitik, kebutuhan pegawai, dan survei tersedia di [Ruang HR](docs/HR_WORKSPACE.md).

## Menjalankan secara lokal

Prasyarat proyek meliputi PHP 8.3 atau lebih baru, Composer, MySQL, serta Node.js dan npm.

1. Pasang dependensi dan siapkan berkas konfigurasi lokal.

   ```powershell
   composer install
   Copy-Item .env.example .env
   npm install
   npm run build
   ```

2. Sesuaikan konfigurasi basis data lokal di `.env`. Siapkan basis data sebelum menjalankan migrasi.

   ```powershell
   php artisan migrate
   ```

3. Jalankan aplikasi.

   ```powershell
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Data contoh dapat disiapkan dengan seeder sesuai panduan proyek untuk lingkungan pengembangan.

Untuk petunjuk lingkungan dan deployment, lihat [panduan deployment](docs/DEPLOYMENT_GUIDE.md).

## Pemeriksaan

```powershell
php artisan test
python scripts\check_docs.py
```

Hasil pengujian yang sudah dicatat tersedia di [Test Report](docs/TEST_REPORT.md). Hasil lama berlaku untuk tanggal dan versi yang tercantum di laporan.

## Dokumentasi

| Dokumen | Isi |
|---|---|
| [Spesifikasi induk](docs/MASTER_SPECIFICATION.md) | Keputusan dan ruang lingkup |
| [SRS](docs/SRS.md) | Kebutuhan aplikasi |
| [Desain basis data](docs/DATABASE_DESIGN.md) | Struktur data dan ERD |
| [Proses bisnis](docs/BUSINESS_PROCESS.md) | Alur kerja dan persetujuan |
| [UI/UX](docs/UI_UX_SPECIFICATION.md) | Rancangan antarmuka |
| [Kontrol akses](docs/ACCESS_CONTROL.md) | Matriks peran dan cakupan |
| [Arsitektur](docs/TECHNICAL_ARCHITECTURE.md) | Komponen teknis |
| [Roadmap](docs/DEVELOPMENT_ROADMAP.md) | Tahapan pengembangan |
| [Progres](docs/DEVELOPMENT_PROGRESS.md) | Perkembangan proyek |
| [Klarifikasi](docs/CLARIFICATIONS.md) | Keputusan yang masih perlu dijawab |
| [Changelog](docs/CHANGELOG.md) | Perubahan per versi |
| [Riwayat commit](docs/COMMIT_HISTORY.md) · [Semua commit GitHub](https://github.com/fyusuf85-source/kepegawaian/commits/main) | Commit dan daftar berkas yang berubah |

Dokumen sumber proyek tersedia di [Prompt Induk](Prompt_Induk_Aplikasi_Kepegawaian_PIS.md).

## Versi dan pencatatan perubahan

Versi aktif dibaca dari `VERSION` dan ditampilkan di bagian bawah aplikasi. Format versi mengikuti **MAJOR.MINOR.PATCH**.

- **MAJOR** untuk perubahan besar yang memutus kompatibilitas.
- **MINOR** untuk fitur atau peningkatan yang tetap kompatibel.
- **PATCH** untuk perbaikan yang tetap kompatibel.

Setiap perubahan yang masuk rilis dicatat di [Changelog](docs/CHANGELOG.md). Riwayat berkas per commit dapat dibuat ulang dengan perintah berikut.

```powershell
python scripts\update_commit_history.py
```

Sebelum merilis, perbarui `VERSION`, changelog dan catatan pengujian yang benar-benar dijalankan. Setelah commit rilis dibuat, beri tag `v<VERSION>` pada commit tersebut.

## Struktur ringkas

```text
app/              Logika aplikasi dan model
config/           Konfigurasi aplikasi
database/         Migrasi, factory, dan seeder
resources/views/  Halaman Blade
public/           Aset tampilan
routes/           Rute aplikasi
docs/             Spesifikasi dan riwayat
tests/            Pengujian otomatis
VERSION           Versi aplikasi
```
