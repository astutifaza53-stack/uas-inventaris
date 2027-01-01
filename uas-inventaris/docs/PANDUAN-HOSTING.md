# Panduan mengunggah ke web hosting

Berlaku untuk hosting Apache dengan PHP 8.1+ dan MySQL. Nama menu bisa berbeda di tiap penyedia.

1. **Buat database** di panel hosting. Catat host, nama database, username, dan password.
2. **Siapkan SQL.** Salin `database.sql` ke file baru, lalu hapus perintah `CREATE DATABASE ... ;` dan baris `USE uas_inventaris;`. Hosting biasanya tidak mengizinkan pembuatan database lewat SQL.
3. **Import** file baru itu lewat phpMyAdmin, setelah memilih database Anda.
4. **Unggah** isi folder proyek ke `htdocs` atau `public_html`: `.htaccess`, `app/`, `config/`, dan `public/`. Tampilkan file tersembunyi agar `.htaccess` ikut terunggah.
5. **Buat `.env`** di folder yang sama:

   ```ini
   APP_NAME="Inventaris Barang"
   APP_DEBUG=false
   APP_TIMEZONE=Asia/Jakarta
   DB_HOST=host_dari_panel
   DB_PORT=3306
   DB_NAME=nama_database
   DB_USER=username_database
   DB_PASS=password_database
   ```

6. **Periksa:**
   - Halaman login terbuka lewat HTTPS, dan kedua akun bisa masuk.
   - `https://domain-anda/.env` tidak menampilkan isi file.
7. **Isi link demo** di `README.md`, bagian "Dokumentasi dan demo".

Password admin tertulis di README, jadi siapa pun yang membacanya bisa mengubah data demo. Jangan simpan data asli di sana, dan import ulang SQL bila datanya berantakan.

Jika semua halaman menampilkan error 500 dari Apache, hosting mungkin melarang `Options`. Hapus baris `Options -Indexes -MultiViews` di `public/.htaccess`.
