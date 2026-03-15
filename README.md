# BuisJajan v2.0

Website jajanan dengan fitur order & checkout mandiri oleh customer + pembayaran transfer online.

## Tech Stack
- **Frontend**: HTML, CSS, JavaScript murni
- **Backend**: PHP Native (MVC Pattern)
- **Database**: MySQL (PDO)
- **Server**: XAMPP

## Alur Sistem

```
Customer → Katalog → Keranjang → Checkout → Upload Bukti Transfer
                                        ↓
                              Kasir Verifikasi Pembayaran
                                        ↓
                              Status Order: Diproses → Selesai
```

## Peran per Role

| Fitur                     | Admin | Kasir | Customer |
|---------------------------|:-----:|:-----:|:--------:|
| Kelola User               | ✅    | ❌    | ❌       |
| Kelola Produk             | ✅    | ❌    | ❌       |
| Catat Transaksi Walk-in   | ❌    | ✅    | ❌       |
| Verifikasi Pembayaran     | ✅    | ✅    | ❌       |
| Lihat Katalog             | ✅    | ✅    | ✅       |
| Keranjang & Checkout      | ❌    | ❌    | ✅       |
| Riwayat Order             | ❌    | ❌    | ✅       |
| Dashboard Statistik       | ✅    | ✅    | ❌       |

## Cara Setup

### 1. Letakkan di htdocs
```
C:/xampp/htdocs/buisjajan_v2/
```

### 2. Import database
Buka phpMyAdmin → Import → pilih file `bui s_jajan_v2.sql`

### 3. Generate hash password
```bash
php -r "echo password_hash('password123', PASSWORD_BCRYPT);"
```
Tempel hasilnya ke kolom password di tabel users.

### 4. Akses aplikasi
```
http://localhost/buisjajan_v2/frontend/
```

## API Endpoints

| Method | Endpoint | Role | Keterangan |
|--------|----------|------|------------|
| POST | `routes/auth.php?action=login` | Semua | Login |
| GET | `routes/auth.php?action=logout` | Semua | Logout |
| GET | `routes/produk.php` | Semua | Ambil produk |
| GET/POST/PUT/DELETE | `routes/keranjang.php` | Customer | Kelola keranjang |
| POST | `routes/order.php?action=checkout` | Customer | Checkout |
| GET | `routes/order.php?action=riwayat` | Customer | Riwayat order |
| GET/PUT | `routes/pembayaran.php` | Kasir/Admin | Verifikasi bayar |
| GET/POST | `routes/transaksi.php` | Kasir/Admin | Transaksi walk-in |
| GET/POST/PUT/DELETE | `routes/user.php` | Admin | Kelola user |
