# CLASS — Catatan Perbaikan Integrasi Laravel dan MySQL

Versi ini mempertahankan desain halaman CLASS, alur navigasi, form, tampilan tabel, dan role pengguna yang sudah ada. Perubahan difokuskan pada alur autentikasi, sumber data, otorisasi server, dan penyimpanan transaksi.

## Perubahan yang diterapkan

### 1. Autentikasi dan sesi

- Login menerima email, NIM, atau NIP.
- Session ID dan token CSRF diperbarui setelah login.
- Sesi aktif dipulihkan ketika halaman di-refresh melalui `GET /api/session`.
- Logout mengakhiri sesi dan mengganti token CSRF sebelum kembali ke halaman login.
- Akun yang dinonaktifkan tidak dapat login atau memulihkan sesi.
- Role yang dipakai untuk otorisasi berasal dari akun terautentikasi di backend, bukan pilihan dari JavaScript.

### 2. Master data

- Ruangan menggunakan endpoint Laravel tersendiri untuk tambah, ubah, dan hapus.
- Mata kuliah menggunakan endpoint Laravel tersendiri untuk tambah, ubah, dan hapus.
- Pengguna menggunakan endpoint Laravel tersendiri untuk tambah, ubah, dan nonaktifkan.
- Pengelolaan pengguna menggunakan satu dialog untuk tambah maupun edit; tabel menampilkan data pengguna berdasarkan ID MySQL, bukan ID contoh dari browser.
- Operasi master data hanya dapat dilakukan akun admin.
- Penghapusan memakai soft delete atau penonaktifan agar riwayat yang sudah memiliki referensi tidak rusak.
- Perubahan baru ditampilkan sebagai berhasil setelah server mengembalikan respons sukses dan frontend memuat ulang data kanonis.

### 3. Pengajuan dan approval

- Pengajuan dibuat di backend dengan pemilik berdasarkan sesi login.
- Persetujuan dosen mengalihkan status ke `MENUNGGU_ADMIN`.
- Persetujuan akhir admin memvalidasi kapasitas ruangan dan bentrok jadwal.
- Penolakan membutuhkan alasan dan disimpan sebagai riwayat approval.
- Pembatalan hanya dapat dilakukan pemilik pengajuan ketika masih menunggu persetujuan.
- Perubahan jadwal disimpan sebagai record `reschedule_requests`, dan jadwal asli baru diganti setelah persetujuan akhir admin.
- Penolakan permohonan perubahan jadwal tidak menghapus peminjaman awal yang sudah disetujui.

### 4. Notifikasi dan riwayat

- Notifikasi dibuat di backend ketika ada pengajuan atau perubahan status.
- Penandaan notifikasi dibaca diperbarui langsung ke tabel `notifications`.
- Riwayat aktivitas dibuat oleh backend di tabel `activity_logs`.
- Data tampilan notifikasi dan riwayat dibaca kembali dari database.

### 5. Integritas dan keamanan data

- Validasi input dilakukan oleh Laravel.
- Proses pengajuan, approval, reschedule, dan perubahan terkait dibungkus transaksi database.
- ID data berasal dari MySQL; ID buatan browser tidak dipakai untuk memetakan primary key.
- Pengguna Komti hanya menerima pengajuannya sendiri; dosen menerima pengajuan yang ditugaskan kepadanya; admin dapat melihat seluruh data.
- Endpoint tulis dilindungi middleware autentikasi dan CSRF.

## Catatan kompatibilitas

- Endpoint `PUT /api/class-state` lama tidak lagi digunakan. Frontend sudah menggunakan endpoint per modul.
- Nama tabel dan model inti tetap menggunakan skema migrasi CLASS yang sudah ada.
- Ditambahkan migration tabel `sessions` karena konfigurasi menggunakan `SESSION_DRIVER=database`, sedangkan migration awal project belum membuat tabel tersebut.
- Akun baru dibuat admin memakai password yang dimasukkan pada dialog tambah pengguna (minimal 8 karakter dan konfirmasi wajib). Saat edit akun, password boleh dikosongkan agar tetap menggunakan password lama atau diisi untuk menggantinya.
- Paket ZIP tidak menyertakan `.env`; pulihkan file `.env` lokal atau buat dari `.env.example`.

## Urutan pemasangan yang aman

1. Backup database `class_db`.
2. Salin folder project hasil ekstrak ke lokasi kerja.
3. Pulihkan `.env` lokal dan periksa DB host, port, nama database, username, serta password.
4. Jalankan `composer install` bila dependency belum tersedia.
5. Jalankan:
   ```bash
   php artisan optimize:clear
   php artisan migrate
   ```
