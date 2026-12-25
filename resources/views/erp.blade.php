<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GloryMart WebERP — PT Glory Tense</title>
    @include('erp.partials.styles')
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

<script src="/js/erp-app.js?v={{ filemtime(public_path('js/erp-app.js')) }}"></script>
</body>
</html>
