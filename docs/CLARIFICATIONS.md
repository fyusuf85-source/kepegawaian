# CLARIFICATIONS — Pertanyaan dan Asumsi
## Aplikasi Kepegawaian PIS

| Atribut | Nilai |
|---|---|
| Versi | 1.0 |
| Tanggal | 18-11-2026 |
| Tujuan | Mencegah sistem mengarang kebijakan pesantren |
| Aturan | Setiap jawaban dicatat + tanggal + pemberi jawaban; perubahan keputusan masuk `CHANGELOG.md` |

---

## 1. Cara memakai dokumen ini

1. Setiap pertanyaan memiliki kode `K-xx`.
2. Jawab dengan format: `K-01: <jawaban> (pemberi: ..., tanggal: ...)`.
3. Selama belum dijawab, sistem memakai **asumsi sementara** yang ditandai di UI/dokumen dan **tidak boleh** dipakai untuk data produksi.
4. Payroll produksi tidak boleh dijalankan selama pertanyaan bertanda 🔴 belum dijawab.
5. Jika jawaban mengubah skema database, perubahan dilakukan lewat migration baru + catatan di `CHANGELOG.md` — bukan mengubah data historis.

Keterangan prioritas: 🔴 memblokir produksi · 🟠 memblokir tahap terkait · 🟢 dapat menyusul.

---

## 2. Penggajian (memblokir Tahap 5)

| Kode | Prioritas | Pertanyaan | Mengapa penting |
|---|---|---|---|
| K-01 | 🔴 | Rumus tunjangan kehadiran MSU/SD `Rp270.000 / 30 / 240`: angka 240 menyatakan apa (menit kerja? jam pelajaran? jumlah hari?) dan komponen apa yang dikalikan? | Menentukan rumus proporsional; tanpa ini hasil bisa salah total |
| K-02 | 🔴 | Bagaimana hubungan **gaji harian Rp51.000** dengan **basis pendidikan SMA/D3/S1 (700rb/900rb/1,1jt)**? Apakah basis pendidikan: (a) komponen terpisah, (b) pengganti gaji harian, atau (c) dasar kenaikan? | Menentukan struktur gaji pokok |
| K-03 | 🔴 | Kenaikan tahunan 5%: kapan diterapkan (Januari / ulang tahun bekerja), dihitung dari basis apa, dan apakah berlaku untuk pegawai Harian/Khidmah? | Menentukan jadwal & dasar kenaikan |
| K-04 | 🔴 | Peningkatan pendidikan D3 → S1 sebesar 15%: dihitung dari gaji terakhir yang mana, apakah menggantikan basis pendidikan, dan kapan berlaku? | Menghindari kenaikan ganda |
| K-05 | 🟠 | Tunjangan anak Rp100.000: batas usia anak, jumlah maksimal anak, syarat (sekolah/kuliah/belum menikah), dan apakah anak berkebutuhan khusus diatur khusus? | Menentukan penerima tunjangan |
| K-06 | 🟠 | Tunjangan beras: nominal per anggota keluarga, siapa yang dihitung (pasangan, anak, tanggungan lain), dan apakah diberikan bulanan? | Nominal belum ada di dokumen induk |
| K-07 | 🟠 | Tunjangan pasangan: bagaimana membuktikan "suami juga bekerja di pesantren"? Apakah berlaku sebaliknya (suami tidak mendapat bila istri bekerja di PIS)? | Mencegah pembayaran ganda |
| K-08 | 🟠 | Masa percobaan: berapa bulan, berapa gaji selama percobaan, dan apakah dapat diperpanjang? | Perhitungan pegawai baru |
| K-09 | 🔴 | PPh 21: memakai metode TER bulanan (PP 58/2023) atau perhitungan tahunan? Status PTKP apa yang dipakai bila data belum lengkap? Bagaimana pegawai tanpa NPWP? | Potongan pajak wajib benar |
| K-10 | 🟠 | BPJS: apakah basis Rp4.200.000 tetap untuk semua pegawai atau mengikuti gaji? Apakah ada batas atas/bawah upah? Kategori pegawai mana yang menjadi peserta? | Iuran pemberi & pegawai |
| K-11 | 🟠 | Uang snack: nominal per kehadiran, syarat jadwal (shift apa), dan definisi "Driver" (jabatan/penugasan)? | Komponen variabel |
| K-12 | 🟠 | THR, bonus, dan honorarium: rumus, syarat penerima, dan waktu pembayaran? | Komponen tidak boleh dikarang |
| K-28 | 🟠 | Toleransi keterlambatan default berapa menit, dan apakah potongan keterlambatan dihitung dari menit pertama atau setelah toleransi? Apakah ada batas maksimal potongan? | Potongan keterlambatan |
| K-29 | 🟠 | Apakah pegawai Harian dibayar berdasarkan hari hadir (bukan hari kalender)? Bagaimana perlakuan hari libur bagi mereka? | Kategori Harian |

