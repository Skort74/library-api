<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Warung Madura — Manajemen Produk</title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet"/>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg:       #F5F2ED;
    --surface:  #FFFFFF;
    --surface2: #F0EDE8;
    --border:   #E2DDD7;
    --text:     #1A1714;
    --muted:    #7A726A;
    --accent:   #D4420C;
    --accent-l: #FFF0EB;
    --accent-d: #A83309;
    --green:    #1A7A4A;
    --green-l:  #E8F5EE;
    --amber:    #B45309;
    --amber-l:  #FFF8E6;
    --blue:     #1A56A0;
    --blue-l:   #EBF2FC;
    --red:      #B91C1C;
    --red-l:    #FEF2F2;
    --radius:   12px;
    --shadow:   0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
    --shadow-lg:0 8px 32px rgba(0,0,0,.10);
    --font:     'Plus Jakarta Sans', sans-serif;
    --mono:     'DM Mono', monospace;
    --trans:    .18s cubic-bezier(.4,0,.2,1);
  }

  body {
    font-family: var(--font);
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    font-size: 14px;
    line-height: 1.6;
  }

  /* ── LAYOUT ── */
  .shell { display: flex; min-height: 100vh; }

  /* ── SIDEBAR ── */
  .sidebar {
    width: 220px;
    background: var(--surface);
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    position: fixed;
    top: 0; left: 0; bottom: 0;
    z-index: 100;
  }
  .sidebar-logo {
    padding: 24px 20px 20px;
    border-bottom: 1px solid var(--border);
  }
  .logo-mark {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .logo-icon {
    width: 32px; height: 32px;
    background: var(--accent);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
  }
  .logo-icon svg { width: 16px; height: 16px; stroke: #fff; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
  .logo-text { font-weight: 700; font-size: 14px; color: var(--text); letter-spacing: -.2px; }
  .logo-sub { font-size: 11px; color: var(--muted); font-weight: 400; }

  .sidebar-nav { padding: 16px 12px; flex: 1; }
  .nav-label { font-size: 10px; font-weight: 600; color: var(--muted); letter-spacing: .08em; text-transform: uppercase; padding: 0 8px; margin-bottom: 6px; margin-top: 16px; }
  .nav-label:first-child { margin-top: 0; }
  .nav-item {
    display: flex; align-items: center; gap: 9px;
    padding: 8px 10px;
    border-radius: 8px;
    color: var(--muted);
    cursor: pointer;
    transition: all var(--trans);
    font-weight: 500;
    font-size: 13.5px;
    margin-bottom: 2px;
  }
  .nav-item svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
  .nav-item:hover { background: var(--surface2); color: var(--text); }
  .nav-item.active { background: var(--accent-l); color: var(--accent); }
  .nav-item.active svg { stroke: var(--accent); }

  .sidebar-footer {
    padding: 16px 12px;
    border-top: 1px solid var(--border);
  }
  .store-badge {
    background: var(--surface2);
    border-radius: 10px;
    padding: 10px 12px;
    display: flex; align-items: center; gap: 10px;
  }
  .store-avatar {
    width: 30px; height: 30px;
    background: var(--accent);
    border-radius: 8px;
    color: #fff;
    font-weight: 700;
    font-size: 12px;
    display: flex; align-items: center; justify-content: center;
  }
  .store-info { flex: 1; min-width: 0; }
  .store-name { font-weight: 600; font-size: 12.5px; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .store-role { font-size: 11px; color: var(--muted); }

  /* ── MAIN ── */
  .main { margin-left: 220px; flex: 1; display: flex; flex-direction: column; }

  /* ── TOPBAR ── */
  .topbar {
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    padding: 0 28px;
    height: 58px;
    display: flex; align-items: center; gap: 16px;
    position: sticky; top: 0; z-index: 50;
  }
  .topbar-title { font-weight: 700; font-size: 16px; flex: 1; }
  .topbar-search {
    position: relative;
  }
  .topbar-search input {
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 7px 12px 7px 34px;
    font-family: var(--font);
    font-size: 13px;
    color: var(--text);
    width: 220px;
    transition: all var(--trans);
    outline: none;
  }
  .topbar-search input:focus {
    border-color: var(--accent);
    background: var(--surface);
    box-shadow: 0 0 0 3px var(--accent-l);
  }
  .topbar-search input::placeholder { color: var(--muted); }
  .search-icon {
    position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
    width: 14px; height: 14px; stroke: var(--muted); fill: none; stroke-width: 2; stroke-linecap: round;
  }

  /* ── CONTENT ── */
  .content { padding: 28px; flex: 1; }

  /* ── STAT CARDS ── */
  .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px; }
  .stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 18px 20px;
    box-shadow: var(--shadow);
    transition: transform var(--trans), box-shadow var(--trans);
  }
  .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
  .stat-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
  .stat-label { font-size: 12px; color: var(--muted); font-weight: 500; }
  .stat-icon {
    width: 32px; height: 32px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
  }
  .stat-icon svg { width: 15px; height: 15px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
  .stat-icon.orange { background: var(--accent-l); color: var(--accent); }
  .stat-icon.green  { background: var(--green-l);  color: var(--green);  }
  .stat-icon.amber  { background: var(--amber-l);  color: var(--amber);  }
  .stat-icon.blue   { background: var(--blue-l);   color: var(--blue);   }
  .stat-value { font-size: 26px; font-weight: 700; letter-spacing: -.5px; color: var(--text); }
  .stat-sub   { font-size: 11.5px; color: var(--muted); margin-top: 2px; }

  /* ── TOOLBAR ── */
  .toolbar { display: flex; align-items: center; gap: 10px; margin-bottom: 16px; }
  .toolbar-left { flex: 1; display: flex; align-items: center; gap: 10px; }

  /* ── BUTTONS ── */
  .btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 14px;
    border-radius: 8px;
    font-family: var(--font);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all var(--trans);
    line-height: 1;
    white-space: nowrap;
  }
  .btn svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
  .btn-primary { background: var(--accent); color: #fff; }
  .btn-primary:hover { background: var(--accent-d); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(212,66,12,.3); }
  .btn-secondary { background: var(--surface); color: var(--text); border: 1px solid var(--border); }
  .btn-secondary:hover { background: var(--surface2); }
  .btn-ghost { background: transparent; color: var(--muted); padding: 7px 10px; }
  .btn-ghost:hover { background: var(--surface2); color: var(--text); }
  .btn-danger { background: var(--red-l); color: var(--red); border: 1px solid #FCA5A5; }
  .btn-danger:hover { background: #FEE2E2; }
  .btn-sm { padding: 5px 10px; font-size: 12px; }

  /* ── FILTER PILLS ── */
  .filter-pill {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    border: 1.5px solid var(--border);
    background: var(--surface);
    color: var(--muted);
    transition: all var(--trans);
  }
  .filter-pill.active { border-color: var(--accent); background: var(--accent-l); color: var(--accent); }
  .filter-pill:hover:not(.active) { border-color: #C7C0B8; color: var(--text); }

  /* ── TABLE ── */
  .table-wrap {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
  }
  table { width: 100%; border-collapse: collapse; }
  thead { background: var(--surface2); }
  th {
    padding: 11px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 700;
    color: var(--muted);
    letter-spacing: .06em;
    text-transform: uppercase;
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
  }
  td {
    padding: 13px 16px;
    font-size: 13.5px;
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
  }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #FAFAF8; }
  .col-name { font-weight: 600; color: var(--text); }
  .col-brand {
    display: inline-block;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 6px;
    padding: 2px 8px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--muted);
    font-family: var(--mono);
  }
  .col-barcode { font-family: var(--mono); font-size: 12px; color: var(--muted); }
  .col-harga { font-weight: 700; font-family: var(--mono); color: var(--text); }
  .col-stok-wrap { display: flex; align-items: center; gap: 8px; }
  .stok-bar-bg { width: 50px; height: 4px; background: var(--border); border-radius: 2px; }
  .stok-bar { height: 4px; border-radius: 2px; transition: width var(--trans); }
  .stok-num { font-family: var(--mono); font-size: 12.5px; font-weight: 500; }
  .badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 8px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
  }
  .badge-green  { background: var(--green-l);  color: var(--green);  }
  .badge-amber  { background: var(--amber-l);  color: var(--amber);  }
  .badge-red    { background: var(--red-l);    color: var(--red);    }
  .badge-dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }
  .actions { display: flex; gap: 4px; }

  /* ── PAGINATION ── */
  .table-footer {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 16px;
    background: var(--surface2);
    border-top: 1px solid var(--border);
  }
  .paging-info { font-size: 12.5px; color: var(--muted); }
  .paging-btns { display: flex; gap: 4px; }
  .page-btn {
    width: 28px; height: 28px;
    border-radius: 6px;
    border: 1px solid var(--border);
    background: var(--surface);
    font-family: var(--font);
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all var(--trans);
  }
  .page-btn:hover { background: var(--surface2); color: var(--text); }
  .page-btn.active { background: var(--accent); color: #fff; border-color: var(--accent); }
  .page-btn svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

  /* ── MODAL ── */
  .overlay {
    position: fixed; inset: 0;
    background: rgba(20,15,10,.45);
    z-index: 200;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none;
    transition: opacity var(--trans);
    backdrop-filter: blur(2px);
  }
  .overlay.open { opacity: 1; pointer-events: all; }
  .modal {
    background: var(--surface);
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    width: 460px;
    max-width: 94vw;
    transform: translateY(16px) scale(.98);
    transition: transform .22s cubic-bezier(.34,1.3,.64,1);
    overflow: hidden;
  }
  .overlay.open .modal { transform: translateY(0) scale(1); }
  .modal-header {
    padding: 20px 24px 0;
    display: flex; align-items: flex-start; justify-content: space-between;
  }
  .modal-title { font-weight: 700; font-size: 16px; }
  .modal-subtitle { font-size: 12.5px; color: var(--muted); margin-top: 2px; }
  .modal-close {
    width: 28px; height: 28px; border-radius: 7px;
    border: none; background: var(--surface2);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: background var(--trans); flex-shrink: 0;
  }
  .modal-close:hover { background: var(--border); }
  .modal-close svg { width: 14px; height: 14px; stroke: var(--muted); fill: none; stroke-width: 2.5; stroke-linecap: round; }
  .modal-body { padding: 20px 24px; }
  .modal-footer { padding: 0 24px 20px; display: flex; gap: 8px; justify-content: flex-end; }

  /* ── FORM ── */
  .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .form-full { grid-column: 1 / -1; }
  .form-group { display: flex; flex-direction: column; gap: 5px; }
  .form-label { font-size: 12px; font-weight: 600; color: var(--text); }
  .form-label span { color: var(--accent); margin-left: 2px; }
  .form-control {
    padding: 9px 12px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-family: var(--font);
    font-size: 13.5px;
    color: var(--text);
    background: var(--surface);
    transition: all var(--trans);
    outline: none;
    width: 100%;
  }
  .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-l); }
  .form-control::placeholder { color: #B8B0A8; }
  .form-hint { font-size: 11.5px; color: var(--muted); }
  .barcode-row { display: flex; gap: 8px; }
  .barcode-row .form-control { flex: 1; }

  /* ── LOOKUP RESULT ── */
  .lookup-result {
    background: var(--green-l);
    border: 1px solid #A7DFC2;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 12.5px;
    color: var(--green);
    margin-top: 8px;
    display: none;
    gap: 6px;
    align-items: flex-start;
  }
  .lookup-result.show { display: flex; }
  .lookup-result svg { width: 14px; height: 14px; stroke: var(--green); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; margin-top: 1px; }

  /* ── TOAST ── */
  .toast-wrap {
    position: fixed; bottom: 24px; right: 24px;
    display: flex; flex-direction: column; gap: 8px;
    z-index: 999;
  }
  .toast {
    background: var(--text);
    color: #fff;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    font-weight: 500;
    display: flex; align-items: center; gap: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,.2);
    transform: translateX(100%);
    opacity: 0;
    transition: all .3s cubic-bezier(.34,1.3,.64,1);
    max-width: 300px;
  }
  .toast.show { transform: translateX(0); opacity: 1; }
  .toast svg { width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; flex-shrink: 0; }
  .toast.success { background: var(--green); }
  .toast.error { background: var(--red); }
  .toast.info { background: var(--blue); }

  /* ── EMPTY STATE ── */
  .empty-state {
    text-align: center;
    padding: 56px 20px;
  }
  .empty-icon {
    width: 56px; height: 56px;
    background: var(--surface2);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 16px;
  }
  .empty-icon svg { width: 24px; height: 24px; stroke: var(--muted); fill: none; stroke-width: 1.5; stroke-linecap: round; stroke-linejoin: round; }
  .empty-title { font-weight: 700; font-size: 15px; margin-bottom: 4px; }
  .empty-sub { font-size: 13px; color: var(--muted); }

  /* ── DELETE CONFIRM ── */
  .danger-icon {
    width: 44px; height: 44px;
    background: var(--red-l);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 14px;
  }
  .danger-icon svg { width: 20px; height: 20px; stroke: var(--red); fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
  .confirm-text { font-size: 13.5px; color: var(--muted); line-height: 1.6; }
  .confirm-name { font-weight: 700; color: var(--text); }

  /* ── SCROLLBAR ── */
  ::-webkit-scrollbar { width: 6px; }
  ::-webkit-scrollbar-track { background: transparent; }
  ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

  /* ── SKELETON LOADER ── */
  @keyframes shimmer { from { background-position: -400px 0; } to { background-position: 400px 0; } }
  .skeleton {
    background: linear-gradient(90deg, var(--surface2) 25%, #E8E4DE 50%, var(--surface2) 75%);
    background-size: 800px 100%;
    animation: shimmer 1.4s infinite;
    border-radius: 6px;
  }

  /* ── RESPONSIVE ── */
  @media (max-width: 900px) {
    .sidebar { display: none; }
    .main { margin-left: 0; }
    .stats { grid-template-columns: 1fr 1fr; }
  }
  @media (max-width: 600px) {
    .content { padding: 16px; }
    .stats { grid-template-columns: 1fr; }
    .form-grid { grid-template-columns: 1fr; }
    .topbar { padding: 0 16px; }
  }
</style>
</head>
<body>

<div class="shell">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="logo-mark">
        <div class="logo-icon">
          <svg viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        </div>
        <div>
          <div class="logo-text">Warung Madura</div>
          <div class="logo-sub">Sistem Kasir</div>
        </div>
      </div>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-label">Menu Utama</div>
      <div class="nav-item active">
        <svg viewBox="0 0 24 24"><rect x="2" y="3" width="7" height="7"/><rect x="15" y="3" width="7" height="7"/><rect x="15" y="14" width="7" height="7"/><rect x="2" y="14" width="7" height="7"/></svg>
        Dashboard
      </div>
      <div class="nav-item" onclick="showToast('Fitur segera hadir', 'info')">
        <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
        Produk
      </div>
      <div class="nav-item" onclick="showToast('Fitur segera hadir', 'info')">
        <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
        Transaksi
      </div>
      <div class="nav-label">Laporan</div>
      <div class="nav-item" onclick="showToast('Fitur segera hadir', 'info')">
        <svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
        Analitik
      </div>
      <div class="nav-item" onclick="showToast('Fitur segera hadir', 'info')">
        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
        Laporan
      </div>
      <div class="nav-label">Pengaturan</div>
      <div class="nav-item" onclick="showToast('Fitur segera hadir', 'info')">
        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93A10 10 0 1120 12M16 12h4"/></svg>
        Pengaturan
      </div>
    </nav>
    <div class="sidebar-footer">
      <div class="store-badge">
        <div class="store-avatar">WM</div>
        <div class="store-info">
          <div class="store-name">Warung Pak Soleh</div>
          <div class="store-role">Pemilik</div>
        </div>
      </div>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="main">
    <!-- TOPBAR -->
    <header class="topbar">
      <span class="topbar-title">Manajemen Produk</span>
      <div class="topbar-search">
        <svg class="search-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" placeholder="Cari produk..." id="searchInput" oninput="filterTable()"/>
      </div>
      <button class="btn btn-primary" onclick="openModal('add')">
        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Tambah Produk
      </button>
    </header>

    <!-- CONTENT -->
    <main class="content">

      <!-- STATS -->
      <div class="stats">
        <div class="stat-card">
          <div class="stat-header">
            <div class="stat-label">Total Produk</div>
            <div class="stat-icon orange">
              <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            </div>
          </div>
          <div class="stat-value" id="statTotal">4</div>
          <div class="stat-sub">item terdaftar</div>
        </div>
        <div class="stat-card">
          <div class="stat-header">
            <div class="stat-label">Stok Aman</div>
            <div class="stat-icon green">
              <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
          </div>
          <div class="stat-value" id="statAman">3</div>
          <div class="stat-sub">produk stok cukup</div>
        </div>
        <div class="stat-card">
          <div class="stat-header">
            <div class="stat-label">Stok Menipis</div>
            <div class="stat-icon amber">
              <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
          </div>
          <div class="stat-value" id="statMenipis">1</div>
          <div class="stat-sub">perlu restock</div>
        </div>
        <div class="stat-card">
          <div class="stat-header">
            <div class="stat-label">Total Nilai Stok</div>
            <div class="stat-icon blue">
              <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/></svg>
            </div>
          </div>
          <div class="stat-value" id="statNilai">—</div>
          <div class="stat-sub" id="statNilaiSub">estimasi nilai inventaris</div>
        </div>
      </div>

      <!-- TOOLBAR -->
      <div class="toolbar">
        <div class="toolbar-left">
          <button class="filter-pill active" onclick="setFilter(this,'semua')">Semua</button>
          <button class="filter-pill" onclick="setFilter(this,'aman')">Stok Aman</button>
          <button class="filter-pill" onclick="setFilter(this,'menipis')">Menipis</button>
          <button class="filter-pill" onclick="setFilter(this,'habis')">Habis</button>
        </div>
        <button class="btn btn-secondary" onclick="showToast('Export CSV segera hadir','info')">
          <svg viewBox="0 0 24 24" style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          Export
        </button>
      </div>

      <!-- TABLE -->
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Produk</th>
              <th>Barcode</th>
              <th>Brand / Jenis</th>
              <th>Stok</th>
              <th>Harga</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody id="tableBody"></tbody>
        </table>
        <div id="emptyState" class="empty-state" style="display:none">
          <div class="empty-icon">
            <svg viewBox="0 0 24 24"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
          </div>
          <div class="empty-title">Tidak ada produk</div>
          <div class="empty-sub">Coba ubah filter atau tambahkan produk baru.</div>
        </div>
        <div class="table-footer">
          <span class="paging-info" id="pagingInfo">Menampilkan 0 produk</span>
          <div class="paging-btns">
            <button class="page-btn"><svg viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg></button>
            <button class="page-btn active">1</button>
            <button class="page-btn"><svg viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg></button>
          </div>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- ── MODAL TAMBAH / EDIT ── -->
<div class="overlay" id="overlayForm">
  <div class="modal">
    <div class="modal-header">
      <div>
        <div class="modal-title" id="modalFormTitle">Tambah Produk</div>
        <div class="modal-subtitle" id="modalFormSub">Isi data produk atau scan barcode</div>
      </div>
      <button class="modal-close" onclick="closeModal('overlayForm')">
        <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="modal-body">
      <div class="form-grid">
        <!-- Barcode -->
        <div class="form-group form-full">
          <label class="form-label">Barcode</label>
          <div class="barcode-row">
            <input class="form-control" id="fBarcode" placeholder="cth. 8999999100012" type="text"/>
            <button class="btn btn-secondary" onclick="lookupBarcode()">
              <svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
              Lookup
            </button>
          </div>
          <div class="lookup-result" id="lookupResult">
            <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
            <span id="lookupText"></span>
          </div>
        </div>
        <!-- Nama -->
        <div class="form-group form-full">
          <label class="form-label">Nama Produk <span>*</span></label>
          <input class="form-control" id="fNama" placeholder="cth. Indomie Goreng" type="text"/>
        </div>
        <!-- Brand -->
        <div class="form-group">
          <label class="form-label">Brand <span>*</span></label>
          <input class="form-control" id="fBrand" placeholder="cth. Indomie" type="text"/>
        </div>
        <!-- Jenis -->
        <div class="form-group">
          <label class="form-label">Jenis <span>*</span></label>
          <input class="form-control" id="fJenis" placeholder="cth. Mie Instan" type="text"/>
        </div>
        <!-- Stok -->
        <div class="form-group">
          <label class="form-label">Stok <span>*</span></label>
          <input class="form-control" id="fStok" placeholder="0" type="number" min="0"/>
        </div>
        <!-- Harga -->
        <div class="form-group">
          <label class="form-label">Harga (Rp) <span>*</span></label>
          <input class="form-control" id="fHarga" placeholder="0" type="number" min="0"/>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('overlayForm')">Batal</button>
      <button class="btn btn-primary" id="btnSimpan" onclick="simpanProduk()">
        <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        Simpan
      </button>
    </div>
  </div>
</div>

<!-- ── MODAL DELETE ── -->
<div class="overlay" id="overlayDelete">
  <div class="modal">
    <div class="modal-header">
      <div>
        <div class="modal-title">Hapus Produk</div>
        <div class="modal-subtitle">Tindakan ini tidak bisa dibatalkan</div>
      </div>
      <button class="modal-close" onclick="closeModal('overlayDelete')">
        <svg viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div class="modal-body">
      <div class="danger-icon">
        <svg viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
      </div>
      <div class="confirm-text">
        Apakah Anda yakin ingin menghapus produk
        <span class="confirm-name" id="deleteProductName"></span>?
        Data yang sudah dihapus tidak dapat dikembalikan.
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" onclick="closeModal('overlayDelete')">Batal</button>
      <button class="btn btn-danger" onclick="konfirmasiHapus()">
        <svg viewBox="0 0 24 24" style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
        Ya, Hapus
      </button>
    </div>
  </div>
</div>

<!-- TOAST CONTAINER -->
<div class="toast-wrap" id="toastWrap"></div>

<script>
const API = 'http://127.0.0.1:8000/api';
let produks = [];
let editId = null;
let deleteId = null;
let currentFilter = 'semua';

// ── SAMPLE DATA (pakai saat API tidak tersedia) ──────────────────────────────
const sampleData = [
  { id:1, barcode:'8999999100012', nama_produk:'Indomie Goreng', brand:'Indomie', jenis:'Mie Instan', stok:100, harga:3500 },
  { id:2, barcode:'8999999200013', nama_produk:'Aqua 600ml', brand:'Aqua', jenis:'Air Mineral', stok:200, harga:4000 },
  { id:3, barcode:'8999999300014', nama_produk:'Teh Botol Sosro 350ml', brand:'Sosro', jenis:'Minuman Teh', stok:15, harga:5000 },
  { id:4, barcode:null, nama_produk:'Rokok Gudang Garam 12', brand:'Gudang Garam', jenis:'Rokok', stok:0, harga:26000 },
];

// ── API HELPERS ──────────────────────────────────────────────────────────────
async function apiFetch(path, opts = {}) {
  try {
    const res = await fetch(API + path, {
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      ...opts,
    });
    return await res.json();
  } catch {
    return null; // API tidak tersedia, pakai sample data
  }
}

// ── INIT ────────────────────────────────────────────────────────────────────
async function init() {
  const res = await apiFetch('/products');
  produks = res?.data ?? sampleData;
  renderTable();
  updateStats();
}

// ── FORMAT ──────────────────────────────────────────────────────────────────
function formatRupiah(n) {
  return 'Rp ' + Number(n).toLocaleString('id-ID');
}
function stokStatus(stok) {
  if (stok === 0)  return { label: 'Habis',   cls: 'badge-red',   bar: '#EF4444', pct: 0 };
  if (stok <= 20)  return { label: 'Menipis', cls: 'badge-amber', bar: '#F59E0B', pct: Math.max(5, stok / 30 * 100) };
  return             { label: 'Aman',    cls: 'badge-green', bar: '#22C55E', pct: Math.min(100, stok / 200 * 100) };
}

// ── RENDER TABLE ─────────────────────────────────────────────────────────────
function renderTable() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  let data = produks.filter(p => {
    const match = !q || p.nama_produk.toLowerCase().includes(q) || p.brand.toLowerCase().includes(q) || (p.barcode||'').includes(q);
    if (!match) return false;
    if (currentFilter === 'aman')    return p.stok > 20;
    if (currentFilter === 'menipis') return p.stok > 0 && p.stok <= 20;
    if (currentFilter === 'habis')   return p.stok === 0;
    return true;
  });

  const tbody = document.getElementById('tableBody');
  const empty = document.getElementById('emptyState');

  if (data.length === 0) {
    tbody.innerHTML = '';
    empty.style.display = 'block';
    document.getElementById('pagingInfo').textContent = '0 produk ditemukan';
    return;
  }
  empty.style.display = 'none';
  document.getElementById('pagingInfo').textContent = `Menampilkan ${data.length} produk`;

  tbody.innerHTML = data.map(p => {
    const s = stokStatus(p.stok);
    return `<tr>
      <td><div class="col-name">${p.nama_produk}</div></td>
      <td><span class="col-barcode">${p.barcode || '—'}</span></td>
      <td>
        <div style="display:flex;flex-direction:column;gap:2px">
          <span class="col-brand">${p.brand}</span>
          <span style="font-size:11.5px;color:var(--muted);margin-top:2px">${p.jenis}</span>
        </div>
      </td>
      <td>
        <div class="col-stok-wrap">
          <div class="stok-bar-bg"><div class="stok-bar" style="width:${s.pct}%;background:${s.bar}"></div></div>
          <span class="stok-num">${p.stok}</span>
        </div>
      </td>
      <td><span class="col-harga">${formatRupiah(p.harga)}</span></td>
      <td><span class="badge ${s.cls}"><span class="badge-dot"></span>${s.label}</span></td>
      <td>
        <div class="actions">
          <button class="btn btn-ghost btn-sm" title="Edit" onclick="openModal('edit',${p.id})">
            <svg viewBox="0 0 24 24" style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          </button>
          <button class="btn btn-ghost btn-sm" title="Hapus" style="color:var(--red)" onclick="openDelete(${p.id})">
            <svg viewBox="0 0 24 24" style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 01-2 2H7a2 2 0 01-2-2V6m3 0V4a1 1 0 011-1h4a1 1 0 011 1v2"/></svg>
          </button>
        </div>
      </td>
    </tr>`;
  }).join('');
}

// ── STATS ────────────────────────────────────────────────────────────────────
function updateStats() {
  const total   = produks.length;
  const aman    = produks.filter(p => p.stok > 20).length;
  const menipis = produks.filter(p => p.stok > 0 && p.stok <= 20).length;
  const nilai   = produks.reduce((s, p) => s + p.stok * p.harga, 0);

  document.getElementById('statTotal').textContent   = total;
  document.getElementById('statAman').textContent     = aman;
  document.getElementById('statMenipis').textContent  = menipis;
  document.getElementById('statNilai').textContent    = 'Rp ' + (nilai/1000000).toFixed(1) + 'jt';
}

// ── FILTER ───────────────────────────────────────────────────────────────────
function setFilter(el, f) {
  currentFilter = f;
  document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
  el.classList.add('active');
  renderTable();
}
function filterTable() { renderTable(); }

// ── MODAL FORM ───────────────────────────────────────────────────────────────
function openModal(mode, id) {
  editId = null;
  resetForm();
  if (mode === 'edit' && id) {
    const p = produks.find(x => x.id === id);
    if (!p) return;
    editId = id;
    document.getElementById('modalFormTitle').textContent = 'Edit Produk';
    document.getElementById('modalFormSub').textContent = 'Ubah data produk yang dipilih';
    document.getElementById('btnSimpan').innerHTML = `<svg viewBox="0 0 24 24" style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;"><polyline points="20 6 9 17 4 12"/></svg> Update`;
    document.getElementById('fBarcode').value = p.barcode || '';
    document.getElementById('fNama').value    = p.nama_produk;
    document.getElementById('fBrand').value   = p.brand;
    document.getElementById('fJenis').value   = p.jenis;
    document.getElementById('fStok').value    = p.stok;
    document.getElementById('fHarga').value   = p.harga;
  } else {
    document.getElementById('modalFormTitle').textContent = 'Tambah Produk';
    document.getElementById('modalFormSub').textContent = 'Isi data produk atau scan barcode';
    document.getElementById('btnSimpan').innerHTML = `<svg viewBox="0 0 24 24" style="width:13px;height:13px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;"><polyline points="20 6 9 17 4 12"/></svg> Simpan`;
  }
  document.getElementById('overlayForm').classList.add('open');
}

function resetForm() {
  ['fBarcode','fNama','fBrand','fJenis','fStok','fHarga'].forEach(id => {
    document.getElementById(id).value = '';
  });
  document.getElementById('lookupResult').classList.remove('show');
}

// ── BARCODE LOOKUP ───────────────────────────────────────────────────────────
async function lookupBarcode() {
  const bc = document.getElementById('fBarcode').value.trim();
  if (!bc) { showToast('Masukkan barcode terlebih dahulu', 'error'); return; }
  showToast('Mencari di Open Food Facts...', 'info');
  const res = await apiFetch(`/products/lookup/${bc}`);
  if (res && res.status === 'success') {
    const d = res.data;
    if (d.nama_produk) document.getElementById('fNama').value  = d.nama_produk;
    if (d.brand)       document.getElementById('fBrand').value = d.brand;
    if (d.jenis)       document.getElementById('fJenis').value = d.jenis;
    document.getElementById('lookupText').textContent = `Ditemukan: ${d.nama_produk || ''} — ${d.brand || ''}`;
    document.getElementById('lookupResult').classList.add('show');
    showToast('Data produk ditemukan!', 'success');
  } else {
    // Demo mode: isi dengan data palsu
    document.getElementById('fNama').value  = 'Indomie Goreng Special';
    document.getElementById('fBrand').value = 'Indomie';
    document.getElementById('fJenis').value = 'Mie Instan';
    document.getElementById('lookupText').textContent = 'Demo: Indomie Goreng Special — Indomie (Open Food Facts)';
    document.getElementById('lookupResult').classList.add('show');
    showToast('Mode demo: data diisi otomatis', 'info');
  }
}

// ── SIMPAN ───────────────────────────────────────────────────────────────────
async function simpanProduk() {
  const payload = {
    barcode:     document.getElementById('fBarcode').value.trim() || null,
    nama_produk: document.getElementById('fNama').value.trim(),
    brand:       document.getElementById('fBrand').value.trim(),
    jenis:       document.getElementById('fJenis').value.trim(),
    stok:        parseInt(document.getElementById('fStok').value) || 0,
    harga:       parseFloat(document.getElementById('fHarga').value) || 0,
  };
  if (!payload.nama_produk || !payload.brand || !payload.jenis) {
    showToast('Nama, brand, dan jenis wajib diisi', 'error'); return;
  }

  if (editId) {
    const res = await apiFetch(`/products/${editId}`, { method:'PUT', body:JSON.stringify(payload) });
    const idx = produks.findIndex(p => p.id === editId);
    if (idx > -1) produks[idx] = { ...produks[idx], ...payload };
    showToast('Produk berhasil diupdate', 'success');
  } else {
    const res = await apiFetch('/products', { method:'POST', body:JSON.stringify(payload) });
    const newId = res?.data?.id ?? (Math.max(...produks.map(p=>p.id), 0) + 1);
    produks.push({ id: newId, ...payload });
    showToast('Produk berhasil ditambahkan', 'success');
  }
  closeModal('overlayForm');
  renderTable();
  updateStats();
}

// ── DELETE ────────────────────────────────────────────────────────────────────
function openDelete(id) {
  deleteId = id;
  const p = produks.find(x => x.id === id);
  document.getElementById('deleteProductName').textContent = `"${p?.nama_produk}"`;
  document.getElementById('overlayDelete').classList.add('open');
}
async function konfirmasiHapus() {
  await apiFetch(`/products/${deleteId}`, { method:'DELETE' });
  produks = produks.filter(p => p.id !== deleteId);
  closeModal('overlayDelete');
  renderTable();
  updateStats();
  showToast('Produk berhasil dihapus', 'success');
}

// ── CLOSE MODAL ───────────────────────────────────────────────────────────────
function closeModal(id) {
  document.getElementById(id).classList.remove('open');
}
document.querySelectorAll('.overlay').forEach(ov => {
  ov.addEventListener('click', e => { if (e.target === ov) ov.classList.remove('open'); });
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') document.querySelectorAll('.overlay.open').forEach(ov => ov.classList.remove('open'));
});

// ── TOAST ────────────────────────────────────────────────────────────────────
function showToast(msg, type = 'success') {
  const icons = {
    success: '<svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>',
    error:   '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
    info:    '<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>',
  };
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `${icons[type]||icons.info}<span>${msg}</span>`;
  document.getElementById('toastWrap').appendChild(t);
  requestAnimationFrame(() => { requestAnimationFrame(() => t.classList.add('show')); });
  setTimeout(() => {
    t.classList.remove('show');
    setTimeout(() => t.remove(), 400);
  }, 3000);
}

init();
</script>
</body>
</html>