# CLASS - Classroom Listing, Availability & Scheduling System

CLASS adalah aplikasi web untuk mengelola peminjaman dan penjadwalan ruang kelas di lingkungan program studi. Pengajuan, persetujuan, perubahan jadwal, dan pengecekan bentrok ruangan yang sebelumnya dilakukan manual dikumpulkan dalam satu sistem. Aplikasi ini dibuat sebagai Project Akhir mata kuliah Pemrograman Berbasis Kerangka Kerja (PBKK) menggunakan Laravel 12.

Sistem ini melayani tiga pihak yang terlibat langsung dalam penggunaan ruang kelas. Komti, sebagai perwakilan kelas, mengajukan ruangan untuk mata kuliah kelasnya. Dosen pengampu memverifikasi pengajuan tersebut, atau mengajukan sendiri jadwal untuk mata kuliah yang diampunya. Admin ruangan memberi keputusan akhir dan mengelola data pendukungnya, yaitu pengguna, ruangan, mata kuliah, dan periode akademik. Tiap pihak hanya melihat dan mengerjakan bagian yang menjadi wewenangnya.

Setiap ruangan tersimpan lengkap dengan kode, gedung, kapasitas, dan fasilitasnya, sehingga pengaju dapat memilih ruangan yang sesuai dengan jumlah peserta dan kebutuhan kegiatan. Pengajuan bisa dibuat untuk satu tanggal tertentu maupun sebagai jadwal rutin mingguan, dan jadwal yang sudah disetujui masih dapat diubah lewat permohonan perubahan jadwal tanpa kehilangan jadwal lama selama permohonan belum diputuskan. Daftar mata kuliah yang boleh diajukan komti mengikuti periode akademik yang sedang aktif, sehingga pengaturannya cukup diperbarui setiap pergantian semester.

Seluruh proses dicatat dalam riwayat aktivitas dan disertai notifikasi kepada pihak yang berkepentingan. Dengan begitu, siapa mengajukan apa, siapa yang menyetujui, dan alasan sebuah pengajuan ditolak dapat ditelusuri kapan saja.

## Daftar Isi

