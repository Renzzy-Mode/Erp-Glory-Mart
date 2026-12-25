<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GloryMart WebERP — PT Glory Tense</title>
    <style>
        :root {
            --navy: #0F2942;
            --navy-dark: #0A1C2E;
            --amber: #D97706;
            --amber-hover: #B45309;
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --border: #E2E8F0;
            --text: #0F172A;
            --muted: #64748B;
            --ok: #15803D;
            --ok-bg: #DCFCE7;
            --warn: #B45309;
            --warn-bg: #FEF3C7;
            --err: #B91C1C;
            --err-bg: #FEE2E2;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        .hidden { display: none !important; }

        /* Login */
        .login-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background: linear-gradient(135deg, var(--navy) 0%, #1B4268 100%); }
        .login-card { background: var(--surface); width: 100%; max-width: 400px; border-radius: 12px; padding: 32px; box-shadow: 0 20px 50px rgba(0,0,0,.25); }
        .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 6px; }
        .brand-badge { width: 36px; height: 36px; border-radius: 8px; background: var(--navy); color: #fff; font-weight: 800; display: flex; align-items: center; justify-content: center; border-bottom: 3px solid var(--amber); }
        .brand h1 { font-size: 20px; color: var(--navy); }
        .login-sub { color: var(--muted); font-size: 13px; margin-bottom: 24px; }
        label { display: block; font-size: 12px; font-weight: 600; color: var(--text); margin-bottom: 4px; }
        input, select, textarea { width: 100%; padding: 8px 10px; border: 1px solid var(--border); border-radius: 8px; font-size: 13px; margin-bottom: 10px; background: #fff; }
        input:focus, select:focus, textarea:focus { outline: 2px solid rgba(217,119,6,.35); border-color: var(--amber); }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border: none; border-radius: 8px; padding: 8px 14px; font-size: 13px; font-weight: 600; cursor: pointer; transition: .15s; white-space: nowrap; }
        .btn-primary { background: var(--amber); color: #fff; }
        .btn-primary:hover { background: var(--amber-hover); }
        .btn-navy { background: var(--navy); color: #fff; }
        .btn-danger { background: var(--err); color: #fff; }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); }
        .btn-sm { padding: 5px 9px; font-size: 12px; }
        .w-full { width: 100%; }
        .alert { padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 14px; }
        .alert-err { background: var(--err-bg); color: var(--err); }
        .alert-ok { background: var(--ok-bg); color: var(--ok); }

        /* Shell */
        .app { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background: var(--navy); color: #CBD5E1; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-head { padding: 20px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar-head .title { color: #fff; font-weight: 700; font-size: 16px; }
        .sidebar-head .sub { color: #94A3B8; font-size: 12px; margin-top: 2px; }
        .nav { padding: 12px; flex: 1; display: flex; flex-direction: column; gap: 4px; overflow-y: auto; }
        .nav button { width: 100%; text-align: left; background: transparent; border: none; color: #CBD5E1; padding: 10px 12px; border-radius: 8px; cursor: pointer; font-size: 14px; font-weight: 500; }
        .nav button:hover { background: rgba(255,255,255,.08); color: #fff; }
        .nav button.active { background: var(--amber); color: #fff; }
        .sidebar-foot { padding: 14px 16px; border-top: 1px solid rgba(255,255,255,.1); font-size: 12px; }
        .sidebar-foot .user-name { color: #fff; font-weight: 600; }
        .sidebar-foot .user-role { color: #FCD34D; margin: 2px 0 10px; }

        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: var(--surface); border-bottom: 1px solid var(--border); padding: 14px 24px; display: flex; align-items: center; justify-content: space-between; }
        .topbar h2 { font-size: 18px; color: var(--navy); }
        .content { padding: 24px; max-width: 1280px; width: 100%; }

        .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px; }
        .kpi-card { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 18px; }
        .kpi-label { font-size: 12px; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .kpi-val { font-size: 24px; font-weight: 700; color: var(--navy); margin-top: 6px; }

        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 10px; padding: 18px; margin-bottom: 18px; overflow-x: auto; }
        .card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; gap: 12px; flex-wrap: wrap; }
        .card h3 { font-size: 15px; color: var(--navy); margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 9px 10px; border-bottom: 1px solid var(--border); white-space: nowrap; vertical-align: middle; }
        th { background: #F1F5F9; color: var(--muted); font-weight: 600; font-size: 12px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 99px; font-size: 11px; font-weight: 600; }
        .badge-ok { background: var(--ok-bg); color: var(--ok); }
        .badge-warn { background: var(--warn-bg); color: var(--warn); }
        .badge-err { background: var(--err-bg); color: var(--err); }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px; }
        .form-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; align-items: end; }
        .inline-form { display: flex; gap: 6px; align-items: center; }
        .inline-form input, .inline-form select { margin-bottom: 0; width: auto; min-width: 72px; padding: 5px 8px; font-size: 12px; }
        .perm-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(165px, 1fr)); gap: 6px; margin: 10px 0; }
        .perm-item { display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 500; margin: 0; cursor: pointer; }
        .perm-item input { width: auto; margin: 0; }
        .muted { color: var(--muted); font-size: 13px; }
        .role-box { border: 1px solid var(--border); border-radius: 8px; padding: 12px; margin-bottom: 12px; }
        .role-box-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px; }

        @media (max-width: 820px) {
            .app { flex-direction: column; }
            .sidebar { width: 100%; }
            .nav { flex-direction: row; flex-wrap: wrap; }
            .nav button { width: auto; }
        }
    </style>
</head>
<body>
    <!-- Login Screen -->
    <div id="login-screen" class="login-wrap">
        <div class="login-card">
            <div class="brand">
                <div class="brand-badge">GM</div>
                <h1>GloryMart WebERP</h1>
            </div>
            <p class="login-sub">PT Glory Tense — Sistem Manajemen Supermarket</p>
            <div id="login-error" class="alert alert-err hidden"></div>
            <form id="login-form">
                <label for="login-email">Email</label>
                <input id="login-email" type="email" value="admin@glorymart.test" required autocomplete="username">
                <label for="login-password">Password</label>
                <input id="login-password" type="password" value="password" required autocomplete="current-password">
                <button type="submit" class="btn btn-primary w-full">Masuk ke Sistem</button>
            </form>
        </div>
    </div>

    <!-- Main App Shell -->
    <div id="app-shell" class="app hidden">
        <aside class="sidebar">
            <div class="sidebar-head">
                <div class="title">GloryMart ERP</div>
                <div class="sub">PT Glory Tense</div>
            </div>
            <nav id="sidebar-nav" class="nav"></nav>
            <div class="sidebar-foot">
                <div class="user-name" id="user-name">-</div>
                <div class="user-role" id="user-role">-</div>
                <button id="logout-btn" class="btn btn-outline w-full btn-sm" style="color:#fff;border-color:rgba(255,255,255,.25);">Keluar</button>
            </div>
        </aside>
        <div class="main">
            <header class="topbar">
                <h2 id="page-title">Dashboard</h2>
                <button id="refresh-btn" class="btn btn-outline btn-sm">Muat Ulang</button>
            </header>
            <main class="content">
                <div id="toast" class="alert hidden"></div>
                <div id="view-container"></div>
            </main>
        </div>
    </div>

<script>
(() => {
    const state = {
        token: localStorage.getItem('gm_token') || '',
        user: null,
        permissions: new Set(),
        activeView: 'dashboard',
    };

    const navItems = [
        { id: 'dashboard', label: 'Dashboard', perm: 'reports.view' },
        { id: 'master', label: 'Master Data', perm: 'master.view' },
        { id: 'purchasing', label: 'Purchasing (PO & GRN)', perm: 'purchasing.view' },
        { id: 'inventory', label: 'Inventory & Stok', perm: 'inventory.view' },
        { id: 'sales', label: 'Kasir & Invoice', perm: 'sales.view' },
        { id: 'crm', label: 'CRM & Reviews', perm: 'crm.view' },
        { id: 'reports', label: 'Laporan Resmi', perm: 'reports.view' },
        { id: 'users', label: 'Users & Audit Log', perm: 'users.view' },
    ];

    const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[c]));

    const rp = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    const today = () => new Date().toISOString().slice(0, 10);

    const toast = (msg, ok = true) => {
        const el = document.getElementById('toast');
        el.textContent = msg;
        el.className = 'alert ' + (ok ? 'alert-ok' : 'alert-err');
        setTimeout(() => el.classList.add('hidden'), 4000);
    };

    async function api(path, opts = {}) {
        const res = await fetch('/api' + path, {
            ...opts,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                ...(state.token ? { 'Authorization': 'Bearer ' + state.token } : {}),
                ...(opts.headers || {}),
            },
        });
        const data = await res.json().catch(() => ({}));
        if (res.status === 401 && path !== '/auth/login') {
            logoutLocal();
            throw new Error('Sesi berakhir, silakan login ulang.');
        }
        if (!res.ok) {
            const firstErr = data.errors ? Object.values(data.errors)[0]?.[0] : null;
            throw new Error(firstErr || data.message || 'Terjadi kesalahan.');
        }
        return data;
    }

    const can = (perm) => state.permissions.has(perm);

    function logoutLocal() {
        state.token = '';
        state.user = null;
        state.permissions.clear();
        localStorage.removeItem('gm_token');
        document.getElementById('app-shell').classList.add('hidden');
        document.getElementById('login-screen').classList.remove('hidden');
    }

    function renderSidebar() {
        const nav = document.getElementById('sidebar-nav');
        nav.innerHTML = '';
        const allowed = navItems.filter((item) => can(item.perm));
        if (!allowed.find((i) => i.id === state.activeView) && allowed.length) {
            state.activeView = allowed[0].id;
        }
        allowed.forEach((item) => {
            const btn = document.createElement('button');
            btn.textContent = item.label;
            btn.className = item.id === state.activeView ? 'active' : '';
            btn.onclick = () => {
                state.activeView = item.id;
                renderSidebar();
                renderView();
            };
            nav.appendChild(btn);
        });
    }

    const tableHtml = (headers, rows) => {
        if (!rows.length) return '<p class="muted">Belum ada data.</p>';
        return `<table><thead><tr>${headers.map((h) => `<th>${esc(h)}</th>`).join('')}</tr></thead><tbody>${rows.join('')}</tbody></table>`;
    };

    const viewRenderers = {
        async dashboard(el) {
            const data = await api('/dashboard');
            const k = data.kpis;
            el.innerHTML = `
                <div class="kpi-grid">
                    <div class="kpi-card"><div class="kpi-label">Total Penjualan</div><div class="kpi-val">${esc(rp(k.total_sales))}</div></div>
                    <div class="kpi-card"><div class="kpi-label">Total Pembelian</div><div class="kpi-val">${esc(rp(k.total_purchases))}</div></div>
                    <div class="kpi-card"><div class="kpi-label">Stok Minimum Alert</div><div class="kpi-val">${esc(k.low_stock_count)}</div></div>
                    <div class="kpi-card"><div class="kpi-label">Total Pelanggan</div><div class="kpi-val">${esc(k.total_customers)}</div></div>
                    <div class="kpi-card"><div class="kpi-label">Invoice Belum Lunas</div><div class="kpi-val">${esc(k.unpaid_invoices_count)}</div></div>
                </div>
                <div class="card"><h3>Selamat Datang di GloryMart WebERP</h3><p class="muted">Gunakan menu di samping untuk mengelola data master, pengadaan (SCM), inventaris, transaksi kasir, CRM, laporan resmi, serta manajemen pengguna & audit log sesuai hak akses peran Anda.</p></div>
            `;
        },

        async master(el) {
            const [locs, cats, prods, sups, prices, custs] = await Promise.all([
                api('/locations'),
                api('/categories'),
                api('/products'),
                api('/suppliers'),
                api('/product-prices'),
                can('crm.view') ? api('/customers') : Promise.resolve({ customers: { data: [] } }),
            ]);

            const catOpts = cats.categories.map((c) => `<option value="${esc(c.id)}">${esc(c.name)}</option>`).join('');
            const prodOpts = prods.data.map((p) => `<option value="${esc(p.id)}">${esc(p.sku)} — ${esc(p.name)}</option>`).join('');
            const sortedCusts = [...custs.customers.data].sort((a, b) =>
                a.name === 'Pelanggan Umum' ? -1 : (b.name === 'Pelanggan Umum' ? 1 : 0)
            );
            const custOpts = sortedCusts.map((c) => `<option value="${esc(c.id)}">${esc(c.name)} (${esc(c.customer_type)})</option>`).join('') || '<option value="">Pelanggan Umum (Otomatis)</option>';

            el.innerHTML = `
                <div class="grid-2">
                    <div class="card">
                        <h3>Lokasi / Gudang (${esc(locs.locations.length)})</h3>
                        ${can('master.manage') ? `
                        <form id="form-location" style="margin-bottom:12px;">
                            <div class="form-row">
                                <div><label>Kode</label><input name="code" placeholder="LOC-002" required></div>
                                <div><label>Nama</label><input name="name" placeholder="Cabang Bekasi" required></div>
                                <div><label>Alamat</label><input name="address" placeholder="Alamat"></div>
                            </div>
                            <button class="btn btn-primary btn-sm" type="submit">Tambah Lokasi</button>
                        </form>` : ''}
                        ${tableHtml(['Kode', 'Nama', 'Alamat'], locs.locations.map((l) => `<tr><td>${esc(l.code)}</td><td>${esc(l.name)}</td><td>${esc(l.address || '-')}</td></tr>`))}
                    </div>

                    <div class="card">
                        <h3>Kategori (${esc(cats.categories.length)})</h3>
                        ${can('master.manage') ? `
                        <form id="form-category" style="margin-bottom:12px;">
                            <div class="form-row">
                                <div><label>Nama Kategori</label><input name="name" placeholder="Sembako" required></div>
                                <div><label>Deskripsi</label><input name="description" placeholder="Opsional"></div>
                            </div>
                            <button class="btn btn-primary btn-sm" type="submit">Tambah Kategori</button>
                        </form>` : ''}
                        ${tableHtml(['Nama', 'Deskripsi', 'Aksi'], cats.categories.map((c) => `
                            <tr>
                                <td>${esc(c.name)}</td><td>${esc(c.description || '-')}</td>
                                <td>${can('master.manage') ? `<button class="btn btn-danger btn-sm" data-del-cat="${esc(c.id)}">Hapus</button>` : '-'}</td>
                            </tr>
                        `))}
                    </div>
                </div>

                <div class="card">
                    <h3>Produk (${esc(prods.data.length)})</h3>
                    ${can('master.manage') ? `
                    <form id="form-product" style="margin-bottom:14px;">
                        <div class="form-row">
                            <div><label>Kategori</label><select name="category_id" required>${catOpts}</select></div>
                            <div><label>SKU</label><input name="sku" placeholder="SKU-001" required></div>
                            <div><label>Barcode</label><input name="barcode" placeholder="Opsional"></div>
                            <div><label>Nama Produk</label><input name="name" placeholder="Beras 5kg" required></div>
                            <div><label>Satuan</label><input name="unit" placeholder="pcs/kg/dus" required></div>
                            <div><label>Harga Beli Awal</label><input name="last_purchase_price" type="number" step="0.01" min="0" value="0"></div>
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit">Tambah Produk</button>
                    </form>` : ''}
                    ${tableHtml(['SKU', 'Nama', 'Kategori', 'Satuan', 'Harga Beli Terakhir', 'Status', 'Aksi'], prods.data.map((p) => `
                        <tr>
                            <td>${esc(p.sku)}</td><td>${esc(p.name)}</td><td>${esc(p.category?.name || '-')}</td>
                            <td>${esc(p.unit)}</td><td>${esc(rp(p.last_purchase_price))}</td>
                            <td><span class="badge ${p.is_active ? 'badge-ok' : 'badge-err'}">${p.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
                            <td>${can('master.manage') ? `<button class="btn btn-danger btn-sm" data-del-prod="${esc(p.id)}">Hapus</button>` : '-'}</td>
                        </tr>
                    `))}
                </div>

                <div class="card">
                    <h3>Harga Jual Bertingkat & Promo (${esc(prices.data.length)})</h3>
                    ${can('master.manage') ? `
                    <form id="form-price" style="margin-bottom:14px;">
                        <div class="form-row">
                            <div><label>Produk</label><select name="product_id" required>${prodOpts}</select></div>
                            <div><label>Tipe Pelanggan</label><select name="customer_type"><option value="umum">umum</option><option value="member">member</option><option value="grosir">grosir</option></select></div>
                            <div><label>Harga Jual</label><input name="selling_price" type="number" step="0.01" min="0" required></div>
                            <div><label>Margin %</label><input name="margin_percent" type="number" step="0.01" min="0" placeholder="Opsional"></div>
                            <div><label>Berlaku Dari</label><input name="valid_from" type="date" value="${today()}" required></div>
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit">Simpan Harga Jual</button>
                    </form>` : ''}
                    ${tableHtml(['Produk', 'Tipe', 'Harga Jual', 'Berlaku', 'Approval', 'Aksi'], prices.data.map((p) => `
                        <tr>
                            <td>${esc(p.product?.name || '-')}</td><td>${esc(p.customer_type)}</td><td>${esc(rp(p.selling_price))}</td>
                            <td>${esc(p.valid_from?.slice(0,10))}</td>
                            <td><span class="badge ${p.approved_by ? 'badge-ok' : 'badge-warn'}">${p.approved_by ? 'Approved' : 'Pending'}</span></td>
                            <td>${(!p.approved_by && can('reports.view')) ? `<button class="btn btn-navy btn-sm" data-approve-price="${esc(p.id)}">Approve</button>` : '-'}</td>
                        </tr>
                    `))}
                </div>

                <div class="grid-2">
                    <div class="card">
                        <h3>Pemasok (${esc(sups.suppliers.data.length)})</h3>
                        ${can('master.manage') ? `
                        <form id="form-supplier" style="margin-bottom:12px;">
                            <div class="form-row">
                                <div><label>Nama</label><input name="name" required></div>
                                <div><label>Telepon</label><input name="phone" required></div>
                                <div><label>Email</label><input name="email" type="email" placeholder="Opsional"></div>
                                <div><label>Alamat</label><input name="address" required></div>
                            </div>
                            <button class="btn btn-primary btn-sm" type="submit">Tambah Pemasok</button>
                        </form>` : ''}
                        ${tableHtml(['Nama', 'Telepon', 'Alamat'], sups.suppliers.data.map((s) => `<tr><td>${esc(s.name)}</td><td>${esc(s.phone)}</td><td>${esc(s.address)}</td></tr>`))}
                    </div>

                    ${can('crm.view') ? `
                    <div class="card">
                        <h3>Pelanggan (${esc(custs.customers.data.length)})</h3>
                        ${can('crm.manage') ? `
                        <form id="form-customer" style="margin-bottom:12px;">
                            <div class="form-row">
                                <div><label>Nama</label><input name="name" required></div>
                                <div><label>Tipe</label><select name="customer_type"><option value="umum">umum</option><option value="member">member</option><option value="grosir">grosir</option></select></div>
                                <div><label>Tanggal Daftar</label><input name="registered_at" type="date" value="${today()}" required></div>
                            </div>
                            <button class="btn btn-primary btn-sm" type="submit">Tambah Pelanggan</button>
                        </form>
                        ${custs.customers.data.length ? `
                        <form id="form-branch" style="margin-bottom:12px;">
                            <div class="form-row">
                                <div><label>Pelanggan</label><select name="customer_id" required>${custOpts}</select></div>
                                <div><label>No. WA</label><input name="phone_wa" placeholder="0812..." required></div>
                                <div><label>Alamat</label><input name="address" required></div>
                            </div>
                            <button class="btn btn-outline btn-sm" type="submit">Tambah Cabang / No. WA</button>
                        </form>` : ''}` : ''}
                        ${tableHtml(['Nama', 'Tipe', 'No. WA', 'Terdaftar'], custs.customers.data.map((c) => `
                            <tr><td>${esc(c.name)}</td><td>${esc(c.customer_type)}</td><td>${esc(c.branches?.[0]?.phone_wa || '-')}</td><td>${esc(c.registered_at?.slice(0,10) || '-')}</td></tr>
                        `))}
                    </div>` : ''}
                </div>
            `;

            const bind = (id, handler) => {
                const f = document.getElementById(id);
                if (f) f.onsubmit = async (e) => {
                    e.preventDefault();
                    try { await handler(new FormData(f)); renderView(); }
                    catch (err) { toast(err.message, false); }
                };
            };

            bind('form-location', async (fd) => {
                await api('/locations', { method: 'POST', body: JSON.stringify(Object.fromEntries(fd)) });
                toast('Lokasi berhasil ditambahkan.');
            });
            bind('form-category', async (fd) => {
                await api('/categories', { method: 'POST', body: JSON.stringify(Object.fromEntries(fd)) });
                toast('Kategori berhasil ditambahkan.');
            });
            bind('form-product', async (fd) => {
                const p = Object.fromEntries(fd);
                if (!p.barcode) delete p.barcode;
                await api('/products', { method: 'POST', body: JSON.stringify(p) });
                toast('Produk berhasil ditambahkan.');
            });
            bind('form-price', async (fd) => {
                const p = Object.fromEntries(fd);
                if (!p.margin_percent) delete p.margin_percent;
                await api('/product-prices', { method: 'POST', body: JSON.stringify(p) });
                toast('Harga jual berhasil disimpan.');
            });
            bind('form-supplier', async (fd) => {
                const p = Object.fromEntries(fd);
                if (!p.email) delete p.email;
                await api('/suppliers', { method: 'POST', body: JSON.stringify(p) });
                toast('Pemasok berhasil ditambahkan.');
            });
            bind('form-customer', async (fd) => {
                await api('/customers', { method: 'POST', body: JSON.stringify(Object.fromEntries(fd)) });
                toast('Pelanggan berhasil ditambahkan.');
            });
            bind('form-branch', async (fd) => {
                const cid = fd.get('customer_id');
                await api(`/customers/${cid}/branches`, { method: 'POST', body: JSON.stringify({ address: fd.get('address'), phone_wa: fd.get('phone_wa') }) });
                toast('Cabang / No. WA berhasil ditambahkan.');
            });

            el.querySelectorAll('[data-del-cat]').forEach((b) => b.onclick = async () => {
                try { await api(`/categories/${b.dataset.delCat}`, { method: 'DELETE' }); toast('Kategori dihapus.'); renderView(); }
                catch (err) { toast(err.message, false); }
            });
            el.querySelectorAll('[data-del-prod]').forEach((b) => b.onclick = async () => {
                try { await api(`/products/${b.dataset.delProd}`, { method: 'DELETE' }); toast('Produk dihapus.'); renderView(); }
                catch (err) { toast(err.message, false); }
            });
            el.querySelectorAll('[data-approve-price]').forEach((b) => b.onclick = async () => {
                try { await api(`/product-prices/${b.dataset.approvePrice}/approve`, { method: 'POST' }); toast('Harga jual disetujui.'); renderView(); }
                catch (err) { toast(err.message, false); }
            });
        },

        async purchasing(el) {
            const [pos, sups, locs, prods] = await Promise.all([
                api('/purchase-orders'),
                api('/suppliers'),
                api('/locations'),
                api('/products'),
            ]);
            const supOpts = sups.suppliers.data.map((s) => `<option value="${esc(s.id)}">${esc(s.name)}</option>`).join('');
            const locOpts = locs.locations.map((l) => `<option value="${esc(l.id)}">${esc(l.name)}</option>`).join('');
            const prodOpts = prods.data.map((p) => `<option value="${esc(p.id)}">${esc(p.sku)} — ${esc(p.name)}</option>`).join('');
            const openItems = pos.data
                .filter((po) => ['ordered', 'partial'].includes(po.status))
                .flatMap((po) => (po.items || [])
                    .filter((it) => it.qty_received < it.qty_ordered)
                    .map((it) => `<option value="${esc(it.id)}">${esc(po.po_number)} — ${esc(it.product?.name)} (Sisa: ${it.qty_ordered - it.qty_received})</option>`));

            el.innerHTML = `
                <div class="grid-2">
                    ${can('purchasing.create') ? `
                    <div class="card">
                        <h3>Buat Purchase Order (PO) Baru</h3>
                        <form id="form-po">
                            <div class="form-row">
                                <div><label>Pemasok</label><select name="supplier_id" required>${supOpts}</select></div>
                                <div><label>Lokasi Tujuan</label><select name="location_id" required>${locOpts}</select></div>
                                <div><label>Tanggal Order</label><input name="order_date" type="date" value="${today()}" required></div>
                            </div>
                            <div class="form-row">
                                <div><label>Produk</label><select name="product_id" required>${prodOpts}</select></div>
                                <div><label>Qty Pesan</label><input name="qty_ordered" type="number" min="1" value="10" required></div>
                                <div><label>Harga Beli / Unit</label><input name="unit_cost" type="number" step="0.01" min="0" required></div>
                            </div>
                            <button class="btn btn-primary btn-sm" type="submit">Buat PO</button>
                        </form>
                    </div>` : ''}

                    ${can('inventory.receive') ? `
                    <div class="card">
                        <h3>Catat Penerimaan Barang (GRN)</h3>
                        ${openItems.length ? `
                        <form id="form-grn">
                            <label>Item PO</label>
                            <select name="purchase_order_item_id" required>${openItems.join('')}</select>
                            <div class="form-row">
                                <div><label>Qty Diterima</label><input name="qty_received" type="number" min="1" required></div>
                                <div><label>Tanggal Kirim</label><input name="delivery_date" type="date" value="${today()}" required></div>
                            </div>
                            <label>Catatan</label>
                            <input name="notes" placeholder="Opsional">
                            <button class="btn btn-navy btn-sm" type="submit">Terima Barang</button>
                        </form>` : '<p class="muted">Tidak ada PO berstatus ordered/partial yang menunggu penerimaan.</p>'}
                    </div>` : ''}
                </div>

                <div class="card">
                    <h3>Daftar Purchase Order (PO)</h3>
                    ${tableHtml(['No. PO', 'Tanggal', 'Pemasok', 'Lokasi', 'Total', 'Status', 'Aksi'], pos.data.map((po) => `
                        <tr>
                            <td>${esc(po.po_number)}</td><td>${esc(po.order_date?.slice(0,10))}</td>
                            <td>${esc(po.supplier?.name || '-')}</td><td>${esc(po.location?.name || '-')}</td>
                            <td>${esc(rp(po.total_amount))}</td>
                            <td><span class="badge ${po.status === 'completed' ? 'badge-ok' : 'badge-warn'}">${esc(po.status)}</span></td>
                            <td>${(po.status === 'pending_approval' && can('purchasing.approve')) ? `<button class="btn btn-primary btn-sm" data-approve-po="${esc(po.id)}">Approve</button>` : '-'}</td>
                        </tr>
                    `))}
                </div>
            `;

            const formPo = document.getElementById('form-po');
            if (formPo) formPo.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(formPo);
                try {
                    await api('/purchase-orders', {
                        method: 'POST',
                        body: JSON.stringify({
                            supplier_id: Number(fd.get('supplier_id')),
                            location_id: Number(fd.get('location_id')),
                            order_date: fd.get('order_date'),
                            items: [{
                                product_id: Number(fd.get('product_id')),
                                qty_ordered: Number(fd.get('qty_ordered')),
                                unit_cost: Number(fd.get('unit_cost')),
                            }],
                        }),
                    });
                    toast('PO berhasil dibuat.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            };

            const formGrn = document.getElementById('form-grn');
            if (formGrn) formGrn.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(formGrn);
                try {
                    await api('/goods-receipts', {
                        method: 'POST',
                        body: JSON.stringify({
                            purchase_order_item_id: Number(fd.get('purchase_order_item_id')),
                            qty_received: Number(fd.get('qty_received')),
                            delivery_date: fd.get('delivery_date'),
                            notes: fd.get('notes') || null,
                        }),
                    });
                    toast('Penerimaan barang berhasil dicatat & stok diperbarui.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            };

            el.querySelectorAll('[data-approve-po]').forEach((btn) => {
                btn.onclick = async () => {
                    try {
                        await api(`/purchase-orders/${btn.dataset.approvePo}/approve`, { method: 'POST' });
                        toast('PO berhasil disetujui.');
                        renderView();
                    } catch (e) { toast(e.message, false); }
                };
            });
        },

        async inventory(el) {
            const [stocks, moves, locs, prods] = await Promise.all([
                api('/stocks'),
                api('/stock-movements'),
                api('/locations'),
                api('/products'),
            ]);
            const locOpts = locs.locations.map((l) => `<option value="${esc(l.id)}">${esc(l.name)}</option>`).join('');
            const prodOpts = prods.data.map((p) => `<option value="${esc(p.id)}">${esc(p.sku)} — ${esc(p.name)}</option>`).join('');

            el.innerHTML = `
                ${can('inventory.adjust') ? `
                <div class="card">
                    <h3>Penyesuaian Stok / Retur</h3>
                    <form id="form-adjust">
                        <div class="form-row">
                            <div><label>Lokasi</label><select name="location_id" required>${locOpts}</select></div>
                            <div><label>Produk</label><select name="product_id" required>${prodOpts}</select></div>
                            <div><label>Tipe</label><select name="type"><option value="adjustment">adjustment</option><option value="return">return</option></select></div>
                            <div><label>Qty (+/-)</label><input name="qty_delta" type="number" required placeholder="Contoh: 10 atau -2"></div>
                            <div><label>No. Referensi</label><input name="reference_no" placeholder="OPNAME-001" required></div>
                            <div><label>Catatan</label><input name="notes" placeholder="Alasan penyesuaian" required></div>
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit">Simpan Penyesuaian</button>
                    </form>
                </div>` : ''}

                <div class="card">
                    <h3>Saldo Stok Terkini</h3>
                    ${tableHtml(['SKU', 'Produk', 'Lokasi', 'Stok', 'Min. Stok', 'Status'], stocks.data.map((s) => `
                        <tr>
                            <td>${esc(s.product?.sku)}</td><td>${esc(s.product?.name)}</td><td>${esc(s.location?.name)}</td>
                            <td>${esc(s.quantity)}</td>
                            <td>
                                ${can('inventory.adjust') ? `
                                <form class="inline-form" data-min-stock="${esc(s.id)}">
                                    <input type="number" name="min_stock" min="0" value="${esc(s.min_stock)}">
                                    <button class="btn btn-outline btn-sm" type="submit">Simpan</button>
                                </form>` : esc(s.min_stock)}
                            </td>
                            <td><span class="badge ${s.availability_status === 'Aman' ? 'badge-ok' : 'badge-warn'}">${esc(s.availability_status)}</span></td>
                        </tr>
                    `))}
                </div>
                <div class="card">
                    <h3>Kartu Stok (Mutasi Terbaru)</h3>
                    ${tableHtml(['Referensi', 'Produk', 'Lokasi', 'Tipe', 'Qty', 'Saldo Akhir', 'Catatan'], moves.data.map((m) => `
                        <tr>
                            <td>${esc(m.reference_no)}</td><td>${esc(m.product?.name)}</td><td>${esc(m.location?.name)}</td>
                            <td>${esc(m.type)}</td><td>${esc(m.qty)}</td><td>${esc(m.balance_after)}</td><td>${esc(m.notes || '-')}</td>
                        </tr>
                    `))}
                </div>
            `;

            const formAdj = document.getElementById('form-adjust');
            if (formAdj) formAdj.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(formAdj);
                try {
                    await api('/stocks/adjust', {
                        method: 'POST',
                        body: JSON.stringify({
                            location_id: Number(fd.get('location_id')),
                            product_id: Number(fd.get('product_id')),
                            type: fd.get('type'),
                            qty_delta: Number(fd.get('qty_delta')),
                            reference_no: fd.get('reference_no'),
                            notes: fd.get('notes'),
                        }),
                    });
                    toast('Stok berhasil disesuaikan.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            };

            el.querySelectorAll('[data-min-stock]').forEach((f) => f.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(f);
                try {
                    await api(`/stocks/${f.dataset.minStock}/min-stock`, {
                        method: 'PUT',
                        body: JSON.stringify({ min_stock: Number(fd.get('min_stock')) }),
                    });
                    toast('Batas min_stock diperbarui.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            });
        },

        async sales(el) {
            const [orders, invoices, custs, locs, prods] = await Promise.all([
                api('/sales-orders'),
                api('/invoices'),
                can('crm.view') ? api('/customers') : Promise.resolve({ customers: { data: [] } }),
                api('/locations'),
                api('/products'),
            ]);
            const sortedCusts = [...custs.customers.data].sort((a, b) =>
                a.name === 'Pelanggan Umum' ? -1 : (b.name === 'Pelanggan Umum' ? 1 : 0)
            );
            const custOpts = sortedCusts.map((c) => `<option value="${esc(c.id)}">${esc(c.name)} (${esc(c.customer_type)})</option>`).join('') || '<option value="">Pelanggan Umum (Otomatis)</option>';
            const locOpts = locs.locations.map((l) => `<option value="${esc(l.id)}">${esc(l.name)}</option>`).join('');
            const prodOpts = prods.data.map((p) => `<option value="${esc(p.id)}">${esc(p.sku)} — ${esc(p.name)}</option>`).join('');

            el.innerHTML = `
                ${can('sales.create') ? `
                <div class="card">
                    <h3>Transaksi Kasir Baru</h3>
                    <form id="form-sale">
                        <div class="form-row">
                            <div><label>Pelanggan (Default: Umum)</label><select name="customer_id">${custOpts}</select></div>
                            <div><label>Lokasi</label><select name="location_id" required>${locOpts}</select></div>
                            <div><label>Produk</label><select name="product_id" required>${prodOpts}</select></div>
                            <div><label>Qty</label><input name="qty" type="number" min="1" value="1" required></div>
                            <div><label>Diskon %</label><input name="discount_percent" type="number" step="0.01" min="0" max="100" value="0"></div>
                            <div><label>Pajak (Rp)</label><input name="tax_amount" type="number" step="0.01" min="0" value="0"></div>
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit">Simpan Transaksi & Terbitkan Invoice</button>
                    </form>
                    ${can('crm.manage') ? `
                    <details style="margin-top:12px;">
                        <summary style="cursor:pointer;font-size:13px;font-weight:600;color:var(--navy);">+ Daftarkan Pelanggan / Member Baru (Opsional)</summary>
                        <form id="form-quick-cust" style="margin-top:10px;">
                            <div class="form-row">
                                <div><label>Nama</label><input name="name" required></div>
                                <div><label>Tipe</label><select name="customer_type"><option value="member">member</option><option value="grosir">grosir</option><option value="umum">umum</option></select></div>
                                <div><label>No. WhatsApp</label><input name="phone_wa" placeholder="0812..." required></div>
                                <div><label>Alamat</label><input name="address" placeholder="Opsional"></div>
                            </div>
                            <button class="btn btn-outline btn-sm" type="submit">Simpan Pelanggan</button>
                        </form>
                    </details>` : ''}
                </div>` : ''}

                <div class="card">
                    <h3>Transaksi Penjualan (Sales Orders)</h3>
                    ${tableHtml(['No. Order', 'Tanggal', 'Pelanggan', 'Kasir', 'Total', 'Status Invoice'], orders.data.map((o) => `
                        <tr>
                            <td>${esc(o.order_number)}</td><td>${esc(o.order_date?.slice(0,16).replace('T',' '))}</td>
                            <td>${esc(o.customer?.name || '-')}</td><td>${esc(o.user?.name || '-')}</td>
                            <td>${esc(rp(o.invoice?.total_amount || 0))}</td>
                            <td><span class="badge ${o.invoice?.payment_status === 'paid' ? 'badge-ok' : 'badge-warn'}">${esc(o.invoice?.payment_status || '-')}</span></td>
                        </tr>
                    `))}
                </div>

                <div class="card">
                    <h3>Daftar Invoice & Pembayaran</h3>
                    ${tableHtml(['No. Invoice', 'Pelanggan', 'Total', 'Status', 'Catat Pembayaran'], invoices.data.map((i) => `
                        <tr>
                            <td>${esc(i.invoice_number)}</td><td>${esc(i.customer?.name || '-')}</td>
                            <td>${esc(rp(i.total_amount))}</td>
                            <td><span class="badge ${i.payment_status === 'paid' ? 'badge-ok' : 'badge-warn'}">${esc(i.payment_status)}</span></td>
                            <td>
                                ${(i.payment_status === 'unpaid' && can('invoices.create')) ? `
                                <form class="inline-form" data-pay-inv="${esc(i.id)}">
                                    <select name="payment_method"><option value="cash">cash</option><option value="qris">qris</option><option value="transfer">transfer</option><option value="debit">debit</option></select>
                                    <input type="number" name="amount_paid" step="0.01" min="0.01" value="${esc(i.total_amount)}" required>
                                    <button class="btn btn-navy btn-sm" type="submit">Bayar</button>
                                </form>` : 'Lunas'}
                            </td>
                        </tr>
                    `))}
                </div>
            `;

            const formSale = document.getElementById('form-sale');
            if (formSale) formSale.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(formSale);
                try {
                    await api('/sales-orders', {
                        method: 'POST',
                        body: JSON.stringify({
                            customer_id: fd.get('customer_id') ? Number(fd.get('customer_id')) : null,
                            location_id: Number(fd.get('location_id')),
                            tax_amount: Number(fd.get('tax_amount') || 0),
                            items: [{
                                product_id: Number(fd.get('product_id')),
                                qty: Number(fd.get('qty')),
                                discount_percent: Number(fd.get('discount_percent') || 0),
                            }],
                        }),
                    });
                    toast('Transaksi berhasil disimpan & invoice diterbitkan.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            };

            const formQuickCust = document.getElementById('form-quick-cust');
            if (formQuickCust) formQuickCust.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(formQuickCust);
                try {
                    const res = await api('/customers', {
                        method: 'POST',
                        body: JSON.stringify({
                            name: fd.get('name'),
                            customer_type: fd.get('customer_type'),
                            registered_at: today(),
                        }),
                    });
                    await api(`/customers/${res.customer.id}/branches`, {
                        method: 'POST',
                        body: JSON.stringify({
                            phone_wa: fd.get('phone_wa'),
                            address: fd.get('address') || '-',
                        }),
                    });
                    toast('Pelanggan baru berhasil didaftarkan.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            };

            el.querySelectorAll('[data-pay-inv]').forEach((f) => f.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(f);
                try {
                    const res = await api(`/invoices/${f.dataset.payInv}/payments`, {
                        method: 'POST',
                        body: JSON.stringify({
                            payment_method: fd.get('payment_method'),
                            amount_paid: Number(fd.get('amount_paid')),
                        }),
                    });
                    const chg = Number(res.payment?.change_amount || 0);
                    toast('Pembayaran berhasil.' + (chg > 0 ? ` Kembalian: ${rp(chg)}` : ''));
                    renderView();
                } catch (err) { toast(err.message, false); }
            });
        },

        async crm(el) {
            const [reviews, orders] = await Promise.all([
                api('/product-reviews'),
                can('sales.view') ? api('/sales-orders') : Promise.resolve({ data: [] }),
            ]);
            const soItems = orders.data.flatMap((o) => (o.items || []).map((it) =>
                `<option value="${esc(it.id)}">${esc(o.order_number)} — ${esc(o.customer?.name)} — ${esc(it.product?.name)}</option>`
            ));

            el.innerHTML = `
                ${can('crm.manage') ? `
                <div class="card">
                    <h3>Catat Ulasan / Keluhan Produk</h3>
                    ${soItems.length ? `
                    <form id="form-review">
                        <div class="form-row">
                            <div><label>Item Pembelian</label><select name="sales_order_item_id" required>${soItems.join('')}</select></div>
                            <div><label>Rating (1–5)</label><select name="rating"><option value="5">5</option><option value="4">4</option><option value="3">3</option><option value="2">2</option><option value="1">1</option></select></div>
                            <div><label>Kategori</label><select name="feedback_category"><option value="kualitas">kualitas</option><option value="harga">harga</option><option value="kemasan">kemasan</option><option value="pelayanan">pelayanan</option></select></div>
                            <div><label>Ulasan / Tindak Lanjut</label><input name="review_text" placeholder="Opsional"></div>
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit">Simpan Ulasan</button>
                    </form>` : '<p class="muted">Belum ada transaksi penjualan untuk diulas.</p>'}
                </div>` : ''}

                <div class="card">
                    <h3>Ulasan & Umpan Balik Produk</h3>
                    ${tableHtml(['Produk', 'Pelanggan', 'Rating', 'Kategori', 'Ulasan', 'Status', 'Aksi'], reviews.data.map((r) => `
                        <tr>
                            <td>${esc(r.product?.name || '-')}</td><td>${esc(r.customer?.name || '-')}</td>
                            <td>${esc(r.rating)}/5</td><td>${esc(r.feedback_category)}</td><td>${esc(r.review_text || '-')}</td>
                            <td><span class="badge ${r.is_visible ? 'badge-ok' : 'badge-err'}">${r.is_visible ? 'Tampil' : 'Disembunyikan'}</span></td>
                            <td>${can('crm.manage') ? `<button class="btn btn-outline btn-sm" data-toggle-rev="${esc(r.id)}">${r.is_visible ? 'Sembunyikan' : 'Tampilkan'}</button>` : '-'}</td>
                        </tr>
                    `))}
                </div>
            `;

            const formRev = document.getElementById('form-review');
            if (formRev) formRev.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(formRev);
                try {
                    await api('/product-reviews', {
                        method: 'POST',
                        body: JSON.stringify({
                            sales_order_item_id: Number(fd.get('sales_order_item_id')),
                            rating: Number(fd.get('rating')),
                            feedback_category: fd.get('feedback_category'),
                            review_text: fd.get('review_text') || null,
                        }),
                    });
                    toast('Ulasan produk berhasil disimpan.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            };

            el.querySelectorAll('[data-toggle-rev]').forEach((b) => b.onclick = async () => {
                try { await api(`/product-reviews/${b.dataset.toggleRev}/visibility`, { method: 'PATCH' }); toast('Visibilitas ulasan diperbarui.'); renderView(); }
                catch (err) { toast(err.message, false); }
            });
        },

        async reports(el) {
            const [margin, poRep, custRep, revRep] = await Promise.all([
                api('/reports/sales-margin'),
                api('/reports/purchasing'),
                api('/reports/customers-prices'),
                api('/reports/reviews'),
            ]);
            el.innerHTML = `
                <div class="kpi-grid">
                    <div class="kpi-card"><div class="kpi-label">Omzet Penjualan</div><div class="kpi-val">${esc(rp(margin.summary.total_revenue))}</div></div>
                    <div class="kpi-card"><div class="kpi-label">Estimasi HPP</div><div class="kpi-val">${esc(rp(margin.summary.estimated_cogs))}</div></div>
                    <div class="kpi-card"><div class="kpi-label">Estimasi Margin Kotor</div><div class="kpi-val">${esc(rp(margin.summary.estimated_gross_margin))}</div></div>
                    <div class="kpi-card"><div class="kpi-label">Total Nilai PO</div><div class="kpi-val">${esc(rp(poRep.summary.total_value))}</div></div>
                    <div class="kpi-card"><div class="kpi-label">Rata-rata Rating</div><div class="kpi-val">${esc(revRep.summary.average_rating)} / 5</div></div>
                </div>
                <div class="card">
                    <h3>Laporan Pelanggan & Akumulasi Belanja</h3>
                    ${tableHtml(['Nama', 'Tipe', 'No. WA', 'Jml Transaksi', 'Total Belanja'], custRep.customers.map((c) => `
                        <tr><td>${esc(c.name)}</td><td>${esc(c.customer_type)}</td><td>${esc(c.phone_wa || '-')}</td><td>${esc(c.transaction_count)}</td><td>${esc(rp(c.total_spent))}</td></tr>
                    `))}
                </div>
                <div class="card">
                    <h3>Rekap Pembelian & Penerimaan (SCM)</h3>
                    ${tableHtml(['No. PO', 'Pemasok', 'Status', 'Dipesan', 'Diterima', 'Total'], poRep.orders.map((o) => `
                        <tr><td>${esc(o.po_number)}</td><td>${esc(o.supplier || '-')}</td><td>${esc(o.status)}</td><td>${esc(o.qty_ordered)}</td><td>${esc(o.qty_received)}</td><td>${esc(rp(o.total_amount))}</td></tr>
                    `))}
                </div>
            `;
        },

        async users(el) {
            const [usersData, rolesData, locsData, logsData] = await Promise.all([
                api('/users'),
                can('roles.view') ? api('/roles') : Promise.resolve({ roles: [], permissions: [] }),
                api('/locations'),
                api('/activity-logs'),
            ]);
            const roleOpts = rolesData.roles.map((r) => `<option value="${esc(r.id)}">${esc(r.name)}</option>`).join('');
            const locOpts = `<option value="">- Tanpa Lokasi -</option>` + locsData.locations.map((l) => `<option value="${esc(l.id)}">${esc(l.name)}</option>`).join('');

            el.innerHTML = `
                ${can('users.create') ? `
                <div class="card">
                    <h3>Tambah User Baru</h3>
                    <form id="form-user">
                        <div class="form-row">
                            <div><label>Nama</label><input name="name" required></div>
                            <div><label>Email</label><input name="email" type="email" required></div>
                            <div><label>Password (min 8, huruf besar/kecil/angka)</label><input name="password" type="password" placeholder="Password123" required></div>
                            <div><label>Role</label><select name="role_id" required>${roleOpts}</select></div>
                            <div><label>Lokasi</label><select name="location_id">${locOpts}</select></div>
                        </div>
                        <button class="btn btn-primary btn-sm" type="submit">Buat User</button>
                    </form>
                </div>` : ''}

                <div class="card">
                    <h3>Manajemen Pengguna</h3>
                    ${tableHtml(['Nama', 'Email', 'Role', 'Lokasi', 'Status', 'Aksi'], usersData.users.map((u) => `
                        <tr>
                            <td>${esc(u.name)}</td><td>${esc(u.email)}</td><td>${esc(u.role?.name || '-')}</td>
                            <td>${esc(u.location?.name || '-')}</td>
                            <td><span class="badge ${u.is_blocked ? 'badge-err' : 'badge-ok'}">${u.is_blocked ? 'Diblokir' : 'Aktif'}</span></td>
                            <td>${(can('users.update') && u.id !== state.user.id)
                                ? `<button class="btn ${u.is_blocked ? 'btn-navy' : 'btn-danger'} btn-sm" data-block-user="${esc(u.id)}" data-block-val="${u.is_blocked ? '0' : '1'}">${u.is_blocked ? 'Aktifkan' : 'Blokir'}</button>`
                                : '-'}</td>
                        </tr>
                    `))}
                </div>

                ${can('roles.manage') ? `
                <div class="card">
                    <h3>Manajemen Role & Permissions</h3>
                    ${rolesData.roles.map((r) => {
                        const isLocked = r.name === 'admin_sistem';
                        const activeIds = new Set((r.permissions || []).map((p) => p.id));
                        return `
                        <form class="role-box" data-role-form="${esc(r.id)}">
                            <div class="role-box-head">
                                <div><strong>${esc(r.name)}</strong> <span class="muted">— ${esc(r.description || '')}</span></div>
                                ${isLocked ? '<span class="badge badge-ok">Full Access (Terkunci)</span>' : '<button class="btn btn-primary btn-sm" type="submit">Simpan Izin</button>'}
                            </div>
                            <div class="perm-grid">
                                ${rolesData.permissions.map((p) => `
                                    <label class="perm-item">
                                        <input type="checkbox" name="permission_ids" value="${esc(p.id)}" ${activeIds.has(p.id) ? 'checked' : ''} ${isLocked ? 'disabled' : ''}>
                                        <span>${esc(p.name)}</span>
                                    </label>
                                `).join('')}
                            </div>
                        </form>`;
                    }).join('')}
                </div>` : ''}

                <div class="card">
                    <h3>Audit Trail (Activity Logs)</h3>
                    ${tableHtml(['Waktu', 'User', 'Modul', 'Aksi', 'Deskripsi'], logsData.data.map((l) => `
                        <tr>
                            <td>${esc(l.created_at?.slice(0,19).replace('T',' '))}</td><td>${esc(l.user?.name || '-')}</td>
                            <td>${esc(l.module)}</td><td>${esc(l.action)}</td><td>${esc(l.description)}</td>
                        </tr>
                    `))}
                </div>
            `;

            const formUser = document.getElementById('form-user');
            if (formUser) formUser.onsubmit = async (e) => {
                e.preventDefault();
                const fd = new FormData(formUser);
                const payload = {
                    name: fd.get('name'),
                    email: fd.get('email'),
                    password: fd.get('password'),
                    role_id: Number(fd.get('role_id')),
                    location_id: fd.get('location_id') ? Number(fd.get('location_id')) : null,
                };
                try {
                    await api('/users', { method: 'POST', body: JSON.stringify(payload) });
                    toast('User berhasil dibuat.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            };

            el.querySelectorAll('[data-block-user]').forEach((b) => b.onclick = async () => {
                const isBlocked = b.dataset.blockVal === '1';
                try {
                    await api(`/users/${b.dataset.blockUser}`, {
                        method: 'PUT',
                        body: JSON.stringify({ is_blocked: isBlocked }),
                    });
                    toast(isBlocked ? 'User berhasil diblokir.' : 'User berhasil diaktifkan.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            });

            el.querySelectorAll('[data-role-form]').forEach((f) => f.onsubmit = async (e) => {
                e.preventDefault();
                const ids = [...f.querySelectorAll('input[name="permission_ids"]:checked')].map((i) => Number(i.value));
                try {
                    await api(`/roles/${f.dataset.roleForm}/permissions`, {
                        method: 'PUT',
                        body: JSON.stringify({ permission_ids: ids }),
                    });
                    toast('Permissions role berhasil diperbarui.');
                    renderView();
                } catch (err) { toast(err.message, false); }
            });
        },
    };

    async function renderView() {
        const container = document.getElementById('view-container');
        const current = navItems.find((i) => i.id === state.activeView);
        document.getElementById('page-title').textContent = current ? current.label : 'GloryMart ERP';
        container.innerHTML = '<p class="muted">Memuat data...</p>';
        try {
            await viewRenderers[state.activeView](container);
        } catch (err) {
            container.innerHTML = `<div class="alert alert-err">${esc(err.message)}</div>`;
        }
    }

    async function bootstrapSession() {
        try {
            const data = await api('/auth/me');
            state.user = data.user;
            state.permissions = new Set((data.user.role?.permissions || []).map((p) => p.name));
            document.getElementById('user-name').textContent = data.user.name;
            document.getElementById('user-role').textContent = data.user.role?.name || '-';
            document.getElementById('login-screen').classList.add('hidden');
            document.getElementById('app-shell').classList.remove('hidden');
            renderSidebar();
            await renderView();
        } catch {
            logoutLocal();
        }
    }

    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const errEl = document.getElementById('login-error');
        errEl.classList.add('hidden');
        try {
            const data = await api('/auth/login', {
                method: 'POST',
                body: JSON.stringify({
                    email: document.getElementById('login-email').value,
                    password: document.getElementById('login-password').value,
                }),
            });
            state.token = data.token;
            localStorage.setItem('gm_token', data.token);
            await bootstrapSession();
        } catch (err) {
            errEl.textContent = err.message;
            errEl.classList.remove('hidden');
        }
    });

    document.getElementById('logout-btn').addEventListener('click', async () => {
        try { await api('/auth/logout', { method: 'POST' }); } catch {}
        logoutLocal();
    });

    document.getElementById('refresh-btn').addEventListener('click', renderView);

    if (state.token) {
        bootstrapSession();
    }
})();
</script>
</body>
</html>
