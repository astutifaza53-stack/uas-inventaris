# Naskah video demo (sekitar 8 menit)

Persiapan: import ulang `database.sql`, tutup tab lain, perbesar tampilan browser, dan siapkan editor kode.

| Waktu | Yang ditampilkan | Yang dijelaskan |
| --- | --- | --- |
| 0:00-0:30 | Halaman login | Nama, NIM, judul project, dan tujuan aplikasi |
| 0:30-1:30 | Struktur folder di editor | Peran Router, Middleware, Controller, Model, dan View |
| 1:30-2:10 | `.htaccess` dan `config/routes.php` | Semua URL masuk ke `public/index.php`, lalu dicocokkan Router |
| 2:10-2:40 | Tabel di phpMyAdmin | Tabel `users`, `kategori`, `barang`, dan relasinya |
| 2:40-3:10 | Login salah, lalu login admin | `password_verify()` dan sesi |
| 3:10-4:20 | Tambah barang: kirim kode `ELK-001`, lalu perbaiki menjadi `ELK-007` | Validasi server dan kode unik |
| 4:20-5:00 | Edit barang tadi | Form terisi data lama, pesan berhasil |
| 5:00-5:30 | Hapus: tekan **Batal**, lalu hapus sungguhan | Modal konfirmasi dan token CSRF |
| 5:30-6:20 | Cari `lab`, 5 per halaman, tekan **Next** | Filter tetap terbawa di URL |
| 6:20-7:10 | Logout, login user, buka `/barang/tambah` | Tombol tersembunyi dan server menolak dengan 403 |
| 7:10-7:40 | Perkecil jendela browser | Tabel menjadi kartu, menu mobile |
| 7:40-8:00 | Daftar barang | Penutup |

## Narasi lengkap

Teks biasa dibacakan. Teks dalam kurung siku adalah tindakan di layar. Ganti bagian `(...)` dengan data Anda.

### 1. Pembukaan (0:00-0:30)

[Tampilkan halaman login.]

> Assalamualaikum warahmatullahi wabarakatuh. Perkenalkan, nama saya (nama), NIM (NIM), dari kelas (kelas). Pada video ini saya akan mendemokan project UAS saya, yaitu aplikasi Inventaris Barang. Aplikasi ini membantu sebuah instansi mencatat barang yang dimiliki, mulai dari kode, kategori, status, stok, harga, sampai lokasinya.

### 2. Struktur program (0:30-1:30)

[Buka editor, tampilkan folder `app`, lalu buka satu per satu subfoldernya.]

> Aplikasi ini dibuat dengan PHP Native berbasis objek, tanpa framework, dengan struktur modular. Semua kode utama ada di folder app.
>
> Folder Core berisi kelas dasar, seperti Router, koneksi database, sesi, validasi, dan pagination. Folder Middleware memeriksa request sebelum diproses, misalnya apakah pengguna sudah login dan apa role-nya. Controllers menerima input dan mengatur alur. Models berisi semua query ke database. Lalu Views berisi tampilan halamannya.
>
> Dengan pemisahan ini, setiap bagian punya satu tugas yang jelas, sehingga fitur baru bisa ditambahkan tanpa mengganggu fitur yang sudah ada.

### 3. Routing (1:30-2:10)

[Buka `public/.htaccess`, lalu `config/routes.php`.]

> File htaccess ini mengarahkan semua URL ke satu pintu masuk, yaitu index.php di folder public. Karena itu, alamat halamannya bersih, tanpa akhiran .php.
>
> Selanjutnya, Router mencocokkan URL dengan daftar di file routes ini. Contohnya, alamat barang tambah memakai middleware auth dan admin, jadi hanya bisa dibuka oleh admin yang sudah login.

### 4. Database (2:10-2:40)

[Buka phpMyAdmin, tampilkan ketiga tabel.]

> Database-nya terdiri dari tiga tabel. Tabel users menyimpan akun dan role, dengan password yang sudah di-hash. Tabel kategori menyimpan jenis barang. Tabel barang adalah tabel utama, yang terhubung ke kategori dan ke pengguna yang menambahkannya.

### 5. Login (2:40-3:10)

[Isi email admin dengan password salah, tekan **Login**. Lalu isi password yang benar.]

> Sekarang kita coba login. Jika password salah, muncul pesan bahwa email atau password salah. Setelah saya masukkan password yang benar, saya masuk sebagai admin. Password dicocokkan dengan fungsi password_verify, dan ID sesi diperbarui setiap kali login agar lebih aman.

