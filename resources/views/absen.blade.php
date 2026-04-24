<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SiAbsen — Sistem Absensi Siswa</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<style>
  :root {
    --primary: #1a56db;
    --primary-dark: #1340a8;
    --primary-light: #e8effd;
    --accent: #0ea5e9;
    --success: #059669;
    --success-light: #d1fae5;
    --warning: #d97706;
    --warning-light: #fef3c7;
    --danger: #dc2626;
    --danger-light: #fee2e2;
    --bg: #f0f4ff;
    --bg2: #ffffff;
    --text: #0f172a;
    --text2: #475569;
    --text3: #94a3b8;
    --border: #e2e8f0;
    --sidebar-w: 260px;
    --header-h: 64px;
    --radius: 12px;
    --radius-lg: 16px;
    --shadow: 0 1px 3px rgba(0,0,0,.08), 0 4px 12px rgba(0,0,0,.04);
    --shadow-md: 0 4px 16px rgba(0,0,0,.12);
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }

  /* ─── LOGIN PAGE ─── */
  #login-page {
    min-height: 100vh;
    display: flex;
    align-items: stretch;
    background: #0f172a;
  }
  .login-left {
    flex: 1;
    background: linear-gradient(135deg, #1a56db 0%, #0ea5e9 60%, #06b6d4 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 48px;
    position: relative;
    overflow: hidden;
  }
  .login-left::before {
    content: '';
    position: absolute;
    width: 400px; height: 400px;
    border-radius: 50%;
    background: rgba(255,255,255,.06);
    top: -100px; left: -100px;
  }
  .login-left::after {
    content: '';
    position: absolute;
    width: 300px; height: 300px;
    border-radius: 50%;
    background: rgba(255,255,255,.06);
    bottom: -80px; right: -80px;
  }
  .login-brand { text-align: center; z-index: 1; }
  .login-brand-icon {
    width: 80px; height: 80px;
    background: rgba(255,255,255,.15);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 36px;
    margin: 0 auto 20px;
    backdrop-filter: blur(10px);
  }
  .login-brand h1 { font-size: 36px; font-weight: 800; color: #fff; letter-spacing: -1px; }
  .login-brand p { font-size: 15px; color: rgba(255,255,255,.75); margin-top: 8px; }
  .login-features { margin-top: 48px; z-index: 1; width: 100%; max-width: 320px; }
  .login-feature {
    display: flex; align-items: center; gap: 12px;
    background: rgba(255,255,255,.1);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: var(--radius);
    padding: 14px 16px;
    margin-bottom: 10px;
    backdrop-filter: blur(8px);
  }
  .login-feature-icon { font-size: 22px; flex-shrink: 0; }
  .login-feature span { font-size: 13px; color: rgba(255,255,255,.9); font-weight: 500; }
  .login-right {
    width: 480px;
    background: #fff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 48px 56px;
  }
  .login-right h2 { font-size: 26px; font-weight: 700; color: var(--text); margin-bottom: 6px; }
  .login-right p { font-size: 14px; color: var(--text2); margin-bottom: 32px; }
  .form-group { width: 100%; margin-bottom: 18px; }
  .form-group label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
  .form-input {
    width: 100%;
    height: 44px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 0 14px;
    font-size: 14px;
    font-family: inherit;
    outline: none;
    transition: border-color .2s;
    background: #fafbfc;
    color: var(--text);
  }
  .form-input:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 3px rgba(26,86,219,.12); }
  .role-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 24px; }
  .role-card {
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 14px;
    cursor: pointer;
    transition: all .2s;
    text-align: center;
  }
  .role-card:hover { border-color: var(--primary); background: var(--primary-light); }
  .role-card.active { border-color: var(--primary); background: var(--primary-light); }
  .role-card .role-icon { font-size: 24px; margin-bottom: 6px; }
  .role-card .role-name { font-size: 13px; font-weight: 600; color: var(--text); }
  .role-card .role-desc { font-size: 11px; color: var(--text2); }
  .btn-login {
    width: 100%;
    height: 46px;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: var(--radius);
    font-size: 15px;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: background .2s, transform .1s;
    letter-spacing: .2px;
  }
  .btn-login:hover { background: var(--primary-dark); }
  .btn-login:active { transform: scale(.99); }
  .login-demo { margin-top: 20px; text-align: center; font-size: 12px; color: var(--text3); }
  .login-demo span { color: var(--primary); cursor: pointer; font-weight: 600; }
  .login-error {
    background: var(--danger-light);
    border: 1px solid #fca5a5;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
    color: var(--danger);
    margin-bottom: 16px;
    display: none;
  }
  .login-success {
    background: var(--success-light);
    border: 1px solid #6ee7b7;
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 13px;
    color: var(--success);
    margin-bottom: 16px;
    display: none;
  }
  .auth-tabs {
    display: flex;
    background: var(--bg);
    border-radius: var(--radius);
    padding: 4px;
    margin-bottom: 24px;
    width: 100%;
  }
  .auth-tab {
    flex: 1;
    height: 36px;
    border: none;
    border-radius: 8px;
    background: transparent;
    font-size: 14px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    color: var(--text2);
    transition: all .2s;
  }
  .auth-tab.active {
    background: #fff;
    color: var(--primary);
    box-shadow: 0 1px 4px rgba(0,0,0,.1);
  }
  .auth-panel { display: none; width: 100%; }
  .auth-panel.active { display: flex; flex-direction: column; align-items: center; width: 100%; }
  .strength-bar { height: 4px; border-radius: 2px; background: var(--border); margin-top: 6px; overflow: hidden; }
  .strength-fill { height: 100%; border-radius: 2px; transition: width .3s, background .3s; width: 0; }
  .strength-label { font-size: 11px; margin-top: 4px; font-weight: 600; }
  .divider { display: flex; align-items: center; gap: 10px; width: 100%; margin: 16px 0; color: var(--text3); font-size: 12px; }
  .divider::before, .divider::after { content:''; flex:1; height:1px; background: var(--border); }
  .step-indicator { display: flex; align-items: center; gap: 0; margin-bottom: 24px; width: 100%; }
  .step-dot {
    width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700;
    border: 2px solid var(--border);
    background: #fff; color: var(--text3);
    flex-shrink: 0; transition: all .3s;
  }
  .step-dot.active { border-color: var(--primary); background: var(--primary); color: #fff; }
  .step-dot.done { border-color: var(--success); background: var(--success); color: #fff; }
  .step-line { flex: 1; height: 2px; background: var(--border); transition: background .3s; }
  .step-line.done { background: var(--success); }
  .step-label { font-size: 10px; color: var(--text3); margin-top: 4px; text-align: center; }
  .reg-step { display: none; width: 100%; }
  .reg-step.active { display: block; }

  /* ─── APP SHELL ─── */
  #app { display: none; min-height: 100vh; }
  .sidebar {
    position: fixed;
    left: 0; top: 0; bottom: 0;
    width: var(--sidebar-w);
    background: #fff;
    border-right: 1px solid var(--border);
    display: flex;
    flex-direction: column;
    z-index: 100;
    box-shadow: var(--shadow);
  }
  .sidebar-brand {
    height: var(--header-h);
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 20px;
    border-bottom: 1px solid var(--border);
  }
  .sidebar-logo {
    width: 36px; height: 36px;
    background: var(--primary);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
  }
  .sidebar-brand span { font-size: 18px; font-weight: 800; color: var(--text); letter-spacing: -0.5px; }
  .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
  .nav-section { font-size: 10px; font-weight: 700; color: var(--text3); letter-spacing: 1.2px; text-transform: uppercase; padding: 0 8px; margin: 16px 0 8px; }
  .nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 10px;
    cursor: pointer;
    transition: all .15s;
    font-size: 14px;
    font-weight: 500;
    color: var(--text2);
    margin-bottom: 2px;
  }
  .nav-item:hover { background: var(--bg); color: var(--text); }
  .nav-item.active { background: var(--primary-light); color: var(--primary); font-weight: 600; }
  .nav-icon { font-size: 18px; width: 24px; text-align: center; }
  .nav-badge {
    margin-left: auto;
    background: var(--danger);
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 20px;
  }
  .sidebar-footer {
    padding: 16px 12px;
    border-top: 1px solid var(--border);
  }
  .user-card {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px;
    border-radius: var(--radius);
    background: var(--bg);
    cursor: pointer;
    transition: background .15s;
  }
  .user-card:hover { background: var(--border); }
  .user-avatar {
    width: 36px; height: 36px;
    background: var(--primary);
    color: #fff;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
  }
  .user-info { flex: 1; min-width: 0; }
  .user-name { font-size: 13px; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .user-role { font-size: 11px; color: var(--text2); }

  .main-content {
    margin-left: var(--sidebar-w);
    min-height: 100vh;
  }
  .topbar {
    height: var(--header-h);
    background: #fff;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    padding: 0 28px;
    gap: 16px;
    position: sticky;
    top: 0;
    z-index: 50;
    box-shadow: var(--shadow);
  }
  .topbar-title { font-size: 18px; font-weight: 700; color: var(--text); flex: 1; }
  .topbar-date { font-size: 13px; color: var(--text2); font-family: 'Space Mono', monospace; }
  .btn-logout {
    display: flex; align-items: center; gap: 6px;
    padding: 8px 14px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    color: var(--text2);
    cursor: pointer;
    transition: all .15s;
    font-family: inherit;
  }
  .btn-logout:hover { border-color: var(--danger); color: var(--danger); background: var(--danger-light); }

  .page { display: none; padding: 28px; }
  .page.active { display: block; }

  /* ─── CARDS & STATS ─── */
  .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
  .stat-card {
    background: #fff;
    border-radius: var(--radius-lg);
    padding: 20px;
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    position: relative;
    overflow: hidden;
  }
  .stat-card::after {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 80px; height: 80px;
    border-radius: 0 0 0 80px;
    opacity: .08;
  }
  .stat-card.blue::after { background: var(--primary); }
  .stat-card.green::after { background: var(--success); }
  .stat-card.amber::after { background: var(--warning); }
  .stat-card.red::after { background: var(--danger); }
  .stat-icon { font-size: 28px; margin-bottom: 12px; }
  .stat-value { font-size: 32px; font-weight: 800; color: var(--text); letter-spacing: -1px; }
  .stat-label { font-size: 13px; color: var(--text2); margin-top: 4px; }
  .stat-change { font-size: 12px; margin-top: 6px; font-weight: 600; }
  .stat-change.up { color: var(--success); }
  .stat-change.down { color: var(--danger); }

  .card {
    background: #fff;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    box-shadow: var(--shadow);
    overflow: hidden;
  }
  .card-header {
    padding: 18px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .card-header h3 { font-size: 15px; font-weight: 700; color: var(--text); }
  .card-body { padding: 20px; }

  /* ─── TABLE ─── */
  .table-wrap { overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; font-size: 14px; }
  th {
    text-align: left;
    padding: 10px 14px;
    font-size: 11px;
    font-weight: 700;
    color: var(--text3);
    letter-spacing: .8px;
    text-transform: uppercase;
    background: var(--bg);
    border-bottom: 1px solid var(--border);
  }
  td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--border);
    color: var(--text);
    vertical-align: middle;
  }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: #fafbfc; }
  .badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
  }
  .badge-success { background: var(--success-light); color: var(--success); }
  .badge-danger { background: var(--danger-light); color: var(--danger); }
  .badge-warning { background: var(--warning-light); color: var(--warning); }
  .badge-info { background: #dbeafe; color: #1d4ed8; }
  .badge-gray { background: #f1f5f9; color: #64748b; }

  .avatar-sm {
    width: 32px; height: 32px;
    background: var(--primary-light);
    color: var(--primary);
    border-radius: 50%;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700;
    margin-right: 8px;
  }

  /* ─── SCANNER SECTION ─── */
  .scanner-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .scanner-box {
    background: #fff;
    border-radius: var(--radius-lg);
    border: 1px solid var(--border);
    padding: 24px;
    text-align: center;
    box-shadow: var(--shadow);
  }
  .scanner-box h4 { font-size: 16px; font-weight: 700; margin-bottom: 4px; }
  .scanner-box p { font-size: 13px; color: var(--text2); margin-bottom: 20px; }
  .rfid-field {
    width: 100%;
    height: 50px;
    border: 2px dashed var(--primary);
    border-radius: var(--radius);
    background: var(--primary-light);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; color: var(--primary); font-weight: 600;
    cursor: pointer;
    transition: all .2s;
    margin-bottom: 16px;
  }
  .rfid-field:hover { background: #d6e4fa; border-color: var(--primary-dark); }
  .rfid-input {
    width: 100%;
    height: 44px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 0 14px;
    font-size: 14px;
    font-family: 'Space Mono', monospace;
    outline: none;
    transition: border-color .2s;
    color: var(--text);
    background: #fafbfc;
  }
  .rfid-input:focus { border-color: var(--primary); background: #fff; box-shadow: 0 0 0 3px rgba(26,86,219,.12); }
  .btn-scan {
    width: 100%;
    height: 44px;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: var(--radius);
    font-size: 14px;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: background .2s;
    margin-top: 12px;
  }
  .btn-scan:hover { background: var(--primary-dark); }
  .qr-display {
    background: var(--bg);
    border-radius: var(--radius);
    padding: 20px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
    min-height: 180px;
  }
  .scan-result {
    margin-top: 16px;
    border-radius: var(--radius);
    padding: 14px 16px;
    font-size: 14px;
    font-weight: 600;
    display: none;
  }
  .scan-result.success { background: var(--success-light); color: var(--success); border: 1px solid #6ee7b7; }
  .scan-result.error { background: var(--danger-light); color: var(--danger); border: 1px solid #fca5a5; }

  /* ─── RECENT TABLE ─── */
  .recent-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }

  /* ─── SEARCH BAR ─── */
  .search-bar {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
    flex-wrap: wrap;
  }
  .search-input {
    flex: 1;
    min-width: 200px;
    height: 40px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 0 14px 0 36px;
    font-size: 14px;
    font-family: inherit;
    outline: none;
    background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='m21 21-4.35-4.35'/%3E%3C/svg%3E") 12px center no-repeat;
    color: var(--text);
  }
  .search-input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26,86,219,.1); }
  .select-filter {
    height: 40px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 0 12px;
    font-size: 14px;
    font-family: inherit;
    outline: none;
    background: #fff;
    color: var(--text);
    cursor: pointer;
  }
  .select-filter:focus { border-color: var(--primary); }
  .btn-primary {
    height: 40px;
    padding: 0 18px;
    background: var(--primary);
    color: #fff;
    border: none;
    border-radius: var(--radius);
    font-size: 14px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: background .2s;
    display: flex; align-items: center; gap: 6px;
  }
  .btn-primary:hover { background: var(--primary-dark); }
  .btn-secondary {
    height: 40px;
    padding: 0 16px;
    background: #fff;
    color: var(--text);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    font-size: 14px;
    font-weight: 600;
    font-family: inherit;
    cursor: pointer;
    transition: all .15s;
    display: flex; align-items: center; gap: 6px;
  }
  .btn-secondary:hover { border-color: var(--primary); color: var(--primary); }

  /* ─── MODAL ─── */
  .modal-overlay {
    position: fixed; inset: 0;
    background: rgba(0,0,0,.45);
    z-index: 200;
    display: flex; align-items: center; justify-content: center;
    display: none;
  }
  .modal-overlay.open { display: flex; }
  .modal {
    background: #fff;
    border-radius: var(--radius-lg);
    padding: 28px;
    width: 480px;
    max-width: 95vw;
    box-shadow: var(--shadow-md);
    animation: slideUp .2s ease;
  }
  @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
  .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
  .modal-header h3 { font-size: 18px; font-weight: 700; }
  .modal-close { background: none; border: none; font-size: 20px; cursor: pointer; color: var(--text2); line-height: 1; }
  .modal-footer { display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px; }

  /* ─── CHART BARS ─── */
  .mini-chart { display: flex; align-items: flex-end; gap: 6px; height: 80px; }
  .mini-bar {
    flex: 1;
    background: var(--primary-light);
    border-radius: 4px 4px 0 0;
    position: relative;
    min-height: 8px;
    transition: background .2s;
    cursor: pointer;
  }
  .mini-bar:hover { background: var(--primary); }
  .mini-bar::after {
    content: attr(data-label);
    position: absolute;
    bottom: -20px;
    left: 50%;
    transform: translateX(-50%);
    font-size: 10px;
    color: var(--text3);
    white-space: nowrap;
  }

  /* ─── ATTENDANCE RING ─── */
  .ring-wrap { position: relative; width: 120px; height: 120px; margin: 0 auto 16px; }
  .ring-wrap svg { transform: rotate(-90deg); }
  .ring-center {
    position: absolute;
    inset: 0;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    font-size: 24px; font-weight: 800; color: var(--text);
  }
  .ring-center small { font-size: 11px; color: var(--text2); font-weight: 400; }

  /* ─── PAGE HEADER ─── */
  .page-header { margin-bottom: 24px; }
  .page-header h2 { font-size: 22px; font-weight: 800; color: var(--text); }
  .page-header p { font-size: 14px; color: var(--text2); margin-top: 4px; }

  .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .three-col { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }

  @media (max-width: 900px) {
    .stat-grid { grid-template-columns: 1fr 1fr; }
    .scanner-grid, .recent-grid, .two-col, .three-col { grid-template-columns: 1fr; }
    .login-left { display: none; }
    .login-right { width: 100%; }
  }
</style>
</head>
<body>

<!-- ═══ LOGIN PAGE ═══ -->
<div id="login-page">
  <div class="login-left">
    <div class="login-brand">
      <div class="login-brand-icon">🎓</div>
      <h1>SiAbsen</h1>
      <p>Sistem Informasi Absensi Siswa Modern</p>
    </div>
    <div class="login-features">
      <div class="login-feature">
        <span class="login-feature-icon">📡</span>
        <span>Scan RFID otomatis & real-time</span>
      </div>
      <div class="login-feature">
        <span class="login-feature-icon">📷</span>
        <span>Absensi via QR Code siswa</span>
      </div>
      <div class="login-feature">
        <span class="login-feature-icon">📊</span>
        <span>Laporan & rekap absensi lengkap</span>
      </div>
      <div class="login-feature">
        <span class="login-feature-icon">🔔</span>
        <span>Notifikasi orang tua otomatis</span>
      </div>
    </div>
  </div>
  <div class="login-right" style="overflow-y:auto;max-height:100vh;">
    <!-- Tabs -->
    <div style="width:100%;margin-bottom:8px;">
      <div class="auth-tabs">
        <button class="auth-tab active" id="tab-login" onclick="switchTab('login')">Masuk</button>
        <button class="auth-tab" id="tab-register" onclick="switchTab('register')">Daftar Akun</button>
      </div>
    </div>

    <!-- ── LOGIN PANEL ── -->
    <div class="auth-panel active" id="panel-login">
      <h2 style="margin-bottom:4px;">Selamat Datang 👋</h2>
      <p style="margin-bottom:20px;">Masuk ke sistem absensi sekolah</p>
      <div id="login-error" class="login-error">Username atau password salah!</div>
      <div class="role-grid" style="width:100%;grid-template-columns:1fr 1fr;">
        <div class="role-card active" data-role="admin" onclick="selectRole(this,'admin')">
          <div class="role-icon">👨‍💼</div>
          <div class="role-name">Admin</div>
          <div class="role-desc">Kelola semua data</div>
        </div>
        <div class="role-card" data-role="siswa" onclick="selectRole(this,'siswa')">
          <div class="role-icon">👦</div>
          <div class="role-name">Siswa</div>
          <div class="role-desc">Lihat absensi</div>
        </div>
      </div>
      <div class="form-group" style="width:100%;">
        <label>Username</label>
        <input class="form-input" id="username" type="text" placeholder="Masukkan username" value="admin">
      </div>
      <div class="form-group" style="width:100%;margin-bottom:8px;">
        <label>Password</label>
        <div style="position:relative;">
          <input class="form-input" id="password" type="password" placeholder="Masukkan password" value="admin123" style="padding-right:44px;">
          <button onclick="togglePwd('password','eye-login')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;" id="eye-login">👁</button>
        </div>
      </div>
      <div style="width:100%;display:flex;justify-content:flex-end;margin-bottom:20px;">
        <span style="font-size:13px;color:var(--primary);cursor:pointer;font-weight:600;" onclick="showForgot()">Lupa password?</span>
      </div>
      <button class="btn-login" onclick="doLogin()" style="width:100%;">Masuk ke Sistem</button>
      <div class="login-demo" style="margin-top:16px;">Demo: <span onclick="fillDemo('admin','admin','admin123')">Admin</span> | <span onclick="fillDemo('siswa','siswa','siswa123')">Siswa</span></div>
      <div class="divider">atau</div>
      <p style="font-size:13px;color:var(--text2);margin:0;">Belum punya akun? <span style="color:var(--primary);cursor:pointer;font-weight:600;" onclick="switchTab('register')">Daftar sekarang →</span></p>
    </div>

    <!-- ── REGISTER PANEL ── -->
    <div class="auth-panel" id="panel-register">
      <h2 style="margin-bottom:4px;">Buat Akun Baru ✨</h2>
      <p style="margin-bottom:20px;">Isi data dengan lengkap dan benar</p>

      <!-- Step indicator -->
      <div class="step-indicator" id="step-indicator">
        <div style="display:flex;flex-direction:column;align-items:center;">
          <div class="step-dot active" id="sdot-1">1</div>
          <div class="step-label">Akun</div>
        </div>
        <div class="step-line" id="sline-1"></div>
        <div style="display:flex;flex-direction:column;align-items:center;">
          <div class="step-dot" id="sdot-2">2</div>
          <div class="step-label">Profil</div>
        </div>
        <div class="step-line" id="sline-2"></div>
        <div style="display:flex;flex-direction:column;align-items:center;">
          <div class="step-dot" id="sdot-3">3</div>
          <div class="step-label">Selesai</div>
        </div>
      </div>

      <div id="reg-success" class="login-success" style="width:100%;">✅ Akun berhasil dibuat! Silakan masuk.</div>
      <div id="reg-error" class="login-error" style="width:100%;"></div>

      <!-- Step 1: Account info -->
      <div class="reg-step active" id="reg-step-1" style="width:100%;">
        <div class="form-group">
          <label>Username <span style="color:var(--danger);">*</span></label>
          <input class="form-input" id="reg-username" type="text" placeholder="Buat username unik">
          <div style="font-size:11px;color:var(--text3);margin-top:4px;">Minimal 4 karakter, hanya huruf dan angka</div>
        </div>
        <div class="form-group">
          <label>Email <span style="color:var(--danger);">*</span></label>
          <input class="form-input" id="reg-email" type="email" placeholder="contoh@email.com">
        </div>
        <div class="form-group">
          <label>Password <span style="color:var(--danger);">*</span></label>
          <div style="position:relative;">
            <input class="form-input" id="reg-password" type="password" placeholder="Buat password kuat" oninput="checkStrength()" style="padding-right:44px;">
            <button onclick="togglePwd('reg-password','eye-reg')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;" id="eye-reg">👁</button>
          </div>
          <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
          <div class="strength-label" id="strength-label" style="color:var(--text3);">Masukkan password</div>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label>Konfirmasi Password <span style="color:var(--danger);">*</span></label>
          <div style="position:relative;">
            <input class="form-input" id="reg-password2" type="password" placeholder="Ulangi password" style="padding-right:44px;">
            <button onclick="togglePwd('reg-password2','eye-reg2')" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:16px;" id="eye-reg2">👁</button>
          </div>
        </div>
        <div style="display:flex;gap:10px;margin-top:20px;">
          <button class="btn-login" style="background:#fff;color:var(--primary);border:1.5px solid var(--primary);" onclick="switchTab('login')">← Kembali</button>
          <button class="btn-login" onclick="regStep1Next()">Lanjut →</button>
        </div>
      </div>

      <!-- Step 2: Profile -->
      <div class="reg-step" id="reg-step-2" style="width:100%;">
        <div class="form-group">
          <label>Nama Lengkap <span style="color:var(--danger);">*</span></label>
          <input class="form-input" id="reg-nama" type="text" placeholder="Nama lengkap Anda">
        </div>
        <div class="form-group">
          <label>Pilih Role <span style="color:var(--danger);">*</span></label>
          <div class="role-grid" id="reg-role-grid" style="grid-template-columns:1fr 1fr;">
            <div class="role-card" data-role="siswa" onclick="selectRegRole(this,'siswa')">
              <div class="role-icon">👦</div>
              <div class="role-name">Siswa</div>
              <div class="role-desc">Lihat absensi</div>
            </div>
            <div class="role-card" data-role="ortu" onclick="selectRegRole(this,'ortu')">
              <div class="role-icon">👨‍👩‍👦</div>
              <div class="role-name">Orang Tua</div>
              <div class="role-desc">Pantau absensi</div>
            </div>
          </div>
          <div style="font-size:11px;color:var(--warning);margin-top:4px;">⚠️ Role Admin hanya bisa dibuat oleh admin yang sudah ada</div>
        </div>

        <!-- conditional: siswa fields -->
        <div id="reg-siswa-fields" style="display:none;">
          <div class="form-group">
            <label>NIS (Nomor Induk Siswa)</label>
            <input class="form-input" id="reg-nis" placeholder="Contoh: 2024007">
          </div>
          <div class="form-group">
            <label>Kelas</label>
            <select class="select-filter" id="reg-kelas" style="width:100%;height:44px;">
              <option value="">— Pilih Kelas —</option>
              <option>X-A</option><option>X-B</option><option>XI-A</option><option>XI-B</option><option>XII-A</option><option>XII-B</option>
            </select>
          </div>
        </div>


        <!-- conditional: ortu fields -->
        <div id="reg-ortu-fields" style="display:none;">
          <div class="form-group">
            <label>NIS Anak</label>
            <input class="form-input" id="reg-nis-anak" placeholder="Masukkan NIS anak Anda">
          </div>
          <div class="form-group">
            <label>No. HP / WhatsApp</label>
            <input class="form-input" id="reg-hp" placeholder="08xxxxxxxxxx">
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label>No. HP</label>
          <input class="form-input" id="reg-telp" placeholder="08xxxxxxxxxx (opsional)">
        </div>
        <div style="display:flex;gap:10px;margin-top:20px;">
          <button class="btn-login" style="background:#fff;color:var(--primary);border:1.5px solid var(--primary);" onclick="regGoStep(1)">← Kembali</button>
          <button class="btn-login" onclick="regStep2Next()">Daftar Akun ✨</button>
        </div>
      </div>

      <!-- Step 3: Success -->
      <div class="reg-step" id="reg-step-3" style="width:100%;text-align:center;">
        <div style="font-size:64px;margin-bottom:16px;">🎉</div>
        <h3 style="font-size:20px;font-weight:800;margin-bottom:8px;">Pendaftaran Berhasil!</h3>
        <p style="font-size:14px;color:var(--text2);margin-bottom:6px;">Akun Anda telah berhasil dibuat.</p>
        <div id="reg-summary" style="background:var(--bg);border-radius:var(--radius);padding:16px;margin:16px 0;text-align:left;font-size:13px;line-height:2;"></div>
        <div style="background:var(--warning-light);border:1px solid #fde68a;border-radius:8px;padding:12px 14px;font-size:13px;color:var(--warning);margin-bottom:20px;">
          ⏳ Akun Anda menunggu persetujuan Admin sebelum bisa digunakan
        </div>
        <button class="btn-login" onclick="gotoLoginAfterReg()">Masuk Sekarang →</button>
      </div>

      <div style="margin-top:16px;">
        <p style="font-size:13px;color:var(--text2);text-align:center;">Sudah punya akun? <span style="color:var(--primary);cursor:pointer;font-weight:600;" onclick="switchTab('login')">Masuk di sini →</span></p>
      </div>
    </div>
  </div>
</div>

<!-- Forgot Password Modal -->
<div class="modal-overlay" id="modal-forgot">
  <div class="modal" style="max-width:420px;">
    <div class="modal-header">
      <h3>🔑 Lupa Password</h3>
      <button class="modal-close" onclick="closeModal('modal-forgot')">✕</button>
    </div>
    <div id="forgot-step-1">
      <p style="font-size:14px;color:var(--text2);margin-bottom:20px;">Masukkan email atau username yang terdaftar. Kami akan kirimkan instruksi reset password.</p>
      <div class="form-group">
        <label>Email / Username</label>
        <input class="form-input" id="forgot-input" placeholder="email@contoh.com atau username">
      </div>
      <div class="modal-footer" style="margin-top:16px;">
        <button class="btn-secondary" onclick="closeModal('modal-forgot')">Batal</button>
        <button class="btn-primary" onclick="sendForgot()">Kirim Instruksi →</button>
      </div>
    </div>
    <div id="forgot-step-2" style="display:none;text-align:center;">
      <div style="font-size:48px;margin-bottom:12px;">📨</div>
      <h4 style="margin-bottom:8px;">Email Terkirim!</h4>
      <p style="font-size:13px;color:var(--text2);margin-bottom:20px;">Instruksi reset password telah dikirim ke email Anda. Cek inbox atau folder spam.</p>
      <button class="btn-primary" style="width:100%;justify-content:center;" onclick="closeModal('modal-forgot');document.getElementById('forgot-step-1').style.display='block';document.getElementById('forgot-step-2').style.display='none';">Tutup</button>
    </div>
  </div>
</div>

<!-- ═══ APP ═══ -->
<div id="app">
  <!-- Sidebar -->
  <div class="sidebar">
    <div class="sidebar-brand">
      <div class="sidebar-logo">🎓</div>
      <span>SiAbsen</span>
    </div>
    <nav class="sidebar-nav">
      <div class="nav-section">Menu Utama</div>
      <div class="nav-item active" onclick="showPage('dashboard',this)"><span class="nav-icon">🏠</span>Dashboard</div>
      <div class="nav-item" id="nav-absensi" onclick="showPage('absensi',this)"><span class="nav-icon">📡</span>Scan Absensi<span class="nav-badge" id="badge-absensi">3</span></div>
      <div class="nav-item" onclick="showPage('rekap',this)"><span class="nav-icon">📋</span>Rekap Absensi</div>
      <div class="nav-item admin-only" onclick="showPage('siswa-page',this)"><span class="nav-icon">👥</span>Data Siswa</div>
      <div class="nav-item admin-only guru-only" onclick="showPage('kelas',this)"><span class="nav-icon">🏫</span>Data Kelas</div>
      <div class="nav-section admin-only">Laporan</div>
      <div class="nav-item admin-only" onclick="showPage('laporan',this)"><span class="nav-icon">📊</span>Laporan & Grafik</div>
      <div class="nav-item admin-only" onclick="showPage('export',this)"><span class="nav-icon">📤</span>Export Data</div>
      <div class="nav-section admin-only">Pengaturan</div>
      <div class="nav-item admin-only" onclick="showPage('pengaturan',this)"><span class="nav-icon">⚙️</span>Pengaturan</div>
    </nav>
    <div class="sidebar-footer">
      <div class="user-card">
        <div class="user-avatar" id="sidebar-avatar">AD</div>
        <div class="user-info">
          <div class="user-name" id="sidebar-name">Administrator</div>
          <div class="user-role" id="sidebar-role">Admin Sistem</div>
        </div>
      </div>
    </div>
  </div>

  <div class="main-content">
    <div class="topbar">
      <div class="topbar-title" id="page-title">Dashboard</div>
      <div class="topbar-date" id="topbar-clock"></div>
      <button class="btn-logout" onclick="doLogout()">🚪 Keluar</button>
    </div>

    <!-- ─── DASHBOARD ─── -->
    <div class="page active" id="page-dashboard">
      <div class="page-header">
        <h2>Dashboard Absensi</h2>
        <p id="dashboard-date"></p>
      </div>
      <div class="stat-grid">
        <div class="stat-card blue">
          <div class="stat-icon">👥</div>
          <div class="stat-value">342</div>
          <div class="stat-label">Total Siswa</div>
          <div class="stat-change up">↑ 12 siswa baru</div>
        </div>
        <div class="stat-card green">
          <div class="stat-icon">✅</div>
          <div class="stat-value" id="stat-hadir">0</div>
          <div class="stat-label">Hadir Hari Ini</div>
          <div class="stat-change up" id="stat-hadir-pct">↑ 0%</div>
        </div>
        <div class="stat-card amber">
          <div class="stat-icon">⏰</div>
          <div class="stat-value" id="stat-terlambat">0</div>
          <div class="stat-label">Terlambat</div>
          <div class="stat-change down" id="stat-terlambat-pct"></div>
        </div>
        <div class="stat-card red">
          <div class="stat-icon">❌</div>
          <div class="stat-value" id="stat-absen">0</div>
          <div class="stat-label">Tidak Hadir</div>
          <div class="stat-change down" id="stat-absen-pct"></div>
        </div>
      </div>

      <div class="recent-grid">
        <div class="card">
          <div class="card-header">
            <h3>📋 Absensi Terbaru Hari Ini</h3>
            <span style="font-size:12px;color:var(--text2);" id="last-update-text">Live update</span>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Siswa</th><th>Kelas</th><th>Waktu</th><th>Metode</th><th>Status</th></tr></thead>
              <tbody id="recent-table"></tbody>
            </table>
          </div>
        </div>
        <div>
          <div class="card" style="margin-bottom:20px;">
            <div class="card-header"><h3>📈 Kehadiran Mingguan</h3></div>
            <div class="card-body">
              <div class="mini-chart" id="mini-chart" style="padding-bottom:24px;"></div>
            </div>
          </div>
          <div class="card">
            <div class="card-header"><h3>🎯 Tingkat Kehadiran</h3></div>
            <div class="card-body" style="text-align:center;">
              <div class="ring-wrap">
                <svg width="120" height="120" viewBox="0 0 120 120">
                  <circle cx="60" cy="60" r="50" fill="none" stroke="#e2e8f0" stroke-width="12"/>
                  <circle cx="60" cy="60" r="50" fill="none" stroke="#1a56db" stroke-width="12"
                    stroke-dasharray="314" stroke-dashoffset="47" stroke-linecap="round"/>
                </svg>
                <div class="ring-center">85%<small>Hadir</small></div>
              </div>
              <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:16px;">
                <div style="background:var(--success-light);border-radius:8px;padding:10px;text-align:center;">
                  <div style="font-size:18px;font-weight:800;color:var(--success);" id="ring-hadir">0</div>
                  <div style="font-size:11px;color:var(--text2);">Hadir</div>
                </div>
                <div style="background:var(--danger-light);border-radius:8px;padding:10px;text-align:center;">
                  <div style="font-size:18px;font-weight:800;color:var(--danger);" id="ring-absen">0</div>
                  <div style="font-size:11px;color:var(--text2);">Absen</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ─── ABSENSI / SCAN ─── -->
    <div class="page" id="page-absensi">
      <div class="page-header">
        <h2>Scan Absensi</h2>
        <p id="absensi-desc">Absensi menggunakan RFID atau QR Code</p>
      </div>

      <!-- Tab pilihan metode -->
      <div style="display:flex;gap:10px;margin-bottom:24px;flex-wrap:wrap;">
        <button id="tab-rfid" onclick="switchScanTab('rfid')" style="flex:1;min-width:140px;height:44px;border-radius:var(--radius);border:2px solid var(--primary);background:var(--primary);color:#fff;font-size:14px;font-weight:700;font-family:inherit;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">📡 Scan RFID</button>
        <button id="tab-qr" onclick="switchScanTab('qr')" style="flex:1;min-width:140px;height:44px;border-radius:var(--radius);border:2px solid var(--border);background:#fff;color:var(--text2);font-size:14px;font-weight:700;font-family:inherit;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;">📷 QR Code Saya</button>
        <button id="tab-admin-scan" onclick="switchScanTab('admin')" style="flex:1;min-width:140px;height:44px;border-radius:var(--radius);border:2px solid var(--border);background:#fff;color:var(--text2);font-size:14px;font-weight:700;font-family:inherit;cursor:pointer;align-items:center;justify-content:center;gap:8px;display:none;">⚙️ Kelola Absensi</button>
      </div>

      <!-- PANEL RFID -->
      <div id="panel-rfid">
        <div class="scanner-grid">
          <div class="scanner-box">
            <h4>📡 Scan RFID</h4>
            <p>Tempelkan kartu RFID ke pembaca, atau masukkan UID secara manual</p>
            <div class="rfid-field" id="rfid-tap-area" onclick="simulateRfidTap()">
              <span id="rfid-tap-text">🪪 Tap / Tempelkan Kartu RFID di sini</span>
            </div>
            <input class="rfid-input" id="rfid-manual-input" placeholder="Masukkan UID manual, contoh: A1:B2:C3:D4" oninput="this.value=this.value.toUpperCase()">
            <button class="btn-scan" onclick="processRfid()">📡 Proses RFID</button>
            <div class="scan-result" id="rfid-result"></div>
          </div>
          <div class="scanner-box">
            <h4>📋 Log Scan Hari Ini</h4>
            <p>Riwayat absensi yang berhasil discan</p>
            <div style="max-height:280px;overflow-y:auto;">
              <table style="width:100%;font-size:13px;border-collapse:collapse;">
                <thead><tr>
                  <th style="text-align:left;padding:6px 8px;border-bottom:1px solid var(--border);color:var(--text3);font-size:11px;text-transform:uppercase;">Nama</th>
                  <th style="text-align:left;padding:6px 8px;border-bottom:1px solid var(--border);color:var(--text3);font-size:11px;">Waktu</th>
                  <th style="text-align:left;padding:6px 8px;border-bottom:1px solid var(--border);color:var(--text3);font-size:11px;">Status</th>
                </tr></thead>
                <tbody id="rfid-log-table">
                  <tr><td colspan="3" style="text-align:center;padding:20px;color:var(--text3);">Belum ada scan hari ini</td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- PANEL QR CODE -->
      <div id="panel-qr" style="display:none;">
        <div class="scanner-grid">
          <div class="scanner-box">
            <h4>🪪 QR Code Absensi Saya</h4>
            <p id="qr-card-desc">QR Code unik untuk absensi — tunjukkan ke admin atau scanner</p>
            <div class="qr-display" id="qr-my-code">
              <div style="color:var(--text3);font-size:13px;">Login sebagai siswa untuk melihat QR Code</div>
            </div>
            <div id="qr-my-info" style="background:var(--bg);border-radius:var(--radius);padding:12px;font-size:13px;line-height:1.8;display:none;">
              <div>👤 <strong id="qr-nama"></strong></div>
              <div>📋 NIS: <strong id="qr-nis"></strong></div>
              <div>🏫 Kelas: <strong id="qr-kelas"></strong></div>
            </div>
            <button class="btn-scan" id="btn-download-qr" onclick="downloadQR()" style="margin-top:12px;background:var(--success);display:none;">⬇️ Download QR Code</button>
          </div>
          <div class="scanner-box" id="box-scan-qr" style="display:none;">
            <h4>📷 Verifikasi QR Code Siswa</h4>
            <p>Masukkan kode QR atau NIS siswa untuk mencatat absensi</p>
            <input class="rfid-input" id="qr-scan-input" placeholder="Scan / ketik NIS siswa..." style="margin-bottom:12px;">
            <button class="btn-scan" onclick="processQR()">✅ Verifikasi &amp; Catat Absensi</button>
            <div class="scan-result" id="qr-result"></div>
          </div>
          <div class="scanner-box" id="box-qr-info-siswa">
            <h4>ℹ️ Cara Menggunakan QR Code</h4>
            <p>Panduan penggunaan absensi QR Code</p>
            <div style="display:flex;flex-direction:column;gap:12px;text-align:left;">
              <div style="display:flex;gap:12px;align-items:flex-start;background:var(--primary-light);border-radius:var(--radius);padding:12px;">
                <span style="font-size:22px;">1️⃣</span>
                <div><div style="font-weight:700;font-size:13px;margin-bottom:2px;">Buka halaman ini</div><div style="font-size:12px;color:var(--text2);">Pastikan kamu sudah login sebagai Siswa</div></div>
              </div>
              <div style="display:flex;gap:12px;align-items:flex-start;background:var(--success-light);border-radius:var(--radius);padding:12px;">
                <span style="font-size:22px;">2️⃣</span>
                <div><div style="font-weight:700;font-size:13px;margin-bottom:2px;">Tampilkan QR Code-mu</div><div style="font-size:12px;color:var(--text2);">QR Code unik sudah otomatis muncul di sisi kiri</div></div>
              </div>
              <div style="display:flex;gap:12px;align-items:flex-start;background:var(--warning-light);border-radius:var(--radius);padding:12px;">
                <span style="font-size:22px;">3️⃣</span>
                <div><div style="font-weight:700;font-size:13px;margin-bottom:2px;">Perlihatkan ke Admin</div><div style="font-size:12px;color:var(--text2);">Admin akan scan QR Code-mu untuk mencatat kehadiran</div></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- PANEL KELOLA ABSENSI (Admin only) -->
      <div id="panel-admin-scan" style="display:none;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
          <div class="scanner-box">
            <h4>📊 Rekap Scan Hari Ini</h4>
            <p>Statistik absensi real-time</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
              <div style="background:var(--success-light);border-radius:8px;padding:14px;text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--success);" id="admin-hadir-count">0</div>
                <div style="font-size:12px;color:var(--text2);">✅ Hadir</div>
              </div>
              <div style="background:var(--warning-light);border-radius:8px;padding:14px;text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--warning);" id="admin-telat-count">0</div>
                <div style="font-size:12px;color:var(--text2);">⏰ Terlambat</div>
              </div>
              <div style="background:var(--danger-light);border-radius:8px;padding:14px;text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--danger);" id="admin-absen-count">0</div>
                <div style="font-size:12px;color:var(--text2);">❌ Belum Absen</div>
              </div>
              <div style="background:var(--primary-light);border-radius:8px;padding:14px;text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--primary);" id="admin-izin-count">0</div>
                <div style="font-size:12px;color:var(--text2);">📝 Izin/Sakit</div>
              </div>
            </div>
            <button class="btn-primary" style="width:100%;justify-content:center;" onclick="alert('✅ Laporan absensi hari ini berhasil diexport!')">📥 Export Laporan Hari Ini</button>
          </div>
          <div class="scanner-box">
            <h4>✏️ Input Absensi Manual</h4>
            <p>Catat absensi siswa secara manual (izin/sakit/alpha)</p>
            <div style="display:flex;flex-direction:column;gap:10px;">
              <select class="select-filter" id="admin-manual-siswa" style="width:100%;height:44px;">
                <option value="">— Pilih Siswa —</option>
              </select>
              <select class="select-filter" id="admin-manual-status" style="width:100%;height:44px;">
                <option value="izin">📝 Izin</option>
                <option value="sakit">🤒 Sakit</option>
                <option value="alpha">❌ Alpha</option>
                <option value="hadir">✅ Hadir</option>
              </select>
              <input class="rfid-input" id="admin-manual-ket" placeholder="Keterangan (opsional)">
              <button class="btn-scan" onclick="saveManualAbsen()">💾 Simpan Absensi Manual</button>
              <div class="scan-result" id="manual-result"></div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header">
            <h3>📋 Semua Absensi Hari Ini</h3>
            <div style="display:flex;gap:8px;">
              <input class="search-input" placeholder="Cari siswa..." style="width:200px;height:36px;" oninput="filterScanLog(this.value)">
              <select class="select-filter" style="height:36px;" onchange="filterScanLogStatus(this.value)">
                <option value="">Semua Status</option>
                <option value="Hadir">Hadir</option>
                <option value="Terlambat">Terlambat</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpha">Alpha</option>
              </select>
            </div>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Siswa</th><th>NIS</th><th>Kelas</th><th>Waktu</th><th>Metode</th><th>Status</th><th>Aksi</th></tr></thead>
              <tbody id="admin-scan-table"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ─── REKAP ─── -->
    <div class="page" id="page-rekap">
      <div class="page-header">
        <h2>Rekap Absensi</h2>
        <p>Riwayat dan laporan kehadiran siswa</p>
      </div>
      <div class="search-bar">
        <input class="search-input" placeholder="Cari nama atau NIS siswa..." oninput="filterRekap(this.value)" id="search-rekap">
        <select class="select-filter" onchange="filterRekapKelas(this.value)">
          <option value="">Semua Kelas</option>
          <option>X-A</option><option>X-B</option><option>XI-A</option><option>XI-B</option><option>XII-A</option><option>XII-B</option>
        </select>
        <select class="select-filter" id="filter-bulan">
          <option>April 2025</option><option>Maret 2025</option><option>Februari 2025</option>
        </select>
        <button class="btn-primary" onclick="alert('Export rekap berhasil diunduh!')">📥 Export Excel</button>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>NIS</th><th>Nama Siswa</th><th>Kelas</th>
                <th>Hadir</th><th>Terlambat</th><th>Izin</th><th>Sakit</th><th>Alpha</th>
                <th>% Hadir</th><th>Status</th>
              </tr>
            </thead>
            <tbody id="rekap-table"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ─── DATA SISWA ─── -->
    <div class="page" id="page-siswa-page">
      <div class="page-header"><h2>Data Siswa</h2><p>Kelola data dan informasi siswa</p></div>
      <div class="search-bar">
        <input class="search-input" placeholder="Cari nama, NIS, atau kelas...">
        <select class="select-filter">
          <option>Semua Kelas</option>
          <option>X-A</option><option>X-B</option><option>XI-A</option><option>XI-B</option>
        </select>
        <button class="btn-primary" onclick="openAddStudent()">➕ Tambah Siswa</button>
        <button class="btn-secondary" onclick="alert('Import via Excel berhasil!')">📤 Import Excel</button>
      </div>
      <div class="card">
        <div class="table-wrap">
          <table>
            <thead><tr><th>#</th><th>NIS</th><th>Nama Lengkap</th><th>Kelas</th><th>RFID UID</th><th>No. HP Ortu</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody id="student-table"></tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- ─── DATA KELAS ─── -->
    <div class="page" id="page-kelas">
      <div class="page-header"><h2>Data Kelas</h2><p>Kelola kelas dan wali kelas</p></div>
      <div class="three-col">
        <div class="card" style="padding:20px;text-align:center;">
          <div style="font-size:32px;margin-bottom:8px;">🏫</div>
          <div style="font-size:22px;font-weight:800;">X-A</div>
          <div style="font-size:13px;color:var(--text2);margin:6px 0;">36 Siswa</div>
          <div style="font-size:12px;color:var(--text3);">Wali: Bu Sari, S.Pd</div>
          <div style="display:flex;gap:8px;margin-top:12px;">
            <span class="badge badge-success">Aktif</span>
          </div>
        </div>
        <div class="card" style="padding:20px;text-align:center;">
          <div style="font-size:32px;margin-bottom:8px;">🏫</div>
          <div style="font-size:22px;font-weight:800;">X-B</div>
          <div style="font-size:13px;color:var(--text2);margin:6px 0;">34 Siswa</div>
          <div style="font-size:12px;color:var(--text3);">Wali: Pak Budi, S.Pd</div>
          <div style="display:flex;gap:8px;margin-top:12px;">
            <span class="badge badge-success">Aktif</span>
          </div>
        </div>
        <div class="card" style="padding:20px;text-align:center;">
          <div style="font-size:32px;margin-bottom:8px;">🏫</div>
          <div style="font-size:22px;font-weight:800;">XI-A</div>
          <div style="font-size:13px;color:var(--text2);margin:6px 0;">38 Siswa</div>
          <div style="font-size:12px;color:var(--text3);">Wali: Bu Dewi, M.Pd</div>
          <div style="display:flex;gap:8px;margin-top:12px;">
            <span class="badge badge-success">Aktif</span>
          </div>
        </div>
        <div class="card" style="padding:20px;text-align:center;">
          <div style="font-size:32px;margin-bottom:8px;">🏫</div>
          <div style="font-size:22px;font-weight:800;">XI-B</div>
          <div style="font-size:13px;color:var(--text2);margin:6px 0;">35 Siswa</div>
          <div style="font-size:12px;color:var(--text3);">Wali: Pak Hasan, S.T</div>
          <div style="display:flex;gap:8px;margin-top:12px;">
            <span class="badge badge-success">Aktif</span>
          </div>
        </div>
        <div class="card" style="padding:20px;text-align:center;">
          <div style="font-size:32px;margin-bottom:8px;">🏫</div>
          <div style="font-size:22px;font-weight:800;">XII-A</div>
          <div style="font-size:13px;color:var(--text2);margin:6px 0;">33 Siswa</div>
          <div style="font-size:12px;color:var(--text3);">Wali: Bu Ratna, M.Pd</div>
          <div style="display:flex;gap:8px;margin-top:12px;">
            <span class="badge badge-success">Aktif</span>
          </div>
        </div>
        <div class="card" style="padding:20px;text-align:center;border:2px dashed var(--border);background:var(--bg);cursor:pointer;" onclick="alert('Fitur tambah kelas baru')">
          <div style="font-size:32px;margin-bottom:8px;">➕</div>
          <div style="font-size:16px;font-weight:600;color:var(--text2);">Tambah Kelas</div>
          <div style="font-size:13px;color:var(--text3);margin-top:4px;">Klik untuk menambah</div>
        </div>
      </div>
    </div>

    <!-- ─── LAPORAN ─── -->
    <div class="page" id="page-laporan">
      <div class="page-header"><h2>Laporan & Grafik</h2><p>Analisis kehadiran komprehensif</p></div>
      <div class="stat-grid">
        <div class="stat-card blue"><div class="stat-icon">📅</div><div class="stat-value">22</div><div class="stat-label">Hari Efektif Bulan Ini</div></div>
        <div class="stat-card green"><div class="stat-icon">🏆</div><div class="stat-value">94%</div><div class="stat-label">Kehadiran Tertinggi (XII-A)</div></div>
        <div class="stat-card amber"><div class="stat-icon">⚠️</div><div class="stat-value">12</div><div class="stat-label">Siswa Perlu Perhatian</div></div>
        <div class="stat-card red"><div class="stat-icon">📞</div><div class="stat-value">8</div><div class="stat-label">Belum Konfirmasi Ortu</div></div>
      </div>
      <div class="two-col">
        <div class="card">
          <div class="card-header"><h3>📊 Grafik Kehadiran Per Kelas</h3></div>
          <div class="card-body">
            <div style="display:flex;flex-direction:column;gap:12px;">
              <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;"><span>X-A</span><span>89%</span></div><div style="height:8px;background:var(--border);border-radius:4px;"><div style="height:100%;width:89%;background:var(--primary);border-radius:4px;"></div></div></div>
              <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;"><span>X-B</span><span>85%</span></div><div style="height:8px;background:var(--border);border-radius:4px;"><div style="height:100%;width:85%;background:#0ea5e9;border-radius:4px;"></div></div></div>
              <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;"><span>XI-A</span><span>91%</span></div><div style="height:8px;background:var(--border);border-radius:4px;"><div style="height:100%;width:91%;background:var(--success);border-radius:4px;"></div></div></div>
              <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;"><span>XI-B</span><span>78%</span></div><div style="height:8px;background:var(--border);border-radius:4px;"><div style="height:100%;width:78%;background:var(--warning);border-radius:4px;"></div></div></div>
              <div><div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:4px;"><span>XII-A</span><span>94%</span></div><div style="height:8px;background:var(--border);border-radius:4px;"><div style="height:100%;width:94%;background:var(--success);border-radius:4px;"></div></div></div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><h3>🚨 Siswa Alpha Terbanyak</h3></div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Nama</th><th>Kelas</th><th>Alpha</th><th>Status</th></tr></thead>
              <tbody>
                <tr><td><span class="avatar-sm">RD</span>Rendi D.</td><td>XI-B</td><td style="font-weight:700;color:var(--danger);">8 hari</td><td><span class="badge badge-danger">Kritis</span></td></tr>
                <tr><td><span class="avatar-sm">AN</span>Andi N.</td><td>X-B</td><td style="font-weight:700;color:var(--warning);">5 hari</td><td><span class="badge badge-warning">Perhatian</span></td></tr>
                <tr><td><span class="avatar-sm">FS</span>Fitri S.</td><td>XII-A</td><td style="font-weight:700;color:var(--warning);">4 hari</td><td><span class="badge badge-warning">Perhatian</span></td></tr>
                <tr><td><span class="avatar-sm">YP</span>Yudi P.</td><td>X-A</td><td style="font-weight:700;color:var(--text2);">3 hari</td><td><span class="badge badge-gray">Normal</span></td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ─── EXPORT ─── -->
    <div class="page" id="page-export">
      <div class="page-header"><h2>Export Data</h2><p>Unduh laporan absensi dalam berbagai format</p></div>
      <div class="three-col">
        <div class="card" style="padding:24px;text-align:center;">
          <div style="font-size:48px;margin-bottom:12px;">📊</div>
          <h4 style="font-size:16px;margin-bottom:6px;">Export Excel</h4>
          <p style="font-size:13px;color:var(--text2);margin-bottom:16px;">Data absensi dalam format .xlsx untuk analisis lebih lanjut</p>
          <select class="select-filter" style="width:100%;margin-bottom:12px;"><option>Bulan Ini</option><option>Semester Ini</option><option>Tahun Ajaran</option></select>
          <button class="btn-primary" style="width:100%;justify-content:center;" onclick="alert('✅ File Excel berhasil diunduh!')">📥 Download .xlsx</button>
        </div>
        <div class="card" style="padding:24px;text-align:center;">
          <div style="font-size:48px;margin-bottom:12px;">📄</div>
          <h4 style="font-size:16px;margin-bottom:6px;">Export PDF</h4>
          <p style="font-size:13px;color:var(--text2);margin-bottom:16px;">Laporan resmi dalam format PDF dengan kop surat sekolah</p>
          <select class="select-filter" style="width:100%;margin-bottom:12px;"><option>Semua Kelas</option><option>Per Kelas</option><option>Per Siswa</option></select>
          <button class="btn-primary" style="width:100%;justify-content:center;background:#e11d48;" onclick="alert('✅ File PDF berhasil diunduh!')">📥 Download .pdf</button>
        </div>
        <div class="card" style="padding:24px;text-align:center;">
          <div style="font-size:48px;margin-bottom:12px;">📨</div>
          <h4 style="font-size:16px;margin-bottom:6px;">Kirim ke Email</h4>
          <p style="font-size:13px;color:var(--text2);margin-bottom:16px;">Kirim laporan otomatis ke email kepala sekolah & wali kelas</p>
          <input class="rfid-input" placeholder="Email penerima..." style="margin-bottom:12px;" value="kepala@sekolah.sch.id">
          <button class="btn-primary" style="width:100%;justify-content:center;background:var(--success);" onclick="alert('✅ Laporan berhasil dikirim ke email!')">📤 Kirim Email</button>
        </div>
      </div>
    </div>

    <!-- ─── PENGATURAN ─── -->
    <div class="page" id="page-pengaturan">
      <div class="page-header"><h2>Pengaturan Sistem</h2><p>Konfigurasi sistem absensi</p></div>
      <div class="two-col">
        <div class="card">
          <div class="card-header"><h3>🏫 Info Sekolah</h3></div>
          <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
            <div class="form-group" style="margin:0;"><label>Nama Sekolah</label><input class="form-input" value="SMA Negeri 1 Surabaya"></div>
            <div class="form-group" style="margin:0;"><label>NPSN</label><input class="form-input" value="20532748"></div>
            <div class="form-group" style="margin:0;"><label>Alamat</label><input class="form-input" value="Jl. Wijaya Kusuma No.48, Surabaya"></div>
            <button class="btn-primary" onclick="alert('✅ Pengaturan disimpan!')">💾 Simpan</button>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><h3>⏰ Jam Masuk & Keterlambatan</h3></div>
          <div class="card-body" style="display:flex;flex-direction:column;gap:14px;">
            <div class="form-group" style="margin:0;"><label>Jam Masuk Normal</label><input class="form-input" type="time" value="07:00"></div>
            <div class="form-group" style="margin:0;"><label>Batas Terlambat</label><input class="form-input" type="time" value="07:30"></div>
            <div class="form-group" style="margin:0;"><label>Jam Pulang</label><input class="form-input" type="time" value="15:00"></div>
            <div class="form-group" style="margin:0;"><label>Notifikasi WhatsApp Ortu</label>
              <select class="select-filter" style="width:100%;height:44px;">
                <option>Aktif — Kirim saat terlambat & alpha</option>
                <option>Aktif — Kirim semua aktivitas</option>
                <option>Nonaktif</option>
              </select>
            </div>
            <button class="btn-primary" onclick="alert('✅ Pengaturan disimpan!')">💾 Simpan</button>
          </div>
        </div>
      </div>
    </div>

  </div><!-- main-content -->
</div><!-- #app -->

<!-- Modal Tambah Siswa -->
<div class="modal-overlay" id="modal-add-student">
  <div class="modal">
    <div class="modal-header">
      <h3>➕ Tambah Siswa Baru</h3>
      <button class="modal-close" onclick="closeModal('modal-add-student')">✕</button>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
      <div class="form-group" style="margin:0;"><label>NIS</label><input class="form-input" placeholder="2024006" id="m-nis"></div>
      <div class="form-group" style="margin:0;"><label>NISN</label><input class="form-input" placeholder="0041234567" id="m-nisn"></div>
      <div class="form-group" style="grid-column:1/-1;margin:0;"><label>Nama Lengkap</label><input class="form-input" placeholder="Nama lengkap siswa" id="m-nama"></div>
      <div class="form-group" style="margin:0;"><label>Kelas</label>
        <select class="select-filter" style="width:100%;height:44px;" id="m-kelas">
          <option>X-A</option><option>X-B</option><option>XI-A</option><option>XI-B</option><option>XII-A</option>
        </select>
      </div>
      <div class="form-group" style="margin:0;"><label>Jenis Kelamin</label>
        <select class="select-filter" style="width:100%;height:44px;" id="m-jk">
          <option>Laki-laki</option><option>Perempuan</option>
        </select>
      </div>
      <div class="form-group" style="grid-column:1/-1;margin:0;"><label>RFID UID</label><input class="form-input" placeholder="Contoh: A1:B2:C3:D4" id="m-rfid" style="font-family:'Space Mono',monospace;"></div>
      <div class="form-group" style="grid-column:1/-1;margin:0;"><label>No. HP Orang Tua</label><input class="form-input" placeholder="08xxxxxxxxxx" id="m-hp"></div>
    </div>
    <div class="modal-footer">
      <button class="btn-secondary" onclick="closeModal('modal-add-student')">Batal</button>
      <button class="btn-primary" onclick="saveStudent()">💾 Simpan Siswa</button>
    </div>
  </div>
</div>

<script>
// ─── DATA ───
const USERS = {
  admin:    { pass: 'admin123', name: 'Administrator', role: 'Admin Sistem', abbr: 'AD', pages: 'all' },
  siswa:    { pass: 'siswa123', name: 'Budi Santoso', role: 'Siswa Kelas X-A', abbr: 'BS', pages: ['dashboard','rekap'] },
};

const STUDENTS = [
  { no:1, nis:'2024001', nama:'Budi Santoso', kelas:'X-A', rfid:'A1:B2:C3:D4', hp:'08111111111', status:'Aktif' },
  { no:2, nis:'2024002', nama:'Siti Rahayu', kelas:'X-B', rfid:'E5:F6:G7:H8', hp:'08222222222', status:'Aktif' },
  { no:3, nis:'2024003', nama:'Ahmad Fauzi', kelas:'XI-A', rfid:'I9:J0:K1:L2', hp:'08333333333', status:'Aktif' },
  { no:4, nis:'2024004', nama:'Dewi Kusuma', kelas:'XI-B', rfid:'M3:N4:O5:P6', hp:'08444444444', status:'Aktif' },
  { no:5, nis:'2024005', nama:'Rizky Pratama', kelas:'XII-A', rfid:'Q7:R8:S9:T0', hp:'08555555555', status:'Aktif' },
  { no:6, nis:'2024006', nama:'Maya Indah', kelas:'X-A', rfid:'U1:V2:W3:X4', hp:'08666666666', status:'Aktif' },
];

const REKAP = [
  { nis:'2024001', nama:'Budi Santoso', kelas:'X-A', hadir:18, telat:2, izin:1, sakit:0, alpha:0, pct:90 },
  { nis:'2024002', nama:'Siti Rahayu', kelas:'X-B', hadir:20, telat:0, izin:0, sakit:1, alpha:0, pct:95 },
  { nis:'2024003', nama:'Ahmad Fauzi', kelas:'XI-A', hadir:15, telat:3, izin:2, sakit:1, alpha:0, pct:82 },
  { nis:'2024004', nama:'Dewi Kusuma', kelas:'XI-B', hadir:12, telat:1, izin:0, sakit:3, alpha:5, pct:71 },
  { nis:'2024005', nama:'Rizky Pratama', kelas:'XII-A', hadir:21, telat:0, izin:0, sakit:0, alpha:0, pct:100 },
  { nis:'2024006', nama:'Maya Indah', kelas:'X-A', hadir:17, telat:1, izin:2, sakit:0, alpha:1, pct:85 },
];

let currentRole = 'admin';

// ─── LOGIN ───
function selectRole(el, role) {
  document.querySelectorAll('.role-card').forEach(c => c.classList.remove('active'));
  el.classList.add('active');
  currentRole = role;
  const demos = { admin:['admin','admin123'], siswa:['siswa','siswa123'] };
  document.getElementById('username').value = demos[role][0];
  document.getElementById('password').value = demos[role][1];
}

function fillDemo(role, u, p) {
  currentRole = role;
  document.querySelectorAll('.role-card').forEach(c => c.classList.remove('active'));
  document.querySelector(`[data-role="${role}"]`).classList.add('active');
  document.getElementById('username').value = u;
  document.getElementById('password').value = p;
}

function doLogin() {
  const u = document.getElementById('username').value.trim();
  const p = document.getElementById('password').value;
  const err = document.getElementById('login-error');
  const user = USERS[u];
  if (!user || user.pass !== p) {
    err.style.display = 'block';
    return;
  }
  err.style.display = 'none';
  currentRole = u;
  document.getElementById('sidebar-name').textContent = user.name;
  document.getElementById('sidebar-role').textContent = user.role;
  document.getElementById('sidebar-avatar').textContent = user.abbr;

  // Show/hide nav items
  document.querySelectorAll('.admin-only').forEach(el => {
    el.style.display = (u === 'admin') ? 'flex' : 'none';
  });

  // Tab kelola absensi hanya untuk admin
  const tabAdmin = document.getElementById('tab-admin-scan');
  if (tabAdmin) tabAdmin.style.display = (u === 'admin') ? 'flex' : 'none';

  document.getElementById('login-page').style.display = 'none';
  document.getElementById('app').style.display = 'block';
  initApp();
}

function doLogout() {
  document.getElementById('app').style.display = 'none';
  document.getElementById('login-page').style.display = 'flex';
}

// ─── APP INIT ───
function initApp() {
  updateClock();
  setInterval(updateClock, 1000);
  renderStats();
  renderRecentTable();
  renderMiniChart();
  renderRekapTable(REKAP);
  renderStudentTable(STUDENTS);
  // Init tab admin kelola absensi jika admin
  if (currentRole === 'admin') {
    const tabAdmin = document.getElementById('tab-admin-scan');
    if (tabAdmin) tabAdmin.style.display = 'flex';
  }
  // Default panel RFID aktif
  switchScanTab('rfid');
}

function updateClock() {
  const now = new Date();
  const opts = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
  document.getElementById('topbar-clock').textContent = now.toLocaleTimeString('id-ID');
  document.getElementById('dashboard-date').textContent = now.toLocaleDateString('id-ID', opts);
}

function renderStats() {
  const hadir = 289, telat = 18, absen = 35;
  document.getElementById('stat-hadir').textContent = hadir;
  document.getElementById('stat-hadir-pct').textContent = `↑ ${Math.round(hadir/342*100)}% dari total`;
  document.getElementById('stat-terlambat').textContent = telat;
  document.getElementById('stat-terlambat-pct').textContent = `↓ ${Math.round(telat/342*100)}% dari total`;
  document.getElementById('stat-absen').textContent = absen;
  document.getElementById('stat-absen-pct').textContent = `↓ ${Math.round(absen/342*100)}% dari total`;
  document.getElementById('ring-hadir').textContent = hadir;
  document.getElementById('ring-absen').textContent = absen;
}

const recentData = [
  { nama:'Rizky Pratama', kelas:'XII-A', waktu:'07:02', metode:'RFID', jenis:'Masuk', status:'Hadir' },
  { nama:'Siti Rahayu', kelas:'X-B', waktu:'07:08', metode:'QR Code', jenis:'Masuk', status:'Hadir' },
  { nama:'Ahmad Fauzi', kelas:'XI-A', waktu:'07:34', metode:'RFID', jenis:'Masuk', status:'Terlambat' },
  { nama:'Dewi Kusuma', kelas:'XI-B', waktu:'07:45', metode:'Manual', jenis:'Izin', status:'Izin' },
  { nama:'Budi Santoso', kelas:'X-A', waktu:'07:01', metode:'RFID', jenis:'Masuk', status:'Hadir' },
];

function renderRecentTable() {
  const tbody = document.getElementById('recent-table');
  const inits = n => n.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
  tbody.innerHTML = recentData.map(r => {
    const b = r.status==='Hadir'?'badge-success':r.status==='Terlambat'?'badge-warning':r.status==='Izin'?'badge-info':'badge-danger';
    const mb = r.metode==='RFID'?'badge-info':r.metode==='QR Code'?'badge-gray':'badge-gray';
    return `<tr>
      <td><span class="avatar-sm">${inits(r.nama)}</span>${r.nama}</td>
      <td>${r.kelas}</td>
      <td style="font-family:'Space Mono',monospace;font-size:12px;">${r.waktu}</td>
      <td><span class="badge ${mb}">${r.metode}</span></td>
      <td><span class="badge ${b}">${r.status}</span></td>
    </tr>`;
  }).join('');
}

function renderMiniChart() {
  const days = ['Sen','Sel','Rab','Kam','Jum'];
  const vals = [85,91,88,94,87];
  const max = Math.max(...vals);
  const chart = document.getElementById('mini-chart');
  chart.innerHTML = days.map((d,i) => {
    const h = Math.round((vals[i]/max)*80);
    return `<div class="mini-bar" style="height:${h}px" data-label="${d}" title="${vals[i]}% hadir"></div>`;
  }).join('');
}

function renderRekapTable(data) {
  const tbody = document.getElementById('rekap-table');
  const inits = n => n.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
  tbody.innerHTML = data.map(r => {
    let s, b;
    if (r.pct >= 90) { s='Baik'; b='badge-success'; }
    else if (r.pct >= 75) { s='Cukup'; b='badge-warning'; }
    else { s='Perhatian'; b='badge-danger'; }
    return `<tr>
      <td style="font-family:'Space Mono',monospace;font-size:12px;">${r.nis}</td>
      <td><span class="avatar-sm">${inits(r.nama)}</span>${r.nama}</td>
      <td>${r.kelas}</td>
      <td style="font-weight:700;color:var(--success);">${r.hadir}</td>
      <td style="font-weight:700;color:var(--warning);">${r.telat}</td>
      <td>${r.izin}</td>
      <td>${r.sakit}</td>
      <td style="font-weight:700;color:${r.alpha>0?'var(--danger)':'var(--text)'};">${r.alpha}</td>
      <td>
        <div style="display:flex;align-items:center;gap:6px;">
          <div style="width:60px;height:6px;background:var(--border);border-radius:3px;">
            <div style="height:100%;width:${r.pct}%;background:${r.pct>=90?'var(--success)':r.pct>=75?'var(--warning)':'var(--danger)'};border-radius:3px;"></div>
          </div>
          <span style="font-size:12px;font-weight:700;">${r.pct}%</span>
        </div>
      </td>
      <td><span class="badge ${b}">${s}</span></td>
    </tr>`;
  }).join('');
}

function renderStudentTable(data) {
  const tbody = document.getElementById('student-table');
  const inits = n => n.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
  tbody.innerHTML = data.map((s,i) => `<tr>
    <td>${i+1}</td>
    <td style="font-family:'Space Mono',monospace;font-size:12px;">${s.nis}</td>
    <td><span class="avatar-sm">${inits(s.nama)}</span>${s.nama}</td>
    <td>${s.kelas}</td>
    <td style="font-family:'Space Mono',monospace;font-size:11px;color:var(--text2);">${s.rfid}</td>
    <td>${s.hp}</td>
    <td><span class="badge badge-success">${s.status}</span></td>
    <td>
      <button class="btn-secondary" style="height:30px;padding:0 10px;font-size:12px;" onclick="alert('Edit data ${s.nama}')">✏️</button>
      <button class="btn-secondary" style="height:30px;padding:0 10px;font-size:12px;border-color:var(--danger);color:var(--danger);margin-left:4px;" onclick="if(confirm('Hapus ${s.nama}?'))this.closest('tr').remove()">🗑</button>
    </td>
  </tr>`).join('');
}

// ─── NAVIGATION ───
function showPage(id, navEl) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
  document.getElementById('page-' + id).classList.add('active');
  navEl.classList.add('active');
  const titles = {
    dashboard:'Dashboard', absensi:'Scan Absensi', rekap:'Rekap Absensi',
    'siswa-page':'Data Siswa', kelas:'Data Kelas', laporan:'Laporan & Grafik',
    export:'Export Data', pengaturan:'Pengaturan'
  };
  document.getElementById('page-title').textContent = titles[id] || id;
}



// ─── REKAP FILTER ───
function filterRekap(q) {
  const filtered = REKAP.filter(r => r.nama.toLowerCase().includes(q.toLowerCase()) || r.nis.includes(q));
  renderRekapTable(filtered);
}
function filterRekapKelas(k) {
  const filtered = k ? REKAP.filter(r => r.kelas === k) : REKAP;
  renderRekapTable(filtered);
}

// ─── STUDENT MODAL ───
function openAddStudent() { document.getElementById('modal-add-student').classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function saveStudent() {
  const nama = document.getElementById('m-nama').value.trim();
  if (!nama) { alert('Nama siswa tidak boleh kosong!'); return; }
  const s = {
    no: STUDENTS.length + 1,
    nis: document.getElementById('m-nis').value || '2024' + (STUDENTS.length+1),
    nama,
    kelas: document.getElementById('m-kelas').value,
    rfid: document.getElementById('m-rfid').value || '-',
    hp: document.getElementById('m-hp').value || '-',
    status: 'Aktif'
  };
  STUDENTS.push(s);
  renderStudentTable(STUDENTS);
  closeModal('modal-add-student');
  alert(`✅ Siswa ${nama} berhasil ditambahkan!`);
}

// ─── AUTH TABS ───
function switchTab(tab) {
  document.getElementById('tab-login').classList.toggle('active', tab === 'login');
  document.getElementById('tab-register').classList.toggle('active', tab === 'register');
  document.getElementById('panel-login').classList.toggle('active', tab === 'login');
  document.getElementById('panel-register').classList.toggle('active', tab === 'register');
  if (tab === 'register') regGoStep(1);
}

// ─── TOGGLE PASSWORD ───
function togglePwd(inputId, eyeId) {
  const input = document.getElementById(inputId);
  const eye = document.getElementById(eyeId);
  if (input.type === 'password') {
    input.type = 'text';
    eye.textContent = '🙈';
  } else {
    input.type = 'password';
    eye.textContent = '👁';
  }
}

// ─── PASSWORD STRENGTH ───
function checkStrength() {
  const val = document.getElementById('reg-password').value;
  const fill = document.getElementById('strength-fill');
  const label = document.getElementById('strength-label');
  let score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const levels = [
    { w: '0%',   color: 'var(--border)',   text: 'Masukkan password',   textColor: 'var(--text3)' },
    { w: '25%',  color: 'var(--danger)',   text: 'Lemah',               textColor: 'var(--danger)' },
    { w: '50%',  color: 'var(--warning)',  text: 'Cukup',               textColor: 'var(--warning)' },
    { w: '75%',  color: 'var(--accent)',   text: 'Kuat',                textColor: 'var(--accent)' },
    { w: '100%', color: 'var(--success)',  text: 'Sangat Kuat',         textColor: 'var(--success)' },
  ];
  const lv = val.length === 0 ? levels[0] : levels[score] || levels[1];
  fill.style.width = lv.w;
  fill.style.background = lv.color;
  label.textContent = lv.text;
  label.style.color = lv.textColor;
}

// ─── REGISTER ROLE SELECTION ───
let regSelectedRole = '';
function selectRegRole(el, role) {
  document.querySelectorAll('#reg-role-grid .role-card').forEach(c => c.classList.remove('active'));
  el.classList.add('active');
  regSelectedRole = role;
  document.getElementById('reg-siswa-fields').style.display = role === 'siswa' ? 'block' : 'none';
  document.getElementById('reg-ortu-fields').style.display  = role === 'ortu'  ? 'block' : 'none';
}

// ─── REGISTER STEPS ───
function regGoStep(step) {
  document.querySelectorAll('.reg-step').forEach(s => s.classList.remove('active'));
  document.getElementById('reg-step-' + step).classList.add('active');
  // Update step dots
  for (let i = 1; i <= 3; i++) {
    const dot = document.getElementById('sdot-' + i);
    dot.classList.remove('active', 'done');
    if (i < step) dot.classList.add('done');
    else if (i === step) dot.classList.add('active');
  }
  // Update step lines
  for (let i = 1; i <= 2; i++) {
    const line = document.getElementById('sline-' + i);
    line.classList.toggle('done', i < step);
  }
  document.getElementById('reg-error').style.display = 'none';
}

function regStep1Next() {
  const username = document.getElementById('reg-username').value.trim();
  const email    = document.getElementById('reg-email').value.trim();
  const password = document.getElementById('reg-password').value;
  const password2= document.getElementById('reg-password2').value;
  const err = document.getElementById('reg-error');

  if (username.length < 4 || !/^[a-zA-Z0-9]+$/.test(username)) {
    err.textContent = '⚠️ Username minimal 4 karakter, hanya huruf dan angka!';
    err.style.display = 'block'; return;
  }
  if (USERS[username]) {
    err.textContent = '⚠️ Username sudah digunakan, pilih username lain!';
    err.style.display = 'block'; return;
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    err.textContent = '⚠️ Format email tidak valid!';
    err.style.display = 'block'; return;
  }
  if (password.length < 6) {
    err.textContent = '⚠️ Password minimal 6 karakter!';
    err.style.display = 'block'; return;
  }
  if (password !== password2) {
    err.textContent = '⚠️ Password dan konfirmasi password tidak cocok!';
    err.style.display = 'block'; return;
  }
  regGoStep(2);
}

function regStep2Next() {
  const nama = document.getElementById('reg-nama').value.trim();
  const err  = document.getElementById('reg-error');

  if (!nama) {
    err.textContent = '⚠️ Nama lengkap tidak boleh kosong!';
    err.style.display = 'block'; return;
  }
  if (!regSelectedRole) {
    err.textContent = '⚠️ Silakan pilih role terlebih dahulu!';
    err.style.display = 'block'; return;
  }

  // Build summary
  const username = document.getElementById('reg-username').value.trim();
  const email    = document.getElementById('reg-email').value.trim();
  const password = document.getElementById('reg-password').value;
  const telp     = document.getElementById('reg-telp').value.trim();
  const roleLabels = { siswa:'Siswa', ortu:'Orang Tua' };

  // Save new user to USERS object (so they can login)
  USERS[username] = {
    pass: password,
    name: nama,
    role: roleLabels[regSelectedRole] || regSelectedRole,
    abbr: nama.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2),
    pages: ['dashboard','rekap']
  };

  // Show summary
  let extraInfo = '';
  if (regSelectedRole === 'siswa') {
    const nis   = document.getElementById('reg-nis').value;
    const kelas = document.getElementById('reg-kelas').value;
    if (nis)   extraInfo += `<div>📋 NIS: <strong>${nis}</strong></div>`;
    if (kelas) extraInfo += `<div>🏫 Kelas: <strong>${kelas}</strong></div>`;
  } else if (regSelectedRole === 'ortu') {
    const nisAnak = document.getElementById('reg-nis-anak').value;
    const hp      = document.getElementById('reg-hp').value;
    if (nisAnak) extraInfo += `<div>👦 NIS Anak: <strong>${nisAnak}</strong></div>`;
    if (hp)      extraInfo += `<div>📱 HP: <strong>${hp}</strong></div>`;
  }

  document.getElementById('reg-summary').innerHTML = `
    <div>👤 Username: <strong>${username}</strong></div>
    <div>📧 Email: <strong>${email}</strong></div>
    <div>🏷️ Nama: <strong>${nama}</strong></div>
    <div>🎭 Role: <strong>${roleLabels[regSelectedRole] || regSelectedRole}</strong></div>
    ${telp ? `<div>📱 No. HP: <strong>${telp}</strong></div>` : ''}
    ${extraInfo}
  `;

  regGoStep(3);
}

function gotoLoginAfterReg() {
  switchTab('login');
  // Pre-fill username from registration
  const username = document.getElementById('reg-username').value.trim();
  if (username) {
    document.getElementById('username').value = username;
    document.getElementById('password').value = '';
  }
}

// ─── SCAN ABSENSI ───
let scanLog = []; // log absensi hari ini

function switchScanTab(tab) {
  document.getElementById('panel-rfid').style.display       = tab === 'rfid'  ? 'block' : 'none';
  document.getElementById('panel-qr').style.display         = tab === 'qr'    ? 'block' : 'none';
  document.getElementById('panel-admin-scan').style.display = tab === 'admin' ? 'block' : 'none';

  ['tab-rfid','tab-qr','tab-admin-scan'].forEach(id => {
    const el = document.getElementById(id);
    if (!el) return;
    el.style.background   = 'none';
    el.style.color        = 'var(--text2)';
    el.style.borderColor  = 'var(--border)';
  });
  const active = document.getElementById('tab-' + tab);
  if (active) {
    active.style.background  = 'var(--primary)';
    active.style.color       = '#fff';
    active.style.borderColor = 'var(--primary)';
  }

  // Inisialisasi panel
  if (tab === 'qr')    initQRPanel();
  if (tab === 'admin') initAdminScanPanel();
}

// ── RFID ──
function simulateRfidTap() {
  // Simulasi tap kartu - pilih siswa yang sesuai login atau random
  const siswa = currentRole === 'siswa'
    ? STUDENTS.find(s => s.nama === USERS['siswa'].name) || STUDENTS[0]
    : STUDENTS[Math.floor(Math.random() * STUDENTS.length)];
  if (!siswa) return;
  document.getElementById('rfid-manual-input').value = siswa.rfid;
  const tap = document.getElementById('rfid-tap-area');
  tap.style.background = 'var(--success-light)';
  tap.style.borderColor = 'var(--success)';
  document.getElementById('rfid-tap-text').textContent = `✅ Terdeteksi: ${siswa.rfid}`;
  setTimeout(() => {
    tap.style.background  = 'var(--primary-light)';
    tap.style.borderColor = 'var(--primary)';
    document.getElementById('rfid-tap-text').textContent = '🪪 Tap / Tempelkan Kartu RFID di sini';
  }, 2000);
}

function processRfid() {
  const uid = document.getElementById('rfid-manual-input').value.trim().toUpperCase();
  const result = document.getElementById('rfid-result');
  if (!uid) {
    showScanResult(result, 'error', '⚠️ Masukkan UID RFID terlebih dahulu!');
    return;
  }
  const siswa = STUDENTS.find(s => s.rfid.toUpperCase() === uid);
  if (!siswa) {
    showScanResult(result, 'error', `❌ UID "${uid}" tidak terdaftar di sistem!`);
    return;
  }
  // Cek sudah scan atau belum
  const sudah = scanLog.find(l => l.nis === siswa.nis);
  if (sudah) {
    showScanResult(result, 'error', `⚠️ ${siswa.nama} sudah absen hari ini (${sudah.waktu})`);
    return;
  }
  const now = new Date();
  const waktu = now.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});
  const status = now.getHours() * 60 + now.getMinutes() > 7 * 60 + 30 ? 'Terlambat' : 'Hadir';
  const entry = { nama: siswa.nama, nis: siswa.nis, kelas: siswa.kelas, waktu, metode: 'RFID', status };
  scanLog.push(entry);
  updateRfidLogTable();
  showScanResult(result, 'success', `✅ ${siswa.nama} — ${siswa.kelas} — ${status} (${waktu})`);
  document.getElementById('rfid-manual-input').value = '';
  updateAdminScanCounts();
}

