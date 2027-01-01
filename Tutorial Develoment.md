# Inventaris Barang (Project UAS)

Aplikasi web untuk mencatat barang inventaris, dibuat dengan PHP Native OOP, arsitektur modular, dan clean URL lewat `.htaccess`.

- **Admin**: melihat, mencari, menambah, mengubah, dan menghapus barang.
- **User**: hanya melihat dan mencari barang. Aksi ubah data diblokir dengan HTTP 403.

## Tech stack

| Bagian | Teknologi |
| --- | --- |
| Backend | PHP 8.1+ tanpa framework, namespace + autoloader gaya PSR-4 |
| Database | MySQL 5.7+/MariaDB 10.4+ lewat PDO prepared statements |
| Web server | Apache dengan `mod_rewrite` |
| Tampilan | Tailwind CSS 4 via CDN (perlu koneksi internet), mobile-first |

## Struktur folder

```text
.
├── .htaccess                 Meneruskan semua request ke public/
├── .env                      Konfigurasi lokal (tidak masuk Git)
├── .env.example              Contoh konfigurasi
├── .gitignore
├── README.md
├── database.sql              Skema dan data awal
├── config/
│   ├── app.php               Nama aplikasi, debug, zona waktu, batas sesi
│   ├── database.php          Koneksi database
│   └── routes.php            Daftar semua route
├── app/
│   ├── autoload.php          Autoloader App\... -> app/...
│   ├── helpers.php           e(), url(), csrf_field(), rupiah()
│   ├── Core/
│   │   ├── Auth.php          Login, logout, pengguna aktif, cek role
│   │   ├── Controller.php    Induk semua controller
│   │   ├── Csrf.php          Token CSRF
│   │   ├── Database.php      Koneksi PDO
│   │   ├── Env.php           Pembaca .env
│   │   ├── HttpException.php Error dengan status HTTP
│   │   ├── Model.php         Induk semua model
│   │   ├── Paginator.php     Perhitungan pagination
│   │   ├── Request.php       Method, path, dan input
│   │   ├── Response.php      Redirect
│   │   ├── Router.php        Mencocokkan URL ke controller
│   │   ├── Session.php       Sesi dan flash message
│   │   ├── Validator.php     Validasi input
│   │   └── View.php          Merender view dan layout
│   ├── Middleware/
│   │   ├── Middleware.php        Interface
│   │   ├── AuthMiddleware.php    Wajib login
│   │   ├── GuestMiddleware.php   Hanya untuk yang belum login
│   │   ├── RoleMiddleware.php    Wajib role tertentu (403)
│   │   └── CsrfMiddleware.php    Otomatis untuk semua POST (403)
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   └── BarangController.php
│   ├── Models/
│   │   ├── Barang.php
│   │   ├── Kategori.php
│   │   └── User.php
│   └── Views/
│       ├── layouts/          app.php (sudah login), guest.php (login dan error)
│       ├── partials/         head, flash, field_error, status_badge, pagination, delete_dialog
│       ├── auth/             login.php, register.php
│       ├── barang/           index.php, show.php, form.php, delete.php
│       └── errors/           error.php
└── public/                   Satu-satunya folder yang dilayani browser
    ├── .htaccess             Mengarahkan clean URL ke index.php
    ├── index.php             Front controller
    └── assets/app.js         Menu mobile dan modal hapus
```

### Tanggung jawab tiap layer

| Layer | Tugas | Tidak boleh |
| --- | --- | --- |
| Router | Mencocokkan method + URL, menjalankan middleware, memanggil controller | Berisi logika bisnis |
| Middleware | Menolak request sebelum sampai ke controller | Mengubah data |
| Controller | Membaca input, memvalidasi, memanggil model, memilih view | Menulis SQL atau HTML |
| Model | Semua query SQL | Membaca `$_GET`, `$_POST`, atau `$_SESSION` |
| View | Menampilkan data dengan `e()` | Menjalankan query |

### Alur satu request

```text
Browser: GET /barang/3
  -> .htaccess (root)       diteruskan ke public/
  -> public/.htaccess       diteruskan ke index.php
  -> public/index.php       muat autoloader, .env, sesi, dan route
  -> Router                 cocok dengan /barang/{id}
  -> AuthMiddleware         sudah login?
  -> BarangController::show(3)
  -> Barang::find(3)        query lewat PDO
  -> Views/barang/show.php  dibungkus layouts/app.php
```

## Instalasi lokal

### Prasyarat

