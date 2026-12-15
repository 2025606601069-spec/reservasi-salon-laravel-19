# Sistem Reservasi Salon

Aplikasi web berbasis Laravel untuk mencatat reservasi layanan salon. Pengunjung dapat memilih stylist atau meminta stylist yang tersedia, memilih treatment dan produk rambut opsional, menentukan jadwal, serta memilih tingkat keanggotaan. Aplikasi menghitung biaya dan poin loyalitas, menyimpan reservasi, dan menampilkan daftar reservasi.

Repository GitHub: [2025606601069-spec/reservasi-salon-laravel-19](https://github.com/2025606601069-spec/reservasi-salon-laravel-19).

## Fitur

- Menampilkan pilihan stylist aktif, treatment, produk dengan stok tersedia, dan slot waktu.
- Membuat reservasi untuk stylist tertentu atau pilihan **Bebas / Tersedia Saja**.
- Menolak pemesanan slot yang sudah terisi untuk stylist dan tanggal yang sama; reservasi berstatus `cancelled` tidak memblokir slot.
- Menghitung harga treatment, diskon 10% untuk member Silver/Gold, biaya pewarna tambahan, harga produk opsional, dan poin loyalitas.
- Mengurangi stok produk setelah reservasi berhasil disimpan.
- Menyimpan tingkat keanggotaan (`regular`, `silver`, `gold`) dan status reservasi.
- Menyediakan route untuk memperbarui status reservasi. Saat ini, form pada halaman belum menyediakan kontrol perubahan status.

## Teknologi

- PHP `^8.0.2` dan Laravel `^9.19` (lihat `composer.json`).
- MySQL/MariaDB sebagai konfigurasi database lokal bawaan; SQLite in-memory digunakan pada pengujian.
- Blade dan Bootstrap 5.3.3 untuk halaman reservasi.

## Struktur folder

```text
app/
  Contracts/       Kontrak jadwal stylist
  Exceptions/      Exception domain booking
  Http/Controllers/Controller HTTP reservasi
  Models/          Model Eloquent dan relasi
  Services/        Aturan domain, harga, jadwal, dan proses booking
database/
  migrations/      Skema tabel
  seeders/         Data awal salon
resources/views/   Halaman Blade
routes/            Route web dan API
tests/
  Feature/         Tes alur reservasi
  Unit/            Tes konsep PBO dan aturan domain
```

## Route dan alur aplikasi

| Method | URL | Nama route | Perilaku |
| --- | --- | --- | --- |
| `GET` | `/` | `reservations.index` | Menampilkan form dan daftar reservasi. |
| `POST` | `/reservations` | `reservations.store` | Memvalidasi dan memproses booking. |
| `PATCH` | `/reservations/{reservation}/status` | `reservations.status` | Memperbarui status ke `pending`, `confirmed`, `completed`, atau `cancelled`. |

`routes/api.php` juga menyediakan route bawaan `GET /api/user` dengan middleware Sanctum. Route ini terpisah dari alur reservasi pada halaman web.

### Batasan implementasi yang perlu diketahui

- Halaman Blade menyediakan form booking dan tabel reservasi, tetapi belum menyediakan form untuk mengubah status. Perubahan status hanya tersedia melalui route `PATCH` di atas.
- Route pembaruan status belum memakai middleware autentikasi/otorisasi khusus. Jangan menganggapnya sebagai fitur admin yang terlindungi.
- Ketersediaan dicek untuk kombinasi stylist, tanggal, dan slot yang sama. Durasi treatment belum dipakai untuk memblokir slot berikutnya yang mungkin bertumpang tindih.
- `availableSlots()` tersedia pada service, tetapi halaman saat ini tetap menampilkan seluruh slot dan tidak meminta daftar slot tersedia secara dinamis.

Alur booking utama:

```text
routes/web.php
  -> ReservationController (validasi request dan response)
     -> ReservationBookingData (data booking tervalidasi)
     -> ReservationBookingService (pilih stylist, cek slot, transaksi)
        -> TreatmentPricingFactory
           -> HaircutService / HaircoloringService
        -> Eloquent: Reservation, Stylist, Treatment, HairProduct
     -> BookingReceipt (ringkasan dan pesan sukses)
  -> resources/views/reservations/index.blade.php
```

## Penerapan konsep PBO

| Konsep | Implementasi di proyek |
| --- | --- |
| Class dan object | Model `Reservation`, `Stylist`, `Treatment`, `HairProduct`, dan `User`; class domain/service di `app/Services`. |
| Encapsulation | `SalonTreatment` menyimpan atribut `protected` dan menyediakan getter/setter dengan validasi. `ReservationBookingData` menyimpan data sebagai properti `private` dan mengekspos accessor. |
| Abstraction | `SalonTreatment` adalah abstract class yang menetapkan kontrak `category()`. |
| Inheritance | `HaircutService` dan `HaircoloringService` mewarisi `SalonTreatment`. |
| Polymorphism | Kedua subclass mengimplementasikan kategori treatment; `HaircoloringService` mengoverride `calculateTotalPrice()` untuk menambahkan biaya pewarna. `TreatmentPricingFactory` memilih implementasi berdasarkan `service_type`. |
| Interface | `StylistScheduleInterface` menetapkan operasi cek slot dan daftar slot yang tersedia; `ReservationBookingService` mengimplementasikannya. |
| Trait | `EarnsLoyaltyPoints` membagikan metode kalkulasi poin kepada `SalonTreatment`. Kalkulasi poin treatment menggunakan harga dasar. |
| Static dan final | `ReservationSchedule` adalah class `final` dengan daftar slot dan pemeriksaan slot melalui metode static. |
| Constructor dan destructor | Constructor `ReservationBookingData` membentuk object dari data tervalidasi. Destructor mengosongkan properti nama dan telepon; ini bukan penghapusan memori yang aman atau terjamin secara kriptografis. |
| Relasi object | `Reservation` belongs-to `Stylist`, `Treatment`, serta `HairProduct` (opsional). Masing-masing model katalog memiliki relasi has-many ke `Reservation`. |
| Pemisahan tanggung jawab | Route mengarahkan request, controller mengurus HTTP, service menangani aturan booking, model memetakan data, dan Blade merender halaman. |

## Model data dan seeder

- `Reservation` menyimpan pelanggan, stylist, treatment, produk opsional, tanggal, slot, tier member, poin, total harga, dan status.
- `Stylist` menyimpan nama, peran, spesialisasi, serta status aktif.
- `Treatment` menyimpan jenis layanan, durasi, harga dasar, dan biaya tambahan.
- `HairProduct` menyimpan nama, merek opsional, harga, dan stok.
- `SalonSeeder` mengisi contoh stylist, treatment, dan produk. `DatabaseSeeder` memanggil seeder tersebut. Seeder memakai `firstOrCreate`, sehingga dapat dijalankan kembali tanpa membuat duplikat berdasarkan kunci pencarian yang dipakai.

## Panduan Instalasi & Konfigurasi Database dari Awal

Persiapkan PHP 8.0.2 atau lebih baru, Composer, dan ekstensi PDO untuk database yang dipilih. Untuk konfigurasi bawaan, siapkan MySQL/MariaDB dan buat database kosong terlebih dahulu.

1. Pasang dependency:

   ```sh
   composer install
   ```

2. Salin file konfigurasi dan buat application key. Pada Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

   Pada `.env`, sesuaikan `APP_NAME`, `APP_URL`, serta `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan database lokal.

3. Buat tabel dan isi katalog awal:

   ```sh
   php artisan migrate --seed
   ```

4. Jalankan server pengembangan:

   ```sh
   php artisan serve
   ```

5. Buka `http://127.0.0.1:8000`.

Untuk menjalankan pengujian, gunakan:

```sh
php artisan test
```

Suite pengujian mengatur SQLite in-memory di `phpunit.xml`; pengujian tidak memerlukan database lokal MySQL.

## Cakupan pengujian saat ini

- Tes fitur memeriksa pilihan katalog pada halaman, penyimpanan tier member, pemilihan stylist pertama yang tersedia untuk pilihan `any`, pengurangan stok produk, serta penolakan slot yang sudah terisi.
- Tes unit memeriksa kategori dan kalkulasi harga subclass treatment, validasi setter, abstraksi/interface, implementasi interface, serta slot jadwal static.

## Rencana 14 commit dan cakupan PBO

Daftar ini adalah rencana commit bertahap dan ringkasan materi yang ditunjukkan oleh proyek, bukan klaim bahwa 14 commit tersebut sudah tercatat di GitHub. Gunakan satu perubahan yang koheren untuk setiap commit.

1. **Class & Object** — dokumentasikan entitas domain seperti `Reservation`, `SalonTreatment`, `HaircutService`, `HaircoloringService`, serta model di `app/Models/` dan service di `app/Services/`. Contoh: `feat(domain): add salon reservation classes`.
2. **Property & Method** — lengkapi atribut dan method untuk data serta proses bisnis, jadwal, dan perhitungan. Contoh: `feat(domain): add reservation and treatment behavior`.
3. **Constructor & Destructor** — bentuk object booking melalui constructor `ReservationBookingData` dan dokumentasikan destructor yang tersedia. Contoh: `feat(domain): initialize reservation booking data`.
4. **Encapsulation** — batasi state treatment dan data booking dengan properti `protected`/`private` serta getter/setter yang relevan. Contoh: `feat(domain): encapsulate treatment and booking state`.
5. **Inheritance** — gunakan `SalonTreatment` sebagai class induk untuk `HaircutService` dan `HaircoloringService`. Contoh: `feat(domain): add treatment inheritance`.
6. **Polymorphism** — implementasikan perilaku kalkulasi harga yang sesuai pada masing-masing treatment dan pilih implementasinya melalui factory. Contoh: `feat(domain): implement polymorphic treatment pricing`.
7. **Abstraction** — tetapkan kontrak kategori treatment dan perilaku bersama dalam `SalonTreatment`. Contoh: `feat(domain): define abstract salon treatment`.
8. **Interface** — tetapkan kontrak jadwal stylist melalui `app/Contracts/StylistScheduleInterface.php` dan implementasikan pada service booking. Contoh: `feat(schedule): define stylist schedule contract`.
9. **Static, Final, & Trait** — gunakan trait poin loyalitas serta helper jadwal static/final yang dipakai ulang. Contoh: `feat(domain): add loyalty trait and schedule helpers`.
10. **Exception Handling** — tangani kegagalan proses booking menggunakan `BookingException` dan response yang sesuai di controller/service. Contoh: `feat(booking): handle booking domain exceptions`.
11. **Relasi Objek & Database** — definisikan relasi Eloquent reservasi dengan stylist, treatment, dan produk. Contoh: `feat(models): define reservation relationships`.
12. **MVC & Service Layer** — hubungkan route, `ReservationController`, service booking, model, dan view reservasi sesuai tanggung jawabnya. Contoh: `feat(web): organize reservation workflow with MVC`.
13. **Pengujian Fitur Dasar** — uji halaman, penyimpanan reservasi, ketersediaan jadwal, stok, status, dan konsep domain melalui suite otomatis. Contoh: `test: cover reservation and domain behavior`.
14. **Dokumentasi & Publikasi** — perbarui README, panduan instalasi/database, catatan commit, dan tautan video demonstrasi bila tersedia. Contoh: `docs: document setup and project demonstration`.

Riwayat commit aktual dapat dilihat pada [repository GitHub](https://github.com/2025606601069-spec/reservasi-salon-laravel-19) setelah commit dipublikasikan.
