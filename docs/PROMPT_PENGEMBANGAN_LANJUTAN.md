# PROMPT PENGEMBANGAN LANJUTAN: APLIKASI KEPEGAWAIAN PIS

> Dokumen ini berisi spesifikasi dan prompt instruksi untuk AI coding agent (atau Zaid) dalam melanjutkan pengembangan Aplikasi Kepegawaian PIS dari versi saat ini menuju versi Enterprise-Ready yang setara dengan vendor pasar komersial (Mekari Talenta / Gadjian).

---

## CONTEXT & OBJECTIVE
- **Tech Stack**: Laravel 13.43.0, PHP 8.3.36, MySQL 8.4.9, Tailwind CSS 4, Blade.
- **Goal**: Menambahkan 4 fitur kritikal yang kurang dari perbandingan dengan aplikasi komersial:
  1. Perhitungan PPh 21 Tahunan (Pasal 17) untuk masa pajak Desember & Ekspor e-Bupot Coretax.
  2. Integrasi Modul Kasbon/Pinjaman (*Loan*) & *Reimbursement* ke Mesin Penggajian (`PayrollCalculator`).
  3. Mesin Hitung THR & Lembur Otomatis.
  4. API Bridge untuk Sinkronisasi Mesin Fingerprint Fisik (ZKTeco/Solution).

---

## MODUL 1: PPh 21 Tahunan (Pasal 17) & Ekspor e-Bupot Coretax

### 1.1 Deskripsi Tugas
Perbarui `App\Services\Pph21Calculator.php` dan buat `AnnualTaxCalculator.php` untuk menangani rekalkulasi pajak penghasilan masa pajak terakhir (Desember atau bulan berhenti kerja) menggunakan tarif progresif Pasal 17 UU PPh, serta buat exporter data ke format CSV e-Bupot / Coretax DJP.

### 1.2 Petunjuk Implementasi
- **Database**: Tambahkan kolom `annual_tax_amount`, `tax_paid_to_date`, `tax_adjustment` pada tabel `payroll_runs` atau buat tabel riwayat bukti potong `tax_withholding_slips`.
- **Logika Bisnis (Desember)**:
  1. Hitung total bruto setahun (Januari s.d. Desember).
  2. Kurangi dengan Biaya Jabatan (maks 5% dari bruto, maks Rp 6.000.000/tahun), iuran pensiun yang dibayar pegawai.
  3. Peroleh Penghasilan Netto setahun -> Kurangi PTKP (Penghasilan Tidak Kena Pajak) sesuai status PTKP terbaru (TK/0, K/1, dll.).
  4. Bulatkan ke bawah ribuan penuh -> Hitung PPh 21 terutang setahun menggunakan Tarif Pasal 17 (5%, 15%, 25%, 30%, 35%).
  5. Kurangi dengan PPh 21 TER bulanan yang sudah dipotong dari Januari s.d. November.
  6. Hasil akhir adalah PPh 21 yang harus dipotong/dikembalikan pada slip gaji Desember.
- **Exporter**: Buat `CoretaxExport` untuk menghasilkan CSV dengan kolom standar pelaporan bukti potong PPh 21/26.

---

## MODUL 2: Integrasi Kasbon & Reimbursement ke Engine Payroll

### 2.1 Deskripsi Tugas
Menghubungkan tabel `loans` (kasbon/pinjaman) dan `reimbursements` (klaim biaya) agar otomatis masuk sebagai komponen pemotongan atau penambahan pada slip gaji di periode penggajian aktif.

### 2.2 Petunjuk Implementasi
- **Service Update**: Modifikasi `App\Services\PayrollCalculator.php` untuk memanggil `LoanService` dan `ReimbursementService`.
- **Logika**:
  - Jika pegawai memiliki cicilan kasbon aktif (`loan_installments` dengan status `unpaid` untuk bulan tersebut), buat baris komponen `potongan` bertipe `cicilan_kasbon` sejumlah nominal cicilan, lalu tandai cicilan sebagai `paid`.
  - Jika pegawai memiliki klaim *reimbursement* yang telah disetujui pada periode tersebut, tambahkan baris komponen `pendapatan` bertipe `reimbursement` sejumlah total klaim.

---

## MODUL 3: Kalkulasi THR & Lembur Otomatis

### 3.1 Deskripsi Tugas
Menambahkan parameter dan aturan hitung Tunjangan Hari Raya (THR) serta uang lembur berdasarkan masa kerja dan jam lembur aktual dari modul presensi.

### 3.2 Petunjuk Implementasi
- **THR**:
  - Pegawai masa kerja $\ge 12$ bulan mendapat 1 bulan gaji (Gaji Pokok + Tunjangan Tetap).
  - Pegawai masa kerja $< 12$ bulan dihitung secara prorata: $(\text{Masa Kerja dalam Bulan} / 12) \times 1 \text{ bulan gaji}$.
  - Buat parameter khusus pada menu pengaturan payroll (`payroll_parameters`).
- **Lembur**:
  - Ambil total jam lembur yang disetujui dari tabel `attendance_overtimes` pada periode tersebut.
  - Terapkan rumus standar Depnaker / internal yayasan: Jam 1 = $1.5 \times (Upah/173)$, Jam berikutnya = $2 \times (Upah/173)$.

---

## MODUL 4: API Bridge untuk Mesin Fingerprint Fisik

### 4.1 Deskripsi Tugas
Menyediakan endpoint API untuk menerima data log presensi dari mesin absensi berbasis TCP/IP (ZKTeco/Solution) atau skrip sinkronisasi lokal.

### 4.2 Petunjuk Implementasi
- **Route**: Buat rute API terproteksi token (`POST /api/v1/attendance/sync`).
- **Controller**: `Api\AttendanceSyncController`.
- **Payload**: Menerima JSON array berisi `pin` (NIP/ID Pegawai), `timestamp` (Waktu scan), `verifikasi` (Finger/Face/Card).
- **Logika**: Cocokkan `pin` dengan `employees.nip`, catat ke tabel `attendances` dengan validasi idempotensi agar tidak terjadi duplikasi data presensi harian.
