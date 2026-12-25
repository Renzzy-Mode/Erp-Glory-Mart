# GloryMart WebERP

Sistem WebERP untuk manajemen operasional supermarket (**PT Glory Tense**), dibangun dengan arsitektur *Modular Monolith* (**Laravel + Sanctum, FormRequest, Service Layer, dan MariaDB**).

## Fitur Utama

- **Auth, Dynamic RBAC & Audit Trail**: Autentikasi Sanctum dengan *rate limiting* login, 5 role berbasis *least privilege*, manajemen hak akses dinamis, serta `activity_logs`.
- **Master Data**: Lokasi/gudang, kategori, produk (SKU, barcode, satuan, harga beli terakhir), pemasok & harga beli, pelanggan (`umum`, `member`, `grosir`), serta harga jual bertingkat dengan persetujuan manajer (*Segregation of Duties*).
- **Purchasing & SCM**: Pembuatan PO, approval PO oleh manajer, dan penerimaan barang (GRN) parsial/penuh yang otomatis memperbarui saldo stok, kartu stok, dan `last_purchase_price`.
- **Inventory & Stock Control**: Saldo stok per lokasi, status ketersediaan (*Aman* vs *Perlu Dipesan*), kartu stok (`stock_movements`), serta penyesuaian/retur stok.
- **Kasir (POS), Invoice & Pembayaran**: Transaksi penjualan dengan *snapshot* harga, pengurangan stok otomatis, invoice, *split payment* (`cash`, `transfer`, `qris`, `debit`), dan tampilan cetak invoice.
- **CRM & Product Reviews**: Riwayat belanja pelanggan serta pencatatan & moderasi ulasan produk terverifikasi transaksi.
- **Dashboard & 6 Laporan Resmi**: KPI bisnis, laporan stok, rekap pembelian, laporan pelanggan & harga, laporan review, estimasi margin penjualan, serta **Export CSV**.

## Menjalankan Aplikasi (Docker)

1. Salin environment jika belum ada:
   ```bash
   cp .env.example .env
   ```
2. Jalankan container (`app`, `mariadb`, `phpmyadmin`):
   ```bash
   docker compose up -d
   ```
3. Jalankan migrasi & seeder (role, user demo, dan data produk awal):
   ```bash
   docker compose exec -T app php artisan migrate --seed
   ```
4. Akses aplikasi:
   - **Web ERP**: `http://localhost:8000`
   - **phpMyAdmin**: `http://localhost:8080`

## Akun Demo

| Role | Email | Password |
| :--- | :--- | :--- |
| `admin_sistem` | `admin@glorymart.test` | `password` |
| `pemilik_manajer` | `manajer@glorymart.test` | `Password123` |
| `kasir` | `kasir@glorymart.test` | `Password123` |
| `petugas_gudang` | `gudang@glorymart.test` | `Password123` |
| `petugas_pembelian` | `pembelian@glorymart.test` | `Password123` |

## Backup & Restore Database

```bash
# Backup database MariaDB ke storage/backups/
./scripts/backup-db.sh

# Restore database dari file SQL
./scripts/restore-db.sh storage/backups/glorymart_YYYYMMDD_HHMMSS.sql
```

## Pengujian

```bash
php artisan test
```

Lihat detail rencana dan cakupan modul pada [docs/ROADMAP.md](docs/ROADMAP.md).
