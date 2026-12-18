# Web Sistem Inventaris

Aplikasi web **Sistem Manajemen Inventaris Barang & Aset** berbasis **Laravel 12** dan **Filament v5**. Sistem ini dirancang untuk mengelola master data inventaris, pencatatan unit barang fisik secara individual (termasuk atribut khusus kendaraan bermotor), pelacakan riwayat barang masuk dan barang keluar dengan sinkronisasi stok otomatis, dashboard analitik, serta manajemen hak akses berbasis peran (RBAC).

---

## Fitur Utama

### 1. Dashboard & Analitik (`/dashboard/my-dashboard`)
- **Filter Interaktif**: Filter data berdasarkan rentang tanggal (`startDate` – `endDate`) dan kategori barang (`productCategory`).
- **Statistik Ringkas (`ProductStat`)**: Menampilkan jumlah **Barang Tersedia** (dibanding total barang), **Jumlah Inventory**, dan **Jumlah Category**.
- **Grafik Tren (`ProductInChart` & `ProductOutChart`)**: Visualisasi garis bulanan untuk pergerakan barang masuk dan barang keluar (default 12 bulan terakhir, mendukung filter tanggal dan kategori).

### 2. Manajemen Inventaris & Sirkulasi Barang (Grup `Management`)
- **Inventories**: Pengelolaan kelompok/jenis barang dengan `inventory_code` unik, relasi kategori (`Category`), satuan (`Unit`), dan jumlah `stock` yang tersinkronisasi otomatis.
- **Product Items**: Pencatatan detail per unit barang fisik dengan fitur:
  - Format kode barang otomatis pada tampilan tabel & detail: `{inventory_code}-{registration_number 5 digit}-{tahun pengadaan}` (contoh: `INV-ELK-001-00001-2026`).
  - Tab filter status: **Available**, **Unavailable**, dan **All**, dilengkapi badge jumlah item tersedia pada menu navigasi.
  - Pencarian & filter lanjutan: rentang *Tanggal Pengadaan*, *Query Builder* (`Kode Barang` & `Nama`), dan *Trashed Filter* (`SoftDeletes`).
  - Bagian opsional **Khusus Kendaraan** (`nomor_pabrik`, `nomor_rangka`, `nomor_mesin`, `nomor_polisi`, `nomor_bpkb`).
  - Input nominal harga berformat Rupiah (`Rp`).
- **Transaksi Barang Masuk (`ProductIns`) & Barang Keluar (`ProductOuts`)**:
  - **Barang Masuk Otomatis**: Saat menambahkan `ProductItem` baru, sistem menggunakan `DB::transaction` dan `lockForUpdate()` untuk otomatis membuat log `ProductIn` serta menambah `stock` pada `Inventory` terkait (`+1`).
  - **Wizard Barang Keluar**: Item berstatus `available` memiliki aksi **Keluarkan** berupa wizard 3 langkah (*Detail* → *Data Pengeluaran* → *Konfirmasi*) yang secara atomik mengubah status menjadi `unavailable`, mencatat `ProductOut`, dan mengurangi `stock` pada `Inventory` (`-1`).

### 3. Master Data Pendukung (Grup `Resources`)
- **Categories**: Kategori barang/inventaris.
- **Units**: Satuan barang (mis. Unit, Buah, Set).
- **Sources**: Sumber perolehan barang masuk.
- **Causes**: Alasan/penyebab pengeluaran barang.

### 4. Manajemen Pengguna, Role & Profil (Grup `Users`)
- **RBAC dengan Filament Shield**: Pengelolaan Role dan Permission granular berbasis `spatie/laravel-permission` dan Laravel Policy di setiap resource.
- **Profil Pengguna (`My Profile`)**: Halaman pengelolaan profil akun di `/dashboard/my-profile` menggunakan **Filament Breezy**.

---

## Tech Stack

