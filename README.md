# SIMPRU Kampus — Sistem Manajemen Peminjaman Ruang & Fasilitas Kampus

Aplikasi web berbasis **Laravel 13** dan **Pemrograman Berorientasi Objek (PBO)** untuk mengelola peminjaman gedung, ruang seminar, auditorium, laboratorium komputer, serta organisasi peminjam. Sistem dilengkapi deteksi jadwal bentrok otomatis, rekomendasi ruang alternatif, dan penerbitan surat izin peminjaman digital dengan verifikasi QR Code.

---

## 1. Identitas Mahasiswa

| Atribut | Keterangan |
|---|---|
| Nama Mahasiswa | Abdalla Alhadi Abdalla Ahmed |
| NPM / NIM | 20250606601094 |
| Kelas | kelas_B |
| Nomor Tema Project | 37 |
| Nama Repository | pbo-laravel-37-peminjamanruang |

---

## 2. Teknologi yang Digunakan

- PHP 8.3.36
- Laravel Framework 13.46.0
- MySQL / MariaDB
- SQLite (Automated Testing)
- HTML, CSS, JavaScript
- Blade Templates
- Tailwind CSS v4
- Vite 8
- PHPUnit 12.5.48
- Bacon QR Code 3.1.1
- Git & GitHub

---

## 3. Daftar Fitur Aplikasi

### A. Autentikasi dan Hak Akses
- Login dan Logout.
- Registrasi perwakilan organisasi.
- Role Admin dan User.
- Middleware untuk membatasi akses berdasarkan role.

### B. Dashboard
- Statistik jumlah gedung.
- Jumlah fasilitas.
- Jumlah pengajuan pending.
- Jadwal peminjaman terdekat.
- Daftar pengajuan terbaru.

### C. Manajemen Data (CRUD)

Sistem memiliki lima entitas utama:

1. Gedung Kampus (Buildings).
2. Fasilitas Ruangan (Facilities).
3. Organisasi (Organizations).
4. Peminjaman Ruangan (Borrowings).
5. Surat Izin Peminjaman (Permit Letters).

### D. Manajemen Peminjaman
- Pengajuan peminjaman ruangan.
- Persetujuan dan penolakan oleh Admin.
- Pembatalan pengajuan.
- Riwayat status peminjaman.
- Pencatatan aktivitas peminjaman.

### E. Pencarian dan Filter
- Pencarian fasilitas.
- Filter berdasarkan gedung.
- Filter berdasarkan kapasitas.
- Filter berdasarkan jenis ruangan.
- Filter berdasarkan status peminjaman.

### F. Laporan
- Rekapitulasi peminjaman.
- Laporan berdasarkan tanggal.
- Laporan berdasarkan gedung.
- Laporan berdasarkan organisasi.
- Export laporan ke CSV.

### G. Fitur Unggulan (Unique Feature)

**1. Smart Booking Conflict Detector**

Sistem mendeteksi bentrok jadwal peminjaman dengan mempertimbangkan waktu buffer persiapan ruangan secara polimorfik:

- AuditoriumHall: buffer 60 menit.
- ComputerLab: buffer 30 menit.

Jika terjadi bentrok, sistem dapat memberikan rekomendasi slot waktu dan fasilitas alternatif yang tersedia.

**2. Digital Permit Letter with QR Code**

- Penerbitan surat izin digital setelah persetujuan Admin.
- QR Code untuk verifikasi surat.
- Informasi organisasi dan fasilitas.
- Surat izin dapat dicetak.

---

## 4. Pemetaan Implementasi 14 Materi PBO

