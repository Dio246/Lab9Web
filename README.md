# Praktikum 9: PHP Modular (Lab9Web)

**Nama:** Dio Surya Pratama  
**NIM:** 312510484  
**Kelas:** I253C  
**Program Studi:** Teknik Informatika – Fakultas Teknik, Universitas Pelita Bangsa  
**Mata Kuliah:** Pemrograman Web  

---

## 1. Tujuan Project
Project ini bertujuan untuk menerapkan konsep **modularisasi program pada PHP** dengan memisahkan logika bisnis, konfigurasi database, fungsi pembantu (*helper*), komponen antarmuka (*template*), serta mekanisme *routing* berbasis parameter URL agar kode aplikasi lebih terstruktur, mudah dipelihara, dan aman.

Secara spesifik, praktikum ini mencakup:
1. Memisahkan bagian tampilan yang berulang (`header.php` dan `footer.php`) ke dalam file template bersama.
2. Membuat pustaka fungsi (*library function*) dengan parameter dan nilai kembalian (`return`) di dalam `helpers/functions.php`.
3. Menyusun struktur direktori aplikasi PHP secara modular sesuai tanggung jawab masing-masing file.
4. Menerapkan *routing* aman pada satu titik masuk (`index.php`) menggunakan *whitelist* rute dan penanganan halaman `404`.
5. Melakukan *refactoring* aplikasi CRUD database dari praktikum sebelumnya ke dalam arsitektur PHP modular.

---

## 2. Kebutuhan Perangkat
* **Web Server & Database:** XAMPP (Apache 2.4.65, PHP 8.5.12, MySQL/MariaDB)
* **Code Editor:** Visual Studio Code
* **Web Browser:** Google Chrome
* **Version Control:** Git & GitHub

---

## 3. Cara Menjalankan Aplikasi
1. Pastikan modul **Apache** dan **MySQL** pada **XAMPP Control Panel** dalam keadaan aktif (*Running*).
2. Salin atau *clone* folder repository **`Lab9Web`** ke dalam direktori *document root* XAMPP (`C:\xampp\htdocs\Lab9Web`).
3. Untuk **Latihan 4 (CRUD Modular)**, buka `http://localhost/phpmyadmin`, pastikan database praktikum sebelumnya (`latihan1` dengan tabel `data_barang`) sudah tersedia, dan sesuaikan nama database pada file `latihan4/config/database.php`.
4. Buka browser dan akses masing-masing latihan melalui URL berikut:
   * **Latihan 1 (Template Multi-Halaman):** `http://localhost/Lab9Web/latihan1/home.php`
   * **Latihan 2 (Library Function):** `http://localhost/Lab9Web/latihan2/halaman_produk.php` dan `http://localhost/Lab9Web/latihan2/halaman_artikel.php`
   * **Latihan 3 (Router Aman):** `http://localhost/Lab9Web/latihan3/index.php`
   * **Latihan 4 (Refactoring CRUD):** `http://localhost/Lab9Web/latihan4/index.php`

---

## 4. Struktur Direktori
```text
Lab9Web/
├── README.md
├── latihan1/
│   ├── header.php
│   ├── footer.php
│   ├── home.php
│   ├── profil.php
│   ├── kontak.php
│   └── style.css
├── latihan2/
│   ├── helpers/
│   │   └── functions.php
│   ├── halaman_produk.php
│   └── halaman_artikel.php
├── latihan3/
│   ├── index.php
│   ├── views/
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── dashboard.php
│   │   ├── profil.php
│   │   ├── kontak.php
│   │   └── 404.php
│   └── modules/
│       └── user/
│           ├── list.php
│           └── add.php
└── latihan4/
    ├── index.php
    ├── config/
    │   └── database.php
    ├── views/
    │   ├── header.php
    │   ├── footer.php
    │   ├── dashboard.php
    │   └── 404.php
    ├── helpers/
    │   └── functions.php
    ├── modules/
    │   └── user/
    │       ├── list.php
    │       ├── add.php
    │       ├── edit.php
    │       └── delete.php
    └── assets/
        └── css/
            └── style.css
```