function updateRfidLogTable() {
  const tbody = document.getElementById('rfid-log-table');
  if (!scanLog.length) {
    tbody.innerHTML = '<tr><td colspan="3" style="text-align:center;padding:20px;color:var(--text3);">Belum ada scan hari ini</td></tr>';
    return;
  }
  const inits = n => n.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
  tbody.innerHTML = [...scanLog].reverse().map(l => {
    const b = l.status==='Hadir'?'badge-success':l.status==='Terlambat'?'badge-warning':l.status==='Izin'?'badge-info':l.status==='Sakit'?'badge-gray':'badge-danger';
    return `<tr>
      <td style="padding:6px 8px;border-bottom:1px solid var(--border);"><span class="avatar-sm" style="font-size:10px;width:24px;height:24px;">${inits(l.nama)}</span>${l.nama}</td>
      <td style="padding:6px 8px;border-bottom:1px solid var(--border);font-family:'Space Mono',monospace;font-size:11px;">${l.waktu}</td>
      <td style="padding:6px 8px;border-bottom:1px solid var(--border);"><span class="badge ${b}" style="font-size:10px;">${l.status}</span></td>
    </tr>`;
  }).join('');
}

// ── QR CODE ──
function initQRPanel() {
  const isAdmin = currentRole === 'admin';
  // Tampilkan/sembunyikan box verifikasi admin
  const boxAdmin = document.getElementById('box-scan-qr');
  const boxInfo  = document.getElementById('box-qr-info-siswa');
  if (boxAdmin) boxAdmin.style.display = isAdmin ? 'block' : 'none';
  if (boxInfo)  boxInfo.style.display  = isAdmin ? 'none'  : 'block';

  const qrContainer = document.getElementById('qr-my-code');
  const qrInfo      = document.getElementById('qr-my-info');
  const btnDl       = document.getElementById('btn-download-qr');
  qrContainer.innerHTML = '';

  if (currentRole === 'siswa') {
    const siswa = STUDENTS.find(s => s.nama === USERS['siswa'].name) || STUDENTS[0];
    // Generate QR Code
    const qrData = `SIABSEN:NIS=${siswa.nis}:NAMA=${siswa.nama}:KELAS=${siswa.kelas}`;
    try {
      new QRCode(qrContainer, {
        text: qrData,
        width: 180, height: 180,
        colorDark: '#1a56db', colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
      });
    } catch(e) {
      qrContainer.innerHTML = `<div style="font-size:48px;">📱</div><div style="font-size:12px;color:var(--text2);margin-top:8px;">QR Code: ${siswa.nis}</div>`;
    }
    document.getElementById('qr-nama').textContent  = siswa.nama;
    document.getElementById('qr-nis').textContent   = siswa.nis;
    document.getElementById('qr-kelas').textContent = siswa.kelas;
    if (qrInfo) qrInfo.style.display = 'block';
    if (btnDl)  btnDl.style.display  = 'block';
  } else if (isAdmin) {
    // Admin: tampilkan QR milik admin sendiri
    try {
      new QRCode(qrContainer, {
        text: 'SIABSEN:USER=admin:ROLE=admin',
        width: 180, height: 180,
        colorDark: '#1a56db', colorLight: '#ffffff',
        correctLevel: QRCode.CorrectLevel.H
      });
    } catch(e) {
      qrContainer.innerHTML = `<div style="font-size:48px;">🔑</div><div style="font-size:12px;color:var(--text2);margin-top:8px;">QR Admin</div>`;
    }
    if (qrInfo) {
      qrInfo.style.display = 'block';
      document.getElementById('qr-nama').textContent  = 'Administrator';
      document.getElementById('qr-nis').textContent   = 'ADM-001';
      document.getElementById('qr-kelas').textContent = 'Admin Sistem';
    }
    if (btnDl) btnDl.style.display = 'block';
  }
}

