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

## Struktur Root Project

```text
Erp-Glory-Mart/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/     # 16 API controllers (Auth, Master, SCM, Inventory, Sales, CRM, Reports)
│   │   ├── Middleware/          # CheckPermission, SecurityHeaders
│   │   └── Requests/            # 10 FormRequest validasi input
│   ├── Models/                  # 22 Eloquent models
│   └── Services/                # InventoryService, PurchasingService, SalesService, ReportExportService
├── database/
│   ├── migrations/              # 24 tabel inti ERP + Laravel/Sanctum tables
│   └── seeders/                 # DatabaseSeeder, RolePermissionSeeder, DemoDataSeeder
├── docs/
│   └── ROADMAP.md               # Roadmap & spesifikasi fase 1–8
├── public/js/erp-app.js         # SPA client logic (fetch API, RBAC UI, export CSV, cetak invoice)
├── resources/views/
│   ├── erp.blade.php            # Shell utama WebERP
│   ├── erp/partials/styles.blade.php
│   └── invoices/print.blade.php # Tampilan cetak struk/invoice
├── routes/api.php               # Endpoint REST API (Sanctum + middleware permission)
├── scripts/                     # backup-db.sh & restore-db.sh
├── tests/Feature/               # 8 file feature test (18 tests, 125 assertions)
└── compose.yaml                 # Docker Compose (app, mariadb, phpmyadmin)
```

## Diagram UML & Arsitektur

### 1. Arsitektur Berlapis (Layered Architecture)

```mermaid
flowchart TB
    subgraph Client["Presentation Layer (Browser)"]
        UI["Blade Shell + erp-app.js (SPA)"]
        PRINT["invoices/print.blade.php"]
    end

    subgraph Edge["API & Security Layer (routes/api.php)"]
        AUTH["Sanctum Token Auth + Rate Limit 5/menit"]
        RBAC["Middleware: CheckPermission & SecurityHeaders"]
    end

    subgraph App["Application Layer (app/Http/)"]
        REQ["10 FormRequest (Validasi Input)"]
        CTRL["16 Thin API Controllers"]
    end

    subgraph Domain["Service Layer (app/Services/)"]
        PUR["PurchasingService"]
        SAL["SalesService"]
        INV["InventoryService"]
        EXP["ReportExportService"]
    end

    subgraph Data["Data Layer"]
        ORM["22 Eloquent Models + DB::transaction()"]
        DB[("MariaDB 11.4 (24 Tabel Inti)")]
    end

    UI -->|"REST API (Bearer Token)"| AUTH
    AUTH --> RBAC --> REQ --> CTRL
    CTRL --> PUR & SAL & INV & EXP
    PUR & SAL --> INV
    PUR & SAL & INV --> ORM --> DB
    EXP -->|"StreamedResponse CSV"| UI
    EXP -->|"Render HTML Siap Cetak"| PRINT

    classDef ui fill:#e0f2fe,stroke:#0369a1,color:#0c4a6e,stroke-width:1px
    classDef sec fill:#fef3c7,stroke:#d97706,color:#78350f,stroke-width:1px
    classDef svc fill:#dcfce7,stroke:#15803d,color:#14532d,stroke-width:1px
    classDef db fill:#f1f5f9,stroke:#334155,color:#0f172a,stroke-width:1px

    class UI,PRINT ui
    class AUTH,RBAC sec
    class PUR,SAL,INV,EXP svc
    class ORM,DB db
```

### 2. Class Diagram (Core Services & RBAC)

```mermaid
classDiagram
    direction TB

    namespace Auth_RBAC {
        class User {
            +int id
            +string email
            +bool is_blocked
        }
        class Role {
            +int id
            +string name
        }
        class Permission {
            +string module
            +string action
            +string name
        }
        class CheckPermission {
            <<Middleware>>
            +handle(request, next, permission)
        }
    }

    namespace Core_Services {
        class PurchasingService {
            -InventoryService inventoryService
            +createPurchaseOrder(user, data) PurchaseOrder
            +approvePurchaseOrder(user, po) PurchaseOrder
            +receiveGoods(user, data) GoodsReceipt
        }
        class SalesService {
            -InventoryService inventoryService
            +createSale(user, data) SalesOrder
            +recordPayment(user, invoice, data) Payment
        }
        class InventoryService {
            +adjustStock(locationId, productId, qtyDelta, type, ref, notes) Stock
        }
        class ReportExportService {
            +streamCsv(filename, headers, rows) StreamedResponse
            +renderInvoicePrint(invoice) View
        }
    }

    namespace Core_Entities {
        class PurchaseOrder {
            +string po_number
            +string status
            +decimal total_amount
        }
        class GoodsReceipt {
            +int qty_received
            +date delivery_date
        }
        class SalesOrder {
            +string order_number
            +decimal total_amount
        }
        class Invoice {
            +string invoice_number
            +string payment_status
        }
        class Stock {
            +int quantity
            +int min_stock
        }
    }

    User "*" --> "1" Role
    Role "*" --> "*" Permission
    CheckPermission ..> Role : verify permission

    PurchasingService --> InventoryService
    SalesService --> InventoryService

    PurchasingService ..> PurchaseOrder : manage
    PurchasingService ..> GoodsReceipt : create
    SalesService ..> SalesOrder : create
    SalesService ..> Invoice : generate
    InventoryService ..> Stock : update
    ReportExportService ..> Invoice : print view
    SalesOrder "1" --> "1" Invoice
```

### 3. Peta Akses RBAC (5 Role — Least Privilege)

```mermaid
flowchart LR
    subgraph Roles["Role Pengguna"]
        R1["admin_sistem"]
        R2["pemilik_manajer"]
        R3["petugas_pembelian"]
        R4["petugas_gudang"]
        R5["kasir"]
    end

    subgraph Modules["Modul WebERP"]
        M1["Users, Roles & Audit Log"]
        M2["Master Data (Produk, Supplier, Harga)"]
        M3["Approve PO & Harga Jual"]
        M4["Dashboard, 6 Laporan & Export CSV"]
        M5["Purchasing (Buat PO)"]
        M6["Inventory (GRN, Stok & Opname)"]
        M7["POS, Invoice, Split Payment & Cetak"]
        M8["CRM & Moderasi Review"]
    end

    R1 --> M1
    R2 --> M2 & M3 & M4
    R3 --> M2 & M5
    R4 --> M6
    R5 --> M7 & M8

    classDef role fill:#0f172a,stroke:#0f172a,color:#f8fafc,stroke-width:1px
    classDef mod fill:#fff7ed,stroke:#ea580c,color:#7c2d12,stroke-width:1px

    class R1,R2,R3,R4,R5 role
    class M1,M2,M3,M4,M5,M6,M7,M8 mod
```

Lihat detail rencana dan cakupan modul pada [docs/ROADMAP.md](docs/ROADMAP.md).
