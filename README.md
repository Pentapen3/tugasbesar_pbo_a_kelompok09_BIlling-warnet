# Billing Warnet

> **Billing Warnet** adalah REST API yang dibangun dengan framework Laravel dan PHP 8.4 untuk Tugas Besar Praktikum Pemrograman Berorientasi Objek kelas A. API ini berfungsi untuk mengelola data pelanggan, unit komputer warnet, serta proses reservasi komputer dengan perhitungan tarif berbasis strategi dan validasi aturan bisnis. Semua respons berupa JSON, tanpa tampilan web.

---

## Penjelasan Project

**Aplikasi apa:** Sistem backend REST API manajemen reservasi dan billing komputer warnet yang mengelola data pelanggan (`customers`), unit komputer (`computers`), dan transaksi reservasi (`reservations`).

**Untuk siapa:** Operator atau kasir warnet yang membutuhkan layanan backend API untuk mencatat pelanggan, mengecek ketersediaan unit komputer, dan memproses reservasi serta saldo pelanggan.

**Fitur utama:**

- Menampilkan daftar seluruh unit komputer beserta tipe, tarif per jam, dan status ketersediaannya (`GET /api/computers`).
- Mengelola data pelanggan meliputi melihat daftar pelanggan, melihat detail pelanggan beserta riwayat reservasinya, mendaftarkan pelanggan baru, dan menghapus pelanggan beserta pemulihan status komputer yang sedang dipesan (`GET /api/customers`, `GET /api/customers/{id}`, `POST /api/customers`, `DELETE /api/customers/{id}`).
- Memproses reservasi komputer dengan pilihan skema harga (`HOURLY`, `PACKAGE`, `MEMBER`), pemotongan saldo pelanggan otomatis, dan pengubahan status ketersediaan komputer (`POST /api/reservations`), serta melihat seluruh data reservasi (`GET /api/reservations`).
- Validasi aturan bisnis secara ketat menggunakan *custom exception* yang mengembalikan respons JSON terstruktur beserta data konteks error.

**Aturan bisnis yang dijaga:**

1. Rentang waktu reservasi harus valid (`end_time` wajib lebih akhir daripada `start_time`); jika tidak valid, sistem melempar `InvalidReservationTimeException`.
2. Unit komputer yang berstatus tidak tersedia (`is_available = false`) tidak dapat direservasi ulang dan akan memicu `ComputerUnavailableException`.
3. Saldo pelanggan (`balance`) harus mencukupi total biaya reservasi (`total_price`); jika kurang, sistem melempar `InsufficientBalanceException`.
4. Penghapusan data pelanggan (`DELETE /api/customers/{id}`) otomatis mengembalikan status komputer yang sedang dipesan pada reservasi aktif menjadi tersedia kembali (`is_available = true`).

### Pemenuhan Syarat Teknis

| No | Syarat | Wujud di project |
| -- | ------ | ---------------- |
| 1 | Minimal 8 class, satu tanggung jawab | Terbagi dalam lapisan Controller (`ComputerController`, `CustomerController`, `ReservationController`), Service (`ReservationService`, `CustomerService`), Repository (`EloquentComputerRepository`, `EloquentCustomerRepository`, `EloquentReservationRepository`), Pricing (`HourlyPricing`, `MemberPricing`, `PackagePricing`), dan Model (`Computer`, `Customer`, `Reservation`) di `example-app/app/` |
| 2 | Inheritance dan composition | **Inheritance:** `BasePricing` diwarisi oleh `HourlyPricing`, `MemberPricing`, dan `PackagePricing`, serta custom exception yang mewarisi `RuntimeException` / `InvalidArgumentException`. **Composition:** `ReservationService` dan `CustomerService` yang tersusun dari objek repository dan strategi harga |
| 3 | Interface dengan minimal 2 implementasi | `PricingStrategy` diimplementasikan oleh `BasePricing` dan kelas turunannya (`HourlyPricing`, `MemberPricing`, `PackagePricing`), serta interface repository (`ComputerRepositoryInterface`, `CustomerRepositoryInterface`, `ReservationRepositoryInterface`) di `example-app/app/Repositories/Contracts/` |
| 4 | Enum dengan behavior | `ComputerType` (memiliki method `label()`, `codePrefix()`, `multiplier()`) dan `ReservationStatus` (memiliki method `isActive()`, `canTransitionTo()`) di `example-app/app/Enums/` |
| 5 | Minimal 3 custom exception yang membawa data | `ComputerUnavailableException`, `InsufficientBalanceException`, dan `InvalidReservationTimeException` di `example-app/app/Exceptions/` yang membawa data spesifik melalui method `contextData()` |
| 6 | Repository pattern dan DI lewat constructor | Kontrak interface di `example-app/app/Repositories/Contracts/`, implementasi Eloquent di `example-app/app/Repositories/`, binding di `example-app/app/Providers/AppServiceProvider.php`, serta di-inject melalui `__construct` pada Service dan Controller |
| 7 | Minimal 8 unit test lulus | 8 unit test pada `example-app/tests/Unit/WarnetDomainTest.php` yang menguji enum behavior, strategi pricing, dan custom exception |
| 8 | Class diagram (PlantUML) dan ERD | Tersimpan di `docs/img/` |

