# Inventaris Barang

Project UAS: aplikasi web untuk mencatat barang inventaris, dibuat dengan PHP Native OOP, arsitektur modular, dan clean URL lewat `.htaccess`.

## Identitas

| | |
| --- | --- |
| Nama | _Astuti_ |
| NIM | _312510320_ |
| Kelas | _I252A_ |
| Mata kuliah | _Pemograman Web_ |

## Dokumentasi dan demo

| Dokumen | Link |
| --- | --- |
| Video (maksimal 10 menit) | _isi link YouTube_ |
| Dokumentasi PDF | [docs/Dokumentasi-Inventaris-Barang.pdf](docs/Dokumentasi-Inventaris-Barang.pdf) |
| Dokumentasi Word | [docs/Dokumentasi-Inventaris-Barang.docx](docs/Dokumentasi-Inventaris-Barang.docx) |
| Demo aplikasi | _isi link web hosting_ |
| Tutorial development | [Tutorial Develoment.md](Tutorial%20Develoment.md) |

### Akun aplikasi

| Role | Username (email) | Password |
| --- | --- | --- |
| Admin | `admin@uas.test` | `Admin123!` |
| User | `user@uas.test` | `User123!` |

## Deskripsi

Inventaris Barang membantu sebuah instansi mencatat barang yang dimiliki: kode, nama, kategori, status, stok, harga, dan lokasinya. Admin mengelola data, sedangkan user hanya melihat dan mencari.

| Fitur | Admin | User |
| --- | :---: | :---: |
| Login, daftar akun, logout | Ya | Ya |
| Lihat daftar dan detail barang | Ya | Ya |
| Cari, filter, urutkan, pagination | Ya | Ya |
| Tambah, edit, hapus barang | Ya | Tidak (403) |

## Penjelasan program

**Teknologi:** PHP 8.1+, MySQL/MariaDB, Apache `mod_rewrite`, PDO, dan Tailwind CSS lewat CDN.

**Alur request:** `.htaccess` mengarahkan semua URL ke `public/index.php`. Router mencocokkan URL, middleware memeriksa login dan role, controller memproses input, model menjalankan query, lalu view menampilkan hasilnya.

**Struktur folder:**

```text
├── .htaccess          Meneruskan semua request ke public/
├── .env.example       Contoh konfigurasi
├── database.sql       Skema dan data awal
├── config/            Konfigurasi aplikasi, database, dan daftar route
├── app/
│   ├── Core/          Router, Database, Auth, Csrf, Validator, Paginator, dll.
│   ├── Middleware/    Pemeriksaan login, role, dan CSRF
│   ├── Controllers/   AuthController, BarangController
│   ├── Models/        User, Kategori, Barang
│   └── Views/         Layout, partial, dan halaman
├── public/            Front controller dan aset
└── docs/              PDF, Word, screenshot, naskah video, dan panduan hosting
```

**Database:** `users` (akun dan role), `kategori`, dan `barang`. Setiap barang punya satu kategori dan mencatat akun yang menambahkannya.

**Keamanan:** password di-hash, semua query memakai prepared statement, form POST dilindungi token CSRF, output di-escape, dan hak akses diperiksa di server.

## Cara menjalankan

1. Salin folder proyek ke `htdocs` (XAMPP) atau `www` (Laragon), misalnya dengan nama `uas-inventaris`.
2. Pastikan `mod_rewrite` aktif dan `AllowOverride All`.
3. Import `database.sql` lewat phpMyAdmin.
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan koneksi database.
5. Buka `http://localhost/uas-inventaris/`.

Langkah rinci, panduan menambah fitur, dan solusi error umum ada di [Tutorial Develoment.md](Tutorial%20Develoment.md). Untuk mengunggah ke hosting, lihat [docs/PANDUAN-HOSTING.md](docs/PANDUAN-HOSTING.md).

## Screenshot aplikasi

### Autentikasi

**Login.** Pengguna masuk dengan email dan password. Password dicocokkan dengan hash memakai password_verify().

![Login](docs/screenshots/01-login.png)

**Login gagal.** Pesan yang sama ditampilkan untuk email maupun password yang salah, sehingga email terdaftar tidak bisa ditebak.

![Login gagal](docs/screenshots/02-login-gagal.png)

