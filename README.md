# Tugas Pendahuluan Modul 11 - Laravel

| | |
|---|---|
| **Nama** | Alexandria Saputra |
| **NIM** | 103092400041 |
| **Mata Kuliah** | Pemrograman Web |

---

## 1. Jelaskan apa itu framework Laravel?

Laravel adalah framework PHP open source untuk membangun aplikasi web. Framework ini menggunakan pola arsitektur MVC (Model View Controller) dan menyediakan banyak fitur siap pakai, seperti routing, autentikasi, ORM, template engine, migrasi database, dan session. Dengan Laravel, pengembangan web jadi lebih cepat, rapi, dan terstruktur dibanding menulis PHP native dari nol. Laravel dibuat oleh Taylor Otwell dan dirilis pertama kali tahun 2011.

## 2. Sebutkan dan jelaskan istilah yang sering ditemui pada framework Laravel!

| Istilah | Penjelasan |
| --- | --- |
| MVC | Pola arsitektur yang memisahkan aplikasi menjadi Model (data), View (tampilan), dan Controller (logika). |
| Route | Penentu URL mana yang menjalankan fungsi atau controller tertentu (`routes/web.php`). |
| Controller | Kelas yang menangani request, memproses logika, lalu mengembalikan response atau view. |
| Model | Kelas yang mewakili tabel database dan mengelola datanya. |
| View | File tampilan (HTML) yang disimpan di `resources/views`. |
| Blade | Template engine bawaan Laravel (`.blade.php`) dengan sintaks seperti `{{ $variabel }}`, `@if`, `@foreach`. |
| Eloquent ORM | Cara mengakses database lewat objek/model tanpa menulis query SQL manual. |
| Migration | Version control untuk struktur database, berupa file PHP yang membuat atau mengubah tabel. |
| Seeder | Kelas untuk mengisi database dengan data awal atau data dummy. |
| Middleware | Lapisan filter yang memeriksa request sebelum sampai ke controller (misalnya cek login). |
| Artisan | Perintah baris perintah Laravel, misalnya `php artisan serve` dan `php artisan make:controller`. |
| Composer | Dependency manager PHP yang dipakai untuk menginstal Laravel dan package. |
| .env | File konfigurasi lingkungan (database, app key, dan sebagainya). |
| CSRF | Perlindungan terhadap serangan Cross-Site Request Forgery, di form dipakai lewat `@csrf`. |

## 3. Jelaskan apa itu session pada Laravel dan cara kerjanya.

Session adalah mekanisme menyimpan data sementara milik satu pengguna di sisi server selama ia mengakses aplikasi, misalnya data login atau input form. HTTP bersifat *stateless* (tidak mengingat request sebelumnya), jadi session dipakai untuk mengingat pengguna antar halaman.

Cara kerjanya:

1. Saat pengguna pertama kali mengakses aplikasi, Laravel membuat session ID unik.
2. ID itu dikirim ke browser dan disimpan sebagai cookie.
3. Data session sendiri disimpan di server (di file, database, atau Redis, sesuai `SESSION_DRIVER` di `.env`).
4. Pada setiap request berikutnya, browser mengirim cookie tersebut, lalu Laravel mencocokkannya dengan data session yang tersimpan.

## 4. Pembuatan project Laravel (SS per tahap)

### Tahap 1 - Membuat project dengan Composer
Project dibuat dengan `composer create-project`, lalu Composer mengunduh dan memasang seluruh package yang dibutuhkan.

![Soal 4 Tahap 1](img/soal4-tahap1-composer.png)

### Tahap 2 - Migrasi awal dan menjalankan server
Setelah instalasi, migration bawaan (`users`, `cache`, `jobs`) berhasil dijalankan. Lalu masuk ke folder project dan jalankan server dengan `php artisan serve`.

![Soal 4 Tahap 2](img/soal4-tahap2-serve.png)

### Tahap 3 - Membuka project di browser
Project dibuka di `http://127.0.0.1:8000` dan halaman bawaan Laravel tampil, menandakan project berhasil dibuat.

![Soal 4 Tahap 3](img/soal4-tahap3-browser.png)

## 5. Halaman Form dan Tampilan dengan MVC dan Session

### Tahap 1 - Membuat controller dan view
Dibuat `MahasiswaController` (Controller) serta dua view, `form.blade.php` dan `tampil.blade.php` (View), dengan perintah artisan:

```bash
php artisan make:controller MahasiswaController
php artisan make:view form
php artisan make:view tampil
```

![Soal 5 Tahap 1](img/soal5-tahap1-controller-view.png)

### Hasil

**Halaman form** berisi input Nama dan NIM. Saat tombol **Simpan** ditekan, data disimpan ke dalam session.

![Hasil Form](img/hasil-form.png)

**Halaman tampilan** (`/tampil`) menampilkan Nama dan NIM yang diambil dari session, dengan tombol **Kembali ke Form**.

![Hasil Tampil](img/hasil-tampil.png)
