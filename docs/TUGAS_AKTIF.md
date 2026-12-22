# TUGAS AKTIF — Aplikasi Kepegawaian PIS

Diperbarui: 22-12-2026 22:58 WIB (Zaid)
Repo: `D:\MEGA\HRD\APLIKASI KEPEGAWAIAN` · branch `main` · HEAD `caee280` (sudah sama dengan `origin/main`)
Versi aplikasi: 1.2.0 (Laravel 13, PHP `.tools/php/php.exe`, MySQL 3308 produksi / 3307 uji, Blade + Tailwind 4 + Vite)

Cara membaca: kerjakan dari atas (paling mendesak). Tandai selesai dengan tanggal + commit.

---

## 1. Payroll — data belum lengkap (prioritas tertinggi)

Diuji 22-12-2026 dalam transaksi yang dibatalkan: 11 pegawai terhitung, 66 detail, bruto Rp18.031.565, netto Rp17.552.130. Angka keluar, tapi belum lengkap.

- [ ] **BPJS Kesehatan** tidak muncul — 11/11 profil `bpjs_health_participates = 0`.
- [ ] **PPh 21** tidak muncul — 11/11 profil `tax_status` NULL (butuh K-09 juga).
- [ ] **Tunjangan beras, uang snack, transport** tidak muncul — `transport_distance_km` NULL di 11/11; `snack_days` 0; `transport_days` 0; `snack_payment_method` NULL.
- [ ] **Basis gaji** — `salary_basis_override` NULL dan `last_salary_amount` NULL di 11/11, jadi gaji pokok murni dari basis pendidikan.
- [ ] Data keluarga kosong: `spouse_status = 0`, `child_count = 0`, `dependents_count = 0` di 11/11 → tunjangan anak/pasangan belum ada.
- [ ] 11 pegawai masih data **DEMO**, `employment_status = aktif` semua. Impor data riil belum.
- [ ] Periode `2027-01` (id 13, 21-12-2026 s.d. 20-01-2027) berstatus `dihitung`, **0 payroll run**. Perlu dihitung ulang lalu diajukan.
- [ ] **Kunci periode belum pernah diuji**: butuh persetujuan HRD + Keuangan + Pimpinan dan run berstatus `final` (0 run `final` saat ini).

## 2. Klarifikasi kebijakan — 36 pertanyaan, belum ada yang dijawab

Semua 36 `K-xx` di `docs/CLARIFICATIONS.md` masih berupa asumsi (0 terjawab).

- [ ] 🔴 K-01 rumus tunjangan kehadiran MSU/SD — angka 240 menyatakan apa. **Kode sekarang memakai `minutes_per_month` 14.400** (asumsi), berbeda dari 240.
- [ ] 🔴 K-02 hubungan gaji harian Rp51.000 dengan basis pendidikan SMA/D3/S1.
- [ ] 🔴 K-03 kenaikan tahunan 5% (waktu, dasar, berlakunya untuk Harian/Khidmah).
- [ ] 🔴 K-04 peningkatan pendidikan D3→S1 15%.
- [ ] 🔴 K-09 metode PPh 21 (TER bulanan vs tahunan), status PTKP bila data kosong, pegawai tanpa NPWP.
- [ ] 🔴 K-13 koordinat & radius lokasi kerja untuk validasi GPS.
- [ ] 🔴 K-23 server/hosting, domain, izin instalasi PHP/MySQL untuk produksi.
- [ ] 🟠 23 pertanyaan oranye dan 🟢 6 hijau (total 36: 7 🔴 · 23 🟠 · 6 🟢) — rinci di `docs/CLARIFICATIONS.md` bagian 2–6.

Aturan main: selama pertanyaan 🔴 belum dijawab, payroll produksi tidak boleh difinalisasi (`docs/CLARIFICATIONS.md` bagian 1).

## 3. Operasional & infrastruktur