**Daftar akun.** Pengunjung bisa membuat akun sendiri. Akun baru selalu ber-role user.

![Daftar akun](docs/screenshots/03-daftar-akun.png)

**Validasi daftar akun.** Server menolak email yang sudah terdaftar, password kurang dari 8 karakter, dan konfirmasi yang berbeda.

![Validasi daftar akun](docs/screenshots/04-daftar-akun-validasi.png)

**Daftar akun berhasil.** Setelah mendaftar, pengguna langsung masuk ke daftar barang.

![Daftar akun berhasil](docs/screenshots/05-daftar-akun-berhasil.png)

**Logout.** Sesi dikosongkan dan pengguna kembali ke halaman login.

![Logout](docs/screenshots/18-logout.png)

### Fitur admin: kelola barang

**Daftar barang.** Admin melihat seluruh barang beserta tombol Tambah, Edit, dan Hapus.

![Daftar barang](docs/screenshots/06-daftar-barang-admin.png)

**Detail barang.** Menampilkan semua data barang, termasuk siapa yang menambahkan dan kapan terakhir diubah.

![Detail barang](docs/screenshots/07-detail-barang.png)

**Form tambah barang.** Form untuk mencatat barang baru.

![Form tambah barang](docs/screenshots/08-tambah-barang.png)

**Validasi tambah barang.** Input diperiksa di sisi server. Kesalahan ditampilkan di bawah setiap kolom dan isian tidak hilang.

![Validasi tambah barang](docs/screenshots/09-tambah-barang-validasi.png)

**Tambah barang berhasil.** Barang tersimpan dan halaman detailnya ditampilkan.

![Tambah barang berhasil](docs/screenshots/10-tambah-barang-berhasil.png)

**Form edit barang.** Form terisi data lama. Pada contoh ini status dan stok diubah.

![Form edit barang](docs/screenshots/11-edit-barang.png)

**Edit barang berhasil.** Perubahan status dan stok sudah tersimpan.

![Edit barang berhasil](docs/screenshots/12-edit-barang-berhasil.png)

**Konfirmasi hapus.** Modal konfirmasi mencegah barang terhapus tanpa sengaja.

![Konfirmasi hapus](docs/screenshots/13-hapus-barang-konfirmasi.png)

**Hapus barang berhasil.** Barang hilang dari daftar dan pesan berhasil ditampilkan.

![Hapus barang berhasil](docs/screenshots/14-hapus-barang-berhasil.png)

### Pencarian dan pagination

**Filter pencarian.** Kata kunci "lab" diurutkan dari harga tertinggi, 5 data per halaman.

![Filter pencarian](docs/screenshots/15-filter-pencarian.png)

**Pagination dengan filter.** Halaman kedua dari pencarian yang sama. Filter dan urutan tetap berlaku.

![Pagination dengan filter](docs/screenshots/16-pagination-dengan-filter.png)

**Hasil kosong.** Pesan yang muncul saat tidak ada barang yang cocok.

![Hasil kosong](docs/screenshots/17-hasil-kosong.png)

### Hak akses role user

**Daftar barang untuk user.** User bisa melihat dan mencari, tetapi tombol Tambah, Edit, dan Hapus tidak tersedia.

![Daftar barang untuk user](docs/screenshots/19-daftar-barang-user.png)

**Detail barang untuk user.** Halaman detail hanya bisa dibaca.

![Detail barang untuk user](docs/screenshots/20-detail-barang-user.png)

**Akses ditolak (403).** User yang membuka URL /barang/tambah secara langsung ditolak oleh server.

![Akses ditolak (403)](docs/screenshots/21-akses-ditolak-403.png)

### Halaman error dan tampilan mobile

**Halaman tidak ditemukan (404).** Ditampilkan router untuk URL yang tidak terdaftar.

![Halaman tidak ditemukan (404)](docs/screenshots/22-halaman-404.png)

**Daftar barang di ponsel.** Pada lebar 375 px, tabel berubah menjadi kartu.

<img src="docs/screenshots/23-mobile-daftar.png" alt="Daftar barang di ponsel" width="300">

**Menu di ponsel.** Navigasi dibuka lewat tombol Menu.

<img src="docs/screenshots/24-mobile-menu.png" alt="Menu di ponsel" width="300">