## 5. Daftar Rute
Aplikasi pada **Latihan 3** dan **Latihan 4** menggunakan parameter URL `index.php?page=<rute>` dengan validasi *whitelist* sebagai berikut:

| Parameter `page` | File Target (Latihan 3) | File Target (Latihan 4) | Keterangan |
| :--- | :--- | :--- | :--- |
| *(kosong)* / `dashboard` | `views/dashboard.php` | `views/dashboard.php` | Halaman utama / beranda aplikasi |
| `user/list` | `modules/user/list.php` | `modules/user/list.php` | Menampilkan daftar data |
| `user/add` | `modules/user/add.php` | `modules/user/add.php` | Form dan proses tambah data |
| `user/edit` | - | `modules/user/edit.php` | Form dan proses ubah data (`&id=...`) |
| `user/delete` | - | `modules/user/delete.php` | Proses hapus data (`&id=...`) |
| `profil` | `views/profil.php` | - | Halaman informasi profil |
| `kontak` | `views/kontak.php` | - | Halaman informasi kontak |
| *(rute tidak terdaftar)* | `views/404.php` | `views/404.php` | Halaman error status HTTP 404 |

---

## 6. Langkah Praktikum & Hasil Pengujian

### Latihan 1: Template Multi-Halaman
Membuat komponen template `header.php` dan `footer.php` serta `style.css`, lalu memanggilnya menggunakan `require_once __DIR__ . '/header.php';` dan `require_once __DIR__ . '/footer.php';` pada halaman `home.php`, `profil.php`, dan `kontak.php`.

* **Lampiran Dokumentasi Latihan 1:**
  * [Tautan Screenshot Halaman Home (`<img width="1366" height="768" alt="Screenshot (199)" src="https://github.com/user-attachments/assets/c8249f71-6dac-4118-bb67-78dfbf0e9166" />
`)]
  * [Tautan Screenshot Halaman Profil (`latihan1/profil.php`)](screenshots/Screenshot%20(200).jpg)
  * [Tautan Screenshot Halaman Kontak (`latihan1/kontak.php`)](screenshots/Screenshot%20(201).jpg)

![Latihan 1 Home](<img width="1366" height="768" alt="Screenshot (199)" src="https://github.com/user-attachments/assets/bd948b95-f84a-42a1-a189-d43a0b992d53" />
)
![Latihan 1 Profil](screenshots/Screenshot%20(200).jpg)
![Latihan 1 Kontak](screenshots/Screenshot%20(201).jpg)

### Latihan 2: Library Function
Membuat pustaka fungsi pada `helpers/functions.php` yang berisi `formatRupiah()`, `hitungDiskon()`, `validasiEmail()`, `ringkasTeks()`, dan `e()`, lalu menggunakannya pada dua halaman berbeda.

* **Lampiran Dokumentasi Latihan 2:**
  * [Tautan Screenshot Halaman Produk (`latihan2/halaman_produk.php`)](screenshots/Screenshot%20(202).jpg)
  * [Tautan Screenshot Halaman Artikel (`latihan2/halaman_artikel.php`)](screenshots/Screenshot%20(203).jpg)

![Latihan 2 Produk](screenshots/Screenshot%20(202).jpg)
![Latihan 2 Artikel](screenshots/Screenshot%20(203).jpg)

### Latihan 3: Router Aman
Membangun titik masuk tunggal `index.php` dengan daftar *whitelist* 5 rute (`dashboard`, `user/list`, `user/add`, `profil`, `kontak`) serta halaman penanganan `views/404.php` saat rute tidak terdaftar diakses.