- XAMPP atau Laragon dengan PHP 8.1 ke atas
- Ekstensi PHP `pdo_mysql` dan `mbstring` (aktif secara bawaan di XAMPP dan Laragon)

### 1. Letakkan proyek

Salin folder proyek dan beri nama, misalnya `uas-inventaris`:

- XAMPP: `C:\xampp\htdocs\uas-inventaris`
- Laragon: `C:\laragon\www\uas-inventaris`

### 2. Aktifkan mod_rewrite

Laragon sudah mengaktifkannya. Untuk XAMPP, buka `C:\xampp\apache\conf\httpd.conf` dan pastikan:

1. Baris ini tidak diawali `#`:

   ```apache
   LoadModule rewrite_module modules/mod_rewrite.so
   ```

2. Di dalam blok `<Directory "C:/xampp/htdocs">` tertulis:

   ```apache
   AllowOverride All
   ```

Setelah itu restart Apache.

### 3. Import database

Lewat phpMyAdmin: buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih `database.sql`, lalu jalankan. Database dibuat otomatis.

Atau lewat Command Prompt, dari folder proyek:

```bat
C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database.sql
```

Untuk mengulang dari awal, hapus dulu database lama. Semua datanya akan hilang:

```sql
DROP DATABASE uas_inventaris;
```

### 4. Atur koneksi

Salin `.env.example` menjadi `.env`, lalu sesuaikan:

| Variabel | Bawaan | Keterangan |
| --- | --- | --- |
| `APP_NAME` | `Inventaris Barang` | Nama di navbar dan judul halaman |
| `APP_DEBUG` | `true` | Detail error di browser. Isi `false` di server publik |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu PHP |
| `DB_HOST` | `127.0.0.1` | Host database |
| `DB_PORT` | `3306` | Port database |
| `DB_NAME` | `uas_inventaris` | Harus sama dengan nama di `database.sql` |
| `DB_USER` | `root` | Pengguna database |
| `DB_PASS` | kosong | Password database |

### 5. Buka aplikasi

`http://localhost/uas-inventaris/`

Nama folder boleh diganti tanpa mengubah kode, karena URL dasar dideteksi otomatis.

### Akun uji coba

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@uas.test` | `Admin123!` |
| User | `user@uas.test` | `User123!` |

Akun dari halaman **Daftar** selalu ber-role `user`. Untuk menjadikannya admin:

```sql
UPDATE users SET role = 'admin' WHERE email = 'email@contoh.com';
```

Ganti password akun uji coba sebelum aplikasi dipasang di server publik.

## Daftar route

| Method | URL | Akses | Fungsi |
| --- | --- | --- | --- |
| GET, POST | `/login` | Belum login | Login |
| GET, POST | `/register` | Belum login | Daftar akun |
| POST | `/logout` | Login | Logout |
| GET | `/` | Login | Redirect ke `/barang` |
| GET | `/barang` | Login | Daftar, filter, pagination |
| GET | `/barang/{id}` | Login | Detail |
| GET | `/barang/tambah` | Admin | Form tambah |
| POST | `/barang` | Admin | Simpan barang baru |
| GET, POST | `/barang/{id}/edit` | Admin | Form dan simpan perubahan |
| GET, POST | `/barang/{id}/hapus` | Admin | Konfirmasi dan hapus |

Query string `/barang`: `q`, `kategori`, `status`, `sort`, `per_page` (5, 10, 25), dan `page`.

## Panduan development

Contoh: menambah halaman daftar kategori di `/kategori`.

**1. Model.** Tambahkan method di `app/Models/Kategori.php`. Nilai dari pengguna selalu lewat parameter `run()`, jangan digabung ke string SQL.

```php
/** @return list<array<string, mixed>> */
public function allWithTotal(): array
{
    return $this->run(
        'SELECT k.id, k.nama, COUNT(b.id) AS total
         FROM kategori k
         LEFT JOIN barang b ON b.kategori_id = k.id
         GROUP BY k.id, k.nama
         ORDER BY k.nama'
    )->fetchAll();
}
```

**2. Controller.** Buat `app/Controllers/KategoriController.php`. Nama file harus sama dengan nama class agar ditemukan autoloader.

```php
<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Kategori;

final class KategoriController extends Controller
{
    public function index(): void
    {
        $this->view('kategori/index', [
            'title' => 'Kategori',
            'items' => (new Kategori())->allWithTotal(),
        ]);
    }
}
```

**3. View.** Buat `app/Views/kategori/index.php`. Semua data dinamis dibungkus `e()`.

```php
<h1 class="text-2xl font-bold">Kategori</h1>
<ul class="card mt-6 divide-y divide-slate-200">
    <?php foreach ($items as $item): ?>
        <li class="flex justify-between p-4">
            <span><?= e($item['nama']) ?></span>
            <span><?= $item['total'] ?> barang</span>
        </li>
    <?php endforeach; ?>