function downloadQR() {
  const canvas = document.querySelector('#qr-my-code canvas');
  if (!canvas) { alert('QR Code belum tersedia'); return; }
  const a = document.createElement('a');
  a.download = `qr-absensi-${currentRole}.png`;
  a.href = canvas.toDataURL('image/png');
  a.click();
}

function processQR() {
  const val    = document.getElementById('qr-scan-input').value.trim();
  const result = document.getElementById('qr-result');
  if (!val) { showScanResult(result, 'error', '⚠️ Masukkan NIS atau kode QR!'); return; }

  // Cari berdasarkan NIS
  const nisMatch = val.match(/NIS=([^:]+)/);
  const nis = nisMatch ? nisMatch[1] : val;
  const siswa = STUDENTS.find(s => s.nis === nis);
  if (!siswa) { showScanResult(result, 'error', `❌ NIS "${nis}" tidak ditemukan di sistem!`); return; }

  const sudah = scanLog.find(l => l.nis === siswa.nis);
  if (sudah) { showScanResult(result, 'error', `⚠️ ${siswa.nama} sudah absen (${sudah.waktu})`); return; }

  const now    = new Date();
  const waktu  = now.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});
  const status = now.getHours() * 60 + now.getMinutes() > 7 * 60 + 30 ? 'Terlambat' : 'Hadir';
  scanLog.push({ nama: siswa.nama, nis: siswa.nis, kelas: siswa.kelas, waktu, metode: 'QR Code', status });
  updateRfidLogTable();
  updateAdminScanTable();
  updateAdminScanCounts();
  showScanResult(result, 'success', `✅ ${siswa.nama} — ${siswa.kelas} — ${status} (${waktu})`);
  document.getElementById('qr-scan-input').value = '';
}

