Berikut **Tech Specs Sistem SIGANTARA** berdasarkan dokumen yang Anda kirim, menggunakan **Laravel Terbaru + TailwindCSS Terbaru**, serta **UX Design yang menarik agar customer tidak bosan**.
(Semua fitur & halaman diambil dari dokumen low-fidelity Anda) 

---

# TECHNICAL SPECIFICATION

# Sistem SIGANTARA — Sistem Informasi Pemesanan Sisingaan

---

# 1. Tech Stack

## Backend

* Framework : **Laravel 13 / Laravel Latest**
* PHP : 8.3+
* Database : MySQL
* Authentication : Laravel Breeze / Laravel Jetstream
* Authorization : Laravel Policy & Role Permission

## Frontend

* CSS Framework : **TailwindCSS Latest**
* UI Component :

  * Flowbite / Shadcn UI (Optional)
  * AlpineJS (untuk interaksi ringan)
* Icons :

  * Heroicons / Lucide Icons

## Tools Tambahan

* Chart : ChartJS / ApexCharts
* Calendar : FullCalendar
* Export : Laravel Excel
* PDF Nota : DomPDF / Snappy

---

# 2. User Roles

Berdasarkan dokumen terdapat 4 aktor utama: 

### Role Sistem

1. Admin
2. Owner / Pemilik
3. Karyawan
4. Pelanggan

---

# 3. Modul Sistem

Berdasarkan dokumen, sistem memiliki modul berikut: 

### Modul Utama

1. Authentication
2. Dashboard
3. Pemesanan
4. Pembayaran
5. Nota
6. Manajemen Karyawan
7. Kalender Jadwal
8. Laporan Pendapatan
9. Profile User

---

# 4. Struktur Menu Sistem

# Admin Menu

* Dashboard
* Kelola Pemesanan
* Kelola Pelanggan
* Kelola Kalender
* Kelola Karyawan
* Data Pembayaran
* Laporan Pendapatan
* Logout

(Berdasarkan wireframe halaman admin halaman 10-12) 

---

# Owner Menu

* Dashboard Owner
* Laporan Pendapatan
* Statistik Acara
* Data Pembayaran
* Logout

(Berdasarkan halaman dashboard owner) 

---

# Karyawan Menu

* Dashboard
* Jadwal Tugas
* Profile Saya
* Logout

(Berdasarkan halaman karyawan) 

---

# Pelanggan Menu

* Dashboard
* Pemesanan
* Jadwal Booking
* Profile Saya
* Logout

(Berdasarkan halaman pelanggan) 

---

# 5. Database Design

## Users Table

```
users
- id
- name
- email
- phone
- password
- role
- created_at
```

---

## Pelanggan Table

```
pelanggan
- id
- user_id
- alamat
- no_hp
- created_at
```

---

## Karyawan Table

```
karyawan
- id
- nama
- no_hp
- peran
- status
- created_at
```

---

## Pemesanan Table

```
pemesanan
- id
- pelanggan_id
- tanggal_acara
- lokasi
- paket
- harga
- status
- created_at
```

---

## Pembayaran Table

```
pembayaran
- id
- pemesanan_id
- metode
- total
- status
- tanggal_bayar
```

---

## Jadwal Table

```
jadwal
- id
- tanggal
- acara
- lokasi
- status
```

---

# 6. Fitur UX Design (Agar Customer Tidak Bosan)

## Landing Dashboard Modern

Hero Section:

* Banner animasi
* Foto Sisingaan
* CTA Booking Sekarang

Contoh UI:

* Gradient Background
* Animasi Hover
* Card Interactive

---

## UI Color Palette

Primary Color:

```
#F59E0B (Gold Traditional)
#1E293B (Dark Blue)
#F8FAFC (Light Background)
```

---

## UI Components

Gunakan Tailwind Modern:

### Glassmorphism Card

Contoh:

* Dashboard cards
* Booking cards
* Statistik

---

## Animasi UX

Gunakan:

* Hover Animation
* Loading Skeleton
* Transition Smooth

Tailwind Example:

```
hover:scale-105
transition duration-300
```

---

# 7. Halaman Customer UX Flow

Customer Journey:

Landing
↓
Register
↓
Login
↓
Dashboard
↓
Calendar Booking
↓
Pilih Tanggal
↓
Pilih Paket
↓
Pembayaran
↓
Nota

(Sesuai alur navigasi dokumen) 

---

# 8. Fitur Premium UX

Agar Website Lebih Menarik

### 1. Calendar Booking Visual

* Warna tanggal tersedia
* Tanggal penuh warna merah

---

### 2. Progress Pemesanan

Contoh:

Step:

* Pilih Tanggal
* Isi Data
* Pembayaran
* Selesai

---

### 3. Notifikasi Real-time

* Booking berhasil
* Pembayaran berhasil
* Jadwal dikonfirmasi

---

# 9. Laravel Folder Structure

```
app/
 ├── Models
 ├── Http
 ├── Controllers
 ├── Services

resources/
 ├── views
 ├── components
 ├── layouts

routes/
 ├── web.php
```

---

# 10. Routing Structure

```
/login
/register

/admin
/admin/pemesanan
/admin/karyawan

/customer
/customer/booking
/customer/profile

/owner
/owner/laporan
```

---

# 11. Middleware

```
auth
role:admin
role:owner
role:karyawan
role:customer
```

---

# 12. Dashboard UI Modern

Admin Dashboard

Card:

* Total Pemesanan
* Total Pelanggan
* Jadwal Mendatang
* Pendapatan

Chart:

* Grafik Pendapatan
* Grafik Pemesanan

(Sesuai wireframe halaman 10) 

---

# 13. Sistem Pembayaran

Metode:

* Transfer Bank
* E-Wallet
* DP / Lunas

(Sesuai halaman pemesanan pelanggan) 

---

# 14. Generate Nota

Format:

* Nama Pelanggan
* Tanggal
* Paket
* Harga
* Status

Export:

* PDF
* Print

---

# 15. Security

Laravel Built-in

* CSRF Protection
* Auth Guard
* Password Hash
* Policy Authorization

---

# 16. Responsive Design

Mobile First

Tailwind Breakpoints:

```
sm
md
lg
xl
```

---

# 17. Performance

Gunakan:

* Laravel Cache
* Lazy Loading
* Pagination

---

# 18. Feature Tambahan (Recommended)

Agar Lebih Modern

Tambahan:

* Dark Mode
* Multi Paket
* Promo Diskon
* Gallery Event
* Testimoni Customer

---

# 19. Timeline Development

Tahap 1

* Authentication
* Role System

Tahap 2

* Dashboard
* Pemesanan

Tahap 3

* Pembayaran
* Nota

Tahap 4

* Laporan
* Kalender

---

# 20. Kesimpulan

Sistem SIGANTARA dibuat sebagai:

* Sistem Pemesanan Online
* Sistem Manajemen Event
* Sistem Monitoring Owner

---