</ul>
```

**4. Route.** Daftarkan di `config/routes.php`:

```php
use App\Controllers\KategoriController;

$router->get('/kategori', [KategoriController::class, 'index'], [$auth]);
```

Untuk route khusus admin, pakai `[$auth, $admin]` dengan urutan itu. Parameter `{id}` hanya cocok dengan angka dan diterima controller sebagai `int`.

**5. Form.** Setiap `<form method="post">` wajib memuat `<?= csrf_field() ?>`. Pemeriksaannya otomatis.

### Aturan isolasi

Agar fitur baru tidak merusak fitur yang sudah ada:

1. Satu fitur memakai controller, model, dan folder view sendiri.
2. File bersama (`app/Core`, `app/Middleware`, `layouts`, `partials`) dipakai semua fitur. Utamakan menambah method baru daripada mengubah yang sudah ada.
3. Jangan mengubah URL route lama. Tambahkan route baru.
4. Query ke suatu tabel ditulis di model tabel tersebut, bukan di controller.
5. Hak akses dipasang di route. Menyembunyikan tombol di view saja tidak cukup.
6. Untuk perubahan tabel, tambahkan kolom yang boleh `NULL` atau punya nilai default, lalu perbarui `database.sql`.
7. Jalankan ulang checklist di bawah setelah mengubah file bersama.

## Checklist pengujian

**Autentikasi**
- [ ] Membuka `/barang` tanpa login diarahkan ke `/login`
- [ ] Password salah menampilkan pesan error
- [ ] Login admin dan user berhasil
- [ ] Setelah logout, `/barang` tidak bisa dibuka
- [ ] Daftar dengan email yang sudah ada ditolak

**CRUD (admin)**
- [ ] Tambah barang dengan data valid berhasil
- [ ] Form kosong, kode ganda, dan stok negatif ditolak dengan pesan per kolom
- [ ] Edit barang tersimpan
- [ ] Tombol hapus menampilkan modal, **Batal** tidak menghapus
- [ ] Setelah dikonfirmasi, barang hilang dari daftar

**Filter dan pagination**
- [ ] Kata kunci `lab` menemukan barang berdasarkan nama, kode, atau lokasi
- [ ] Filter kategori, status, dan urutan bisa digabung
- [ ] Filter tetap berlaku setelah menekan **Next** dan **Prev**
- [ ] Total data dan nomor halaman sesuai
- [ ] Kata kunci yang tidak ada menampilkan empty state

**Hak akses (user)**
- [ ] Tombol tambah, edit, dan hapus tidak terlihat
- [ ] Membuka `/barang/tambah` langsung menghasilkan 403

**Tampilan**
- [ ] Di lebar 375 px, daftar menjadi kartu dan menu bisa dibuka

## Troubleshooting

| Gejala | Penyebab dan solusi |
| --- | --- |
| 404 dari Apache di semua halaman selain beranda | `.htaccess` tidak dibaca. Atur `AllowOverride All`, lalu restart Apache |
| 403 Forbidden dari Apache di semua halaman | `mod_rewrite` belum aktif. Lihat langkah 2 |
| 500 Internal Server Error dari Apache | Ada direktif `.htaccess` yang tidak diizinkan. Baca `apache/logs/error.log` |
| `SQLSTATE[HY000] [2002]` | MySQL belum berjalan, atau `DB_HOST`/`DB_PORT` salah |
| `SQLSTATE[HY000] [1045]` | `DB_USER` atau `DB_PASS` salah |
| `SQLSTATE[HY000] [1049]` | Database belum ada. Import `database.sql` |
| `could not find driver` | Aktifkan `extension=pdo_mysql` di `php.ini`, lalu restart Apache |
| `Table 'users' already exists` saat import | Database sudah pernah diimport. Lihat cara mengulang di langkah 3 |
| Error 403 "Sesi formulir sudah kedaluwarsa" | Token CSRF kedaluwarsa atau `csrf_field()` belum ada di form. Muat ulang halaman form |
| Selalu kembali ke login | Cookie diblokir browser, atau folder sesi PHP (`session.save_path`) tidak bisa ditulis |
| Tampilan tanpa gaya | CDN Tailwind tidak terjangkau. Periksa koneksi internet |
