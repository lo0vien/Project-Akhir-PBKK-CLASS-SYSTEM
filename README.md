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

| Lapisan | Teknologi |
|---|---|
| **Backend** | PHP `^8.2`, Laravel Framework `^12.0`, Laravel Tinker `^2.10` |
| **Database** | SQLite (koneksi default pada `config/database.php`) |
| **Frontend & Build** | Vite `^6.0.11`, Tailwind CSS `^4.0.0` (`@tailwindcss/vite`), `laravel-vite-plugin` `^1.2.0`, Axios `^1.7.4` |
| **Pengujian & Dev** | PHPUnit `^11.0`, Faker `^1.23`, `concurrently` `^9.0.1` |

## Prasyarat dan Instalasi

### Prasyarat

- PHP `>= 8.2` beserta ekstensi standar Laravel dan `pdo_sqlite`
- Composer
- Node.js dan npm

### Langkah Instalasi

1. **Clone repositori dan masuk ke direktori proyek**
   ```bash
   git clone <url-repositori>
   cd Project-Akhir-PBKK-CLASS-SYSTEM
   ```

2. **Pasang dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Buat file `.env` dan database SQLite**

   Repositori ini belum menyertakan `.env.example`, sehingga file `.env` perlu dibuat secara manual di root proyek dengan konfigurasi minimal berikut:
   ```env
   APP_NAME=CLASS
   APP_ENV=local
   APP_KEY=
   APP_DEBUG=true
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=sqlite
   ```
   Pastikan file `database/database.sqlite` tersedia (buat file kosong jika belum ada).

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Build aset frontend**
   - Untuk produksi / preview langsung:
     ```bash
     npm run build
     ```
   - Atau untuk mode pengembangan (hot reload):
     ```bash
     npm run dev
     ```

7. **Jalankan server aplikasi**
   ```bash
   php artisan serve
   ```
   Buka aplikasi melalui browser di `http://127.0.0.1:8000`.

## Struktur Folder

```text
Project-Akhir-PBKK-CLASS-SYSTEM/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php        # Login, logout, dan cek sesi pengguna
│   │   │   ├── ClassStateController.php  # Manajemen state, ruangan, matkul, pengguna, booking, & notifikasi
│   │   │   └── Controller.php
│   │   └── Middleware/
│   │       └── EnsureActiveUser.php      # Memastikan hanya akun aktif yang dapat mengakses API
│   └── Models/                           # 13 model Eloquent (User, Role, Room, Course, Booking, dll.)
├── database/
│   ├── migrations/                       # 11 file migrasi skema & workflow peminjaman
│   └── seeders/
│       └── DatabaseSeeder.php            # Seeder akun demo, ruangan, mata kuliah, & periode akademik
├── docs/
│   ├── database-erd.mmd                  # Sumber diagram ERD (Mermaid)
│   └── source-original.html
├── resources/
│   ├── css/
│   ├── js/
│   └── views/
│       └── class.blade.php               # Tampilan utama aplikasi CLASS
├── routes/
│   └── web.php                           # Route halaman utama, autentikasi, dan endpoint /api
└── tests/
    ├── Feature/                          # AuthenticationTest, AuthorizationTest, BookingTest, ExampleTest
    └── Unit/                             # ExampleTest
```

## Desain Database (ERD)

```mermaid
erDiagram
    PENGGUNA ||--o{ MATA_KULIAH : mengampu
    PENGGUNA ||--o{ PENGAJUAN_PEMINJAMAN : mengajukan
    MATA_KULIAH ||--o{ PENGAJUAN_PEMINJAMAN : untuk
    RUANGAN ||--o{ PENGAJUAN_PEMINJAMAN : dipesan
    PENGGUNA ||--o{ PERSETUJUAN : memutuskan
    PENGAJUAN_PEMINJAMAN ||--o{ PERSETUJUAN : diverifikasi
    PENGGUNA ||--o{ PERUBAHAN_JADWAL : memohon
    PENGAJUAN_PEMINJAMAN ||--o{ PERUBAHAN_JADWAL : diubah
    PERUBAHAN_JADWAL ||--o{ PERSETUJUAN : diputuskan
```

Daftar entitas dan atribut:

| Entitas | Primary Key | Foreign Key | Atribut Lainnya |
|---|---|---|---|
| `PENGGUNA` | `id_pengguna` | - | `nama`, `nim_nip`, `email`, `password`, `no_hp`, `role`, `status_akun` |
| `MATA_KULIAH` | `id_mk` | `id_dosen` | `kode_mk`, `nama_mk`, `sks`, `semester` |
| `RUANGAN` | `id_ruangan` | - | `kode_ruangan`, `nama_ruangan`, `gedung`, `kapasitas`, `fasilitas`, `status` |
| `PENGAJUAN_PEMINJAMAN` | `id_pengajuan` | `id_komti`, `id_ruangan`, `id_mk` | `tanggal_pinjam`, `jam_mulai`, `jam_selesai`, `keperluan`, `jumlah_peserta`, `status`, `kode_bukti`, `created_at` |
| `PERSETUJUAN` | `id_persetujuan` | `id_pengajuan`, `id_perubahan`, `id_approver` | `tahap`, `keputusan`, `alasan_penolakan`, `tanggal_keputusan` |
| `PERUBAHAN_JADWAL` | `id_perubahan` | `id_pengajuan`, `id_pemohon` | `tanggal_baru`, `jam_mulai_baru`, `jam_selesai_baru`, `alasan`, `status`, `created_at` |