---

## Instalasi

### Prasyarat

Sebelum memulai, pastikan perangkat sudah memiliki:

- **PHP** >= 8.4
- **Composer**
- **MySQL** (melalui Laragon atau XAMPP, nyalakan dulu MySQL-nya) atau **SQLite**
- **Git**
- **Thunder Client** (ekstensi VS Code) atau **Postman** untuk mencoba endpoint

### 1. Clone Repository

```bash
git clone https://github.com/Pentapen3/tugasbesar_pbo_a_kelompok09_BIlling-warnet.git
cd example-app
```

### 2. Install Dependensi

```bash
composer install
```

### 3. Konfigurasi Environment (.env)

Untuk Windows (CMD):

```bash
copy .env.example .env
```

Untuk Mac, Linux, Git Bash, atau PowerShell:

```bash
cp .env.example .env
```

Lalu sesuaikan koneksi database di file `.env`

```env
DDB_CONNECTION=sqlite

```
<!-- DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD= -->
### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Setup Database

Buat tabel sekaligus isi data dummy:

```bash
php artisan migrate --seed
```

Untuk mengosongkan database dan mengisi ulang dari awal:

```bash
php artisan migrate:fresh --seed
```

### 6. Jalankan Server

```bash
php artisan serve
```

API dapat diakses di `http://127.0.0.1:8000/api/...`.

### 7. Jalankan Unit Test

```bash
php artisan test
```

### 8. Import Collection API

Import file collection JSON hasil export Thunder Client atau Postman, lalu jalankan request secara berurutan.

---

## Alur Penggunaan

1. Cek daftar unit komputer yang tersedia beserta tarif per jamnya melalui `GET http://127.0.0.1:8000/api/computers`.
2. Lihat daftar pelanggan melalui `GET http://127.0.0.1:8000/api/customers` atau daftarkan pelanggan baru lewat `POST http://127.0.0.1:8000/api/customers` (catat `id` pelanggan).
3. Buat reservasi baru lewat `POST http://127.0.0.1:8000/api/reservations` dengan mengirimkan `customer_id`, `computer_id`, `start_time`, `end_time`, dan `pricing_type` (`HOURLY`, `PACKAGE`, atau `MEMBER`). Saldo pelanggan otomatis terpotong dan status ketersediaan komputer berubah menjadi `false`.
4. Periksa daftar seluruh reservasi lewat `GET http://127.0.0.1:8000/api/reservations` atau lihat detail riwayat pelanggan melalui `GET http://127.0.0.1:8000/api/customers/{id}`.
5. Jika pelanggan dihapus melalui `DELETE http://127.0.0.1:8000/api/customers/{id}`, sistem otomatis mengubah status komputer yang sedang dipesan pelanggan tersebut kembali menjadi tersedia (`true`).

---

## Endpoint

Semua request memakai header `Accept: application/json`.

