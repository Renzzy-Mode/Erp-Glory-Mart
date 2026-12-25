<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Location;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Users & Roles
            ['module' => 'users', 'action' => 'view', 'name' => 'users.view'],
            ['module' => 'users', 'action' => 'create', 'name' => 'users.create'],
            ['module' => 'users', 'action' => 'update', 'name' => 'users.update'],
            ['module' => 'users', 'action' => 'delete', 'name' => 'users.delete'],
            ['module' => 'roles', 'action' => 'view', 'name' => 'roles.view'],
            ['module' => 'roles', 'action' => 'manage', 'name' => 'roles.manage'],

            // Master Data
            ['module' => 'master', 'action' => 'view', 'name' => 'master.view'],
            ['module' => 'master', 'action' => 'manage', 'name' => 'master.manage'],

            // Purchasing (SCM)
            ['module' => 'purchasing', 'action' => 'view', 'name' => 'purchasing.view'],
            ['module' => 'purchasing', 'action' => 'create', 'name' => 'purchasing.create'],
            ['module' => 'purchasing', 'action' => 'approve', 'name' => 'purchasing.approve'],

            // Inventory
            ['module' => 'inventory', 'action' => 'view', 'name' => 'inventory.view'],
            ['module' => 'inventory', 'action' => 'receive', 'name' => 'inventory.receive'],
            ['module' => 'inventory', 'action' => 'adjust', 'name' => 'inventory.adjust'],

            // Sales & Invoices
            ['module' => 'sales', 'action' => 'view', 'name' => 'sales.view'],
            ['module' => 'sales', 'action' => 'create', 'name' => 'sales.create'],
            ['module' => 'invoices', 'action' => 'view', 'name' => 'invoices.view'],
            ['module' => 'invoices', 'action' => 'create', 'name' => 'invoices.create'],

            // CRM & Reviews
            ['module' => 'crm', 'action' => 'view', 'name' => 'crm.view'],
            ['module' => 'crm', 'action' => 'manage', 'name' => 'crm.manage'],

            // Dashboard & Reports
            ['module' => 'reports', 'action' => 'view', 'name' => 'reports.view'],
        ];

        $permissionMap = [];
        foreach ($permissions as $perm) {
            $model = Permission::firstOrCreate(
                ['name' => $perm['name']],
                ['module' => $perm['module'], 'action' => $perm['action']]
            );
            $permissionMap[$perm['name']] = $model->id;
        }

        $roles = [
            'admin_sistem' => [
                'description' => 'IT / System Administrator: mengelola akun pengguna, hak akses role, dan memantau audit log.',
                'permissions' => ['users.view', 'users.create', 'users.update', 'users.delete', 'roles.view', 'roles.manage'],
            ],
            'kasir' => [
                'description' => 'Mengakses fungsi penjualan, mencatat transaksi dan pembayaran, serta menghasilkan invoice.',
                'permissions' => ['master.view', 'sales.view', 'sales.create', 'invoices.view', 'invoices.create', 'crm.view', 'crm.manage'],
            ],
            'pemilik_manajer' => [
                'description' => 'Mengawasi dashboard dan laporan bisnis, mengelola master data, serta menyetujui PO dan harga jual.',
                'permissions' => ['master.view', 'master.manage', 'purchasing.view', 'purchasing.approve', 'inventory.view', 'sales.view', 'invoices.view', 'crm.view', 'reports.view'],
            ],
            'petugas_gudang' => [
                'description' => 'Mencatat penerimaan dan pengeluaran barang, memantau stok, serta pembaruan persediaan.',
                'permissions' => ['master.view', 'purchasing.view', 'inventory.view', 'inventory.receive', 'inventory.adjust'],
            ],
            'petugas_pembelian' => [
                'description' => 'Mengelola informasi pemasok, mencatat pembelian, dan memantau status penerimaan barang.',
                'permissions' => ['master.view', 'master.manage', 'purchasing.view', 'purchasing.create', 'inventory.view'],
            ],
        ];

        foreach ($roles as $roleName => $data) {
            $role = Role::firstOrCreate(
                ['name' => $roleName],
                ['description' => $data['description']]
            );

            $permIds = array_map(fn ($p) => $permissionMap[$p], $data['permissions']);
            $role->permissions()->sync($permIds);
        }

        $location = Location::firstOrCreate(
            ['code' => 'LOC-001'],
            ['name' => 'Gudang Utama / Pusat', 'address' => 'GloryMart Pusat']
        );

        Customer::firstOrCreate(
            ['name' => 'Pelanggan Umum', 'customer_type' => 'umum'],
            ['registered_at' => now()->toDateString()]
        );

        $defaultUsers = [
            ['role' => 'admin_sistem', 'name' => 'Admin Sistem', 'email' => 'admin@glorymart.test', 'password' => 'password'],
            ['role' => 'kasir', 'name' => 'Kasir GloryMart', 'email' => 'kasir@glorymart.test', 'password' => 'Password123'],
            ['role' => 'pemilik_manajer', 'name' => 'Pemilik / Manajer', 'email' => 'manajer@glorymart.test', 'password' => 'Password123'],
            ['role' => 'petugas_gudang', 'name' => 'Petugas Gudang', 'email' => 'gudang@glorymart.test', 'password' => 'Password123'],
            ['role' => 'petugas_pembelian', 'name' => 'Petugas Pembelian', 'email' => 'pembelian@glorymart.test', 'password' => 'Password123'],
        ];

        foreach ($defaultUsers as $u) {
            $role = Role::where('name', $u['role'])->first();

            User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'password' => Hash::make($u['password']),
                    'role_id' => $role->id,
                    'location_id' => $location->id,
                    'is_blocked' => false,
                ]
            );
        }
    }
}
