# Ruang HR

Ruang HR tersedia melalui menu **Ruang HR**.

| Bagian | Penggunaan |
|---|---|
| Pusat tugas | Membuat tugas, menentukan penanggung jawab dan tenggat, memperbarui status, serta melihat tenggat dokumen dan masa percobaan. |
| Onboarding & offboarding | Membuat checklist bawaan untuk pegawai dan mengelola setiap langkah melalui pusat tugas. |
| Perubahan biodata | Pegawai mengajukan perubahan. HRD meninjau dan menyetujui atau menolak. Perubahan keluarga dicatat sebagai tindak lanjut manual pada profil. |
| Pelatihan & sertifikasi | Mencatat pelatihan, nomor sertifikat, dan masa berlaku. |
| Analitik | Melihat pegawai masuk/keluar per bulan dan catatan tidak hadir per unit. |
| Kebutuhan pegawai | Menetapkan target unit per tahun dan membandingkannya dengan jumlah aktif saat ini. |
| Survei | Membuat survei nilai 1–5. Ringkasan nilai tampil setelah minimal tiga jawaban. |

Riwayat penempatan dan status juga dirangkum dalam linimasa pada tab riwayat profil pegawai.

## Pengingat

Perintah `hr:remind` dijadwalkan setiap hari pukul 07.15 Asia/Jakarta melalui Laravel Scheduler. Pengingat masuk ke notifikasi aplikasi. Pengingat kontrak tetap menggunakan jadwal yang sudah ada.

## Aktivasi

Setelah pembaruan kode, jalankan migrasi aplikasi untuk membuat tabel Ruang HR sesuai prosedur lingkungan yang digunakan. Pastikan penjadwal Laravel berjalan agar pengingat terkirim.

## Catatan data

Jawaban survei dikaitkan dengan akun untuk mencegah jawaban ganda. Halaman ringkasan menampilkan nilai agregat tanpa daftar identitas responden.
