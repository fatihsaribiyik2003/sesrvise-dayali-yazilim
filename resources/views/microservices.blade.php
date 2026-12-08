<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>IkuToys | Peluş Oyuncak Mağazası</title>
<style>
:root {
  --bg: #faf7f2;
  --surface: #ffffff;
  --surface-soft: #f4eee5;
  --brand: #911c27;
  --brand-dark: #71131c;
  --brand-soft: #fdf2f3;
  --text: #1c2127;
  --muted: #606a74;
  --border: #e6dfd5;
  --shadow: 0 10px 30px rgba(28, 33, 39, 0.06);
  --shadow-lg: 0 20px 48px rgba(28, 33, 39, 0.14);
  --radius: 16px;
}
* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  font: 15px/1.6 -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
  margin: 0;
  background: var(--bg);
  color: var(--text);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}
a { color: var(--brand); text-decoration: none; }
a:hover { text-decoration: underline; }
[hidden] { display: none !important; }

/* Fixed/Sticky Header */
.topbar {
  position: sticky;
  top: 0;
  z-index: 50;
  background: rgba(255, 255, 255, 0.96);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid var(--border);
  box-shadow: 0 4px 18px rgba(28, 33, 39, 0.05);
}
.topbar-inner {
  max-width: 1220px;
  margin: auto;
  padding: 12px 24px;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
}
.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
}
.brand:hover { text-decoration: none; }
.brand-logo {
  width: 38px;
  height: 38px;
  border-radius: 12px;
  background: linear-gradient(135deg, var(--brand), #c23341);
  color: #fff;
  display: grid;
  place-items: center;
  font-weight: 800;
  font-size: 17px;
  box-shadow: 0 6px 14px rgba(145, 28, 39, 0.25);
}
.brand h1 {
  margin: 0;
  font-size: 21px;
  line-height: 1.1;
  color: var(--brand);
  letter-spacing: -0.4px;
}
.brand span {
  display: block;
  font-size: 11px;
  color: var(--muted);
}
nav {
  display: flex;
  align-items: center;
  gap: 4px;
  flex-wrap: wrap;
}
nav a {
  padding: 8px 14px;
  border-radius: 999px;
  color: var(--text);
  font-weight: 600;
  font-size: 14px;
  transition: background 0.15s, color 0.15s;
}
nav a:hover, nav a.active {
  background: var(--brand-soft);
  color: var(--brand);
  text-decoration: none;
}
.topbar-right {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}
.cart-trigger {
  position: relative;
  background: var(--brand-soft);
  color: var(--brand);
  border: 1px solid #ecc6ca;
  padding: 8px 14px;
  border-radius: 999px;
  font-weight: 700;
  font-size: 14px;
  display: inline-flex;
  align-items: center;
  gap: 7px;
  cursor: pointer;
  transition: background 0.15s, transform 0.1s;
}
.cart-trigger:hover { background: #fbe4e6; }
.cart-badge {
  background: var(--brand);
  color: #fff;
  border-radius: 999px;
  min-width: 21px;
  height: 21px;
  padding: 0 6px;
  font-size: 12px;
  display: inline-grid;
  place-items: center;
}
.identity-pill {
  background: var(--surface-soft);
  border: 1px solid var(--border);
  border-radius: 999px;
  padding: 7px 14px;
  font-size: 13px;
  font-weight: 600;
  color: var(--text);
  margin: 0;
  cursor: pointer;
}
.identity-pill:hover { border-color: var(--brand); color: var(--brand); }

/* Floating Sticky Toast Banner */
.status-wrap {
  position: sticky;
  top: 67px;
  z-index: 40;
  max-width: 1220px;
  width: 100%;
  margin: 12px auto 0;
  padding: 0 24px;
}
#message {
  margin: 0;
  background: #fff8e6;
  border: 1px solid #f3d9a4;
  color: #6b4e16;
  padding: 11px 16px;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 600;
  box-shadow: 0 6px 20px rgba(28, 33, 39, 0.08);
  transition: all 0.2s;
}
#message.is-error { background: #fff1f2; border-color: #fda4af; color: #9f1239; }
#message.is-success { background: #ecfdf5; border-color: #6ee7b7; color: #065f46; }

/* Main Page Container */
main {
  max-width: 1220px;
  width: 100%;
  margin: 0 auto;
  padding: 20px 24px 40px;
  flex: 1;
}
.page-view { animation: fadeIn 0.18s ease; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; transform: translateY(0); } }

/* Hero */
.hero {
  background: linear-gradient(135deg, #fffdf9 0%, #f8ece1 100%);
  border: 1px solid var(--border);
  border-radius: 26px;
  padding: 38px;
  margin-bottom: 26px;
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 32px;
  align-items: center;
  box-shadow: var(--shadow);
}
.hero-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: var(--brand-soft);
  color: var(--brand);
  padding: 6px 14px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.4px;
  margin-bottom: 14px;
}
.hero h2 {
  margin: 0 0 14px;
  font-size: 38px;
  line-height: 1.13;
  letter-spacing: -0.7px;
  color: var(--text);
}
.hero p {
  margin: 0 0 22px;
  color: var(--muted);
  font-size: 16px;
  max-width: 520px;
}
.hero-actions { display: flex; flex-wrap: wrap; gap: 12px; }
.hero-media {
  border-radius: 28px;
  overflow: hidden;
  border: 4px solid #fff;
  box-shadow: 0 18px 40px rgba(28, 33, 39, 0.14);
}
.hero-media img {
  width: 100%;
  height: 440px;
  object-fit: cover;
  object-position: center 20%;
  display: block;
  transition: transform 0.6s ease;
}
.hero-media:hover img { transform: scale(1.03); }
.hero-stats {
  display: flex;
  gap: 28px;
  margin-top: 26px;
  padding-top: 18px;
  border-top: 1px solid var(--border);
}
.hero-stats div strong { display: block; font-size: 20px; color: var(--text); }
.hero-stats div span { font-size: 12px; color: var(--muted); font-weight: 600; }

/* Cards & Grids */
.section-head {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin: 26px 0 16px;
}
.section-head h2 { margin: 0; font-size: 24px; letter-spacing: -0.4px; }
.card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 26px;
  margin-bottom: 22px;
  box-shadow: var(--shadow);
}
.card h2 { margin: 0 0 14px; font-size: 22px; letter-spacing: -0.3px; }
.card h3 { margin: 18px 0 10px; font-size: 16px; color: var(--brand); }
.grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
.feature-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 20px;
  box-shadow: var(--shadow);
}
.feature-card strong { display: block; font-size: 16px; margin-bottom: 6px; }
.feature-card span { font-size: 14px; color: var(--muted); }
.quote-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius);
  padding: 20px;
  box-shadow: var(--shadow);
}
.quote-stars { color: #d97706; letter-spacing: 2px; margin-bottom: 8px; }
.quote-card p { margin: 0 0 10px; font-size: 14px; }
.quote-card small { color: var(--muted); font-weight: 600; }

/* Buttons & Inputs */
input, select, textarea {
  font: inherit;
  padding: 10px 13px;
  border: 1px solid #d5cdc1;
  border-radius: 10px;
  background: #fff;
  color: var(--text);
  width: 100%;
  transition: border-color 0.15s, box-shadow 0.15s;
}
input:focus, select:focus, textarea:focus {
  outline: none;
  border-color: var(--brand);
  box-shadow: 0 0 0 3px rgba(145, 28, 39, 0.12);
}
textarea { min-height: 76px; resize: vertical; }
button, .btn {
  font: inherit;
  font-weight: 600;
  padding: 10px 18px;
  border: 1px solid transparent;
  border-radius: 10px;
  background: var(--brand);
  color: #fff;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  transition: background 0.15s, transform 0.1s;
}
button:hover, .btn:hover { background: var(--brand-dark); text-decoration: none; }
button:active { transform: scale(0.98); }
.btn-secondary { background: var(--surface-soft); color: var(--text); border-color: var(--border); }
.btn-secondary:hover { background: #eae0d2; }
.btn-danger { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
.btn-danger:hover { background: #ffe4e6; }
.btn-sm { padding: 7px 12px; font-size: 13px; border-radius: 8px; }
.btn-block { width: 100%; }
.form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; }
.form-row { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
.form-row input { width: auto; flex: 1; min-width: 180px; }

/* Products */
.cat-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; }
.cat-pill {
  padding: 7px 14px;
  border-radius: 999px;
  background: var(--surface);
  border: 1px solid var(--border);
  color: var(--text);
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}
.cat-pill.active, .cat-pill:hover { background: var(--brand); color: #fff; border-color: var(--brand); }
.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 20px;
}
.product {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 18px;
  padding: 16px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  transition: transform 0.18s, box-shadow 0.18s, border-color 0.18s;
}
.product:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 36px rgba(145, 28, 39, 0.11);
  border-color: #dbb9bd;
}
.product-img-wrap {
  background: var(--bg);
  border-radius: 14px;
  padding: 12px;
  height: 205px;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  cursor: pointer;
}
.product-img-wrap img { max-width: 100%; max-height: 100%; object-fit: contain; }
.product h3 { margin: 2px 0 0; font-size: 16px; line-height: 1.3; color: var(--text); }
.product-meta { display: flex; align-items: baseline; justify-content: space-between; margin: 0; }
.price-tag { font-size: 19px; font-weight: 800; color: var(--brand); }
.stock-pill { font-size: 12px; font-weight: 600; background: #eef6f0; color: #1f6a3a; padding: 3px 10px; border-radius: 999px; }
.product-actions { margin-top: auto; display: flex; gap: 8px; }
.product-actions button { flex: 1; }
#product-detail {
  background: var(--surface);
  border: 1px solid #e6c6ca;
  border-radius: 20px;
  padding: 26px;
  margin-bottom: 24px;
  box-shadow: var(--shadow);
  display: grid;
  grid-template-columns: 320px 1fr;
  gap: 28px;
  align-items: center;
}
#product-detail img {
  width: 100%;
  height: 280px;
  object-fit: contain;
  background: var(--bg);
  border-radius: 16px;
  padding: 12px;
}

/* Auth Centered Box */
.auth-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  max-width: 920px;
  margin: 10px auto;
}
.auth-box {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 20px;
  padding: 28px;
  box-shadow: var(--shadow);
}
.auth-box h2 { margin: 0 0 6px; font-size: 22px; }
.auth-box p.sub { margin: 0 0 18px; color: var(--muted); font-size: 14px; }
.stack { display: flex; flex-direction: column; gap: 12px; }