- **Bahasa & Framework**: PHP `^8.2`, Laravel `^12.0`
- **Admin Panel**: Filament `~5.0`
- **Otorisasi & Profil**:
  - `bezhansalleh/filament-shield` (`spatie/laravel-permission`)
  - `jeffgreco13/filament-breezy`
- **Frontend Assets**: Vite `^7.0`, Tailwind CSS `^4.0`
- **Testing**: Pest PHP `^4.4`

---

## Struktur Relasi Data

```text
Category ──┐
           ├──▶ Inventory ──▶ ProductItem ──┬──▶ ProductIn  ◀── Source / User
Unit ──────┘                                └──▶ ProductOut ◀── Cause  / User
```

- `inventories.stock` merepresentasikan jumlah `product_items` (tidak terhapus) dengan status `available`.
- Setiap `product_items` terhubung ke 1 catatan awal di `product_ins`, dan jika dikeluarkan akan berstatus `unavailable` serta tercatat di `product_outs`.

---

## Instalasi & Setup

### 1. Clone Repository

```bash
git clone https://github.com/Q-Word/Web-Sistem-Inventaris-Laravel-12.git
cd Web-Sistem-Inventaris-Laravel-12
```

### 2. Install Dependency

Install dependency PHP menggunakan Composer:

```bash
composer install
```

*(Opsional)* Jika ingin membangun ulang aset frontend (Vite/Tailwind CSS):

```bash
npm install
npm run build
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`:

```bash
cp .env.example .env
```

Kemudian atur konfigurasi database di file `.env` sesuai environment lokal Anda (misalnya menggunakan `sqlite` atau `mysql`).

### 4. Generate App Key

```bash
php artisan key:generate
```

### 5. Migrasi Database

```bash
php artisan migrate
```

### 6. Seeding Database (Opsional)

Jalankan seeder secara terpisah atau sekaligus untuk mengisi data awal:

- **Seeding User, Role & Permission (RBAC)**:
  ```bash
  php artisan db:seed --class=ShieldSeeder
  ```
  `ShieldSeeder` menyiapkan 2 akun & role awal:
  - `SuperAdmin` (`superadmin@gmail.com`) — role `super_admin`
  - `Inventory Manager` (`manager@gmail.com`) — role `Inventory Officer`

- **Seeding Master Data, Inventory, Product Item, Product In & Product Out**:
  ```bash
  php artisan db:seed --class=ProductItemSeeder
  ```

- **Atau jalankan semua seeder sekaligus** (`ShieldSeeder` + `ProductItemSeeder` via `DatabaseSeeder`):
  ```bash
  php artisan db:seed
  ```

### 7. Setup User & Role Filament Secara Manual (Jika Tidak Menggunakan Seeder)

```bash
php artisan make:filament-user
```

```bash
php artisan shield:super-admin --user=1 --panel=dashboard
```

---

## Menjalankan Project

### Menggunakan Artisan Server (`php artisan serve`)

Jalankan server pengembangan Laravel:

```bash
php artisan serve
```

Setelah server berjalan, akses aplikasi melalui browser:
- Halaman awal: `http://127.0.0.1:8000`
- Panel Dashboard Filament: `http://127.0.0.1:8000/dashboard`

### Alternatif: Menjalankan Server, Queue & Vite Sekaligus

Project ini menyediakan script `dev` di `composer.json` yang menjalankan `php artisan serve`, queue listener, dan `npm run dev` secara bersamaan:

```bash
composer run dev
```

### Alternatif: Menggunakan Laravel Herd

Jika project diletakkan di direktori Laravel Herd, aplikasi dapat langsung diakses tanpa `php artisan serve` melalui domain lokal Herd (misalnya `http://web-sistem-inventaris.test/dashboard`, sesuaikan `APP_URL` di `.env`).

---

## Pengujian (Testing)

Testing dilakukan secara manual, langsung di web nya.

## Lisensi

Project ini menggunakan lisensi [MIT license](https://opensource.org/licenses/MIT).