| Method | URL | Deskripsi | Hasil |
| ------ | --- | --------- | ----- |
| GET | `http://127.0.0.1:8000/api/computers` | Menampilkan semua data unit komputer (contoh 1 item) | **200** `{"data":[{"id":1,"code":"PC-01","name":"Regular Station 01","type":"REGULAR","hourly_rate":5000,"is_available":true,"created_at":"2026-12-09T03:50:34.000000Z","updated_at":"2026-12-09T03:50:34.000000Z"}]}` |
| GET | `http://127.0.0.1:8000/api/customers` | Menampilkan semua data pelanggan (contoh 1 item) | **200** `{"data":[{"id":1,"name":"Budi Santoso","phone":"081234567890","is_member":false,"balance":100000,"created_at":"2026-12-09T03:50:34.000000Z","updated_at":"2026-12-09T03:50:34.000000Z"}]}` |
| GET | `http://127.0.0.1:8000/api/customers/1` | Menampilkan satu pelanggan beserta daftar reservasinya berdasarkan ID | **200** `{"data":{"id":1,"name":"Budi Santoso","phone":"081234567890","is_member":false,"balance":100000,"created_at":"2026-12-09T03:50:34.000000Z","updated_at":"2026-12-09T03:50:34.000000Z","reservations":[]}}` |
| POST | `http://127.0.0.1:8000/api/customers` | Menambahkan pelanggan baru.<br>Body: `{"name":"Andi Wijaya","phone":"081298765432","is_member":true,"balance":120000}` | **201** `{"message":"Customer berhasil dibuat.","data":{"name":"Andi Wijaya","phone":"081298765432","is_member":true,"balance":120000,"updated_at":"2026-12-09T04:18:16.000000Z","created_at":"2026-12-09T04:18:16.000000Z","id":3}}` |
| DELETE | `http://127.0.0.1:8000/api/customers/1` | Menghapus pelanggan berdasarkan ID dan mengembalikan status komputer yang dipesan menjadi available | **200** `{"message":"Customer berhasil dihapus dan komputer yang dipesan kembali tersedia."}` |
| GET | `http://127.0.0.1:8000/api/reservations` | Menampilkan semua data reservasi beserta relasi customer dan computer | **200** `{"data":[{"id":1,"customer_id":2,"computer_id":1,"start_time":"2026-12-08T10:00:00.000000Z","end_time":"2026-12-08T12:00:00.000000Z","pricing_type":"HOURLY","total_price":10000,"status":"CONFIRMED","created_at":"2026-12-09T04:21:31.000000Z","updated_at":"2026-12-09T04:21:31.000000Z","customer":{"id":2,"name":"Siti Aminah","phone":"082345678901","is_member":true,"balance":140000},"computer":{"id":1,"code":"PC-01","name":"Regular Station 01","type":"REGULAR","hourly_rate":5000,"is_available":false}}]}` |
| POST | `http://127.0.0.1:8000/api/reservations` | Membuat reservasi baru.<br>Body: `{"customer_id":1,"computer_id":1,"start_time":"2026-12-08 10:00:00","end_time":"2026-12-08 12:00:00","pricing_type":"HOURLY"}` | **201** `{"message":"Reservasi berhasil dibuat.","data":{"customer_id":2,"computer_id":1,"start_time":"2026-12-08T10:00:00.000000Z","end_time":"2026-12-08T12:00:00.000000Z","pricing_type":"HOURLY","total_price":10000,"status":"CONFIRMED","updated_at":"2026-12-09T04:21:31.000000Z","created_at":"2026-12-09T04:21:31.000000Z","id":1,"customer":{"id":2,"name":"Siti Aminah","phone":"082345678901","is_member":true,"balance":140000},"computer":{"id":1,"code":"PC-01","name":"Regular Station 01","type":"REGULAR","hourly_rate":5000,"is_available":false}}}` |

### Contoh Respons Error

| Kondisi | Method dan URL | Hasil |
| ------- | -------------- | ----- |
| Data tidak ditemukan | GET `http://127.0.0.1:8000/api/customers/999` | **404** `{"message":"No query results for model [App\\Models\\Customer] 999."}` |
| Validasi input gagal | POST `http://127.0.0.1:8000/api/reservations` | **422** `{"message":"The customer id field is required.","errors":{"customer_id":["The customer id field is required."]}}` |
| Waktu reservasi tidak valid (`InvalidReservationTimeException`) | POST `http://127.0.0.1:8000/api/reservations` | **422** `{"message":"Rentang waktu reservasi tidak valid.","error_code":"InvalidReservationTimeException","meta":{"start_time":"2026-12-08 14:00:00","end_time":"2026-12-08 12:00:00"}}` |
| Komputer sedang tidak tersedia (`ComputerUnavailableException`) | POST `http://127.0.0.1:8000/api/reservations` | **422** `{"message":"Komputer PC-03 (ID: 3) sedang tidak tersedia.","error_code":"ComputerUnavailableException","meta":{"computer_id":3,"computer_code":"PC-03"}}` |
| Saldo pelanggan tidak mencukupi (`InsufficientBalanceException`) | POST `http://127.0.0.1:8000/api/reservations` | **422** `{"message":"Saldo pelanggan tidak mencukupi.","error_code":"InsufficientBalanceException","meta":{"customer_id":1,"required_amount":10000,"current_balance":5000,"shortage":5000}}` |

---

## ERD

![ERD](docs/diagram/ERD.jpg)

---

## Class Diagram

![Class Diagram](docs/diagram/classdiagram.jpg)

---

## Tim Pengembang

| Nama              | NPM        | Kontribusi               |
| ----------------- | ---------- | ------------------------ |
| Prevansyah sjafar | 4525210057 | Pengembangan project example-app dan seluruh fitur API secara berpasangan (pair programming), dengan fokus utama pada pembuatan struktur project, ERD, dan API. Turut membantu penyusunan laporan. |
| Sartria Mahardika | 4525210068 | Penyusunan laporan secara berpasangan (pair programming), dengan fokus utama pada class diagram, laporan, PPT, dan README. Turut membantu pengembangan API. |