// ── ADMIN SCAN PANEL ──
function initAdminScanPanel() {
  // Isi dropdown siswa
  const sel = document.getElementById('admin-manual-siswa');
  if (sel && sel.options.length <= 1) {
    STUDENTS.forEach(s => {
      const opt = document.createElement('option');
      opt.value = s.nis;
      opt.textContent = `${s.nama} (${s.kelas})`;
      sel.appendChild(opt);
    });
  }
  updateAdminScanTable();
  updateAdminScanCounts();
}

function updateAdminScanCounts() {
  const hadir  = scanLog.filter(l => l.status === 'Hadir').length;
  const telat  = scanLog.filter(l => l.status === 'Terlambat').length;
  const izin   = scanLog.filter(l => l.status === 'Izin' || l.status === 'Sakit').length;
  const absen  = STUDENTS.length - scanLog.length;
  const hEl = document.getElementById('admin-hadir-count');
  const tEl = document.getElementById('admin-telat-count');
  const aEl = document.getElementById('admin-absen-count');
  const iEl = document.getElementById('admin-izin-count');
  if (hEl) hEl.textContent = hadir;
  if (tEl) tEl.textContent = telat;
  if (aEl) aEl.textContent = Math.max(0, absen);
  if (iEl) iEl.textContent = izin;
}