6. Jalankan `php artisan db:seed` hanya pada database pengembangan baru setelah memeriksa akun dan data contoh yang akan dibuat/ diperbarui.
7. Jalankan `php artisan serve` dan ikuti daftar uji di bagian Pemeriksaan setelah instalasi pada `README.md`.

Jangan menjalankan `migrate:fresh`, `db:wipe`, atau menghapus database jika data lama perlu dipertahankan.

## Batas verifikasi pada paket penyusunan

- Seluruh file PHP yang diperbarui telah lolos pemeriksaan sintaks `php -l`.
- JavaScript inline pada `class.blade.php` telah lolos pemeriksaan sintaks `node --check`.
- Eksekusi `php artisan route:list` dan pengujian integrasi Laravel tidak dapat diselesaikan pada lingkungan penyusunan karena PHP CLI yang tersedia tidak memiliki ekstensi `mbstring` dan driver PDO database. Koneksi ke MySQL lokal pengguna juga tidak dapat diuji dari lingkungan ini.
- Karena itu, jalankan pemeriksaan dan skenario uji di `README.md` pada komputer yang memiliki ekstensi PHP lengkap dan MySQL aktif sebelum digunakan.

### 6. Daftar mata kuliah, jadwal rutin, dan penugasan dosen

- Mahasiswa (Komti) dapat membuka menu **Mata Kuliah & Jadwal**, melihat katalog mata kuliah, memfilter berdasarkan nilai semester pada data mata kuliah, dan melihat dosen, hari, jam, serta ruangan.
- Dosen melihat mata kuliah yang ditugaskan ke akun mereka melalui relasi `courses.lecturer_id`.
- Pada **Kelola Pengguna**, admin dapat memfilter akun Semua, Mahasiswa, Dosen, atau Admin. Ketika membuat/mengubah akun Dosen, admin dapat memilih beberapa mata kuliah yang diampu.
- Satu mata kuliah hanya dapat ditugaskan kepada satu dosen pada saat yang sama. Sistem menolak penugasan apabila mata kuliah masih dimiliki dosen lain.
- Menu mata kuliah menampilkan jadwal mingguan berdasarkan pengajuan mingguan yang sudah disetujui. Pengajuan jadwal baru tetap menggunakan halaman **Ajukan Peminjaman** yang sudah ada.
- Tombol **Ubah Jadwal Mingguan** membuka halaman pengajuan yang sama dan modal perubahan jadwal. Perubahan rutin menyimpan hari, jam, dan ruangan baru, lalu tetap melalui persetujuan sesuai role. Opsi perubahan satu pertemuan tetap tersedia.
- Ditambahkan migration `2026_12_18_000006_link_legacy_course_lecturers.php` untuk menghubungkan nama dosen lama pada mata kuliah ke akun dosen yang namanya cocok. Migration ini tidak menghapus atau mengubah daftar mata kuliah.
- Field `courses.semester` yang sudah tersedia di database kini dapat diisi melalui **Kelola Mata Kuliah** dan dipakai sebagai filter semester.

Catatan model data: skema CLASS saat ini belum memiliki relasi pengambilan mata kuliah per mahasiswa atau kolom semester pada akun mahasiswa. Karena itu, akun Komti melihat katalog mata kuliah yang tersedia dan dapat memfilternya berdasarkan semester mata kuliah; daftar yang spesifik per NIM/mahasiswa dapat ditambahkan setelah kebutuhan relasi KRS/kelas ditentukan.


### 7. Dialog Kelola Pengguna

- Tombol **Tambah Pengguna** membuka dialog terpisah; form tidak lagi memenuhi area halaman Kelola Pengguna.
- Form mahasiswa menggunakan kolom akun yang tersedia: nama, NPM (`student_number`), email, serta password dan konfirmasinya.
- Form dosen menggunakan nama, email, NIP/NIDN (`employee_number`, opsional), password, serta pemilih mata kuliah melalui relasi dosen pada data mata kuliah. Pencarian, daftar gulir, dan ringkasan pilihan tersedia sebelum submit.
- Form edit menggunakan dialog yang sama. Password dikosongkan secara default dan hanya diganti jika admin mengisi password baru beserta konfirmasinya.
- NPM disimpan pada kolom `users.student_number`, sedangkan NIP/NIDN disimpan pada `users.employee_number`. Penugasan mata kuliah dosen tetap dikelola melalui relasi `courses.lecturer_id`.
- Migration `2026_12_18_000007_add_cohort_year_to_users_table.php` dipertahankan sebagai jejak kompatibilitas, tetapi `up()` tidak lagi menambahkan kolom angkatan pada instalasi baru. Jika kolom tersebut sudah terlanjur ada di database lama, aplikasi tidak lagi menggunakannya dan tidak menghapus data secara otomatis.