* **Lampiran Dokumentasi Latihan 3:**
  * [Tautan Screenshot Rute Dashboard (`index.php`)](screenshots/Screenshot%20(204).jpg)
  * [Tautan Screenshot Rute Data User (`index.php?page=user/list`)](screenshots/Screenshot%20(205).jpg)
  * [Tautan Screenshot Rute Tambah User (`index.php?page=user/add`)](screenshots/Screenshot%20(206).jpg)
  * [Tautan Screenshot Rute Profil (`index.php?page=profil`)](screenshots/Screenshot%20(207).jpg)
  * [Tautan Screenshot Rute Kontak (`index.php?page=kontak`)](screenshots/Screenshot%20(208).jpg)
  * [Tautan Screenshot Pengujian Rute Tidak Terdaftar - 404 (`index.php?page=admin/rahasia`)](screenshots/Screenshot%20(209).jpg)

![Latihan 3 Dashboard](screenshots/Screenshot%20(204).jpg)
![Latihan 3 List](screenshots/Screenshot%20(205).jpg)
![Latihan 3 Add](screenshots/Screenshot%20(206).jpg)
![Latihan 3 Profil](screenshots/Screenshot%20(207).jpg)
![Latihan 3 Kontak](screenshots/Screenshot%20(208).jpg)
![Latihan 3 404](screenshots/Screenshot%20(209).jpg)

### Latihan 4: Refactoring CRUD ke Struktur Modular
Memisahkan proyek database CRUD praktikum sebelumnya ke dalam direktori `config/`, `views/`, `helpers/`, `modules/user/`, dan `assets/css/` yang dikendalikan sepenuhnya melalui router `index.php`.

* **Lampiran Dokumentasi Latihan 4:**
  * [Tautan Screenshot Halaman Dashboard (`latihan4/index.php`)](screenshots/Screenshot%20(211).jpg)
  * [Tautan Screenshot Halaman Daftar Barang (`latihan4/index.php?page=user/list`)](screenshots/Screenshot%20(212).jpg)
  * [Tautan Screenshot Halaman Tambah Barang (`latihan4/index.php?page=user/add`)](screenshots/Screenshot%20(213).jpg)

![Latihan 4 Dashboard](screenshots/Screenshot%20(211).jpg)
![Latihan 4 List](screenshots/Screenshot%20(212).jpg)
![Latihan 4 Add](screenshots/Screenshot%20(213).jpg)

---

## 7. Kendala yang Ditemukan dan Cara Mengatasinya

1. **Error `404 Not Found` saat mengakses `localhost/Lab9Web/latihan1/home.php`**
   * **Penyebab:** Struktur folder atau penamaan direktori/file belum berada di jalur yang sesuai di dalam *document root* server Apache (`C:\xampp\htdocs\Lab9Web\latihan1\`), atau terjadi konflik port/direktori karena terdapat dua web server terpasang (XAMPP dan Laragon).
   * **Solusi:** Memastikan layanan Apache berjalan dari XAMPP Control Panel dan memverifikasi struktur folder serta penamaan file di dalam `C:\xampp\htdocs\Lab9Web\latihan1\` sudah sesuai.

2. **Tampilan CSS tidak termuat pada Latihan 3 (`latihan3/index.php`)**
   * **Penyebab:** File `style.css` belum disalin atau jalur `<link rel="stylesheet" href="...">` pada `views/header.php` tidak sesuai dengan lokasi file CSS relatif terhadap `index.php`.
   * **Solusi:** Memastikan file `style.css` tersedia dan jalur `href` pada `views/header.php` diarahkan dengan benar relatif terhadap `index.php`.

3. **Fatal Error `mysqli_sql_exception: Unknown database 'nama_database_kamu'` pada Latihan 4**
   * **Penyebab:** Variabel `$db` di dalam file konfigurasi `latihan4/config/database.php` masih menggunakan teks *placeholder* `'nama_database_kamu'` yang belum dibuat di MySQL. * **Solusi:** Membuka `config/database.php` dan mengganti nilai variabel `$db` menjadi nama database aktual yang digunakan pada praktikum sebelumnya (`latihan1`).
