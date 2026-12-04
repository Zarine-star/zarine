# Website Resmi SMK Bangun Nusa Bangsa

Aplikasi web profil sekolah dan sistem manajemen konten untuk **SMK Bangun Nusa Bangsa** menggunakan **PHP** dan **MySQL** dengan antarmuka modern dan responsif.

## Fitur Utama

### Halaman Publik
- **Beranda (`index.php`)**: Hero interaktif, Papan Informasi Sekolah, Ringkasan Program Jurusan, Artikel Terbaru, dan Banner PPDB.
- **Jurusan (`jurusan.php` & `jurusan-detail.php`)**: Daftar seluruh kompetensi keahlian (PPLG, TJKT, DKV, AKL, MPLB, TKR), pencarian jurusan, serta halaman detail berisi kompetensi yang dipelajari, prospek karir, fasilitas lab, kuota siswa, dan ketua program.
- **Informasi (`informasi.php` & `informasi-detail.php`)**: Pengumuman sekolah, Agenda kegiatan, Info PPDB, dan Informasi Akademik dengan filter kategori, pencarian, badge prioritas (`Pinned`), tanggal pelaksanaan, dan lokasi.
- **Artikel (`artikel.php` & `artikel-detail.php`)**: Daftar berita & artikel sekolah dengan filter kategori, pencarian, pagination, counter pembaca (`views`), serta halaman baca detail.

### Panel Admin (`admin/`)
- **Autentikasi (`admin/login.php`)**: Login aman menggunakan `password_hash` / `password_verify`, proteksi CSRF, dan manajemen session.
- **Dashboard (`admin/index.php`)**: Ringkasan statistik konten serta akses cepat.
- **CRUD Artikel (`admin/artikel.php`, `admin/artikel-form.php`, `admin/artikel-hapus.php`)**: Tambah, edit, dan hapus artikel lengkap dengan upload gambar sampul (JPG/PNG/WEBP, maks 2 MB), status `Published`/`Draft`, kategori, dan ringkasan otomatis.
- **CRUD Informasi (`admin/informasi.php`, `admin/informasi-form.php`, `admin/informasi-hapus.php`)**: Tambah, edit, dan hapus pengumuman/agenda/PPDB beserta opsi sematkan di beranda.
- **CRUD Jurusan (`admin/jurusan.php`, `admin/jurusan-form.php`, `admin/jurusan-hapus.php`)**: Tambah, edit, dan hapus program keahlian beserta warna aksen kartu, daftar kompetensi, prospek karir, fasilitas, dan foto opsional.

---

## Cara Menjalankan di Komputer Lokal (XAMPP / Laragon)

1. **Salin Folder Proyek**
   - Letakkan folder proyek ini ke dalam folder web server Anda:
     - **XAMPP**: `C:\xampp\htdocs\smk-bnb`
     - **Laragon**: `C:\laragon\www\smk-bnb`
2. **Jalankan Apache & MySQL**
   - Buka XAMPP Control Panel atau Laragon, lalu klik **Start** pada **Apache** dan **MySQL**.
3. **Import Database**
   - Buka `http://localhost/phpmyadmin`.
   - Klik tab **Import**, pilih file `database.sql` dari folder proyek ini, lalu klik **Import / Go**.
   - File `database.sql` akan otomatis membuat database `db_smk_bnb`, seluruh tabel, serta data awal jurusan, artikel, dan informasi.
4. **Sesuaikan Konfigurasi (Opsional)**
   - Buka `includes/config.php` jika username/password MySQL Anda berbeda (bawaan: `root` tanpa password pada `127.0.0.1:3306`).
5. **Buka Website & Portal Admin**
   - Website Publik: `http://localhost/smk-bnb/`
   - Panel Admin: `http://localhost/smk-bnb/admin/login.php`
   - **Akun Admin Default**:
     - Email: `admin@smkbnb.sch.id`
     - Password: `admin123`
     *(Akun dibuat otomatis di tabel `users` saat halaman login pertama kali dibuka. Segera ubah kata sandi jika digunakan di server produksi.)*