- [ ] **Produksi masih versi lama**: `https://hris.pis.sch.id/login` (HTTP 200, 4.274 byte) memuat `app-DpD0AE2p.css`, tanpa `pis-brand.css`, tanpa token `--pis-*`. Lokal sudah `app-DqL4Pt8_.css`. Perlu `npm run build` + deploy commit terbaru.
- [ ] **Queue worker tidak jalan** — `QUEUE_CONNECTION=database`, 0 job, 0 failed job, tapi tidak ada proses `queue:work`. Saat ini aman karena belum ada `ShouldQueue`; wajib dinyalakan sebelum fitur antrean dipakai.
- [ ] 🟡 **Backup 02.00 sudah pernah berhasil dijalankan manual** (22-12-2026 22:58 → `storage/backups/pis_backup_20261222_155820.sql`, 328.557 byte). Task `PIS-HRIS-ScheduleRun` Status `Ready`, `artisan schedule:list` menampilkan 3 jadwal (backup 02.00, kontrak 00.00, ruang HR 00.15 waktu lokal). Belum ada bukti jadwal berjalan otomatis tanpa `schtasks /run` — pantau `storage/logs/scheduler.log`.
- [ ] **MySQL harus dinyalakan manual** tiap sesi: produksi `--datadir="C:/Users/USER/AppData/Local/mysql-data" --port=3308`, uji `--datadir="C:/Users/USER/Documents/Codex/mysql-data-pis" --port=3307`. Service `MySQL84` di 3306 bukan DB aplikasi.
- [ ] **Aplikasi lokal tidak autostart**: jalankan `./.tools/php/php.exe artisan serve --host=127.0.0.1 --port=8000` sebelum dipakai.
- [ ] `SESSION_SECURE_COOKIE=true` cocok untuk HTTPS; akses lewat HTTP LAN/127.0.0.1 perlu sementara `false`.
- [ ] Config cache membekukan env production → `config:clear` sebelum tes, `config:cache` sesudahnya.

## 4. Pengujian

- [ ] Suite PHP terakhir: 142 tes / 591 assertion LULUS (Unit + Feature). Perintah: `./.tools/php/php.exe artisan config:clear && ./.tools/php/php.exe artisan test --without-tty`. Belum dijalankan ulang setelah commit desain `caee280`.
- [ ] `python scripts/check_docs.py` terakhir 17/17 LULUS — jalankan ulang bila dokumen diubah.
- [ ] **E2E belum ada**: tidak ada Playwright/Cypress/Dusk di `composer.json` maupun `package.json`. Alur ujung-ke-ujung (login → presensi → payroll → slip → persetujuan) belum diuji otomatis.
- [ ] `docs/` lain: 19 berkas; pastikan konsistensi setelah perubahan berikutnya.

## 5. Catatan desain (sudah selesai, jangan diulang)

- Commit `caee280` memusatkan token warna PIS di `public/css/pis-brand.css` (`:root`), dipakai lewat `var()` di layout, tema, ruang kerja HR, grafik pratinjau. Hijau utama kini `#07583f` (sebelumnya `#087552`).
- Build Vite sinkron: `app-DqL4Pt8_.css`, `app-Bf-GSCog.js`, `preview-BTkGeXCm.js` (chart.js 4.6.3 ter-bundle).
- **Payroll sengaja hanya untuk role HRD/Keuangan/Pimpinan.** Administrator mendapat 403 di `/payroll` — ini keputusan Bos Fuad, jangan "diperbaiki" tanpa konfirmasi.

## 6. Riwayat singkat sesi 21–22-12-2026

- 142 tes lulus; perbaikan THR (prorata Carbon 3), ekspor payroll, dan penulisan 45 tes baru.
- Gerbang Tahap 5 `payroll.stage5_configured=1` dinyalakan lewat halaman Pengaturan (audit log id 151); `ready=true`, `missing=0`.
- `education_id` diisi sendiri oleh Bos Fuad (audit 153–158, 17:37 WIB); 11/11 profil kini punya pendidikan.
- Task scheduler `PIS-HRIS-ScheduleRun` terdaftar; `storage/backups` masuk `.gitignore`; port dokumen diseragamkan.
- Commit terakhir: `14805ac` (dokumen) → `caee280` (token warna). Push berhasil, remote = lokal.

---

*Cara pakai di chat baru: buka berkas ini, atau minta Zaid membaca `docs/TUGAS_AKTIF.md`; salinan ada di Google Drive `PUSAT MEMORY & KERJA ZAID (DES 2026)/HRD-HERMES-AGENT/Aplikasi Kepegawaian PIS/`.*
