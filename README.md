# Lab10Web - Praktikum 10: PHP OOP dan Framework Modular

- Nama  : (isi nama)
- NIM   : (isi NIM)
- Kelas : (isi kelas)
- Mata Kuliah : Pemrograman Web

---

## 1. Deskripsi Project
Di praktikum ini saya belajar Object-Oriented Programming (OOP) di PHP, mulai dari membuat class dan object sampai menyusun aplikasi yang modular. Saya membuat dua class library, yaitu `Form` untuk membuat form dan `Database` untuk mengelola data. Keduanya dipakai di aplikasi CRUD artikel dan kategori.

Semua halaman CRUD masuk lewat `index.php` sebagai front controller, jadi URL-nya lebih rapi, misalnya `/lab10_php_oop/artikel/tambah`.

## 2. Tujuan
1. Memahami class, object, property, method, constructor, dan visibility.
2. Membuat class library yang bisa dipakai ulang.
3. Mengelola koneksi dan operasi database lewat class.
4. Menyusun aplikasi dengan folder class, module, template, dan konfigurasi.
5. Menerapkan routing, halaman 404, dan URL rewrite.

## 3. Kebutuhan
- XAMPP (Apache, MySQL/MariaDB, PHP 8 ke atas)
- Browser
- Visual Studio Code

## 4. Cara Instalasi
1. Taruh folder `lab10_php_oop` di dalam `htdocs`.
2. Nyalakan Apache dan MySQL dari XAMPP Control Panel.
3. Buka `localhost/phpmyadmin`, pilih **Import**, lalu import `database.sql`.
4. Cek `config.php`.
5. Buka `http://localhost/lab10_php_oop/`.

Kalau nama folder project diganti, `RewriteBase` di `.htaccess` juga harus diganti.

## 5. Konfigurasi Database
```php
$config = [
    "host"     => "localhost",
    "username" => "root",
    "password" => "",
    "db_name"  => "latihan_oop"
];
```

| Tabel | Kolom |
|---|---|
| users | id, nama, email (unik) |
| kategori | id, nama (unik) |
| artikel | id, judul, kategori_id, status, tag, isi, tanggal |

Kolom `kategori_id` berelasi ke tabel `kategori`.

## 6. Struktur Folder
```
lab10_php_oop/
├── .htaccess          aturan URL rewrite
├── config.php         konfigurasi database
├── database.sql       script database
├── index.php          front controller / router
├── functions.php      fungsi bantu
├── class/             Form.php, Database.php
├── module/artikel/    index, tambah, ubah, hapus, form
├── module/kategori/   index, tambah, ubah, hapus, form
├── template/          header, sidebar, footer
├── assets/style.css   tampilan
├── screenshot/        dokumentasi
├── mobil.php          praktik class Mobil
├── mahasiswa.php      latihan class Mahasiswa
├── produk.php         pengayaan class Produk
├── form_mahasiswa.php penggunaan class Form
├── simpan.php         penerima data POST
├── form_input.php     integrasi Form dan Database
└── test_koneksi.php   uji koneksi
```

## 7. Penjelasan dan Hasil

### 7.1 Class dan Object
Class adalah cetakan, sedangkan object adalah hasil dari cetakan itu. Di `mobil.php`, class `Mobil` punya property `warna`, `merk`, dan `harga` yang dibuat `private`, jadi hanya bisa diubah lewat method. Warna mobil pertama saya ganti dari Biru ke Merah, dan mobil kedua tidak ikut berubah.

![Class Mobil](screenshot/mobil.png)

Latihan yang sama ada di `mahasiswa.php` (tiga object mahasiswa) dan `produk.php` (ubah harga dan tambah stok).

### 7.2 Class Form
Class `Form` menyimpan daftar field lewat `addField()` lalu menampilkannya dengan `displayForm()`. Tipe yang didukung: text, email, password, date, textarea, select, radio, dan checkbox. Ada juga atribut `required` dan nilai default.

![Class Form](screenshot/class-form.png)

### 7.3 Penggunaan Form
```php
$form = new Form("simpan.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->displayForm();
```
Data dikirim dengan method POST ke `simpan.php`, lalu ditampilkan lagi dengan escaping HTML. Password tidak ikut ditampilkan.

![Penggunaan Form](screenshot/form.jpeg)

### 7.4 Class Database
Class `Database` memakai MySQLi dan punya method `query`, `get`, `find`, `insert`, `update`, dan `delete`. Semua input masuk lewat prepared statement supaya aman dari SQL injection. Nama tabel dan kolom juga dibatasi di dalam class.

![Koneksi Database](screenshot/koneksi.png)

### 7.5 Struktur Modular
`module` berisi fitur, `class` berisi library, dan `template` berisi tampilan yang dipakai bersama.

![Struktur Direktori](screenshot/struktur.png)

![Struktur Template](screenshot/struktur-2.png)

