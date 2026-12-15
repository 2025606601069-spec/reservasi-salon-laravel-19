# Sistem Reservasi Barbershop & Salon Kecantikan

Aplikasi web berbasis Laravel untuk mengelola reservasi layanan salon. Pelanggan dapat memilih stylist/kapster, layanan treatment, produk rambut opsional, jadwal, dan tingkat membership. Sistem memeriksa ketersediaan, menghitung biaya dan poin loyalitas, menyimpan reservasi, serta menampilkan daftar reservasi.

Repository: [2025606601069-spec/reservasi-salon-laravel-19](https://github.com/2025606601069-spec/reservasi-salon-laravel-19)

## 1. Nama & Deskripsi Aplikasi

**Nama aplikasi:** Sistem Reservasi Barbershop & Salon Kecantikan.

Aplikasi ini memudahkan pencatatan reservasi salon secara daring, termasuk pengelolaan pilihan stylist/kapster, treatment, produk, jadwal, membership, harga, stok produk, dan poin loyalitas.

## 2. Identitas Mahasiswa

| Identitas | Keterangan |
| --- | --- |
| Nama | Iin Indriyani |
| NIM | 2025606601069 |
| Kelas | B |

## 3. Teknologi yang Digunakan

| Teknologi | Versi/Keterangan |
| --- | --- |
| PHP | 8.0.30 |
| Laravel | 9.52.24 |
| Database | MariaDB 10.4.32 (disertakan pada instalasi XAMPP lokal); konfigurasi aplikasi menggunakan driver MySQL |
| UI | Blade dan Bootstrap 5.3.3 |
| Pengujian | PHPUnit; pengujian memakai SQLite in-memory |

## 4. Daftar Fitur Aplikasi

- Menampilkan stylist/kapster aktif, treatment, produk dengan stok, dan slot waktu.
- Membuat reservasi untuk stylist tertentu atau memilih **Bebas / Tersedia Saja**.
- Menolak slot yang sudah terisi untuk stylist dan tanggal yang sama; reservasi berstatus `cancelled` tidak memblokir slot.
- Menghitung biaya treatment, diskon member Silver/Gold, biaya pewarna tambahan, produk opsional, dan poin loyalitas.
- Mengurangi stok produk setelah reservasi berhasil disimpan.
- Menyimpan tingkat membership (`regular`, `silver`, `gold`) dan status reservasi.
- Menyediakan route untuk memperbarui status reservasi.

## 5. Pemetaan Implementasi 14 Materi PBO

| No. | Materi | Implementasi dan letak file |
| --- | --- | --- |
| 1 | Class & Object | Model `Reservation`, `Stylist`, `Treatment`, `HairProduct` di `app/Models/`; object domain di `app/Services/`. |
| 2 | Property & Method | Atribut dan operasi booking pada `app/Services/ReservationBookingData.php`, `app/Services/SalonTreatment.php`, dan `app/Services/ReservationBookingService.php`. |
| 3 | Constructor & Destructor | `ReservationBookingData::__construct()` dan `ReservationBookingData::__destruct()` di `app/Services/ReservationBookingData.php`. |
| 4 | Encapsulation | Properti `protected` dan getter/setter tervalidasi pada `SalonTreatment`; properti `private` dan accessor pada `ReservationBookingData`. Keduanya berada di `app/Services/`. |
| 5 | Inheritance | `HaircutService` dan `HaircoloringService` mewarisi `SalonTreatment` di `app/Services/HaircutService.php` dan `app/Services/HaircoloringService.php`. |
| 6 | Polymorphism | `HaircoloringService` mengubah perilaku `calculateTotalPrice()`; `TreatmentPricingFactory` memilih implementasi di `app/Services/TreatmentPricingFactory.php`. |
| 7 | Abstraction | `SalonTreatment` adalah abstract class dengan kontrak `category()` di `app/Services/SalonTreatment.php`. |
| 8 | Interface | `StylistScheduleInterface` di `app/Contracts/StylistScheduleInterface.php`, diimplementasikan oleh `ReservationBookingService` di `app/Services/ReservationBookingService.php`. |
| 9 | Static, Final, & Trait | Trait `EarnsLoyaltyPoints` di `app/Services/EarnsLoyaltyPoints.php`; class `final` `ReservationSchedule` dengan konstanta dan method static di `app/Services/ReservationSchedule.php`. |
| 10 | Exception Handling | `BookingException` di `app/Exceptions/BookingException.php`; penanganan kegagalan booking pada `ReservationBookingService` dan `app/Http/Controllers/ReservationController.php`. |
| 11 | Relasi Objek & Database | `Reservation` memiliki relasi Eloquent ke `Stylist`, `Treatment`, dan `HairProduct` di `app/Models/Reservation.php`; model terkait berada di `app/Models/`. |
| 12 | MVC & Service Layer | Route di `routes/web.php`, controller di `app/Http/Controllers/ReservationController.php`, service di `app/Services/`, model di `app/Models/`, dan view di `resources/views/reservations/index.blade.php`. |
| 13 | Pengujian Fitur Dasar | Pengujian reservasi di `tests/Feature/ReservationBookingTest.php` dan pengujian domain di `tests/Unit/SalonTreatmentTest.php`. |
| 14 | Dokumentasi & Publikasi | Dokumentasi ini (`README.md`), screenshot `file.jpg`, dan tautan video demonstrasi pada bagian 8 setelah video tersedia. |

## 6. Panduan Instalasi & Konfigurasi Database dari Awal

### Persiapan

Pasang PHP 8.0.2 atau lebih baru, Composer, dan XAMPP (Apache dan MySQL/MariaDB). Versi yang digunakan pada pengembangan ini tercantum di bagian 3.

### Langkah instalasi

1. Clone repository dan masuk ke folder proyek:

   ```sh
   git clone https://github.com/2025606601069-spec/reservasi-salon-laravel-19.git
   cd reservasi-salon-laravel-19
   ```

2. Pasang dependency PHP:

   ```sh
   composer install
   ```

3. Buat file konfigurasi lokal dan application key. Pada Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

4. Jalankan MySQL pada XAMPP. Buat database baru bernama `reservasi_salon` melalui phpMyAdmin atau MySQL:

   ```sql
   CREATE DATABASE reservasi_salon
     CHARACTER SET utf8mb4
     COLLATE utf8mb4_unicode_ci;
   ```

5. Atur koneksi database di `.env` sesuai konfigurasi MySQL lokal:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=reservasi_salon
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Sesuaikan username dan password jika instalasi MySQL Anda tidak menggunakan konfigurasi bawaan XAMPP.

6. Buat tabel dan isi data katalog:

   ```sh
   php artisan migrate --seed
   ```

7. Jalankan aplikasi dan buka alamat lokal:

   ```sh
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`.

8. Jalankan pengujian otomatis:

   ```sh
   php artisan test
   ```

   Suite pengujian menggunakan SQLite in-memory dan tidak memerlukan database MySQL.

## 7. Screenshot Tampilan Aplikasi

Screenshot formulir reservasi:

![Tampilan formulir reservasi barbershop dan salon](file.jpg)

## 8. Tautan Video YouTube Demonstrasi

Video demonstrasi belum tersedia. Tautan akan ditambahkan setelah video diunggah ke YouTube.

## Riwayat Commit

Riwayat Git saat ini belum menunjukkan progres commit praktikum 1–14: keseluruhan source code awal diunggah sekaligus dalam commit `ed62dcb` (`feat: add salon reservation app`), lalu README diperbarui secara terpisah. Karena itu, ketentuan commit bertahap **belum terpenuhi**. Saya tidak membuat commit historis tambahan seolah-olah pekerjaan tersebut dilakukan bertahap; riwayat commit praktikum asli dapat ditambahkan jika tersedia.