---

## 3. Absensi dan jadwal (memblokir Tahap 4)

| Kode | Prioritas | Pertanyaan | Mengapa penting |
|---|---|---|---|
| K-13 | 🔴 | Koordinat dan radius setiap lokasi kerja (kantor pusat, unit pendidikan, lokasi lain), serta berapa lokasi yang harus didukung? | Validasi GPS tidak dapat diuji tanpa titik nyata |
| K-14 | 🟠 | Berapa ambang akurasi GPS yang diterima (mis. ≤100 m)? Apa yang terjadi bila akurasi rendah: tolak, tandai, atau minta ulang? | Mencegah presensi keliru |
| K-15 | 🟠 | Jadwal kerja aktual: jam masuk/pulang per unit, hari kerja (Senin–Sabtu?), shift, jadwal Jumat, dan jadwal Ramadan? | Perhitungan keterlambatan & alpa |
| K-16 | 🟠 | Aturan sakit: wajib surat dokter setelah berapa hari? Apakah izin sakit berbayar? Berapa jatah cuti tahunan dan bolehkah carry-over? | Izin & potongan |
| K-17 | 🟢 | Sumber kalender libur (pemerintah + pesantren) dan siapa yang memperbarui? | Perhitungan hari kerja |
| K-24 | 🟠 | Batas waktu pengajuan koreksi absensi (mis. 7 hari setelah tanggal) dan apa yang terjadi bila atasan langsung sedang cuti? | Alur koreksi |
| K-27 | 🟠 | Apakah presensi pulang wajib? Bagaimana bila pegawai lupa presensi pulang? Apakah ada lembur dan bagaimana perhitungannya? | Rekap & payroll |
| K-30 | 🟢 | Apakah pegawai boleh presensi dari lokasi berbeda untuk penugasan luar (dinas) tanpa dispensasi? | Fleksibilitas lokasi |

---

## 4. Organisasi, pegawai, dan data awal (memblokir Tahap 2/3)

| Kode | Prioritas | Pertanyaan | Mengapa penting |
|---|---|---|---|
| K-18 | 🟠 | Format NIP resmi (contoh: `PIS-2026-0001`?) dan format nomor kontrak/SK/surat? | Penomoran otomatis |
| K-21 | 🟠 | Apakah pimpinan dan kepala bagian juga tercatat sebagai pegawai dan melakukan presensi? Bagaimana penanganan peran ganda? | Akun & presensi |
| K-22 | 🟠 | File Excel data pegawai yang tersedia: berapa baris, kolom apa saja, dan apakah memuat data keluarga/pendidikan/rekening? Mohon disertakan contoh (anonim). | Impor tidak bisa dirancang tanpa struktur nyata |
| K-26 | 🟠 | SK/keputusan jenis apa yang memerlukan persetujuan Yayasan, dan siapa pejabat yang berwenang? | Alur persetujuan |
| K-25 | 🟢 | Prosedur pegawai keluar: cutoff gaji, pengembalian aset, pencabutan akses, dan dokumen yang wajib? | Pemberhentian (SOP disetujui Bos Fuad 01-01-2027; lihat folder SOP-K-25) |
| K-31 | 🟠 | Struktur organisasi aktual (yayasan, bidang, bagian, seksi, unit pendidikan) beserta nama jabatan? | Master organisasi |
| K-32 | 🟢 | Kategori "Khidmah khusus" diberikan kepada siapa dan apa bedanya dengan Khidmah biasa dalam hak gaji? | Pembedaan gaji |
| K-33 | 🟠 | Apakah data pegawai boleh disimpan selamanya atau ada kebijakan retensi? | Privasi & retensi (disimpan selamanya; akun dinonaktifkan; akses dibatasi HRD/admin — diputuskan 01-01-2027) |

