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
