# Roadmap & Implementation Plan — GloryMart WebERP

Dokumen ini berisi rencana pengembangan lengkap **GloryMart – Sistem WebERP untuk Manajemen Supermarket** (PT Glory Tense) dari kondisi saat ini hingga selesai, disusun berdasarkan **Proposal Kelayakan Proyek** dan **Laporan Perancangan Database**.

---

## Status Saat Ini
- **Infrastruktur & Environment**: Docker (`php:8.3-cli`, `mariadb:11.4`, `phpmyadmin:latest`) berjalan normal.
- **Database Schema**: 24 tabel inti + `personal_access_tokens` (Sanctum) telah termigrasi.
- **Phase 1 — Auth, Dynamic RBAC & Audit Trail (`feat/auth-rbac`)**: **SELESAI & MERGED ke `main`**.
  - Sanctum API auth (`login` dengan rate limiting `5/menit`, `me`, `logout`), token expiration 8 jam.
  - 5 Role utama (`admin_sistem`, `kasir`, `pemilik_manajer`, `petugas_gudang`, `petugas_pembelian`), middleware `permission`, security headers, dan `activity_logs`.

---

## Arsitektur Teknis
- **Pola**: Modular Monolith dengan **Thin Controller + FormRequest + Service Layer (`app/Services/`)**.
- **Integritas Data**: Seluruh transaksi lintas tabel (GRN → Stok, Sales → Stok + Invoice) wajib dibungkus dalam `DB::transaction()`.
- **Keamanan**: Dynamic RBAC (*Least Privilege*), *Segregation of Duties* (`approved_by` pada PO & perubahan harga jual), *Snapshot* harga transaksi, dan *Audit Trail* (`activity_logs`).

---

## Tahapan Pengembangan Selanjutnya

### Phase 2 — Master Data (`feat/master-data`) — **SELESAI & MERGED ke `main`**
- **Models & Relasi**: `Category`, `Product`, `Supplier`, `SupplierPrice`, `Customer`, `CustomerBranch`, `CustomerContact`, `ProductPrice`.
- **Endpoints (`routes/api.php`)**:
  - CRUD `locations`, `categories`, `products` (SKU, barcode, unit, `last_purchase_price`, `is_active`).
  - CRUD `suppliers` & `supplier_prices` (harga beli & `lead_time_days`).
  - CRUD `customers` (`umum`, `member`, `grosir`), `customer_branches` (alamat, `phone_wa`, email), `customer_contacts`.
  - CRUD `product_prices` (harga bertingkat & promo) + endpoint **Approve Harga Jual** (`approved_by` oleh Manager).
- **Test**: `MasterDataTest.php` (CRUD, validasi SKU/barcode unik, approval harga jual).

### Phase 3 — Supply Chain Management / SCM (`feat/purchasing-scm`) — **SELESAI & MERGED ke `main`**
- **Models & Service**: `PurchaseOrder`, `PurchaseOrderItem`, `GoodsReceipt`, `Stock`, `StockMovement`, `PurchasingService`, `InventoryService`.
- **Alur Bisnis**:
  1. Petugas Pembelian membuat PO (`draft` → `pending_approval`).
  2. Manager menyetujui PO (`approved_by`, status → `ordered`).
  3. Petugas Gudang mencatat penerimaan barang (`goods_receipts` / GRN) → otomatis:
     - Update `qty_received` pada `purchase_order_items` & status PO (`partial` / `completed`).
     - Tambah saldo `stocks` per `location_id` & `product_id`.
     - Catat kartu stok `stock_movements` (`type: in`).
     - Update `products.last_purchase_price` sebagai acuan margin.
- **Test**: `PurchasingScmTest.php` (PO → Approve → GRN bertahap → verifikasi saldo stok & `last_purchase_price`).

### Phase 4 — Inventory & Stock Control (`feat/inventory-stock`) — **SELESAI & MERGED ke `main`**
- **Endpoints**:
  - Daftar saldo stok per lokasi & status ketersediaan (**Aman** vs **Perlu Dipesan** jika `quantity <= min_stock`).
  - Kartu stok (`stock_movements`) per produk/lokasi/periode.
  - Penyesuaian stok (`adjustment` / `return`) oleh Petugas Gudang dengan catatan wajib.
- **Test**: `InventoryTest.php` (stok minimum alert, adjustment, kartu stok).

### Phase 5 — Sales, Invoice & Payment (`feat/sales-invoice`) — **SELESAI & MERGED ke `main`**
- **Models & Service**: `SalesOrder`, `SalesOrderItem`, `Invoice`, `Payment`, `SalesService`.
- **Alur Bisnis (Kasir)**:
  1. Pilih pelanggan & lokasi, ambil harga jual aktif dari `product_prices` sesuai `customer_type` (`umum` / `member` / `grosir`).
  2. Simpan `unit_price` sebagai *snapshot* di `sales_order_items`.
  3. Kurangi `stocks` & catat `stock_movements` (`type: out`).
  4. Terbitkan `invoices` otomatis (`unpaid` → `paid` setelah `payments` lunas, mendukung *split payment*: `cash`, `transfer`, `qris`, `debit`).
- **Test**: `SalesInvoiceTest.php` (transaksi kasir, snapshot harga, pengurangan stok, split payment).

### Phase 6 — CRM & Product Reviews (`feat/crm-reviews`) — **SELESAI & MERGED ke `main`**
- **Models & Endpoints**:
  - Riwayat transaksi pelanggan (`customers` → `sales_orders` & `invoices`).
  - `ProductReview` (`sales_order_item_id`, `rating` 1–5, `feedback_category`: `kualitas`, `harga`, `kemasan`, `pelayanan`, `review_text`, `is_visible`).
  - Hanya item yang benar-benar dibeli (`sales_order_item_id`) yang dapat diulas.
- **Test**: `CrmReviewTest.php`.

### Phase 7 — Dashboard & 6 Laporan Resmi (`feat/dashboard-reports`) — **SELESAI & MERGED ke `main`**
Menyediakan endpoint laporan sesuai **Bab 5 Laporan Perancangan Database**:
1. **Invoice** (detail transaksi, snapshot harga, diskon, pajak, status bayar).
2. **Laporan Stok & Kartu Stok (SCM)** (saldo aktual, `min_stock`, status Aman/Perlu Dipesan, riwayat `in/out/adjust/return`).
3. **Rekap Pembelian & Penerimaan (SCM)** (PO per periode, status approval, diterima vs dipesan).
4. **Laporan Pelanggan & Harga (CRM)** (profil, No. WA, akumulasi belanja, daftar harga/promo aktif).
5. **Laporan Review & Umpan Balik Produk (CRM)** (rekap rating & kategori umpan balik).
6. **Rekap Penjualan & Estimasi Margin** (omzet vs `last_purchase_price`).
- **Test**: `ReportsTest.php` (hanya `pemilik_manajer` & `admin_sistem` yang dapat mengakses).

### Phase 8 — Frontend Integration & Final Verification (`feat/frontend-ui`) — **SELESAI & MERGED ke `main`**
- Integrasi antarmuka HTML/CSS/JavaScript (atau Blade) dengan seluruh endpoint API.
- Pengujian menyeluruh seluruh role (UAT sesuai Bab 5.3 Proposal), backup/restore database, dan persiapan deployment.