---

## 5. Infrastruktur dan operasional

| Kode | Prioritas | Pertanyaan | Mengapa penting |
|---|---|---|---|
| K-23 | 🔴 | Ketersediaan server/hosting, domain, dan izin instalasi PHP/MySQL di komputer pengembangan. Apakah ada server Linux/VPS untuk produksi? | Menentukan kelayakan deployment |
| K-34 | 🟠 | Apakah tersedia SMTP/email resmi untuk reset password & notifikasi? Apakah ada gateway WhatsApp? | Autentikasi & notifikasi |
| K-35 | 🟠 | Siapa administrator sistem setelah go-live dan bagaimana prosedur darurat (mis. akun terkunci)? | Operasional |
| K-19 | 🟢 | Berapa lama foto presensi dan dokumen disimpan? Apakah ada kewajiban arsip? | Kapasitas & privasi |
| K-20 | 🟠 | Bagaimana agregasi KPI triwulanan (rata-rata 3 bulan? bulan terakhir?) dan rentang predikat (mis. ≥90 sangat baik)? | Modul KPI |
| K-36 | 🟢 | Zona waktu perangkat pegawai dan jadwal server: apakah server produksi akan memakai WIB? | Konsistensi waktu |

---

## 6. Asumsi sementara (dipakai sampai dijawab)

| Kode | Asumsi | Dampak bila salah |
|---|---|---|
| A-01 | Satu pegawai = satu akun; satu akun = satu pegawai | Perlu perubahan relasi & migrasi |
| A-02 | Presensi terdiri atas masuk dan pulang per shift | Rekap & payroll |
| A-03 | Payroll dihitung per bulan kalender (1–akhir bulan) | Potongan & prorata |
| A-04 | Hari kerja awal: Senin–Sabtu, jam 07.00–15.00 (contoh, bukan keputusan) | Semua perhitungan absensi |
| A-05 | Jatah cuti tahunan 12 hari (belum dikonfirmasi) | Saldo cuti |
| A-06 | Foto presensi disimpan 2 tahun | Kapasitas penyimpanan |
| A-07 | Tarif PPh 21 & PTKP **tidak diisi** sampai K-09 dijawab; payroll diblokir bila kosong | Payroll tidak dapat final |
| A-08 | Radius GPS awal 100 m, akurasi maksimum 100 m | Presensi ditolak/ diterima salah |
| A-09 | Uang snack dan tunjangan beras memakai nominal konfigurasi kosong sampai dijawab | Komponen tidak dihitung |
| A-10 | Impor awal memakai data DEMO bila file Excel belum tersedia | Data produksi tidak boleh tercampur |
| A-11 | Tanggal efektif kenaikan tahunan = 1 Januari (sementara) | Gaji pegawai |
| A-12 | Tunjangan kehadiran MSU/SD dihitung proporsional berdasarkan hari hadir | Gaji MSU/SD |
| A-13 | Pimpinan/kepala bagian juga pegawai dan dapat presensi | Akun & role |
| A-14 | Tidak ada integrasi transfer bank otomatis | Proses pembayaran |
| A-15 | Kalender libur mengikuti penetapan pemerintah + pesantren yang diinput HRD | Hari kerja |

Asumsi **wajib** ditampilkan pada UI pengaturan sebagai "belum dikonfirmasi" dan dicatat pada laporan tahap.

