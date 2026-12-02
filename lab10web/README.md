# Lab10Web - PHP OOP dan Framework Modular

Aplikasi PHP OOP modular (front controller, routing whitelist, template, class library Form dan Database) dengan modul CRUD **Artikel** dan **Kategori**.

## Kebutuhan
- PHP 8.0+ (ekstensi mysqli + mysqlnd)
- Apache dengan `mod_rewrite` dan `AllowOverride All` (XAMPP/Laragon)
- MySQL/MariaDB
- Browser dan Visual Studio Code

## Instalasi
1. Salin folder `lab10_php_oop` ke docroot (`htdocs` XAMPP atau `www` Laragon).
2. Impor `database.sql` lewat phpMyAdmin atau `mysql -u root < database.sql`.
3. Sesuaikan kredensial di `config.php`.
4. Jika nama folder berbeda, ubah `RewriteBase` pada `.htaccess`.
5. Buka `http://localhost/lab10_php_oop/artikel/index`.

## Struktur folder
```
lab10_php_oop/
├── .htaccess          URL rewrite
├── config.php         konfigurasi database
├── database.sql       skema dan data contoh
├── index.php          front controller + router (whitelist)
├── assets/style.css
├── class/             Database.php, Form.php
├── module/
│   ├── artikel/       index, tambah, ubah, hapus, _form (helper)
│   └── kategori/      index, tambah, ubah, hapus
├── template/          header, sidebar, footer
└── latihan/           mobil, mahasiswa, produk, form_input, simpan,
                       test_koneksi, form_user
```

## Daftar route
| Route | Keterangan |
|---|---|
| `/artikel/index` | daftar artikel (halaman default) |
| `/artikel/tambah` | form tambah artikel |
| `/artikel/ubah?id=N` | form ubah artikel |
| `/artikel/hapus` | hapus artikel (POST + CSRF) |
| `/kategori/index`, `/tambah`, `/ubah?id=N`, `/hapus` | CRUD kategori |
| selain di atas | 404 |

## Langkah pengujian
1. Akses `/artikel/index`: daftar artikel tampil.
2. Tambah artikel, lalu coba kirim form kosong: pesan error tampil dan input tidak hilang.
3. Ubah dan hapus artikel; periksa pesan flash.
4. Uji judul dengan tanda kutip `'` dan `"` atau `<script>`: tersimpan dan tampil aman.
5. CRUD kategori; hapus kategori yang dipakai artikel: artikel menjadi tanpa kategori.
6. Akses `/admin/rahasia` dan `/artikel/ubah?id=9999`: harus 404.
7. Halaman latihan: `/latihan/mobil.php`, `mahasiswa.php`, `produk.php`, `form_input.php`, `test_koneksi.php`, `form_user.php`.

## Keamanan
- Prepared statement pada seluruh operasi dengan input.
- Escaping output `htmlspecialchars` (fungsi `e()`).
- Whitelist route; file modul menolak akses langsung (`defined("APP")`).
- Token CSRF pada seluruh form POST.

## Kendala dan solusi
(Isi dengan kendala yang Anda alami, misalnya `.htaccess` tidak bekerja karena `mod_rewrite` belum aktif, lalu solusinya.)
