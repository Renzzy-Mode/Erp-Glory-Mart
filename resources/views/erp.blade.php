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
        label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
        input, select, textarea { width: 100%; padding: 9px 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px; margin-bottom: 14px; background: #fff; }
        input:focus, select:focus, textarea:focus { outline: 2px solid rgba(217,119,6,.35); border-color: var(--amber); }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; border: none; border-radius: 8px; padding: 9px 16px; font-size: 14px; font-weight: 600; cursor: pointer; transition: .15s; }
        .btn-primary { background: var(--amber); color: #fff; }
        .btn-primary:hover { background: var(--amber-hover); }
        .btn-navy { background: var(--navy); color: #fff; }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--text); }
        .btn-sm { padding: 6px 10px; font-size: 12px; }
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
        .card h3 { font-size: 15px; color: var(--navy); }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid var(--border); white-space: nowrap; }
        th { background: #F1F5F9; color: var(--muted); font-weight: 600; font-size: 12px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 99px; font-size: 11px; font-weight: 600; }
        .badge-ok { background: var(--ok-bg); color: var(--ok); }
        .badge-warn { background: var(--warn-bg); color: var(--warn); }
        .badge-err { background: var(--err-bg); color: var(--err); }
        .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; }
        .tabs { display: flex; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
        .tabs button.active { background: var(--navy); color: #fff; border-color: var(--navy); }
        .muted { color: var(--muted); font-size: 13px; }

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

    const toast = (msg, ok = true) => {
        const el = document.getElementById('toast');
        el.textContent = msg;
        el.className = 'alert ' + (ok ? 'alert-ok' : 'alert-err');
        setTimeout(() => el.classList.add('hidden'), 3500);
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

    const can = (perm) => state.user?.role?.name === 'admin_sistem' || state.permissions.has(perm);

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
                <div class="card"><h3>Selamat Datang di GloryMart WebERP</h3><p class="muted" style="margin-top:6px;">Gunakan menu di samping untuk mengelola data master, pengadaan (SCM), inventaris, transaksi kasir, CRM, laporan resmi, dan audit log sesuai hak akses peran Anda.</p></div>
            `;
        },

        async master(el) {
            const [cats, prods, sups, custs] = await Promise.all([
                api('/categories'),
                api('/products'),
                api('/suppliers'),
                can('crm.view') ? api('/customers') : Promise.resolve({ customers: { data: [] } }),
            ]);
            el.innerHTML = `
                <div class="grid-2">
                    <div class="card">
                        <h3>Kategori (${esc(cats.categories.length)})</h3>
                        ${tableHtml(['Nama', 'Deskripsi'], cats.categories.map((c) => `<tr><td>${esc(c.name)}</td><td>${esc(c.description || '-')}</td></tr>`))}
                    </div>
                    <div class="card">
                        <h3>Pemasok (${esc(sups.suppliers.data.length)})</h3>
                        ${tableHtml(['Nama', 'Telepon', 'Alamat'], sups.suppliers.data.map((s) => `<tr><td>${esc(s.name)}</td><td>${esc(s.phone)}</td><td>${esc(s.address)}</td></tr>`))}
                    </div>
                </div>
                <div class="card">
                    <h3>Produk (${esc(prods.data.length)})</h3>
                    ${tableHtml(['SKU', 'Nama', 'Kategori', 'Satuan', 'Harga Beli Terakhir', 'Status'], prods.data.map((p) => `
                        <tr>
                            <td>${esc(p.sku)}</td><td>${esc(p.name)}</td><td>${esc(p.category?.name || '-')}</td>
                            <td>${esc(p.unit)}</td><td>${esc(rp(p.last_purchase_price))}</td>
                            <td><span class="badge ${p.is_active ? 'badge-ok' : 'badge-err'}">${p.is_active ? 'Aktif' : 'Nonaktif'}</span></td>
                        </tr>
                    `))}
                </div>
                ${can('crm.view') ? `
                <div class="card">
                    <h3>Pelanggan (${esc(custs.customers.data.length)})</h3>
                    ${tableHtml(['Nama', 'Tipe', 'No. WA', 'Terdaftar'], custs.customers.data.map((c) => `
                        <tr><td>${esc(c.name)}</td><td>${esc(c.customer_type)}</td><td>${esc(c.branches?.[0]?.phone_wa || '-')}</td><td>${esc(c.registered_at?.slice(0,10) || '-')}</td></tr>
                    `))}
                </div>` : ''}
            `;
        },

        async purchasing(el) {
            const pos = await api('/purchase-orders');
            el.innerHTML = `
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
            const [stocks, moves] = await Promise.all([api('/stocks'), api('/stock-movements')]);
            el.innerHTML = `
                <div class="card">
                    <h3>Saldo Stok Terkini</h3>
                    ${tableHtml(['SKU', 'Produk', 'Lokasi', 'Stok', 'Min. Stok', 'Status'], stocks.data.map((s) => `
                        <tr>
                            <td>${esc(s.product?.sku)}</td><td>${esc(s.product?.name)}</td><td>${esc(s.location?.name)}</td>
                            <td>${esc(s.quantity)}</td><td>${esc(s.min_stock)}</td>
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
        },

        async sales(el) {
            const [orders, invoices] = await Promise.all([api('/sales-orders'), api('/invoices')]);
            el.innerHTML = `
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
                    <h3>Daftar Invoice</h3>
                    ${tableHtml(['No. Invoice', 'Pelanggan', 'Subtotal', 'Pajak', 'Total', 'Status'], invoices.data.map((i) => `
                        <tr>
                            <td>${esc(i.invoice_number)}</td><td>${esc(i.customer?.name || '-')}</td>
                            <td>${esc(rp(i.subtotal))}</td><td>${esc(rp(i.tax_amount))}</td><td>${esc(rp(i.total_amount))}</td>
                            <td><span class="badge ${i.payment_status === 'paid' ? 'badge-ok' : 'badge-warn'}">${esc(i.payment_status)}</span></td>
                        </tr>
                    `))}
                </div>
            `;
        },

        async crm(el) {
            const reviews = await api('/product-reviews');
            el.innerHTML = `
                <div class="card">
                    <h3>Ulasan & Umpan Balik Produk</h3>
                    ${tableHtml(['Produk', 'Pelanggan', 'Rating', 'Kategori', 'Ulasan', 'Status'], reviews.data.map((r) => `
                        <tr>
                            <td>${esc(r.product?.name || '-')}</td><td>${esc(r.customer?.name || '-')}</td>
                            <td>${esc(r.rating)}/5</td><td>${esc(r.feedback_category)}</td><td>${esc(r.review_text || '-')}</td>
                            <td><span class="badge ${r.is_visible ? 'badge-ok' : 'badge-err'}">${r.is_visible ? 'Tampil' : 'Disembunyikan'}</span></td>
                        </tr>
                    `))}
                </div>
            `;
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
            const [usersData, logsData] = await Promise.all([api('/users'), api('/activity-logs')]);
            el.innerHTML = `
                <div class="card">
                    <h3>Manajemen Pengguna</h3>
                    ${tableHtml(['Nama', 'Email', 'Role', 'Lokasi', 'Status'], usersData.users.map((u) => `
                        <tr>
                            <td>${esc(u.name)}</td><td>${esc(u.email)}</td><td>${esc(u.role?.name || '-')}</td>
                            <td>${esc(u.location?.name || '-')}</td>
                            <td><span class="badge ${u.is_blocked ? 'badge-err' : 'badge-ok'}">${u.is_blocked ? 'Diblokir' : 'Aktif'}</span></td>
                        </tr>
                    `))}
                </div>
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