---

## 7. Keputusan yang sudah diambil

| Tanggal | Keputusan | Oleh | Catatan |
|---|---|---|---|
| 18-11-2026 | Tahap 1 dikerjakan lebih dahulu (blueprint), belum menulis kode aplikasi | Pengguna | Sesuai aturan dokumen induk |
| 18-11-2026 | Teknologi: Laravel + MySQL (instal PHP/MySQL), bukan mengganti stack | Pengguna | Laravel 13 + MySQL 8.4 |
| 18-11-2026 | Versi Laravel 13 (PHP 8.3–8.5) dan MySQL 8.4.9 mengikuti ketersediaan resmi | Tim | Diverifikasi dari laravel.com & winget |

---

## 8. Daftar pertanyaan untuk sesi klarifikasi berikutnya

Urutan yang disarankan (paling memblokir lebih dahulu):

1. **K-01, K-02, K-03, K-04, K-09, K-23** — payroll & infrastruktur.
2. **K-13, K-15, K-14** — absensi dan jadwal nyata.
3. **K-16, K-22, K-31** — izin, data awal, struktur organisasi.
4. **K-05 s.d. K-12, K-28, K-29** — tunjangan dan komponen gaji.
5. Sisanya dapat menyusul sebelum tahap terkait.

Jika jawaban belum tersedia saat tahap terkait dimulai, pekerjaan tetap dapat berjalan memakai konfigurasi kosong/DEMO, tetapi **tidak boleh** dinyatakan siap produksi.

## Jawaban dari Bos Fuad — 31-12-2026