| No. | Materi PBO | Implementasi | Lokasi File |
|---|---|---|---|
| 1–2 | Class & Object | CampusFacility, AuditoriumHall, ComputerLab, TimeSlot, BorrowingPolicy | app/Domain/ |
| 3 | Property & Method | capacity, calculateOperationalFee(), overlapsWith() | app/Domain/ |
| 4 | Constructor & Destructor | __construct(), __destruct() | app/Domain/Borrowing/AuditSessionTracker.php |
| 5 | Encapsulation | private, protected, getter dan setter | app/Domain/Facilities/ |
| 6 | Inheritance | AuditoriumHall dan ComputerLab extends CampusFacility | app/Domain/Facilities/ |
| 7 | Polymorphism | Overriding calculateOperationalFee() dan calculateSetupBufferMinutes() | app/Domain/Facilities/ |
| 8 | Abstraction | Abstract class CampusFacility | app/Domain/Facilities/CampusFacility.php |
| 9 | Interface | ConflictCheckerInterface dan PermitGeneratorInterface | app/Interfaces/ |
| 10 | Static, Final & Trait | TimeSlot, FacilityFactory, AuditableActivity, HasIndonesianDates | app/Domain/ dan app/Traits/ |
| 11 | Exception Handling | ScheduleConflictException dan custom exceptions lainnya | app/Exceptions/ |
| 12 | Object & Database Relations | Relasi Eloquent dan konversi Model ke Domain Object | app/Models/ |
| 13 | MVC & Service Layer | Controller, Service, Model, View dan Routing | app/Http/, app/Services/, resources/views/ |
| 14 | Testing & Publication | PHPUnit, Feature Test, Unit Test, GitHub dan README | tests/ |

### Custom Classes Utama

- CampusFacility
- AuditoriumHall
- ComputerLab
- TimeSlot
- BorrowingPolicy
- FacilityFactory
- BorrowingService
- ScheduleConflictChecker
- PermitLetterGenerator
- FacilityReportService
- AuditSessionTracker

---

## 5. Struktur Database

Database menggunakan MySQL dengan tabel-tabel utama:

- users
- buildings
- facilities
- organizations
- borrowings
- borrowing_logs
- permit_letters

Relasi database menggunakan Eloquent ORM, antara lain:

- Building memiliki banyak Facility.
- Facility memiliki banyak Borrowing.
- Organization memiliki banyak Borrowing.
- User memiliki relasi dengan Organization.
- Borrowing memiliki PermitLetter.
- Borrowing memiliki banyak BorrowingLog.

---

## 6. Panduan Instalasi

### A. Clone Repository

```bash
git clone https://github.com/USERNAME_ANDA/pbo-laravel-37-peminjamanruang.git

cd pbo-laravel-37-peminjamanruang
```

### B. Install Dependencies

```bash
composer install

npm install

npm run build
```

### C. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### D. Konfigurasi Database MySQL

Buat database dengan nama:

```sql
CREATE DATABASE pbo_laravel_37_peminjamanruang;
```

Sesuaikan konfigurasi `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pbo_laravel_37_peminjamanruang
DB_USERNAME=root
DB_PASSWORD=
```

### E. Migrasi Database dan Seeder

```bash
php artisan migrate --seed
```

### F. Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser:

http://127.0.0.1:8000

---

## 7. Pengujian Aplikasi

Untuk menjalankan seluruh pengujian otomatis:

```bash
php artisan test
```

Pengujian meliputi:

- Authentication Test.
- Authorization and Role Test.
- Booking Conflict Test.
- CRUD and Report Test.
- Campus Facility Test.
- Time Slot and Conflict Checker Test.

---

## 8. Screenshot Tampilan Aplikasi

Tambahkan screenshot aplikasi yang telah berjalan ke folder `docs/screenshots/`.

Screenshot yang disarankan:

1. Login dan Dashboard.
2. Daftar Gedung dan Fasilitas.
3. Form Pengajuan Peminjaman.
4. Smart Booking Conflict Detector.
5. Surat Izin Digital dengan QR Code.
6. Halaman Laporan.

---

## 9. Video Demonstrasi YouTube

**Link Video:** [Masukkan link YouTube setelah video diunggah]

Durasi video: 15–20 menit.

Susunan presentasi:

| Waktu | Materi |
|---|---|
| 00:00–02:00 | Perkenalan dan identitas mahasiswa |
| 02:00–04:00 | Latar belakang dan masalah sistem |
| 04:00–07:00 | Demonstrasi fitur aplikasi |
| 07:00–12:00 | Penjelasan 14 materi PBO |
| 12:00–16:00 | Penjelasan source code |
| 16:00–18:00 | Repository GitHub dan riwayat Commit |
| 18:00–20:00 | Kesimpulan dan penutup |

---

## 10. GitHub Repository

https://github.com/abdallaalhadi110-cmyk/pbo-laravel-37-peminjamanruang

Project ini dikembangkan sebagai tugas besar individual Praktikum Pemrograman Berorientasi Objek (PBO) berbasis Laravel.

SIMPRU Kampus — Smart University Room Reservation System.

---

**SIMPRU Kampus — Smart University Room Reservation System.**