### 6. Tambah barang (3:10-4:20)

[Tekan **Tambah barang**. Isi kode `ELK-001`, nama `Kamera Dokumentasi`, kategori Elektronik, stok 3, harga 5400000, lokasi `Ruang Multimedia`. Tekan **Simpan**.]

> Sebagai admin, saya bisa menambah barang. Saya isi kode, nama, kategori, status, stok, harga, dan lokasi. Untuk kodenya, saya sengaja memakai ELK-001, yang sudah dimiliki barang lain.

[Tunjukkan pesan error.]

> Ternyata data ditolak, dan pesan kesalahannya muncul tepat di bawah kolom kode. Validasi ini berjalan di sisi server. Isian yang lain juga tidak hilang, jadi saya cukup memperbaiki kodenya.

[Ubah kode menjadi `ELK-007`, tekan **Simpan**.]

> Saya ganti menjadi ELK-007, lalu simpan. Barang berhasil ditambahkan, dan halaman detailnya langsung ditampilkan.

### 7. Edit barang (4:20-5:00)

[Tekan **Edit**, ubah status menjadi Dipinjam dan stok menjadi 2, tekan **Simpan**.]

> Berikutnya, mengubah data. Saat tombol Edit ditekan, form sudah terisi data sebelumnya. Misalnya, barang ini sedang dipinjam satu unit, jadi statusnya saya ubah menjadi Dipinjam dan stoknya menjadi dua. Setelah disimpan, muncul pesan berhasil, dan data terbaru langsung terlihat.

### 8. Hapus barang (5:00-5:30)

[Tekan **Hapus**, lalu **Batal**. Tekan **Hapus** lagi, lalu **Hapus barang**.]

> Untuk menghapus, aplikasi meminta konfirmasi dulu. Jika saya pilih Batal, data tetap aman. Jika saya konfirmasi, barang terhapus dari daftar. Setiap form yang mengubah data juga dilindungi token CSRF, untuk mencegah permintaan palsu dari situs lain.

### 9. Pencarian dan pagination (5:30-6:20)

[Ketik `lab`, pilih 5 per halaman, tekan **Terapkan filter**. Tunjukkan URL, lalu tekan **Next**.]

> Di halaman daftar, tersedia pencarian berdasarkan nama, kode, atau lokasi. Hasilnya juga bisa disaring menurut kategori dan status, serta diurutkan. Saya cari kata lab, dengan lima data per halaman. Hasilnya ada tujuh data dalam dua halaman.
>
> Sekarang saya tekan Next. Perhatikan alamat URL-nya. Kata kuncinya tetap terbawa, sehingga filter tidak hilang saat berpindah halaman.

### 10. Hak akses user (6:20-7:10)

[Tekan **Logout**, login sebagai user, lalu tambahkan `/tambah` di akhir alamat daftar barang.]

> Selanjutnya, saya logout dan masuk dengan akun user biasa. User tetap bisa melihat daftar, membuka detail, dan mencari barang. Namun, tombol tambah, edit, dan hapus tidak ditampilkan.
>
> Bagaimana jika user mengetik langsung alamat halaman tambah barang? Server menolaknya dengan error 403. Jadi, hak akses benar-benar diperiksa di server, bukan hanya dengan menyembunyikan tombol.

### 11. Tampilan responsif (7:10-7:40)

[Kembali ke daftar, perkecil jendela browser, buka **Menu**.]

> Tampilan aplikasi dibuat dengan Tailwind CSS dan menyesuaikan ukuran layar. Di layar kecil, tabel berubah menjadi kartu, dan navigasi pindah ke tombol Menu, sehingga tetap nyaman dipakai di ponsel.

### 12. Penutup (7:40-8:00)

[Tampilkan daftar barang.]

> Demikian demo aplikasi Inventaris Barang. Kode program dan dokumentasi lengkapnya tersedia di repository. Terima kasih atas perhatiannya. Wassalamualaikum warahmatullahi wabarakatuh.

## Merekam dan mengunggah

1. Rekam layar dengan Snipping Tool Windows 11 (tab video) atau OBS Studio, dan pastikan mikrofon aktif.
2. Unggah ke YouTube dengan visibilitas **Unlisted** atau **Public**. Video **Private** tidak bisa dibuka dosen.
3. Tempel link-nya di `README.md`, bagian "Dokumentasi dan demo".