K-01: Rumus tunjangan kehadiran MSU/SD Rp. 270 rb setengah dari Kehadiran Utama 540 rb. abaikan 240 (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-02: Gaji harian Rp51.000 tetap, tidak ada hubungannya dengan basis Pendidikan, tidak ada kenaikan 5% setiap tahunnya (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-03: Dihitung mulai dia masuk kerja dari gaji pokok. Harian/Khidmah tidak berlaku (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-04: Dihitung dari gaji pokok terakhir. Ini hitungan terpisah. Berlaku sejak tanggal disahkan pengajuan/permohonan untuk peningkatan Pendidikan (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-05: Tunjangan anak belum ada batas usia, syaratnya belum menikah, yang berkebutuhan khusus belum ada aturan (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-06: Tunjangan beras 70.000/perjiwa perbulan. yang diberikan semua anggota keluarga yaitu suami, istri dan anak, selain itu tidak diberikan (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-07: Buat pilihan atau apalah untuk diinput atau dipilih bahwa pegawai tersebut suami/istri salah satu bekerja di pesantren, berlaku juga sebaliknya (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-08: Masa percobaan 3 bulan, mulai tanggal masuk. Soal gaji buatkan bisa dipilih akan mendapatkan apa saja karena tidak sama nanti disesuaikan status dan masuk pegawai tetap apa harian apa di msu/sd. Belum ada aturan untuk memperpanjang, kebiasaan naik ke pegawai tetap/harian (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-09: Riset aja bagusnya bagaimana untuk payroll pesantren. Pakai TK/0 dan kasih keterangan siapa dan apa saja yang belum lengkap. NIK sudah tersingkronkan ke NPWP, dibuat juga CRUD (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-10: BPJS Kesehatan hitungannya 4.200.000 untuk pegawai tetap, ini bisa dipilih siapa saja karena tidak semua. BPJS Ketenagakerjaan program JKM, JKK dan JHT hitungannya Gaji Pokok/Harian + Tunjangan Suami/Istri + Tunjangan Anak + Tunjangan Jabatan + Tunjangan Istimewa + Kehadiran Penuh, untuk JKM dan JKK hitungannya Rp. 3.932.552 mengikuti UMK Aceh Besar. Untuk BPJS Kesehatan ada beberapa pegawai yang harus menambah 1% untuk anggota keluarga yang tidak masuk tanggungan BPJS Kesehatan (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-11: Uang snack dibayarkan menurut kehadiran sesuai absensi. Driver penugasan (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-12: Sesuai kemampuan pesantren, untuk pegawai tetap biasanya diambil dari beberapa komponen gaji, untuk yang lainnya diinput, kalau bisa dibuatkan fleksibel saja, karena tiap tahun berubah kebijakannya. Waktu pembayaran biasanya sebelum idul fitri (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-13: Koordinat: Kantor Utama 5.463207, 95.386349; MSU/SD 5.464107, 95.386320; SMP dan MA 5.463110, 95.386965; Sarpras 5.463238, 95.386549; Asrama 1: 5.463752, 95.386721; Asrama 2: 5.464033, 95.387345; Asrama 3: 5.464294, 95.386447 (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-14: Ambang akurasi GPS 20 M. Bila akurasi rendah: belum diputuskan, coba Zaid jelaskan (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-15: Jadwal kerja: Pagi/Siang/Sore per unit, Lalu Lintas seperti dijawab (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-16: Wajib pakai surat dokter jika lebih 3 hari. Izin sakit tidak dikenakan potongan kehadiran. Uang transportasi dan snack harian tidak mendapatkan. Untuk cuti belum ada aturan (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-17: Kalender libur diperbaharui oleh HRD (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-24: Batas waktu pengajuan koreksi absensi 7 hari. Jika atasan sedang cuti, belum ada aturan — jika sudah ada aturan, sarannya buat dokumentasi alur persetujuan bertahap (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-25: SOP pegawai keluar disetujui 01-01-2027 (cutoff tanggal berhenti, prorata, formulir serah terima aset, pencabutan akses hari H, paklaring atas permintaan) (pemberi: Bos Fuad, tanggal: 01-01-2027)
K-27: Presensi pulang wajib. Jika lupa absen pulang akan dikenakan sanksi. Ada lembur, 5.000/jam + uang snack 5000 + 15000 uang makan jika melewati jam makan. Jam makan 13.00 dan 19.00 (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-28: Toleransi keterlambatan 10 menit. Hitung terlambat dari menit pertama. Kalau pegawai tetap kalau sehari tidak datang hitungannya 18.000/hari. Sehari hitungannya 8 jam. Kalau harian 51.000/hari hitungannya juga 8 jam sehari. Nanti potongannya disesuaikan saja. Untuk sekarang aturannya potongan tidak diperlihatkan di slip gaji, tapi langsung dipotong, yang diperlihatkan cuma jumlah potongannya (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-29: Hitungan pegawai harian hitungannya 30 hari x 51.000. Hari libur dihitung hadir, kecuali hari absen/tanpa keterangan baru dipotong (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-30: Boole (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-31: Ada (struktur organisasi ada, dibuat CRUD) (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-32: Buatkan kategorinya Khidmah saja tidak ada Khidmah khusus, nanti dibuatkan saya bisa pilih Khidmah dapat gaji/tunjangan apa saja, karena setiap Khidmah berbeda2 (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-33: Data pegawai disimpan selamanya sebagai arsip; akun dinonaktifkan saat keluar; akses data dibatasi HRD/admin (pemberi: Bos Fuad, tanggal: 01-01-2027)
K-34: Reset password tersedia. Untuk WhatsApp juga sudah ada (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-35: Sudah ada (pemberi: Bos Fuad, tanggal: 31-12-2026)
K-36: Zona waktu memakai WIB (pemberi: Bos Fuad, tanggal: 31-12-2026)
A-02: Presensi terdiri atas masuk dan pulang per shift (3 kali) (pemberi: Bos Fuad, tanggal: 31-12-2026)
A-03: Payroll dihitung per periode 21 Januari – 20 Februari 2026 (bukan 1–akhir bulan) (pemberi: Bos Fuad, tanggal: 31-12-2026)

(Note: Pertanyaan K-18, K-21, K-22, K-23, K-26, dan K-31 demi kelengkapan telah dijawab oleh Bos Fuad namun some masih dibiarkan sebagai catatan; tetap dicatat sebagai jawaban sesi ini.)
