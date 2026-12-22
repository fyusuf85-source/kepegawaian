# CHANGELOG — Aplikasi Kepegawaian PIS

Format mengikuti [Keep a Changelog](https://keepachangelog.com/id/1.1.0/) dan versi semantik.

## [Belum dirilis]

### Operasional
- Kontrol Tahap 5 (`payroll.stage5_configured`) dinyalakan di basis data produksi lokal melalui halaman Pengaturan, tercatat pada log audit (peristiwa `update`, id 151). Seluruh tarif, rumus, parameter, tarif BPJS, TER PPh 21, dan PTKP 2026 sudah terisi sehingga `PayrollConfigurationService::check()` mengembalikan `ready=true`.
- Windows Task Scheduler `PIS-HRIS-ScheduleRun` didaftarkan (tiap menit, menjalankan `artisan schedule:run` dari folder aplikasi, log ke `storage/logs/scheduler.log`), sehingga backup harian 02.00 serta pengingat kontrak 07.00 dan ruang HR 07.15 berjalan otomatis.
- `storage/backups` masuk `.gitignore` agar hasil `backup:db` tidak ikut ter-commit.
- Dokumentasi port disamakan: aplikasi 3308, pengujian 3307.

### Diperbaiki
- Prorata THR memakai pecahan bulan (`diffInMonths()` Carbon 3) sehingga nilainya lebih besar dari ketentuan; kini dihitung per bulan kerja penuh dan dibatasi 12 bulan.
- Label status Aktif pada tabel Data Pegawai.
- Logo PIS pada sidebar dan login, serta ikon tab browser dan aplikasi.
- Ekspor rekap penggajian pada Pusat Laporan gagal ketika periode belum memiliki run payroll.
- Halaman pratinjau UI tidak lagi dapat dibuka tanpa login; akses dibatasi pada pengguna dengan izin pengaturan.
- Halaman pratinjau UI memakai aset Vite lokal, tidak lagi bergantung pada CDN yang diblokir CSP produksi.
- Suite pengujian payroll kembali hijau: konfigurasi Tahap 5 disahkan secara eksplisit pada lingkungan uji, tanpa mengubah gerbang di produksi.

### Keamanan
- Cookie sesi produksi kini wajib HTTPS (`SESSION_SECURE_COOKIE=true`), dan endpoint sinkronisasi mesin presensi memakai token Bearer `ATTENDANCE_DEVICE_TOKEN` yang diisi nilai acak.

### Diketahui (belum diperbaiki)
- Perhitungan payroll berjalan untuk 11 pegawai (diuji 22-12-2026 dalam transaksi yang dibatalkan: 11 baris, 66 detail, 6 komponen, gross Rp1.638.313–Rp1.640.000, net Rp1.594.746–Rp1.596.400). Namun **BPJS Kesehatan dan PPh 21 belum muncul** karena seluruh 11 profil payroll masih `bpjs_health_participates=0` dan `tax_status` kosong.
- Komponen tunjangan beras, uang snack, dan transport juga belum muncul karena `transport_distance_km` dan `snack_days` masih kosong pada semua profil.
- Seluruh 11 pegawai masih berstatus data DEMO.
- Pertanyaan klarifikasi 🔴 K-01 sampai K-04 dan K-09 belum dijawab, sehingga rumus tunjangan kehadiran MSU/SD, hubungan gaji harian dengan basis pendidikan, kenaikan 5%, peningkatan pendidikan 15%, dan metode PPh 21 masih berupa asumsi.
- Kunci periode belum dapat diuji karena memerlukan persetujuan HRD, Keuangan, dan Pimpinan serta run berstatus `final`.

### Pengujian
- 45 tes baru untuk kalkulator lembur, THR, PPh 21 tahunan, ekspor Coretax, cicilan pinjaman, dan API sinkronisasi presensi; total suite 142 tes / 591 assertion.

## [1.2.0] — 18-12-2026 — Ruang HR

### Ditambahkan
- Ruang HR untuk tugas, checklist onboarding/offboarding, pengajuan biodata, pelatihan, analitik, rencana pegawai, dan survei.
- Pengingat harian untuk tugas, persetujuan, dokumen, masa percobaan, serta sertifikat.
- Linimasa karier pada profil pegawai.

### Pemeliharaan repositori
- Catatan percakapan, catatan setup lokal, berkas query lokal, dan halaman welcome bawaan dikeluarkan dari Git. Salinan lokal dipertahankan.
- Folder BAHAN dikeluarkan dari repositori dan diabaikan oleh Git. Berkas lokal dipertahankan.

## [1.1.0] — 18-12-2026 — Penyempurnaan tampilan dan alur kerja

### Ditambahkan
- Mode gelap dan terang dengan pilihan tersimpan di browser.
- Kalender kepegawaian untuk hari libur, jadwal pribadi, dan cuti sesuai cakupan.
- Tab profil pegawai dan profil saya, ringkasan persetujuan, serta filter pengguna berdasarkan status dan peran.
- Ekspor PDF rekap presensi dan penggajian.
- Versi aplikasi terpusat di `VERSION` dan ditampilkan pada antarmuka.

### Diperbaiki
- Dashboard menampilkan jumlah hadir termasuk terlambat dan pulang awal, dengan ringkasan sesuai peran.
- Pesan validasi bahasa Indonesia dan pesan per kolom pada formulir.
- Tabel utama menyesuaikan layar HP, navigasi formulir lebih ringkas, serta warna tema gelap diperbarui.
- Pratinjau lama diarsipkan dan tampilan dashboard dipusatkan.
- Laporan eksekutif memperjelas periode penggajian.

---

## [1.0.0] — 15-12-2026 — Go-live: Domain Produksi & Hardening

### Ditambahkan
- Autentikasi dua faktor (TOTP) opsional per pengguna memakai `pragmarx/google2fa-laravel`: kolom `google2fa_secret` (cast `encrypted`) dan `google2fa_enabled`, tantangan OTP pada halaman login, pembatasan 5 percobaan/60 detik, serta pembatalan alur 2FA.
- Middleware `SecurityHeaders`: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`, CSP, dan HSTS saat HTTPS.
- Antrean presensi offline di `resources/js/app.js` (IndexedDB `PisAttendanceDB`): presensi disimpan di perangkat saat jaringan mati dan disinkronkan otomatis ketika kembali online.
- Backup basis data harian pukul 02.00 Asia/Jakarta melalui Laravel Scheduler (`scripts/backup-db.ps1`) dan Windows Task Scheduler `PIS-HRIS-ScheduleRun`.
- Seeder tren presensi untuk mengisi grafik dashboard.
- Halaman `.env.example` sebagai templat konfigurasi.

### Diperbaiki
- Sinkronisasi antrean offline kini menangani sesi kedaluwarsa (HTTP 419/401): pengguna diminta login ulang dan data tetap tersimpan, tidak lagi gagal diam-diam.
- Rahasia 2FA tidak lagi tersimpan sebagai teks biasa; data lama dibersihkan.
- Menu sidebar: ikon kiri berukuran seragam `18px`, judul di tengah, chevron bawah di kanan; seluruh bagian dapat dilipat.
- `.env` produksi: `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `SESSION_ENCRYPT=true`, `LOG_LEVEL=info`, `APP_URL=https://hris.pis.sch.id`; konfigurasi di-cache.
- Email memakai `MAIL_MAILER=log` sampai kredensial SMTP tersedia.

### Catatan
- Presensi offline dicatat memakai waktu server saat sinkronisasi (bukan waktu unggah awal) untuk mencegah manipulasi waktu absensi.
- 2FA bersifat opt-in; administrator dan akun DEMO tetap dapat masuk tanpa OTP sampai diaktifkan.

---

## [0.8.0] — 22-11-2026 — Tahap 8: Finalisasi, Keamanan, & Deployment

### Ditambahkan
- Modul KPI & Pembinaan (Tahap 6): Migrasi tabel `kpi_*` dan `coaching_records`, template indikator berbobot 100%, alur penilaian Penilai -> Verifikasi HRD -> Persetujuan Pimpinan, catatan pembinaan dengan persetujuan.
- Dashboard & Laporan (Tahap 7): Dashboard khusus peran dengan metrik real-time (KPI avg, payroll net, pending approval, employee stats), laporan rekap absensi bulanan, laporan payroll per periode dengan ekspor Excel terpadu.
- Notifikasi sistem untuk KPI dan Pembinaan (Tahap 7.3).
- Pengujian & Keamanan (Tahap 8): 82 pengujian otomatis (398 asersi) lulus 100%. Proteksi IDOR pada profil, slip gaji, dan laporan. Pengalihan tamu ke login. Masking NIK tanpa izin sensitif.
- Panduan Deployment (`docs/DEPLOYMENT_GUIDE.md`): Langkah instalasi produksi, Supervisor worker, dan checklist keamanan.

### Diperbaiki
- Ekspor `PayrollReportExport` diperbarui untuk mendukung sumber data `PayrollPeriod` maupun `PayrollRun` secara polimorfik.
- Pencegahan penilaian diri sendiri pada modul KPI.
- Sinkronisasi `KpiTemplateSeeder` ke `DatabaseSeeder`.

---

## [0.5.0] — 22-11-2026 — Tahap 5: Penggajian (Payroll)

### Ditambahkan
- Mesin Payroll: Snapshot absensi, kalkulasi gaji harian/bulanan, tunjangan jabatan/pendidikan/transportasi/masa kerja.
- Kalkulator BPJS: JKK/JKM (Pemberi Kerja), JHT (Pemberi Kerja + Pegawai), BPJS Kesehatan.
- Kalkulator PPh 21: Mendukung kategori TER A/B/C sesuai tarif resmi 2024, potongan pajak ditanggung yayasan/pegawai.
- Alur Persetujuan Payroll: HRD -> Keuangan -> Pimpinan.
- Slip Gaji PDF Privat: Terintegrasi dengan sistem penyimpanan berkas aman.
- Penyesuaian Gaji (Manual Adjustment): Penambahan/potongan luar sistem dengan alur persetujuan.
- Laporan Operasional: Rekap transfer bank, BPJS, dan Pajak.

---

## [0.4.0] — 18-11-2026 — Tahap 4: Presensi dan Izin/Cuti

### Ditambahkan
- Presensi GPS: Validasi radius kantor, akurasi sinyal, dan foto selfie wajib.
- Idempotensi Presensi: Mencegah data ganda akibat gangguan jaringan.
- Penanganan Shift Lintas Malam: Otomatisasi baris absensi untuk jam kerja melewati pukul 00:00.
- Modul Izin/Cuti: Pengajuan mandiri, validasi saldo cuti tahunan, lampiran dokumen sakit, alur persetujuan Atasan -> HRD.
- Koreksi & Dispensasi: Perubahan data absensi lewat jalur persetujuan.

---

## [0.3.0] — 18-11-2026 — Tahap 3: Rekrutmen dan Administrasi HRD

### Ditambahkan
- 3 migration baru: rekrutmen (`job_vacancies`, `applicants`, `applicant_documents`, `interviews`, `applicant_scores`), administrasi HRD (`employment_contracts`, `decrees`, `mutations`, `employee_letters`), persetujuan/notifikasi (`approval_flows`, `approval_flow_steps`, `approval_instances`, `approval_actions`, `notifications`).
- Rekrutmen: CRUD lowongan + status buka/tutup, pelamar + unggah dokumen privat, tahapan seleksi, jadwal & hasil wawancara, penilaian berbobot dengan validasi total 100, keputusan penerimaan.
- Konversi pelamar → pegawai tanpa input ulang identitas: NIP otomatis, cegah konversi ganda dan NIK duplikat, penempatan awal + riwayat status.
- Kontrak kerja: draf, perpanjangan tertaut ke kontrak lama, PDF dari template, status sesuai desain DB, pengingat H-30/H-14/H-7.
- SK: jenis pengangkatan/penempatan/perubahan jabatan/mutasi/pemberhentian, PDF, alur persetujuan, penerbitan SK dari mutasi.
- Mutasi: usulan perubahan unit/jabatan/atasan, persetujuan dua tingkat, penerapan menutup penempatan aktif H-1 dan membuat baris penempatan baru.
- Surat: teguran/pembinaan/pemberhentian/keterangan, PDF, persetujuan, penandaan terkirim.
- Mesin persetujuan generik 4 tabel: langkah per jenis dokumen, cakupan `all`/`unit`/`self`, larangan menyetujui pengajuan sendiri, riwayat aksi.
- Notifikasi dalam aplikasi + badge navigasi, dedupe pengingat kontrak, tanda baca.
- Perintah `contracts:remind` dan jadwal harian 07:00 Asia/Jakarta.
- Seeder alur persetujuan (`contract`, `decree`, `mutation`, `letter`) dan template dokumen `KONTRAK-UMUM`, `SK-UMUM`, `SURAT-UMUM`.
- 9 pengujian baru/berubah: 38 pengujian otomatis (213 assertion) lulus pada MySQL `pis_kepegawaian_test`.

### Diperbaiki
- Lowongan yang dibuka hari ini dianggap belum dibuka akibat perbandingan UTC vs Asia/Jakarta (`JobVacancy::isOpen`).
- Pengingat kontrak salah hitung hari karena selisih zona waktu (`ContractService::sendReminders`).
- Unduhan PDF gagal (HTTP 500) ketika nomor dokumen memuat `/`; nama berkas kini dibersihkan lewat `Format::filename()`.
- Asumsi urutan riwayat penempatan pada pengujian diselaraskan dengan relasi `orderByDesc`.

### Catatan
- Format nomor resmi NIP/kontrak/SK/surat masih sementara (`KTR/SK/SRT/{tahun}/{urut}`) sampai klarifikasi K-18 dijawab.
- Langkah persetujuan Yayasan belum di-seed karena menunggu K-26.
- Durasi masa percobaan belum dihitung otomatis (K-08); tanggal probation diisi manual.
- Tampilan PDF dan uji peramban nyata belum ditinjau manusia; notifikasi baru dalam aplikasi (K-34).

---

## [0.2.0] — 18-11-2026 — Tahap 2: Fondasi Sistem

### Ditambahkan
- Proyek Laravel 13.43.0 + PHP 8.3.36 + MySQL 8.4.9, Blade + Tailwind CSS 4 + Vite.
- 18 migration MySQL: pengguna/akses, organisasi, pegawai, data pribadi, administrasi pegawai, jadwal, pengaturan, sistem.
- Autentikasi: login username/email, pembatasan percobaan, riwayat login, akun nonaktif, kewajiban ganti sandi, logout.
- RBAC: 6 peran, 114 permission (dibangkitkan dari `ACCESS_CONTROL.md`), `Gate::before`, middleware `permission`, cakupan unit organisasi.
- CRUD master: unit organisasi (hierarki + level otomatis), jabatan, lokasi kerja, jenjang pendidikan, shift, jadwal kerja, penugasan jadwal, hari libur, template dokumen.
- Master pegawai: CRUD, NIP otomatis `PIS-{tahun}-{urut:4}`, NIK terenkripsi + hash unik, foto privat, data keluarga, pendidikan, rekening, dokumen + verifikasi, riwayat status & penempatan.
- Profil penggajian: pendidikan, tanggungan, status pajak, BPJS/NPWP terenkripsi, nilai dasar khusus dengan alasan (khusus Keuangan).
- Impor dan ekspor pegawai berbasis Excel, template resmi, pencatatan `import_batches` beserta galat per baris.
- Audit trail append-only dengan penyamaran data sensitif, riwayat login, pengaturan sistem.
- Pengguna & peran: CRUD pengguna, reset sandi sementara, aktif/nonaktif, editor matriks hak akses.
- Seeder: 114 permission, 6 peran, master DEMO, 6 akun DEMO, 5 pegawai DEMO.
- 29 pengujian otomatis (106 assertion) pada MySQL `pis_kepegawaian_test`.

### Diperbaiki
- Model `Education` dan `EmployeeEducation` memakai nama tabel yang benar.
- Rute tambah pegawai memakai segmen Indonesia (`/pegawai/tambah`), bukan bawaan `resource`.
- Kolom `bpjs_*` diperlebar menjadi `TEXT` agar nilai terenkripsi tidak terpotong.
- Factory pengguna mengisi `is_active` dan `must_change_password` secara eksplisit.

### Catatan
- Livewire terpasang tetapi belum dipakai; antarmuka memakai controller + Blade.
- Tarif PPh 21/PTKP tetap kosong sampai klarifikasi K-09.
- Payroll, presensi GPS, PDF slip/SK belum diimplementasikan.
- Data DEMO wajib diberi label dan tidak boleh dicampur data produksi.

---
## [0.1.0] — 18-11-2026 — Tahap 1: Blueprint

### Ditambahkan
- `docs/MASTER_SPECIFICATION.md` — keputusan dan spesifikasi induk.
- `docs/SRS.md` — 113 kebutuhan fungsional, 17 aturan bisnis, 17 kebutuhan non-fungsional, 17 use case.
- `docs/DATABASE_DESIGN.md` — ERD 5 domain, spesifikasi 71 tabel domain + 7 tabel framework, urutan migration, seed, aturan integritas.
- `docs/BUSINESS_PROCESS.md` — 15 diagram proses bisnis, matriks persetujuan, SLA usulan.
- `docs/UI_UX_SPECIFICATION.md` — design system, navigasi per peran, spesifikasi halaman, alur presensi mobile.
- `docs/ACCESS_CONTROL.md` — 114 permission, matriks 6 peran, scope data, kewenangan persetujuan.
- `docs/TECHNICAL_ARCHITECTURE.md` — stack terverifikasi (Laravel 13, PHP 8.4, MySQL 8.4), keamanan, backup, deployment.
- `docs/DEVELOPMENT_ROADMAP.md` — rencana 8 tahap.
- `docs/CLARIFICATIONS.md` — 36 pertanyaan klarifikasi dan 15 asumsi sementara.
- `docs/DEVELOPMENT_PROGRESS.md`, `docs/TEST_REPORT.md`.
- `scripts/check_docs.py` — pemeriksaan konsistensi dokumentasi.
- `README.md` — indeks proyek.

### Diperbaiki
- Inkonsistensi jumlah kolom tabel pada spesifikasi `employment_contracts`.
- Jumlah tabel pada dokumen database diselaraskan dengan hasil hitung (78).
- Format permission dibatasi pada pola `modul.aksi`; kunci pengaturan tidak lagi dianggap permission.

### Catatan
- Tidak ada kode aplikasi pada versi ini (sesuai aturan Tahap 1).
- PHP/Composer/MySQL belum terpasang pada lingkungan pengembangan; instalasi dijadwalkan Tahap 2.
- Tarif PPh 21 dan PTKP sengaja belum diisi (menunggu klarifikasi K-09).

---

## Rencana versi berikutnya

| Versi | Tahap | Perkiraan isi |
|---|---|---|
| 0.2.0 | 2 | ✅ Selesai — login, RBAC, organisasi, master pegawai, impor Excel, audit |
| 0.3.0 | 3 | ✅ Selesai — rekrutmen, kontrak, SK, mutasi, surat, persetujuan, notifikasi |
| 0.4.0 | 4 | Presensi GPS + selfie, izin, koreksi |
| 0.5.0 | 5 | Payroll, BPJS, PPh 21, slip PDF |
| 0.6.0 | 6 | KPI, pembinaan |
| 0.7.0 | 7 | Dashboard, laporan, notifikasi |
| 1.0.0 | 8 | Pengujian menyeluruh, deployment, UAT |