let adminScanFilter = '', adminScanStatusFilter = '';
function updateAdminScanTable() {
  const tbody = document.getElementById('admin-scan-table');
  if (!tbody) return;
  const inits = n => n.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2);
  let data = [...scanLog];
  if (adminScanFilter) data = data.filter(l => l.nama.toLowerCase().includes(adminScanFilter.toLowerCase()) || l.nis.includes(adminScanFilter));
  if (adminScanStatusFilter) data = data.filter(l => l.status === adminScanStatusFilter);
  if (!data.length) {
    tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;padding:24px;color:var(--text3);">Belum ada data absensi hari ini</td></tr>';
    return;
  }
  tbody.innerHTML = data.map((l,i) => {
    const b = l.status==='Hadir'?'badge-success':l.status==='Terlambat'?'badge-warning':l.status==='Izin'?'badge-info':l.status==='Sakit'?'badge-gray':'badge-danger';
    const mb = l.metode==='RFID'?'badge-info':l.metode==='QR Code'?'badge-gray':'badge-warning';
    return `<tr>
      <td><span class="avatar-sm">${inits(l.nama)}</span>${l.nama}</td>
      <td style="font-family:'Space Mono',monospace;font-size:12px;">${l.nis}</td>
      <td>${l.kelas}</td>
      <td style="font-family:'Space Mono',monospace;font-size:12px;">${l.waktu}</td>
      <td><span class="badge ${mb}">${l.metode}</span></td>
      <td><span class="badge ${b}">${l.status}</span></td>
      <td><button class="btn-secondary" style="height:28px;padding:0 8px;font-size:11px;border-color:var(--danger);color:var(--danger);" onclick="hapusScanLog(${i})">🗑</button></td>
    </tr>`;
  }).join('');
}