1. [Latar Belakang](#latar-belakang)
2. [Fitur Utama](#fitur-utama)
3. [Peran Pengguna dan Hak Akses](#peran-pengguna-dan-hak-akses)
4. [Alur Peminjaman](#alur-peminjaman)
5. [Tech Stack](#tech-stack)
6. [Prasyarat dan Instalasi](#prasyarat-dan-instalasi)
7. [Struktur Folder](#struktur-folder)
8. [Desain Database (ERD)](#desain-database-erd)
9. [Daftar Endpoint API dan Pengujian](#daftar-endpoint-api-dan-pengujian)
10. [Akun Demo dan Panduan Penggunaan](#akun-demo-dan-panduan-penggunaan)
11. [Anggota Tim](#anggota-tim)

## Latar Belakang

Penggunaan ruang kelas di kampus sering bermasalah karena pengajuannya tidak terpusat. Komti meminta ruangan lewat pesan pribadi, dosen harus dikonfirmasi satu per satu, dan petugas ruangan baru tahu ada bentrok ketika dua kelas sudah berada di ruangan yang sama. Tidak ada catatan yang jelas tentang siapa meminta apa, siapa yang menyetujui, dan alasan sebuah permintaan ditolak.

CLASS dibuat untuk menjawab masalah tersebut. Sistem ini memberi satu tempat untuk melihat ruangan beserta kapasitas dan fasilitasnya, mengajukan peminjaman, memprosesnya lewat persetujuan bertingkat (dosen, lalu admin), dan mencegah dua jadwal yang disetujui berada di ruangan dan waktu yang sama. Setiap proses tercatat, dan pihak yang terkait mendapat notifikasi.

Tujuan project ini:

- menyediakan alur pengajuan ruangan yang jelas dan bisa dilacak,
- menghindari bentrok jadwal pada ruangan yang sama,
- memisahkan wewenang antara komti, dosen, dan admin,
- menyimpan riwayat aktivitas sebagai arsip.

## Fitur Utama

**Autentikasi**
- Login memakai email, NPM, atau NIP/NIDN beserta password.
- Percobaan login dibatasi 10 kali per menit.
- Akun yang dinonaktifkan tidak bisa masuk, dan sesi yang sedang berjalan ikut diputus.

**Peminjaman ruangan**
- Pengajuan untuk satu tanggal tertentu atau jadwal rutin mingguan.
- Setiap pengajuan terhubung ke satu mata kuliah dan mendapat kode unik berformat `CLS-<tanggal-waktu>-<acak>`.
- Jumlah peserta divalidasi terhadap kapasitas ruangan, dan ruangan yang tidak aktif tidak bisa dipilih.

**Persetujuan bertingkat**
- Pengajuan komti diverifikasi dosen pengampu terlebih dahulu, lalu diputuskan admin.
- Penolakan wajib disertai alasan.
- Pengaju dapat membatalkan pengajuan selama masih menunggu proses.

**Pengecekan bentrok**
- Saat admin memberi persetujuan akhir, sistem memeriksa apakah ruangan sudah dipakai jadwal lain yang berstatus disetujui pada hari dan jam yang beririsan. Jika ya, persetujuan ditolak sistem.

**Perubahan jadwal (reschedule)**
- Jadwal yang sudah disetujui dapat diajukan perubahan ruangan, tanggal atau hari, dan jam.
- Perubahan bisa berlaku untuk satu pertemuan saja atau untuk seluruh jadwal rutin mingguan.
- Jadwal lama tetap berlaku sampai perubahan disetujui. Jika perubahan ditolak atau dibatalkan, jadwal lama tidak terpengaruh.

**Informasi dan pemantauan**
- Dashboard ringkasan, daftar ruangan dengan filter nama dan kapasitas, daftar mata kuliah beserta jadwalnya, dan kalender jadwal.
- Notifikasi untuk pihak yang perlu memproses atau yang pengajuannya berubah status.
- Riwayat aktivitas yang mencatat pengajuan, verifikasi, persetujuan, penolakan, pembatalan, dan perubahan data oleh admin.

**Administrasi (khusus admin)**
- Kelola pengguna: tambah, ubah, dan nonaktifkan akun. Akun tidak dihapus permanen agar riwayat tetap utuh.
- Kelola ruangan: tambah, ubah, dan hapus. Ruangan yang masih dipakai pengajuan aktif tidak bisa dihapus.
- Kelola mata kuliah beserta dosen pengampunya.
- Pengaturan akademik: menetapkan periode akademik aktif (tahun ajaran dan Ganjil/Genap) serta menentukan daftar mata kuliah tiap komti pada periode tersebut.
- Laporan peminjaman.

## Peran Pengguna dan Hak Akses

Ada tiga peran dalam sistem.

| Peran | Siapa | Yang dapat dilakukan |
|---|---|---|
| Komti | Perwakilan kelas | Mengajukan peminjaman untuk mata kuliah yang ditugaskan kepadanya pada periode akademik aktif, membatalkan pengajuannya selama masih menunggu, dan mengajukan perubahan jadwal untuk pengajuannya yang sudah disetujui. |
| Dosen | Dosen pengampu | Memverifikasi pengajuan komti untuk mata kuliah yang diampunya, mengajukan jadwal untuk mata kuliahnya sendiri, dan mengajukan perubahan jadwal mata kuliahnya. |
| Admin | Pengelola ruangan | Memberi keputusan akhir (setujui atau tolak), serta mengelola pengguna, ruangan, mata kuliah, dan periode akademik. |

Ketentuan tambahan yang berlaku di sistem:

- Admin tidak dapat mengajukan peminjaman.
- Mata kuliah hanya bisa diajukan jika sudah memiliki dosen pengampu yang aktif.
- Dosen tidak dapat memverifikasi atau mengajukan jadwal untuk mata kuliah yang bukan miliknya.
- Admin tidak dapat menonaktifkan atau mengubah peran akunnya sendiri yang sedang dipakai.
- Hak akses diperiksa di sisi server, bukan hanya dengan menyembunyikan menu di antarmuka.

## Alur Peminjaman

Setiap pengajuan memiliki salah satu status berikut.

| Status | Arti |
|---|---|
| `MENUNGGU_DOSEN` | Menunggu verifikasi dosen pengampu |
| `MENUNGGU_ADMIN` | Menunggu keputusan akhir admin |
| `DISETUJUI` | Disetujui dan menjadi jadwal yang berlaku |
| `DITOLAK_DOSEN` | Ditolak pada tahap dosen |
| `DITOLAK_ADMIN` | Ditolak pada tahap admin |
| `DIBATALKAN` | Dibatalkan oleh pengaju |

Ringkasan alur:

- Pengajuan komti: `MENUNGGU_DOSEN` → `MENUNGGU_ADMIN` → `DISETUJUI`
- Pengajuan dosen: `MENUNGGU_ADMIN` → `DISETUJUI`
- Ditolak dosen atau admin: `DITOLAK_DOSEN` atau `DITOLAK_ADMIN`
- Dibatalkan pengaju selama masih menunggu: `DIBATALKAN`

Penjelasan alur:

1. **Pengajuan.** Komti memilih ruangan, mata kuliah, tipe jadwal (sekali atau mingguan), hari, jam, jumlah peserta, dan keperluan. Pengajuan berstatus `MENUNGGU_DOSEN`. Jika pengajunya dosen, tahap verifikasi dilewati dan langsung berstatus `MENUNGGU_ADMIN`.
2. **Verifikasi dosen.** Dosen pengampu menyetujui atau menolak. Jika setuju, pengajuan naik ke `MENUNGGU_ADMIN` dan admin diberi notifikasi.
3. **Keputusan admin.** Admin menyetujui atau menolak. Sebelum status menjadi `DISETUJUI`, sistem memeriksa ulang kapasitas, status ruangan, dan bentrok jadwal. Pengecekan bentrok dilakukan pada tahap ini, sehingga dua pengajuan untuk waktu yang sama boleh sama-sama menunggu, tetapi hanya yang disetujui lebih dulu yang mendapat ruangan.
4. **Notifikasi.** Pengaju diberi tahu pada setiap hasil keputusan (disetujui, ditolak, atau dibatalkan).

**Alur perubahan jadwal.** Permohonan perubahan hanya bisa dibuat untuk jadwal berstatus `DISETUJUI`, dan hanya satu permohonan yang boleh menunggu pada satu waktu. Alurnya sama dengan pengajuan biasa: permohonan komti melewati dosen lalu admin, sedangkan permohonan dosen langsung ke admin. Selama permohonan diproses, jadwal lama tetap tampil sebagai jadwal aktif. Jika disetujui, data jadwal diganti dengan yang baru. Jika ditolak atau dibatalkan, jadwal kembali ke status `DISETUJUI` dengan data semula.

## Tech Stack

<!-- DIISI JUDIKA: PHP ^8.2, Laravel 12, SQLite (default), Vite 6, Tailwind CSS 4, Axios, PHPUnit 11 -->

## Prasyarat dan Instalasi

<!-- DIISI JUDIKA: prasyarat, composer install, npm install, pembuatan .env (repo belum punya .env.example), key:generate, migrate --seed, npm run build / dev, serve -->

## Struktur Folder

<!-- DIISI JUDIKA: app/Http/Controllers, app/Models, database/migrations dan seeders, resources/views/class.blade.php, routes/web.php, docs/ -->

## Desain Database (ERD)

<!-- DIISI JUDIKA: tabel dan relasi, sumber: docs/database-erd.mmd -->

## Daftar Endpoint API dan Pengujian

<!-- DIISI JUDIKA: route di routes/web.php, cara menjalankan php artisan test -->

## Akun Demo dan Panduan Penggunaan

### Akun demo

Data awal dibuat oleh seeder (`php artisan migrate --seed`). Semua akun memakai password yang sama.

> Password demo: `Class@2026`. Akun dan password ini hanya untuk keperluan demonstrasi dan pengujian, bukan untuk penggunaan sebenarnya.

| Peran | Email | NPM / NIP | Keterangan |
|---|---|---|---|
| Admin | `admin@kampus.ac.id` | - | Satu akun admin |
| Komti | `komti.2025a@class.test` | G1A025001 | Angkatan 2025 kelas A |
| Komti | `komti.2025b@class.test` | G1A025002 | Angkatan 2025 kelas B |
| Komti | `komti.2024a@class.test` | G1A024001 | Angkatan 2024 kelas A |
| Komti | `komti.2024b@class.test` | G1A024002 | Angkatan 2024 kelas B |
| Komti | `komti.2023a@class.test` | G1A023001 | Angkatan 2023 kelas A |
| Komti | `komti.2023b@class.test` | G1A023002 | Angkatan 2023 kelas B |
| Dosen | `dosen01@class.test` sampai `dosen10@class.test` | D-001 sampai D-010 | Sepuluh dosen pengampu |

Login dapat memakai email, NPM (komti), atau NIP (dosen) pada kolom yang sama.

Data contoh yang ikut dibuat: 5 ruangan (R.301, R.302, LAB-1, AUD-1, R.204), 36 mata kuliah Informatika untuk semester 1 sampai 8, dan periode akademik aktif Ganjil 2026/2027. Pada periode tersebut, komti angkatan 2025 mendapat mata kuliah semester 3, angkatan 2024 semester 5, dan angkatan 2023 semester 7. Seluruh nama, nomor induk, dan kurikulum di data ini hanya contoh.

### Cara penggunaan

**Komti**

1. Login, lalu buka **Mata Kuliah & Jadwal** untuk melihat mata kuliah yang ditugaskan dan jadwalnya.
2. Buka **Daftar Ruangan** untuk memeriksa kapasitas dan fasilitas ruangan.
3. Buka **Ajukan Peminjaman**, pilih mata kuliah dan ruangan, isi tipe jadwal, hari atau tanggal, jam, jumlah peserta, dan keperluan, lalu kirim.
4. Pantau status di **Daftar Pengajuan**. Pengajuan yang masih menunggu bisa dibatalkan dari halaman ini.
5. Untuk jadwal yang sudah disetujui, ajukan perubahan jadwal dengan mengisi ruangan baru, waktu baru, dan alasannya.
6. Cek notifikasi dan **Riwayat Aktivitas** untuk hasil keputusan.

**Dosen**

1. Login, lalu buka **Daftar Pengajuan**. Pengajuan komti yang menunggu verifikasi muncul di sini, lengkap dengan badge jumlah di menu.
2. Setujui pengajuan agar diteruskan ke admin, atau tolak dengan menuliskan alasan.
3. Untuk mata kuliah sendiri, dosen juga bisa mengajukan jadwal lewat **Ajukan Peminjaman**. Pengajuan ini langsung masuk ke admin.
4. Jadwal yang sudah disetujui dapat diajukan perubahannya bila ada keperluan seperti dosen berhalangan hadir.

**Admin**

1. Login, lalu buka **Daftar Pengajuan** untuk memproses pengajuan yang sudah diverifikasi dosen. Pilih setujui, atau tolak dengan alasan.
2. Jika persetujuan gagal karena bentrok, ubah keputusan atau minta pengaju memilih ruangan atau waktu lain.
3. Pada grup menu **Administrasi**:
   - **Kelola Pengguna** untuk menambah, mengubah, atau menonaktifkan akun.
   - **Kelola Ruangan** untuk mengatur data ruangan.
   - **Kelola Mata Kuliah** untuk mengatur mata kuliah dan dosen pengampunya.
   - **Pengaturan Akademik** untuk mengaktifkan periode akademik dan menentukan mata kuliah tiap komti. Langkah ini perlu dilakukan setiap pergantian semester agar komti bisa mengajukan jadwal.
   - **Laporan Peminjaman** untuk melihat rekap peminjaman.

<!-- Tempat screenshot: tambahkan tangkapan layar halaman login, dashboard, form pengajuan, dan daftar pengajuan di sini -->


## Anggota Tim

<!-- DIISI BERDUA: nama, NRP, dan pembagian tugas -->