/* Orders & Admin Rows */
.list-row {
  background: var(--bg);
  border: 1px solid var(--border);
  border-radius: 14px;
  padding: 14px 16px;
  margin: 10px 0;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}
.order-id {
  font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
  font-size: 12px;
  background: #fff;
  border: 1px solid var(--border);
  padding: 3px 8px;
  border-radius: 6px;
  color: var(--muted);
}
.badge {
  display: inline-block;
  padding: 4px 10px;
  border-radius: 999px;
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
}
.badge-pending { background: #fef3c7; color: #92400e; }
.badge-awaiting_payment { background: #dbeafe; color: #1e40af; }
.badge-completed, .badge-shipped, .badge-delivered { background: #d1fae5; color: #065f46; }
.badge-compensated, .badge-compensating, .badge-rejected { background: #ffe4e6; color: #9f1239; }
.badge-default { background: #e5e7eb; color: #374151; }
.btn-group { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }

/* Slide-Over Cart Drawer (Right Modal) */
.drawer-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(28, 33, 39, 0.45);
  backdrop-filter: blur(3px);
  z-index: 90;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.25s ease;
}
.drawer-backdrop.open { opacity: 1; pointer-events: auto; }
.cart-drawer {
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  width: 420px;
  max-width: 94vw;
  background: #fff;
  z-index: 100;
  box-shadow: -12px 0 40px rgba(0, 0, 0, 0.18);
  transform: translateX(100%);
  transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
  display: flex;
  flex-direction: column;
}
.cart-drawer.open { transform: translateX(0); }
.drawer-head {
  padding: 20px 22px;
  border-bottom: 1px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
}
.drawer-head h2 { margin: 0; font-size: 20px; color: var(--brand); }
.drawer-close {
  background: var(--surface-soft);
  color: var(--text);
  width: 34px;
  height: 34px;
  padding: 0;
  border-radius: 50%;
  font-size: 20px;
  line-height: 1;
}
.drawer-body {
  flex: 1;
  overflow-y: auto;
  padding: 18px 22px;
}
.drawer-item {
  border: 1px solid var(--border);
  background: var(--bg);
  border-radius: 14px;
  padding: 12px;
  margin-bottom: 12px;
  display: flex;
  gap: 12px;
  align-items: center;
}
.drawer-item img {
  width: 58px;
  height: 58px;
  object-fit: contain;
  background: #fff;
  border-radius: 10px;
  padding: 4px;
  border: 1px solid var(--border);
}
.drawer-item-info { flex: 1; min-width: 0; }
.drawer-item-info strong { display: block; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.drawer-item-info small { color: var(--brand); font-weight: 700; }
.drawer-item-qty { display: flex; align-items: center; gap: 6px; margin-top: 6px; }
.drawer-item-qty input { width: 64px; padding: 5px 8px; }
.drawer-foot {
  padding: 18px 22px;
  border-top: 1px solid var(--border);
  background: #fffdf9;
}
.drawer-total {
  display: flex;
  justify-content: space-between;
  font-size: 17px;
  font-weight: 800;
  margin-bottom: 14px;
}

/* Standalone Full-Screen Admin Panel (Sidebar Layout - Filament / Vuexy Style) */
body.admin-mode { background: #f1f5f9; }
body.admin-mode .topbar,
body.admin-mode footer { display: none !important; }
body.admin-mode main { max-width: 100%; padding: 0; margin: 0; }
body.admin-mode .status-wrap {
  position: fixed;
  top: 16px;
  right: 24px;
  left: auto;
  width: auto;
  max-width: 460px;
  margin: 0;
  padding: 0;
  z-index: 120;
}
.admin-shell {
  display: flex;
  min-height: 100vh;
}
.admin-sidebar {
  width: 260px;
  background: #0f172a;
  color: #cbd5e1;
  display: flex;
  flex-direction: column;
  padding: 22px 16px;
  position: sticky;
  top: 0;
  height: 100vh;
  flex-shrink: 0;
}
.admin-brand {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 4px 8px 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  margin-bottom: 18px;
}
.admin-brand-icon {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background: linear-gradient(135deg, #911c27, #dc2626);
  color: #fff;
  display: grid;
  place-items: center;
  font-weight: 800;
  font-size: 16px;
}
.admin-brand strong { display: block; color: #fff; font-size: 16px; line-height: 1.1; }
.admin-brand span { font-size: 11px; color: #94a3b8; }
.admin-nav {
  display: flex;
  flex-direction: column;
  gap: 4px;
  flex: 1;
}
.admin-nav-btn {
  width: 100%;
  justify-content: flex-start;
  background: transparent;
  color: #cbd5e1;
  border: none;
  padding: 11px 14px;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 600;
  text-align: left;
}
.admin-nav-btn:hover { background: rgba(255, 255, 255, 0.07); color: #fff; }
.admin-nav-btn.active { background: #911c27; color: #fff; box-shadow: 0 6px 16px rgba(145, 28, 39, 0.35); }
.admin-sidebar-foot {
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  padding-top: 14px;
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.admin-main {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
}
.admin-topbar {
  background: #ffffff;
  border-bottom: 1px solid #e2e8f0;
  padding: 16px 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  position: sticky;
  top: 0;
  z-index: 30;
}
.admin-topbar h2 { margin: 0; font-size: 20px; color: #0f172a; }
.admin-content {
  padding: 26px 28px 48px;
  max-width: 1320px;
  width: 100%;
}
.kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px; }
.kpi-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 18px 20px;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
.kpi-card small { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; color: #64748b; letter-spacing: 0.4px; }
.kpi-card strong { display: block; font-size: 30px; line-height: 1.2; color: #0f172a; margin-top: 6px; }
.kpi-card span.kpi-sub { font-size: 12px; color: #911c27; font-weight: 600; }
.admin-panel-card {
  background: #ffffff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 22px;
  margin-bottom: 20px;
  box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
.admin-panel-card h3 { margin: 0 0 14px; font-size: 17px; color: #0f172a; }
@media (max-width: 900px) {
  .admin-shell { flex-direction: column; }
  .admin-sidebar { width: 100%; height: auto; position: static; }
  .kpi-grid { grid-template-columns: repeat(2, 1fr); }
}

/* Footer */
footer {
  margin-top: auto;
  border-top: 1px solid var(--border);
  background: #fff;
  padding: 20px 24px;
}
.footer-inner {
  max-width: 1220px;
  margin: auto;
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 10px;
  color: var(--muted);
  font-size: 13px;
}

@media (max-width: 900px) {
  .hero, .grid-3, .grid-2, .auth-grid, #product-detail { grid-template-columns: 1fr; }
  .hero h2 { font-size: 28px; }
  .hero-media img { height: 320px; }
}
</style>
</head>
<body>

<!-- TOP NAVIGATION HEADER -->
<header class="topbar">
  <div class="topbar-inner">
    <a class="brand" href="/" data-route="/">
      <div class="brand-logo">İK</div>
      <div>
        <h1>IkuToys</h1>
        <span>Peluş dostlar, güvenli alışveriş</span>
      </div>
    </a>
    <nav id="main-nav">
      <a href="/" data-route="/">Anasayfa</a>
      <a href="/urunler" data-route="/urunler">Ürünler</a>
      <a href="/dashboard" data-route="/dashboard">Hesabım &amp; Siparişler</a>
    </nav>
    <div class="topbar-right">
      <button type="button" class="cart-trigger" id="open-cart-btn">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        Sepetim
        <span class="cart-badge" id="cart-count">0</span>
      </button>
      <p id="identity" class="identity-pill" title="Hesabım sayfasına git">Misafir · Giriş Yap</p>
    </div>
  </div>
</header>

<!-- STICKY STATUS BANNER -->
<div class="status-wrap">
  <p id="message" role="status">Mağazaya hoş geldiniz. Tüm işlemler API Gateway (/api/v1) üzerinden çalışır.</p>
</div>

<main>
  <!-- ==================== SAYFA 1: ANASAYFA (/) ==================== -->
  <div id="page-home" class="page-view">
    <section class="hero">
      <div>
        <span class="hero-badge">Yeni Koleksiyon Yayında · IkuToys</span>
        <h2>Yumuşacık peluş dostlarla her gün daha sıcak.</h2>
        <p>El yapımı sıcaklığında özel tasarım peluş oyuncaklar, uyku arkadaşları ve hediye seçenekleri. Anlık stok rezervasyonu ve güvenli iyzico ödeme altyapısıyla kapınızda.</p>
        <div class="hero-actions">
          <a href="/urunler" data-route="/urunler" class="btn">Koleksiyonu İncele →</a>
          <a href="/dashboard" data-route="/dashboard" class="btn btn-secondary">Hesabım / Giriş Yap</a>
        </div>
        <div class="hero-stats">
          <div><strong>%100</strong><span>El Yapımı</span></div>
          <div><strong>Özel</strong><span>Tasarımlar</span></div>
          <div><strong>Güvenilir</strong><span>Iku Güvencesiyle</span></div>
        </div>
      </div>
      <div class="hero-media">
        <img src="/images/instagramResimleri/iku-marka-yuzu.jpg" alt="IkuToys Marka Yüzü">
      </div>
    </section>

    <div class="section-head">
      <h2>Öne Çıkan Peluşlar</h2>
      <a href="/urunler" data-route="/urunler" class="btn btn-secondary btn-sm">Tüm Ürünleri Gör →</a>
    </div>
    <div id="featured-catalog" class="products-grid"></div>

    <div class="section-head"><h2>Neden IkuToys?</h2></div>
    <div class="grid-3">
      <div class="feature-card">
        <strong>Anlık Stok Rezervasyonu</strong>
        <span>Sipariş oluşturduğunuzda ürün stoğu RabbitMQ Saga akışıyla sizin için güvenle ayrılır.</span>
      </div>
      <div class="feature-card">
        <strong>Güvenli iyzico Ödeme &amp; Telafi</strong>
        <span>Ödeme tamamlanmazsa veya iptal edilirse ayrılan stok otomatik olarak iade edilir.</span>
      </div>
      <div class="feature-card">
        <strong>Uçtan Uca Sipariş Takibi</strong>
        <span>Her siparişin durum geçişlerini ve işlem geçmişini hesabınızdan anlık görüntüleyin.</span>
      </div>
    </div>

    <div class="section-head"><h2>Müşterilerimiz Ne Diyor?</h2></div>
    <div class="grid-3">
      <div class="quote-card">
        <div class="quote-stars">★★★★★</div>
        <p>"Uyku arkadaşı tavşan hem çok yumuşak hem de paketlemesi harikaydı. Sipariş durumunu adım adım görebilmek güven verdi."</p>
        <small>Selin K. · İstanbul</small>
      </div>
      <div class="quote-card">
        <div class="quote-stars">★★★★★</div>
        <p>"Kızımın doğum günü için aldık, görseldekiyle birebir aynı geldi. Kargo süreci çok hızlıydı."</p>
        <small>Mert A. · Ankara</small>
      </div>
      <div class="quote-card">
        <div class="quote-stars">★★★★★</div>
        <p>"Yanlış ürünü sipariş etmiştim, tek tıkla iptal ettim ve stok anında güncellendi. Çok düzenli bir mağaza."</p>
        <small>Elif D. · İzmir</small>
      </div>
    </div>
  </div>

  <!-- ==================== SAYFA 2: ÜRÜNLER (/urunler) ==================== -->
  <div id="page-products" class="page-view" hidden>
    <div class="section-head" style="margin-top:4px;">
      <h2>Ürün Koleksiyonu</h2>
      <form id="search" class="form-row" style="margin:0;">
        <input name="search" placeholder="Peluş, tavşan, ayı ara...">
        <button>Ara</button>
      </form>
    </div>
    <div id="category-pills" class="cat-pills"></div>
    <div id="product-detail" hidden></div>
    <div id="catalog" class="products-grid"></div>
    <div class="form-row" style="justify-content:center;margin-top:22px;">
      <button id="more" class="btn-secondary" hidden>Daha fazla ürün göster</button>
    </div>
  </div>

  <!-- ==================== SAYFA 3: ÖDEME / CHECKOUT (/odeme) ==================== -->
  <div id="page-checkout" class="page-view" hidden>
    <div class="section-head" style="margin-top:4px;">
      <h2>Teslimat &amp; Sipariş Onayı</h2>
      <a href="/urunler" data-route="/urunler" class="btn btn-secondary btn-sm">← Alışverişe Devam Et</a>
    </div>
    <div class="grid-2">
      <div class="card">
        <h2>Teslimat Bilgileri</h2>
        <form id="checkout" class="stack">
          <input name="name" placeholder="Ad soyad" required>
          <input name="email" type="email" placeholder="E-posta" required>
          <input name="phone" placeholder="Telefon (+905551234567)" required>
          <input name="city" placeholder="Şehir" required>
          <textarea name="address" placeholder="Açık teslimat adresi" required></textarea>
          <button class="btn-block">Siparişi Oluştur ve Ödemeye Geç →</button>
        </form>
      </div>
      <div class="card">
        <h2>Sepet Özeti</h2>
        <div id="checkout-summary"></div>
        <small style="display:block;margin-top:12px;">Sipariş oluşturulduğunda stok RabbitMQ Saga ile anında rezerve edilir ve Hesabım sayfasında iyzico ödeme butonu otomatik açılır.</small>
      </div>
    </div>
  </div>

  <!-- ==================== SAYFA 4: HESABIM & SİPARİŞLER (/dashboard) ==================== -->
  <div id="page-account" class="page-view" hidden>
    <!-- Giriş / Kayıt (Oturum kapalıyken) -->
    <div id="auth-guest" class="auth-grid">
      <div class="auth-box">
        <h2>Giriş Yap</h2>
        <p class="sub">Siparişlerinizi takip etmek ve sepetinizi yönetmek için giriş yapın.</p>
        <form id="login" class="stack">
          <input name="email" type="email" placeholder="E-posta" required autocomplete="username">
          <input name="password" type="password" placeholder="Şifre" required autocomplete="current-password">
          <button class="btn-block">Giriş Yap</button>
        </form>
      </div>
      <div class="auth-box">
        <h2>Yeni Hesap Oluştur</h2>
        <p class="sub">Hızlıca üye olun ve güvenli alışverişe başlayın.</p>
        <form id="register" class="stack">
          <input name="name" placeholder="Ad soyad" required>
          <input name="email" type="email" placeholder="E-posta" required>
          <input name="password" type="password" minlength="6" placeholder="Şifre (en az 6 karakter)" required>
          <input name="password_confirmation" type="password" placeholder="Şifre tekrar" required>
          <button class="btn-block btn-secondary">Kayıt Ol</button>
        </form>
      </div>
    </div>

    <!-- Profil & Siparişler (Oturum açıkken) -->
    <div id="customer" hidden>
      <div class="card">
        <div class="section-head" style="margin:0 0 14px;">
          <h2>Profil Bilgilerim</h2>
          <div class="btn-group">
            <button id="refresh" class="btn-secondary btn-sm" hidden>Oturumu yenile</button>
            <button id="logout" class="btn-danger btn-sm" hidden>Çıkış yap</button>
          </div>
        </div>
        <form id="profile" class="form-grid" hidden>
          <input name="name" placeholder="Profil adı" required>
          <input name="email" type="email" placeholder="Profil e-postası" required>
          <input name="phone" placeholder="Profil telefonu">
          <button class="btn-secondary">Profilimi güncelle</button>
        </form>
      </div>

      <div class="card">
        <div class="section-head" style="margin:0 0 12px;">
          <h2>Siparişlerim &amp; Saga Takibi</h2>
          <button id="orders-refresh" class="btn-secondary btn-sm">Siparişleri yenile</button>
        </div>
        <div id="orders"></div>
        <div class="form-row" style="margin-top:12px;">
          <button id="orders-prev" class="btn-secondary btn-sm" hidden>Önceki siparişler</button>
          <button id="orders-next" class="btn-secondary btn-sm" hidden>Sonraki siparişler</button>
        </div>
        <small>Ödeme, stok rezervasyonu tamamlandıktan sonra açılır. Ödeme süresi 30 dakikadır; ödeme başlatılmamışsa rezervasyon otomatik bırakılır.</small>
      </div>
    </div>
  </div>

  <!-- ==================== SAYFA 5: TAM EKRAN AYRI ADMİN PANELİ (/admin) ==================== -->
  <div id="page-admin" class="page-view" hidden>
    <div id="admin-denied" class="card" style="max-width:520px;margin:60px auto;text-align:center;" hidden>
      <h2>Admin Girişi Gerekli</h2>
      <p>Bu yönetim paneline erişmek için <strong>admin</strong> rolüne sahip hesapla giriş yapmalısınız.</p>
      <a href="/dashboard" data-route="/dashboard" class="btn">Giriş Sayfasına Git</a>
    </div>

    <section id="admin" class="admin-shell" hidden>
      <!-- Sol Koyu Sidebar -->
      <aside class="admin-sidebar">
        <div class="admin-brand">
          <div class="admin-brand-icon">İK</div>
          <div>
            <strong>IkuToys Admin</strong>
            <span>Mikroservis Yönetim Paneli</span>
          </div>
        </div>
        <div class="admin-nav">
          <button type="button" class="admin-nav-btn active" data-atab="overview">Genel Bakış</button>
          <button type="button" class="admin-nav-btn" data-atab="orders">Sipariş &amp; Kargo</button>
          <button type="button" class="admin-nav-btn" data-atab="products">Ürün Yönetimi</button>
          <button type="button" class="admin-nav-btn" data-atab="categories">Kategori Yönetimi</button>
          <button type="button" class="admin-nav-btn" data-atab="users">Kullanıcı &amp; Roller</button>
        </div>
        <div class="admin-sidebar-foot">
          <button type="button" id="admin-go-store" class="admin-nav-btn" style="background:rgba(255,255,255,0.06);">Mağazayı Görüntüle ↗</button>
          <button type="button" id="admin-logout-btn" class="admin-nav-btn" style="color:#fda4af;">Çıkış Yap</button>
        </div>
      </aside>

      <!-- Sağ Ana İçerik -->
      <div class="admin-main">
        <div class="admin-topbar">
          <div>
            <h2 id="admin-section-title">Genel Bakış</h2>
            <small id="admin-user-label">Yönetici Oturumu</small>
          </div>
          <div class="btn-group">
            <button type="button" id="admin-refresh-all" class="btn-secondary btn-sm">Verileri Yenile</button>
          </div>
        </div>

        <div class="admin-content">
          <!-- KPI Özet Kartları (Her zaman üstte) -->
          <div class="kpi-grid">
            <div class="kpi-card"><small>Toplam Sipariş</small><strong id="kpi-orders">-</strong><span class="kpi-sub">order-service</span></div>
            <div class="kpi-card"><small>Kargo Bekleyen</small><strong id="kpi-ready-ship">-</strong><span class="kpi-sub">completed</span></div>
            <div class="kpi-card"><small>Toplam Ürün / Kategori</small><strong id="kpi-products">-</strong><span class="kpi-sub" id="kpi-categories-sub">product-service</span></div>
            <div class="kpi-card"><small>Toplam Kullanıcı</small><strong id="kpi-users">-</strong><span class="kpi-sub">user-service</span></div>
          </div>

          <!-- SEKME 0: GENEL BAKIŞ -->
          <div id="atab-overview">
            <div class="admin-panel-card">
              <div class="section-head" style="margin:0 0 12px;">
                <h3 style="margin:0;">Son Siparişler &amp; Hızlı Kargo İşlemleri</h3>
                <button type="button" class="btn-secondary btn-sm" onclick="switchAdminTab('orders')">Tüm Siparişlere Git →</button>
              </div>
              <div id="admin-overview-orders"></div>
            </div>
          </div>

          <!-- SEKME 1: SİPARİŞ & KARGO / TESLİMAT -->
          <div id="atab-orders" hidden>
            <div class="admin-panel-card">
              <div class="section-head" style="margin:0 0 12px;">
                <h3 style="margin:0;">Tüm Siparişler &amp; Kargo / Teslimat Yönetimi</h3>
                <button type="button" id="admin-orders-refresh" class="btn-secondary btn-sm">Yenile</button>
              </div>
              <div id="admin-order-filters" class="cat-pills">
                <button type="button" class="cat-pill active" data-ostatus="">Tümü</button>
                <button type="button" class="cat-pill" data-ostatus="completed">Kargo Bekleyen (completed)</button>
                <button type="button" class="cat-pill" data-ostatus="shipped">Kargoda (shipped)</button>
                <button type="button" class="cat-pill" data-ostatus="delivered">Teslim Edildi (delivered)</button>
                <button type="button" class="cat-pill" data-ostatus="awaiting_payment">Ödeme Bekleyen</button>
                <button type="button" class="cat-pill" data-ostatus="compensated">Telafi Edilen</button>
              </div>
              <div id="admin-orders"></div>
            </div>
          </div>

          <!-- SEKME 2: ÜRÜN YÖNETİMİ -->
          <div id="atab-products" hidden>
            <div class="admin-panel-card">
              <h3>Ürün Oluştur veya Güncelle</h3>
              <form id="product" class="form-grid">
                <input name="id" type="number" placeholder="Güncellenecek ID (yeni için boş)">
                <input name="category_id" type="number" min="1" placeholder="Kategori ID" required>
                <input name="name" placeholder="Ürün adı" required>
                <input name="slug" placeholder="Slug" required>
                <input name="sku" placeholder="SKU" required>
                <input name="price" type="number" step="0.01" min="0" placeholder="Fiyat (TRY)" required>
                <input name="stock" type="number" min="0" placeholder="Stok" required>
                <input name="discount_price" type="number" step="0.01" min="0" placeholder="İndirimli fiyat">
                <select name="is_active"><option value="1">Aktif</option><option value="0">Pasif</option></select>
                <textarea name="description" placeholder="Ürün açıklaması" style="grid-column:1/-1;"></textarea>
                <textarea name="image_url" placeholder="Görsel adresleri (her satıra bir adres)" style="grid-column:1/-1;"></textarea>
                <button style="grid-column:1/-1;">Ürünü Kaydet</button>
              </form>
            </div>
            <div class="admin-panel-card">
              <div class="section-head" style="margin:0 0 12px;">
                <h3 style="margin:0;">Katalogdaki Tüm Ürünler</h3>
                <button id="catalog-admin-refresh" class="btn-secondary btn-sm">Yenile</button>
              </div>
              <div id="catalog-admin"></div>
            </div>
          </div>

          <!-- SEKME 3: KATEGORİ YÖNETİMİ -->
          <div id="atab-categories" hidden>
            <div class="admin-panel-card">
              <h3>Yeni Kategori Ekle</h3>
              <form id="category" class="form-row">
                <input name="name" placeholder="Kategori adı" required>
                <input name="slug" placeholder="Kategori slug" required>
                <button>Kategori Kaydet</button>
              </form>
            </div>
            <div class="admin-panel-card">
              <h3>Mevcut Kategoriler (<span id="kpi-categories">0</span>)</h3>
              <div id="categories"></div>
            </div>
          </div>

          <!-- SEKME 4: KULLANICI & ROL YÖNETİMİ -->
          <div id="atab-users" hidden>
            <div class="admin-panel-card">
              <h3>Yeni Kullanıcı Oluştur</h3>
              <form id="user-create" class="form-grid">
                <input name="name" placeholder="Kullanıcı adı" required>
                <input name="email" type="email" placeholder="Kullanıcı e-postası" required>
                <input name="password" type="password" minlength="8" placeholder="Şifre (min 8)" required>
                <input name="password_confirmation" type="password" placeholder="Şifre tekrarı" required>
                <select name="role"><option value="customer">Müşteri</option><option value="admin">Yönetici</option><option value="superAdmin">Süper Admin</option></select>
                <button>Kullanıcı Oluştur</button>
              </form>
            </div>
            <div class="admin-panel-card">
              <div class="section-head" style="margin:0 0 12px;">
                <h3 style="margin:0;">Kayıtlı Kullanıcılar</h3>
                <button id="users-refresh" class="btn-secondary btn-sm">Yenile</button>
              </div>
              <div id="users"></div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</main>

<!-- SAĞDAN AÇILAN SEPET MODALI (SLIDE-OVER CART DRAWER) -->
<div id="drawer-backdrop" class="drawer-backdrop"></div>
<aside id="cart-drawer" class="cart-drawer" aria-label="Sepetim">
  <div class="drawer-head">
    <h2>Sepetim</h2>
    <button type="button" id="close-cart-btn" class="drawer-close" aria-label="Kapat">×</button>
  </div>
  <div class="drawer-body">
    <div id="cart">Sepetiniz boş.</div>
  </div>
  <div class="drawer-foot">
    <div class="drawer-total">
      <span>Tahmini Toplam</span>
      <span id="cart-total-text">0.00 ₺</span>
    </div>
    <button type="button" id="go-checkout-btn" class="btn-block">Siparişi Tamamla →</button>
  </div>
</aside>

<footer>
  <div class="footer-inner">
    <span>© IkuToys · Peluş Oyuncak Mağazası</span>
    <span>Servis Tabanlı Mimari · Tüm API çağrıları Nginx Gateway (/api/v1) üzerinden yürütülür</span>
  </div>
</footer>

<script>
const base = '/api/v1';
let token = '', user = null, page = 1, query = '', activeCategory = '', checkoutKey = null, orderPage = 1;
let productMap = {}, cartItems = [];
const el = id => document.getElementById(id);

const message = (text, type='info') => {
  const m = el('message');
  m.textContent = text;
  m.classList.remove('is-error', 'is-success');
  if (type === 'error') m.classList.add('is-error');
  if (type === 'success') m.classList.add('is-success');
};

async function api(path, method='GET', body=null, headers={}) {
  const response = await fetch(base + path, {
    method,
    headers: {
      Accept: 'application/json',
      ...(body ? {'Content-Type': 'application/json'} : {}),
      ...(token ? {Authorization: 'Bearer ' + token} : {}),
      ...headers
    },
    ...(body ? {body: JSON.stringify(body)} : {})
  });
  const data = response.status === 204 ? null : await response.json();
  if (!response.ok) {
    const details = data?.errors ? ' — ' + Object.values(data.errors).flat().join(' · ') : '';
    throw new Error((data?.message || 'İşlem tamamlanamadı (' + response.status + ')') + details);
  }
  return data;
}

function action(text, fn, cls='btn-sm') {
  const b = document.createElement('button');
  b.type = 'button';
  b.className = cls;
  b.textContent = text;
  b.onclick = () => run(fn);
  return b;
}
async function run(fn) { try { await fn(); } catch (e) { message(e.message, 'error'); } }
const formData = form => Object.fromEntries(new FormData(form));

/* Drawer Controls */
function openCartDrawer() {
  el('drawer-backdrop').classList.add('open');
  el('cart-drawer').classList.add('open');
  if (token) run(loadCart);
}
function closeCartDrawer() {
  el('drawer-backdrop').classList.remove('open');
  el('cart-drawer').classList.remove('open');
}
el('open-cart-btn').onclick = openCartDrawer;
el('close-cart-btn').onclick = closeCartDrawer;
el('drawer-backdrop').onclick = closeCartDrawer;
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeCartDrawer(); });
el('go-checkout-btn').onclick = () => {
  closeCartDrawer();
  if (!token) { navigate('/dashboard'); message('Sipariş vermek için önce giriş yapın.', 'error'); return; }
  if (!cartItems.length) { navigate('/urunler'); message('Sepetiniz boş, önce ürün ekleyin.', 'error'); return; }
  navigate('/odeme');
};

/* Multi-Page Client Router */
function navigate(path, push=true) {
  if (push && location.pathname !== path) history.pushState({}, '', path);
  const views = ['page-home', 'page-products', 'page-checkout', 'page-account', 'page-admin'];
  views.forEach(id => el(id).hidden = true);

  let activeNav = '/';
  if (path === '/urunler' || path.startsWith('/urunler/')) {
    el('page-products').hidden = false;
    activeNav = '/urunler';
    if (path.startsWith('/urunler/')) run(() => showDetail(decodeURIComponent(path.slice('/urunler/'.length))));
    else el('product-detail').hidden = true;
  } else if (path === '/odeme') {
    el('page-checkout').hidden = false;
    activeNav = '/urunler';
    if (!token) { navigate('/dashboard', true); message('Ödeme için önce giriş yapın.', 'error'); return; }
    prefillCheckout();
    renderCheckoutSummary();
  } else if (path === '/dashboard' || path === '/hesabim') {
    el('page-account').hidden = false;
    activeNav = '/dashboard';
    if (token) run(loadOrders);
  } else if (path === '/admin') {
    el('page-admin').hidden = false;
    activeNav = '/admin';
    const isAdmin = !!(user && (user.roles?.includes('admin') || user.roles?.includes('superAdmin')));
    document.body.classList.toggle('admin-mode', isAdmin);
    el('admin').hidden = !isAdmin;
    el('admin-denied').hidden = isAdmin;
    if (isAdmin) {
      el('admin-user-label').textContent = user.name + ' · ' + user.email;
      run(loadAdminDashboard);
    }
  } else {
    document.body.classList.remove('admin-mode');
    el('page-home').hidden = false;
    activeNav = '/';
  }
  if (path !== '/admin') document.body.classList.remove('admin-mode');

  document.querySelectorAll('#main-nav a').forEach(a => {
    a.classList.toggle('active', a.getAttribute('data-route') === activeNav);
  });
  window.scrollTo({top: 0, behavior: 'smooth'});
}

document.addEventListener('click', e => {
  const link = e.target.closest('a[data-route]');
  if (!link) return;
  e.preventDefault();
  navigate(link.getAttribute('data-route'));
});
el('identity').onclick = () => navigate('/dashboard');
window.addEventListener('popstate', () => navigate(location.pathname, false));

/* Admin Sidebar Navigation */
const ADMIN_TITLES = {
  overview: 'Genel Bakış',
  orders: 'Sipariş & Kargo / Teslimat',
  products: 'Ürün Yönetimi',
  categories: 'Kategori Yönetimi',
  users: 'Kullanıcı & Rol Yönetimi'
};
function switchAdminTab(tab) {
  document.querySelectorAll('.admin-nav-btn[data-atab]').forEach(b => b.classList.toggle('active', b.dataset.atab === tab));
  ['overview', 'orders', 'products', 'categories', 'users'].forEach(t => el('atab-' + t).hidden = t !== tab);
  el('admin-section-title').textContent = ADMIN_TITLES[tab] || 'Admin Dashboard';
  if (tab === 'overview' || tab === 'orders') run(loadAdminOrders);
  if (tab === 'users') run(loadAdminUsers);
  if (tab === 'categories') run(loadCategories);
  if (tab === 'products') run(loadAdminProducts);
}
window.switchAdminTab = switchAdminTab;
document.querySelectorAll('.admin-nav-btn[data-atab]').forEach(btn => {
  btn.onclick = () => switchAdminTab(btn.dataset.atab);
});
el('admin-go-store').onclick = () => navigate('/');
el('admin-logout-btn').onclick = () => el('logout').click();
let adminOrderFilter = '';
document.querySelectorAll('#admin-order-filters .cat-pill').forEach(btn => {
  btn.onclick = () => {
    document.querySelectorAll('#admin-order-filters .cat-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    adminOrderFilter = btn.dataset.ostatus || '';
    run(loadAdminOrders);
  };
});
el('admin-refresh-all').onclick = () => run(loadAdminDashboard);
el('admin-orders-refresh').onclick = () => run(loadAdminOrders);

function badgeFor(status) {
  const s = document.createElement('span');
  const known = ['pending','awaiting_payment','completed','shipped','delivered','compensated','compensating','rejected'];
  s.className = 'badge badge-' + (known.includes(status) ? status : 'default');
  s.textContent = status;
  return s;
}

function saveSession() {
  try { sessionStorage.setItem('ikutoys_auth', JSON.stringify({token, user})); } catch (_) {}
}
function clearSession() {
  try { sessionStorage.removeItem('ikutoys_auth'); } catch (_) {}
}

function session(data, silent=false) {
  token = data.token;
  user = data.user;
  saveSession();
  el('identity').textContent = user.name;
  el('auth-guest').hidden = true;
  ['refresh', 'logout', 'customer', 'profile'].forEach(id => el(id).hidden = false);
  ['name', 'email', 'phone'].forEach(key => { if (el('profile').elements[key]) el('profile').elements[key].value = user[key] || ''; });
  const isAdmin = !!(user.roles && (user.roles.includes('admin') || user.roles.includes('superAdmin')));
  el('admin').hidden = !isAdmin;
  el('admin-denied').hidden = isAdmin;
  run(loadCart);
  run(loadOrders);
  if (!silent) {
    message('Hoş geldiniz, ' + user.name + (isAdmin ? ' (Admin Dashboard açıldı)' : '!'), 'success');
    if (isAdmin) navigate('/admin');
  }
}

function prefillCheckout() {
  if (!user) return;
  const f = el('checkout');
  if (!f.elements.name.value) f.elements.name.value = user.name || '';
  if (!f.elements.email.value) f.elements.email.value = user.email || '';
  if (!f.elements.phone.value) f.elements.phone.value = user.phone || '';
}

['login', 'register'].forEach(id => el(id).onsubmit = e => {
  e.preventDefault();
  run(async () => {
    const data = await api('/auth/' + id, 'POST', formData(e.target));
    session(data.data);
  });
});
el('refresh').onclick = () => run(async () => {
  session((await api('/auth/refresh', 'POST')).data, true);
  message('Oturum yenilendi.', 'success');
});
el('logout').onclick = () => run(async () => {
  try { await api('/auth/logout', 'POST'); } catch (_) {}
  token = ''; user = null; clearSession();
  location.assign('/');
});

const FALLBACK_IMAGES = [
  '/images/3d_teddy_bear_pedestal.jpg',
  '/images/instagramResimleri/pilot-ayicik-onden.jpg',
  '/images/instagramResimleri/mezuniyet-ayicik.jpg',
  '/images/instagramResimleri/premium-hediye-1.jpg'
];
function productImage(p) {
  if (p?.images?.length && p.images[0]?.url) return p.images[0].url;
  const idx = Math.abs(Number(p?.id || 0)) % FALLBACK_IMAGES.length;
  return FALLBACK_IMAGES[idx];
}

/* Product Rendering */
function createProductCard(p) {
  productMap[p.id] = p;
  const box = document.createElement('div');
  box.className = 'product';
  const wrap = document.createElement('div');
  wrap.className = 'product-img-wrap';
  wrap.onclick = () => navigate('/urunler/' + encodeURIComponent(p.slug));
  const img = document.createElement('img');
  img.src = productImage(p);
  img.alt = p.name;
  img.loading = 'lazy';
  img.onerror = () => { img.onerror = null; img.src = FALLBACK_IMAGES[0]; };
  wrap.append(img);
  const name = document.createElement('h3');
  name.textContent = p.name;
  const meta = document.createElement('p');
  meta.className = 'product-meta';
  const price = document.createElement('span');
  price.className = 'price-tag';
  price.textContent = (p.discount_price ?? p.price) + ' ₺';
  const stock = document.createElement('span');
  stock.className = 'stock-pill';
  stock.textContent = 'Stok: ' + p.stock;
  meta.append(price, stock);
  const actions = document.createElement('div');
  actions.className = 'product-actions';
  actions.append(
    action('Sepete ekle', async () => {
      if (!token) { navigate('/dashboard'); throw Error('Sepete eklemek için önce giriş yapın.'); }
      await api('/cart', 'PUT', {product_id: p.id, quantity: 1});
      checkoutKey = null;
      await loadCart();
      message('Ürün sepete eklendi!', 'success');
      openCartDrawer();
    }, ''),
    action('İncele', async () => navigate('/urunler/' + encodeURIComponent(p.slug)), 'btn-secondary btn-sm')
  );
  box.append(wrap, name, meta, actions);
  return box;
}

async function showDetail(slug) {
  const data = await api('/products/by-slug/' + encodeURIComponent(slug));
  const p = data.data;
  productMap[p.id] = p;
  const detail = el('product-detail');
  detail.hidden = false;
  const img = document.createElement('img');
  img.src = productImage(p);
  img.alt = p.name;
  img.onerror = () => { img.onerror = null; img.src = FALLBACK_IMAGES[0]; };
  const right = document.createElement('div');
  const title = document.createElement('h2');
  title.style.margin = '0 0 8px';
  title.textContent = p.name;
  const price = document.createElement('p');
  price.className = 'price-tag';
  price.style.margin = '0 0 12px';
  price.textContent = (p.discount_price ?? p.price) + ' ₺ · Stok: ' + p.stock;
  const desc = document.createElement('p');
  desc.style.color = '#606a74';
  desc.textContent = p.description || 'El yapımı sıcaklığında özel tasarım IkuToys peluş.';
  const btns = document.createElement('div');
  btns.className = 'btn-group';
  btns.style.marginTop = '16px';
  btns.append(
    action('Sepete Ekle', async () => {
      if (!token) { navigate('/dashboard'); throw Error('Sepete eklemek için önce giriş yapın.'); }
      await api('/cart', 'PUT', {product_id: p.id, quantity: 1});
      checkoutKey = null;
      await loadCart();
      message('Ürün sepete eklendi!', 'success');
      openCartDrawer();
    }, ''),
    action('Kapat', async () => { detail.hidden = true; history.pushState({}, '', '/urunler'); }, 'btn-secondary btn-sm')
  );
  right.append(title, price, desc, btns);
  detail.replaceChildren(img, right);
}

async function loadPublicCategories() {
  const data = await api('/categories');
  const wrap = el('category-pills');
  wrap.replaceChildren();
  const allBtn = document.createElement('button');
  allBtn.type = 'button';
  allBtn.className = 'cat-pill' + (!activeCategory ? ' active' : '');
  allBtn.textContent = 'Tümü';
  allBtn.onclick = () => { activeCategory = ''; page = 1; run(loadPublicCategories); run(() => loadProducts()); };
  wrap.append(allBtn);
  data.data.slice(0, 8).forEach(c => {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'cat-pill' + (String(activeCategory) === String(c.id) ? ' active' : '');
    b.textContent = c.name;
    b.onclick = () => { activeCategory = c.id; page = 1; run(loadPublicCategories); run(() => loadProducts()); };
    wrap.append(b);
  });
}

async function loadProducts(append=false) {
  const catParam = activeCategory ? '&category_id=' + activeCategory : '';
  const data = await api('/products?page=' + page + '&per_page=12&search=' + encodeURIComponent(query) + catParam);
  if (!append) el('catalog').replaceChildren();
  data.data.forEach(p => el('catalog').append(createProductCard(p)));
  el('more').hidden = page >= data.last_page;
  if (!append && !query && !activeCategory && el('featured-catalog').children.length === 0) {
    const withImg = data.data.filter(p => p.images?.length > 0);
    const featured = (withImg.length >= 4 ? withImg : data.data).slice(0, 4);
    featured.forEach(p => el('featured-catalog').append(createProductCard(p)));
  }
}

el('search').onsubmit = e => { e.preventDefault(); query = formData(e.target).search; page = 1; run(() => loadProducts()); };
el('more').onclick = () => { page++; run(() => loadProducts(true)); };

/* Cart Drawer & Checkout Summary */
async function loadCart() {
  if (!token) return;
  const data = await api('/cart');
  cartItems = data.data || [];
  const totalQty = cartItems.reduce((s, i) => s + Number(i.quantity || 0), 0);
  el('cart-count').textContent = totalQty;
  el('cart').replaceChildren();
  let sum = 0;
  for (const item of cartItems) {
    const p = productMap[item.product_id];
    const unitPrice = p ? Number(p.discount_price ?? p.price) : 0;
    sum += unitPrice * Number(item.quantity);
    const row = document.createElement('div');
    row.className = 'drawer-item';
    const img = document.createElement('img');
    img.src = productImage(p);
    img.alt = p ? p.name : ('Ürün #' + item.product_id);
    img.onerror = () => { img.onerror = null; img.src = FALLBACK_IMAGES[0]; };
    row.append(img);
    const info = document.createElement('div');
    info.className = 'drawer-item-info';
    const title = document.createElement('strong');
    title.textContent = p ? p.name : ('Ürün #' + item.product_id);
    const priceEl = document.createElement('small');
    priceEl.textContent = unitPrice ? (unitPrice.toFixed(2) + ' ₺ × ' + item.quantity) : ('Adet: ' + item.quantity);
    const qtyRow = document.createElement('div');
    qtyRow.className = 'drawer-item-qty';
    const input = document.createElement('input');
    input.type = 'number'; input.min = 1; input.max = 1000; input.value = item.quantity;
    qtyRow.append(
      input,
      action('Güncelle', async () => { await api('/cart', 'PUT', {product_id: item.product_id, quantity: Number(input.value)}); checkoutKey = null; await loadCart(); }, 'btn-secondary btn-sm'),
      action('Sil', async () => { await api('/cart/' + item.product_id, 'DELETE'); checkoutKey = null; await loadCart(); }, 'btn-danger btn-sm')
    );
    info.append(title, priceEl, qtyRow);
    row.append(info);
    el('cart').append(row);
  }
  if (!cartItems.length) el('cart').textContent = 'Sepetiniz boş.';
  el('cart-total-text').textContent = sum.toFixed(2) + ' ₺';
  renderCheckoutSummary();
}

function renderCheckoutSummary() {
  const box = el('checkout-summary');
  if (!box) return;
  box.replaceChildren();
  if (!cartItems.length) { box.textContent = 'Sepetiniz boş.'; return; }
  let sum = 0;
  cartItems.forEach(item => {
    const p = productMap[item.product_id];
    const unitPrice = p ? Number(p.discount_price ?? p.price) : 0;
    sum += unitPrice * Number(item.quantity);
    const row = document.createElement('div');
    row.className = 'list-row';
    row.innerHTML = '<span><strong>' + (p ? p.name : 'Ürün #' + item.product_id) + '</strong> × ' + item.quantity + '</span><strong>' + (unitPrice * item.quantity).toFixed(2) + ' ₺</strong>';
    box.append(row);
  });
  const tot = document.createElement('div');
  tot.className = 'drawer-total';
  tot.style.marginTop = '14px';
  tot.innerHTML = '<span>Toplam Tutar</span><span>' + sum.toFixed(2) + ' ₺</span>';
  box.append(tot);
}

/* Checkout & Auto-Poll Saga */
el('checkout').onsubmit = e => {
  e.preventDefault();
  run(async () => {
    checkoutKey ||= crypto.randomUUID();
    const data = await api('/checkout', 'POST', formData(e.target), {'X-Idempotency-Key': checkoutKey});
    checkoutKey = null;
    await loadCart();
    navigate('/dashboard');
    message('Sipariş oluşturuldu (' + data.data.id + '). Stok rezervasyonu bekleniyor...', 'success');
    await loadOrders();
    for (let i = 0; i < 6; i++) {
      await new Promise(r => setTimeout(r, 1500));
      await loadOrders();
      const cur = await api('/orders/' + data.data.id);
      if (cur.data.status !== 'pending') {
        message('Sipariş durumu: ' + cur.data.status + (cur.data.status === 'awaiting_payment' ? ' — Şimdi "iyzico ile Öde" butonuna basabilirsiniz!' : ''), cur.data.status === 'rejected' ? 'error' : 'success');
        break;
      }
    }
  });
};

/* Orders & Saga Transitions */
async function loadOrders() {
  if (!token) return;
  const data = await api('/orders?page=' + orderPage);
  el('orders').replaceChildren();
  el('orders-prev').hidden = orderPage <= 1;
  el('orders-next').hidden = orderPage >= data.last_page;
  if (!data.data.length) { el('orders').textContent = 'Henüz siparişiniz bulunmuyor.'; return; }
  for (const order of data.data) {
    const row = document.createElement('div');
    row.className = 'list-row';
    const info = document.createElement('div');
    info.className = 'btn-group';
    const idSpan = document.createElement('span');
    idSpan.className = 'order-id';
    idSpan.textContent = order.id;
    const amt = document.createElement('strong');
    amt.textContent = order.total_amount + ' TRY';
    info.append(idSpan, badgeFor(order.status), amt);
    if (order.recovery_reason) {
      const note = document.createElement('small');
      note.textContent = 'İnceleniyor: ' + order.recovery_reason;
      info.append(note);
    }
    const btns = document.createElement('div');
    btns.className = 'btn-group';
    btns.append(action('Akış detayları', async () => {
      const details = await api('/orders/' + order.id);
      message(details.transitions.map(t => t.from_state + ' → ' + t.to_state).join(' | ') || 'Stok rezervasyonu bekleniyor.');
    }, 'btn-secondary btn-sm'));
    if (order.status === 'awaiting_payment') {
      btns.append(action('iyzico ile Öde', async () => {
        const number = prompt('iyzico alıcı doğrulaması için 11 haneli T.C. kimlik numarası:', '11111111111');
        if (!number) return;
        message('iyzico ödeme sayfası hazırlanıyor...');
        const result = await api('/orders/' + order.id + '/payment', 'POST', {identity_number: number});
        location.assign(result.data.payment_url);
      }, 'btn-sm'));
    }
    if (order.status === 'awaiting_payment' && !order.payment_url && !order.payment_initializing) {
      btns.append(action('Siparişi iptal et', async () => {
        await api('/orders/' + order.id + '/cancel', 'POST');
        message('İptal isteği gönderildi, Saga telafisi işleniyor...', 'info');
        await new Promise(r => setTimeout(r, 1500));
        await loadOrders();
      }, 'btn-danger btn-sm'));
    }
    if ((user?.roles?.includes('admin') || user?.roles?.includes('superAdmin')) && ['completed', 'shipped'].includes(order.status)) {
      btns.append(action(order.status === 'completed' ? 'Kargoya verildi' : 'Teslim edildi', async () => {
        await api('/orders/' + order.id + '/status', 'PATCH', {status: order.status === 'completed' ? 'shipped' : 'delivered'});
        await loadOrders();
      }, 'btn-sm'));
    }
    row.append(info, btns);
    el('orders').append(row);
  }
}

el('orders-refresh').onclick = () => run(loadOrders);
el('orders-prev').onclick = () => { orderPage--; run(loadOrders); };
el('orders-next').onclick = () => { orderPage++; run(loadOrders); };
el('profile').onsubmit = e => {
  e.preventDefault();
  run(async () => {
    const result = await api('/users/' + user.id, 'PATCH', formData(e.target));
    user = {...user, ...result.data};
    saveSession();
    el('identity').textContent = user.name;
    message('Profil güncellendi.', 'success');
  });
};

/* Admin Handlers */
async function loadAdminDashboard() {
  await Promise.all([loadAdminOrders(), loadAdminProducts(), loadCategories(), loadAdminUsers()]);
}
function buildAdminOrderRow(order) {
  const row = document.createElement('div'); row.className = 'list-row';
  const info = document.createElement('div'); info.className = 'btn-group';
  const idSpan = document.createElement('span'); idSpan.className = 'order-id'; idSpan.textContent = order.id;
  const customer = document.createElement('span');
  customer.textContent = (order.shipping?.name || ('Kullanıcı #' + order.user_id)) + (order.shipping?.city ? ' (' + order.shipping.city + ')' : '');
  const amt = document.createElement('strong'); amt.textContent = order.total_amount + ' TRY';
  info.append(idSpan, badgeFor(order.status), customer, amt);
  const btns = document.createElement('div'); btns.className = 'btn-group';
  btns.append(action('Akış detayları', async () => {
    const details = await api('/orders/' + order.id);
    message(details.transitions.map(t => t.from_state + ' → ' + t.to_state).join(' | ') || 'Geçiş kaydı yok.');
  }, 'btn-secondary btn-sm'));
  if (order.status === 'completed') {
    btns.append(action('Kargoya Ver', async () => {
      await api('/orders/' + order.id + '/status', 'PATCH', {status: 'shipped'});
      message('Sipariş kargoya verildi (shipped).', 'success');
      await loadAdminOrders();
    }, 'btn-sm'));
  }
  if (order.status === 'shipped') {
    btns.append(action('Teslim Edildi İşaretle', async () => {
      await api('/orders/' + order.id + '/status', 'PATCH', {status: 'delivered'});
      message('Sipariş teslim edildi (delivered).', 'success');
      await loadAdminOrders();
    }, 'btn-sm'));
  }
  row.append(info, btns);
  return row;
}
async function loadAdminOrders() {
  const data = await api('/orders?per_page=50');
  el('kpi-orders').textContent = data.total ?? data.data.length;
  el('kpi-ready-ship').textContent = data.data.filter(o => o.status === 'completed').length;
  el('admin-overview-orders').replaceChildren();
  data.data.slice(0, 6).forEach(order => el('admin-overview-orders').append(buildAdminOrderRow(order)));
  if (!data.data.length) el('admin-overview-orders').textContent = 'Henüz sipariş yok.';
  const rows = adminOrderFilter ? data.data.filter(o => o.status === adminOrderFilter) : data.data;
  el('admin-orders').replaceChildren();
  if (!rows.length) { el('admin-orders').textContent = 'Bu filtrede sipariş bulunmuyor.'; return; }
  rows.forEach(order => el('admin-orders').append(buildAdminOrderRow(order)));
}
async function loadCategories() {
  const data = (await api('/categories/admin/list')).data;
  el('kpi-categories').textContent = data.length;
  if (el('kpi-categories-sub')) el('kpi-categories-sub').textContent = data.length + ' kategori · product-service';
  el('categories').replaceChildren();
  data.forEach(c => {
    const row = document.createElement('div'); row.className = 'list-row';
    const left = document.createElement('div'); left.className = 'form-row';
    const id = document.createElement('strong'); id.textContent = '#' + c.id;
    const name = document.createElement('input'); name.value = c.name;
    const slug = document.createElement('input'); slug.value = c.slug;
    left.append(id, name, slug);
    const right = document.createElement('div'); right.className = 'btn-group';
    right.append(
      action('Güncelle', async () => { await api('/categories/' + c.id, 'PATCH', {name: name.value, slug: slug.value}); message('Kategori güncellendi.', 'success'); }, 'btn-secondary btn-sm'),
      action('Sil', async () => { await api('/categories/' + c.id, 'DELETE'); await loadCategories(); }, 'btn-danger btn-sm')
    );
    row.append(left, right);
    el('categories').append(row);
  });
}
el('category').onsubmit = e => { e.preventDefault(); run(async () => { await api('/categories', 'POST', formData(e.target)); await loadCategories(); message('Kategori oluşturuldu.', 'success'); }); };
el('product').onsubmit = e => {
  e.preventDefault();
  run(async () => {
    const data = formData(e.target); const id = data.id; delete data.id;
    data.discount_price = data.discount_price || null; data.is_active = data.is_active === '1';
    if (data.image_url) data.images = data.image_url.split('\n').map(s => s.trim()).filter(Boolean);
    delete data.image_url;
    await api('/products' + (id ? '/' + id : ''), id ? 'PATCH' : 'POST', data);
    await loadProducts(); await loadAdminProducts();
    message('Ürün kaydedildi.', 'success');
  });
};
async function loadAdminProducts() {
  const data = await api('/products/admin/list?per_page=100');
  el('kpi-products').textContent = data.total ?? data.data.length;
  el('catalog-admin').replaceChildren();
  data.data.forEach(p => {
    const row = document.createElement('div'); row.className = 'list-row';
    const info = document.createElement('span');
    info.textContent = '#' + p.id + ' · ' + p.name + ' · ' + p.price + ' ₺ · Stok: ' + p.stock + ' · ' + (p.is_active ? 'Aktif' : 'Pasif');
    const btns = document.createElement('div'); btns.className = 'btn-group';
    btns.append(
      action('Düzenle', async () => {
        const form = el('product');
        ['id','category_id','name','slug','sku','price','discount_price','stock','description'].forEach(k => form.elements[k].value = p[k] ?? '');
        form.elements.is_active.value = p.is_active ? '1' : '0';
        form.elements.image_url.value = (p.images || []).map(i => i.url).join('\n');
        form.scrollIntoView({behavior: 'smooth'});
      }, 'btn-secondary btn-sm'),
      action('Sil', async () => { await api('/products/' + p.id, 'DELETE'); await loadAdminProducts(); await loadProducts(); }, 'btn-danger btn-sm')
    );
    row.append(info, btns);
    el('catalog-admin').append(row);
  });
}
el('catalog-admin-refresh').onclick = () => run(loadAdminProducts);
el('user-create').onsubmit = e => { e.preventDefault(); run(async () => { await api('/users', 'POST', formData(e.target)); message('Kullanıcı oluşturuldu.', 'success'); await loadAdminUsers(); }); };
async function loadAdminUsers() {
  const result = await api('/users?per_page=50');
  el('kpi-users').textContent = result.meta?.total ?? result.data.length;
  el('users').replaceChildren();
  result.data.forEach(u => {
    const row = document.createElement('div'); row.className = 'list-row';
    const info = document.createElement('span'); info.textContent = '#' + u.id + ' · ' + u.name + ' · ' + u.email;
    const btns = document.createElement('div'); btns.className = 'btn-group';
    const select = document.createElement('select'); select.style.width = 'auto';
    ['customer', 'admin', 'superAdmin'].forEach(r => { const o = document.createElement('option'); o.value = r; o.textContent = r; select.append(o); });
    select.value = u.roles?.[0]?.name || 'customer';
    btns.append(
      select,
      action('Rolü kaydet', async () => { await api('/users/' + u.id + '/role', 'PUT', {role: select.value}); message('Rol güncellendi.', 'success'); }, 'btn-secondary btn-sm'),
      action('Sil', async () => { await api('/users/' + u.id, 'DELETE'); await loadAdminUsers(); }, 'btn-danger btn-sm')
    );
    row.append(info, btns);
    el('users').append(row);
  });
}
el('users-refresh').onclick = () => run(loadAdminUsers);

/* Initial Boot */
run(async () => {
  await Promise.all([loadPublicCategories(), loadProducts()]);
  try {
    const saved = JSON.parse(sessionStorage.getItem('ikutoys_auth') || 'null');
    if (saved?.token && saved?.user) session(saved, true);
  } catch (_) {}

  const params = new URLSearchParams(location.search);
  if (params.get('payment_status')) {
    const ps = params.get('payment_status'), oid = params.get('order_id') || '';
    const ok = ['confirming', 'completed'].includes(ps);
    navigate('/dashboard', true);
    message((ok ? 'Ödeme başarıyla alındı! ' : 'Ödeme sonucu: ') + 'Sipariş ' + oid + ' → ' + ps, ok ? 'success' : 'error');
    return;
  }
  navigate(location.pathname, false);
});
</script>
</body>
</html>