### 7.6 Template
`header.php` berisi bagian atas halaman, memanggil `sidebar.php`, dan menampilkan pesan berhasil. `footer.php` menutup halaman.

![Template Header](screenshot/template.png)

### 7.7 Routing
`index.php` membaca `PATH_INFO`, memecahnya jadi modul, halaman, dan id, lalu mencocokkannya dengan whitelist route.

![Routing](screenshot/routing.png)

File `.htaccess` meneruskan URL ke `index.php`:
```apache
RewriteEngine On
RewriteBase /lab10_php_oop/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php/$1 [QSA,L]
```

Alur kerjanya:
```
Browser -> Apache (.htaccess) -> index.php -> module -> template -> Browser
```

### 7.8 Halaman 404
Route yang tidak terdaftar, misalnya `/admin/rahasia`, menampilkan halaman 404.

![Halaman 404](screenshot/404.png)

## 8. Pengujian CRUD Artikel

### Form tambah artikel
![Form Tambah Artikel](screenshot/crud-tambah.jpeg)

### Tambah data
Artikel "Belajar PHP OOP" berhasil disimpan dan muncul di daftar.

![Tambah Artikel](screenshot/crud.png)

### Ubah data
Judul diganti menjadi "Belajar PHP OOP dan Routing".

![Ubah Artikel](screenshot/crud-ubah.png)

### Hapus data
Sebelum dihapus muncul konfirmasi, lalu data hilang dari daftar.

![Hapus Artikel](screenshot/crud-hapus.png)

## 9. Daftar Route

| URL | Fungsi |
|---|---|
| /artikel/index | daftar artikel |
| /artikel/tambah | tambah artikel |
| /artikel/ubah/{id} | ubah artikel |
| /artikel/hapus/{id} | hapus artikel (POST) |
| /kategori/index | daftar kategori |
| /kategori/tambah | tambah kategori |
| /kategori/ubah/{id} | ubah kategori |
| /kategori/hapus/{id} | hapus kategori (POST) |

## 10. Langkah Pengujian

| No | Pengujian | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka mobil.php, mahasiswa.php, produk.php | data object tampil |
| 2 | Kirim form_mahasiswa.php | data tampil di simpan.php |
| 3 | Buka test_koneksi.php | koneksi berhasil |
| 4 | Tambah, ubah, hapus artikel | data berubah dan ada pesan |
| 5 | Tambah, ubah, hapus kategori | data berubah dan ada pesan |
| 6 | Hapus kategori yang masih dipakai | ditolak |
| 7 | Buka /admin/rahasia | 404 |

## 11. Kendala dan Solusi
1. **Not Found waktu buka project.** Foldernya masih di OneDrive, padahal XAMPP saya ada di `C:\xampp3`. Solusinya project dipindah ke `C:\xampp3\htdocs`.
2. **Redirect setelah simpan.** `header()` tidak jalan kalau HTML sudah terkirim, jadi output modul ditampung dulu pakai `ob_start()`.
3. **Checkbox required.** Kalau dipasang di semua checkbox, semuanya wajib dicentang, jadi tidak saya pasang.
4. **Hapus kategori error.** Kategori yang masih dipakai ditolak foreign key, jadi errornya ditangkap dan diganti pesan yang jelas.

## 12. Jawaban Pertanyaan Pemahaman
1. Class itu cetakan, object itu hasilnya. `Mobil` adalah class, `$mobilA` adalah object.
2. Constructor mengisi nilai awal. `__construct()` jalan otomatis saat object dibuat dengan `new`.
3. `public` bisa diakses dari mana saja, `private` hanya di class itu, `protected` di class itu dan turunannya.
4. `$this` menunjuk ke object yang sedang dipakai.
5. Karena file class hanya berisi deklarasi, belum ada object yang dibuat atau method yang dipanggil.
6. Muat file dengan `require_once`, buat `new Form()`, tambah field, lalu panggil `displayForm()`.
7. Mengurus koneksi dan operasi data.
8. Supaya konfigurasi gampang diganti tanpa mengubah kode class.
9. Module berisi fitur, template berisi tampilan bersama.
10. Sebagai satu pintu masuk yang menerima request dan memilih halaman.
11. Kalau yang diminta bukan file atau folder asli, `RewriteRule` mengarahkannya ke `index.php/path`.
12. Supaya pengguna tidak bisa memanggil file sembarangan lewat URL.
13. SQL injection adalah input yang disisipi perintah SQL. Prepared statement memisahkan query dan data.
14. Browser mengirim request, Apache melakukan rewrite, router memilih modul, modul memakai class library, lalu hasilnya dibungkus template dan dikirim ke browser.

## 13. Kesimpulan
Dari praktikum ini saya jadi paham kalau OOP bikin kode lebih rapi dan bisa dipakai ulang. Dengan struktur modular dan routing, menambah fitur baru juga lebih gampang karena tiap bagian punya tugas sendiri.