## Daftar Endpoint API dan Pengujian

### Daftar Endpoint

Seluruh route didefinisikan di [routes/web.php](routes/web.php).

**Halaman & Autentikasi**

| Method | Endpoint | Controller / Aksi | Middleware | Keterangan |
|---|---|---|---|---|
| `GET` | `/` | `view('class')` | - | Halaman utama aplikasi (`class.home`) |
| `POST` | `/login` | `AuthController@login` | `throttle:10,1` | Login dengan email, NPM, atau NIP/NIDN |
| `POST` | `/logout` | `AuthController@logout` | `auth` | Keluar dan mengakhiri sesi |

**API Aplikasi** (prefix `/api`, middleware `auth` & `EnsureActiveUser`)

| Method | Endpoint | Controller / Aksi | Keterangan |
|---|---|---|---|
| `GET` | `/api/session` | `AuthController@session` | Mengambil data sesi pengguna aktif |
| `GET` | `/api/class-state` | `ClassStateController@show` | Mengambil state lengkap aplikasi sesuai hak akses |
| `PUT` | `/api/academic-periods/active` | `ClassStateController@activateAcademicPeriod` | Mengaktifkan periode akademik |
| `PUT` | `/api/academic-periods/assignments` | `ClassStateController@syncKomtiCourseAssignments` | Menetapkan daftar mata kuliah komti |
| `POST` | `/api/rooms` | `ClassStateController@storeRoom` | Menambah ruangan baru |
| `PUT` | `/api/rooms/{roomId}` | `ClassStateController@updateRoom` | Memperbarui data ruangan |
| `DELETE` | `/api/rooms/{roomId}` | `ClassStateController@destroyRoom` | Menghapus ruangan |
| `POST` | `/api/courses` | `ClassStateController@storeCourse` | Menambah mata kuliah baru |
| `PUT` | `/api/courses/{courseId}` | `ClassStateController@updateCourse` | Memperbarui mata kuliah |
| `DELETE` | `/api/courses/{courseId}` | `ClassStateController@destroyCourse` | Menghapus mata kuliah |
| `POST` | `/api/users` | `ClassStateController@storeUser` | Menambah akun pengguna |
| `PUT` | `/api/users/{userId}` | `ClassStateController@updateUser` | Memperbarui akun pengguna |
| `DELETE` | `/api/users/{userId}` | `ClassStateController@destroyUser` | Menonaktifkan / menghapus pengguna |
| `POST` | `/api/bookings` | `ClassStateController@storeBooking` | Mengajukan peminjaman ruangan |
| `PATCH` | `/api/bookings/{bookingId}/decision` | `ClassStateController@decideBooking` | Keputusan persetujuan/penolakan/pembatalan |
| `POST` | `/api/bookings/{bookingId}/reschedule` | `ClassStateController@requestReschedule` | Mengajukan perubahan jadwal |
| `POST` | `/api/notifications/read-all` | `ClassStateController@markNotificationsRead` | Menandai seluruh notifikasi telah dibaca |

### Pengujian

Pengujian otomatis menggunakan PHPUnit (`phpunit.xml`) dengan cakupan test di `tests/Feature/` (`AuthenticationTest.php`, `AuthorizationTest.php`, `BookingTest.php`, `ExampleTest.php`) dan `tests/Unit/ExampleTest.php`.

Untuk menjalankan seluruh test suite:

```bash
php artisan test
```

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
Tim pengembang CLASS terdiri dari tiga mahasiswa Program Studi Informatika dengan pembagian tanggung jawab sebagai berikut:

| Nama | NPM | Tanggung Jawab |
|---|---|---|
| Judika Ebenezer Sianturi | G1A024031 | **FrontEnd & Integrasi** – Bertanggung jawab atas pengembangan antarmuka pengguna, pengaturan alur interaksi, serta integrasi antara frontend dan backend. |
| Lovien Najla Dhafiyah | G1A024055 | **BackEnd & Data** – Bertanggung jawab atas pengembangan logika sistem, pengelolaan database, perancangan API, serta implementasi proses dan validasi data. **FrontEnd & Integrasi** – Bertanggung jawab atas pengembangan antarmuka pengguna, pengaturan alur interaksi, serta integrasi antara frontend dan backend. |
| Tri Haiji Januarli | G1A024069 | **QA & Pengembangan** – Bertanggung jawab atas pengujian otomatis, pengembangan fitur tambahan, pengujian pengguna, serta dokumentasi dan evaluasi sistem. |