function hapusScanLog(idx) {
  const real = [...scanLog].reverse();
  const item = real[idx];
  scanLog = scanLog.filter(l => !(l.nis === item.nis && l.waktu === item.waktu));
  updateAdminScanTable();
  updateRfidLogTable();
  updateAdminScanCounts();
}

function filterScanLog(q) { adminScanFilter = q; updateAdminScanTable(); }
function filterScanLogStatus(s) { adminScanStatusFilter = s; updateAdminScanTable(); }

function saveManualAbsen() {
  const nis    = document.getElementById('admin-manual-siswa').value;
  const status = document.getElementById('admin-manual-status').value;
  const result = document.getElementById('manual-result');
  if (!nis) { showScanResult(result, 'error', '⚠️ Pilih siswa terlebih dahulu!'); return; }
  const siswa  = STUDENTS.find(s => s.nis === nis);
  const sudah  = scanLog.find(l => l.nis === nis);
  if (sudah) {
    sudah.status = status.charAt(0).toUpperCase() + status.slice(1);
    sudah.metode = 'Manual';
  } else {
    const now   = new Date();
    const waktu = now.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});
    const statusLabel = { izin:'Izin', sakit:'Sakit', alpha:'Alpha', hadir:'Hadir' }[status] || status;
    scanLog.push({ nama: siswa.nama, nis: siswa.nis, kelas: siswa.kelas, waktu, metode: 'Manual', status: statusLabel });
  }
  updateAdminScanTable();
  updateRfidLogTable();
  updateAdminScanCounts();
  showScanResult(result, 'success', `✅ Absensi ${siswa.nama} berhasil disimpan!`);
  document.getElementById('admin-manual-siswa').value = '';
}

function showScanResult(el, type, msg) {
  el.className = `scan-result ${type}`;
  el.textContent = msg;
  el.style.display = 'block';
  setTimeout(() => { el.style.display = 'none'; }, 4000);
}

// ─── FORGOT PASSWORD ───
function showForgot() {
  document.getElementById('modal-forgot').classList.add('open');
}

function sendForgot() {
  const val = document.getElementById('forgot-input').value.trim();
  if (!val) { alert('⚠️ Masukkan email atau username terlebih dahulu!'); return; }
  document.getElementById('forgot-step-1').style.display = 'none';
  document.getElementById('forgot-step-2').style.display = 'block';
}
</script>
</body>
</html>