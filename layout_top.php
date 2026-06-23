<!-- ============================================================
     SIDEBAR + TOPBAR PARTIAL  —  include di setiap halaman
     Requires: $page_active, $page_title, $page_breadcrumb
     ============================================================ -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

<style>
:root{
  --primary:#4f46e5;
  --primary-light:#eef2ff;
  --primary-mid:#818cf8;
  --text:#1e293b;
  --text2:#475569;
  --text3:#94a3b8;
  --border:#e2e8f0;
  --bg:#f1f5f9;
  --white:#ffffff;
  --sidebar-w:248px;

  /* card colors */
  --c1-from:#4f46e5; --c1-to:#818cf8;
  --c2-from:#0ea5e9; --c2-to:#38bdf8;
  --c3-from:#f97316; --c3-to:#fb923c;
  --c4-from:#a855f7; --c4-to:#c084fc;
  --c5-from:#10b981; --c5-to:#34d399;
  --c6-from:#ef4444; --c6-to:#f87171;
}

*{box-sizing:border-box;margin:0;padding:0;}

body{
  font-family:'Plus Jakarta Sans',sans-serif;
  background:var(--bg);
  color:var(--text);
  display:flex;
  min-height:100vh;
}

/* ── SIDEBAR ── */
.sidebar{
  width:var(--sidebar-w);
  background:var(--white);
  border-right:1px solid var(--border);
  min-height:100vh;
  position:fixed;
  top:0;left:0;bottom:0;
  display:flex;flex-direction:column;
  z-index:200;
  overflow-y:auto;
}

.sb-brand{
  padding:20px 20px 16px;
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;gap:12px;
}

.sb-logo{
  width:40px;height:40px;
  background:linear-gradient(135deg,var(--primary),var(--primary-mid));
  border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  color:white;font-size:18px;
  flex-shrink:0;
}

.sb-brand-name{font-weight:800;font-size:15px;color:var(--text);line-height:1.2;}
.sb-brand-sub{font-size:11px;color:var(--text3);}

.sb-nav{padding:14px 12px;flex:1;}

.sb-section{
  font-size:10px;font-weight:700;
  letter-spacing:1.2px;text-transform:uppercase;
  color:var(--text3);
  padding:12px 8px 6px;
}

.sb-link{
  display:flex;align-items:center;gap:10px;
  padding:9px 10px;
  border-radius:10px;
  color:var(--text2);
  text-decoration:none;
  font-size:13.5px;
  font-weight:500;
  transition:all .15s;
  margin-bottom:2px;
}

.sb-link:hover{background:#f8fafc;color:var(--text);}

.sb-link.active{
  background:var(--primary-light);
  color:var(--primary);
  font-weight:600;
}

.sb-icon{
  width:30px;height:30px;
  border-radius:8px;
  background:#f1f5f9;
  display:flex;align-items:center;justify-content:center;
  font-size:14px;
  flex-shrink:0;
  color:var(--text3);
  transition:all .15s;
}

.sb-link:hover .sb-icon{background:#e2e8f0;color:var(--text2);}

.sb-link.active .sb-icon{
  background:linear-gradient(135deg,var(--primary),var(--primary-mid));
  color:white;
}

.sb-footer{
  padding:12px;
  border-top:1px solid var(--border);
}

.sb-user{
  display:flex;align-items:center;gap:10px;
  padding:10px;
  border-radius:10px;
  background:#f8fafc;
  text-decoration:none;
}

.sb-avatar{
  width:34px;height:34px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--primary),var(--primary-mid));
  display:flex;align-items:center;justify-content:center;
  font-size:14px;color:white;font-weight:700;
  flex-shrink:0;
}

.sb-uname{font-size:13px;font-weight:600;color:var(--text);}
.sb-urole{font-size:11px;color:var(--text3);}

/* ── MAIN ── */
.main-wrap{
  margin-left:var(--sidebar-w);
  flex:1;
  display:flex;flex-direction:column;
  min-height:100vh;
}

/* ── TOPBAR ── */
.topbar{
  background:var(--white);
  border-bottom:1px solid var(--border);
  padding:0 28px;
  height:60px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:100;
}

.tb-left{display:flex;align-items:center;gap:14px;}

.tb-page-title{font-weight:800;font-size:17px;color:var(--text);}

.breadcrumb-pill{
  display:flex;align-items:center;gap:4px;
  font-size:12px;color:var(--text3);
  background:#f1f5f9;
  padding:4px 10px;
  border-radius:20px;
}

.breadcrumb-pill .sep{color:var(--text3);}
.breadcrumb-pill .cur{color:var(--primary);font-weight:600;}

.tb-right{display:flex;align-items:center;gap:10px;}

.tb-icon-btn{
  width:36px;height:36px;
  border-radius:10px;
  background:#f1f5f9;
  border:none;
  display:flex;align-items:center;justify-content:center;
  font-size:15px;color:var(--text2);
  cursor:pointer;
  text-decoration:none;
  transition:all .15s;
}

.tb-icon-btn:hover{background:#e2e8f0;color:var(--text);}

.tb-user-btn{
  display:flex;align-items:center;gap:8px;
  padding:6px 12px 6px 6px;
  border-radius:10px;
  background:#f1f5f9;
  border:none;
  cursor:pointer;
  font-family:'Plus Jakarta Sans',sans-serif;
  font-size:13px;font-weight:600;
  color:var(--text);
  text-decoration:none;
  transition:all .15s;
}

.tb-user-btn:hover{background:#e2e8f0;}

.tb-av{
  width:28px;height:28px;
  border-radius:8px;
  background:linear-gradient(135deg,var(--primary),var(--primary-mid));
  display:flex;align-items:center;justify-content:center;
  font-size:12px;color:white;font-weight:700;
}

/* ── CONTENT ── */
.content{padding:24px 28px;}

/* ── STAT CARDS ── */
.stat-row{
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:16px;
  margin-bottom:22px;
}

.scard{
  border-radius:16px;
  padding:20px;
  color:white;
  position:relative;
  overflow:hidden;
  transition:transform .2s,box-shadow .2s;
}

.scard:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(0,0,0,.15);}

.scard::after{
  content:'';
  position:absolute;
  width:90px;height:90px;
  border-radius:50%;
  background:rgba(255,255,255,.12);
  right:-20px;top:-20px;
}

.scard-c1{background:linear-gradient(135deg,var(--c1-from),var(--c1-to));}
.scard-c2{background:linear-gradient(135deg,var(--c2-from),var(--c2-to));}
.scard-c3{background:linear-gradient(135deg,var(--c3-from),var(--c3-to));}
.scard-c4{background:linear-gradient(135deg,var(--c4-from),var(--c4-to));}
.scard-c5{background:linear-gradient(135deg,var(--c5-from),var(--c5-to));}
.scard-c6{background:linear-gradient(135deg,var(--c6-from),var(--c6-to));}

.scard-icon{
  width:44px;height:44px;
  border-radius:12px;
  background:rgba(255,255,255,.25);
  display:flex;align-items:center;justify-content:center;
  font-size:20px;
  margin-bottom:14px;
}

.scard-label{font-size:12px;opacity:.85;font-weight:500;margin-bottom:4px;}
.scard-value{font-size:32px;font-weight:800;line-height:1;}
.scard-sub{font-size:11px;opacity:.75;margin-top:4px;}

/* ── PANEL / TABLE CARD ── */
.panel{
  background:var(--white);
  border-radius:16px;
  border:1px solid var(--border);
  overflow:hidden;
  margin-bottom:20px;
}

.panel-header{
  padding:18px 22px;
  border-bottom:1px solid var(--border);
  display:flex;align-items:center;justify-content:space-between;
}

.ph-left{display:flex;align-items:center;gap:10px;}

.ph-icon{
  width:36px;height:36px;
  border-radius:9px;
  display:flex;align-items:center;justify-content:center;
  font-size:16px;
  background:var(--primary-light);
  color:var(--primary);
}

.ph-title{font-weight:700;font-size:15px;color:var(--text);}
.ph-sub{font-size:12px;color:var(--text3);}

.btn-add{
  display:inline-flex;align-items:center;gap:7px;
  padding:8px 16px;
  background:linear-gradient(135deg,var(--primary),var(--primary-mid));
  color:white;font-weight:600;font-size:13px;
  border-radius:10px;text-decoration:none;
  border:none;cursor:pointer;
  font-family:'Plus Jakarta Sans',sans-serif;
  transition:all .2s;
}

.btn-add:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(79,70,229,.3);color:white;}

/* TABLE */
.panel table{width:100%;border-collapse:collapse;}

.panel thead tr{background:#f8fafc;}

.panel thead th{
  padding:11px 16px;
  font-size:11px;font-weight:700;
  letter-spacing:.6px;text-transform:uppercase;
  color:var(--text3);
  border-bottom:1px solid var(--border);
  white-space:nowrap;
}

.panel tbody tr{border-bottom:1px solid #f1f5f9;transition:background .12s;}
.panel tbody tr:last-child{border-bottom:none;}
.panel tbody tr:hover{background:#f8fafc;}

.panel tbody td{
  padding:12px 16px;
  font-size:13.5px;
  color:var(--text2);
  vertical-align:middle;
}

.td-name{font-weight:600;color:var(--text);}

.badge-pill{
  display:inline-block;
  font-size:11px;font-weight:700;
  padding:3px 10px;border-radius:20px;
}

.bp-ti{background:#ede9fe;color:#6d28d9;}
.bp-si{background:#e0f2fe;color:#0369a1;}
.bp-tk{background:#fce7f3;color:#9d174d;}
.bp-mi{background:#fef3c7;color:#92400e;}
.bp-def{background:#f1f5f9;color:var(--text2);}

.no-badge{
  display:inline-block;
  background:#f1f5f9;
  color:var(--text3);
  font-size:11px;font-weight:700;
  padding:2px 8px;border-radius:6px;
  font-family:monospace;
}

.nisn-mono{font-family:monospace;font-size:12.5px;color:var(--text3);}

.act-btns{display:flex;gap:6px;}

.act-btn{
  width:30px;height:30px;
  border-radius:8px;
  display:inline-flex;align-items:center;justify-content:center;
  font-size:13px;
  text-decoration:none;
  border:none;cursor:pointer;
  transition:all .15s;
}

.act-edit{background:#ede9fe;color:#7c3aed;}
.act-edit:hover{background:#ddd6fe;color:#6d28d9;transform:scale(1.07);}

.act-del{background:#fee2e2;color:#ef4444;}
.act-del:hover{background:#fecaca;color:#dc2626;transform:scale(1.07);}

/* SEARCH BAR */
.search-bar{
  display:flex;align-items:center;gap:8px;
  background:#f8fafc;
  border:1.5px solid var(--border);
  border-radius:10px;
  padding:8px 12px;
  min-width:220px;
}

.search-bar input{
  background:transparent;border:none;outline:none;
  font-family:'Plus Jakarta Sans',sans-serif;
  font-size:13px;color:var(--text);
  width:100%;
}

.search-bar input::placeholder{color:var(--text3);}
.search-bar i{color:var(--text3);font-size:14px;}

.btn-search{
  padding:8px 14px;
  background:var(--primary);
  color:white;border:none;
  border-radius:9px;font-family:'Plus Jakarta Sans',sans-serif;
  font-size:13px;font-weight:600;cursor:pointer;
  transition:background .15s;
}
.btn-search:hover{background:#4338ca;}

.btn-reset{
  width:34px;height:34px;
  background:#f1f5f9;border:none;
  border-radius:9px;
  display:flex;align-items:center;justify-content:center;
  color:var(--text3);font-size:14px;cursor:pointer;
  text-decoration:none;transition:all .15s;
}
.btn-reset:hover{background:#e2e8f0;color:var(--text2);}

/* EMPTY STATE */
.empty-state{text-align:center;padding:52px 24px;color:var(--text3);}
.empty-state i{font-size:44px;opacity:.35;display:block;margin-bottom:12px;}
.empty-state p{font-size:14px;}

/* FORMS */
.form-section{
  padding:24px;
  border-bottom:1px solid var(--border);
}

.form-section:last-of-type{border-bottom:none;}

.fs-title{
  font-size:13px;font-weight:700;color:var(--text);
  margin-bottom:16px;
  display:flex;align-items:center;gap:8px;
}

.fs-title::after{
  content:'';flex:1;height:1px;background:var(--border);
}

.f-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;}
.f-grid.single{grid-template-columns:1fr;}

.f-group{display:flex;flex-direction:column;gap:6px;}

.f-label{
  font-size:12px;font-weight:700;
  color:var(--text2);
  text-transform:uppercase;letter-spacing:.4px;
}

.f-label .req{color:#ef4444;margin-left:2px;}

.f-input{
  padding:10px 13px;
  border:1.5px solid var(--border);
  border-radius:10px;
  font-family:'Plus Jakarta Sans',sans-serif;
  font-size:14px;color:var(--text);
  background:#fafafa;
  outline:none;
  transition:border .2s,background .2s,box-shadow .2s;
  width:100%;
}

.f-input:focus{
  border-color:var(--primary);
  background:white;
  box-shadow:0 0 0 3px rgba(79,70,229,.08);
}

.f-input::placeholder{color:var(--text3);}
textarea.f-input{resize:vertical;min-height:85px;}

.form-actions{
  padding:18px 24px;
  border-top:1px solid var(--border);
  display:flex;align-items:center;gap:12px;
  background:#fafafa;
}

.btn-save{
  display:inline-flex;align-items:center;gap:8px;
  padding:10px 22px;
  background:linear-gradient(135deg,var(--primary),var(--primary-mid));
  color:white;font-weight:700;font-size:14px;
  border-radius:10px;border:none;cursor:pointer;
  font-family:'Plus Jakarta Sans',sans-serif;
  transition:all .2s;
}
.btn-save:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(79,70,229,.3);}

.btn-update{
  display:inline-flex;align-items:center;gap:8px;
  padding:10px 22px;
  background:linear-gradient(135deg,#0ea5e9,#38bdf8);
  color:white;font-weight:700;font-size:14px;
  border-radius:10px;border:none;cursor:pointer;
  font-family:'Plus Jakarta Sans',sans-serif;
  transition:all .2s;
}
.btn-update:hover{transform:translateY(-1px);box-shadow:0 6px 18px rgba(14,165,233,.3);}

.btn-back{
  display:inline-flex;align-items:center;gap:8px;
  padding:10px 18px;
  background:white;color:var(--text2);
  font-weight:600;font-size:14px;
  border-radius:10px;
  border:1.5px solid var(--border);
  text-decoration:none;
  font-family:'Plus Jakarta Sans',sans-serif;
  transition:all .15s;
}
.btn-back:hover{background:#f1f5f9;color:var(--text);}

/* ALERTS */
.alert{border-radius:12px;padding:14px 16px;margin-bottom:18px;display:flex;align-items:flex-start;gap:10px;font-size:13.5px;}
.alert i{font-size:17px;flex-shrink:0;margin-top:1px;}
.alert-danger{background:#fff1f2;border:1px solid #fecdd3;color:#be123c;}
.alert-danger i{color:#f43f5e;}
.alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534;}
.alert-success i{color:#22c55e;}
.alert-body{flex:1;}
.alert-title{font-weight:700;margin-bottom:4px;}
.alert-body ul{margin:0;padding-left:16px;}
.alert-body ul li{margin-bottom:2px;}

/* PROFILE CHIP */
.profile-chip{
  display:flex;align-items:center;gap:12px;
  background:linear-gradient(135deg,#ede9fe,#e0e7ff);
  border:1px solid #ddd6fe;
  border-radius:12px;
  padding:14px 18px;
  margin-bottom:20px;
}
.pc-av{width:42px;height:42px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-mid));display:flex;align-items:center;justify-content:center;font-size:17px;color:white;font-weight:700;flex-shrink:0;}
.pc-name{font-weight:700;font-size:15px;color:var(--text);}
.pc-meta{font-size:12px;color:var(--text3);}

/* JURUSAN MINI GRID */
.jgrid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px;}
.jcard{background:white;border:1px solid var(--border);border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:12px;}
.jdot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
.jname{font-size:12px;color:var(--text3);margin-bottom:2px;}
.jcount{font-size:22px;font-weight:800;color:var(--text);}

@media(max-width:1200px){
  .stat-row{grid-template-columns:repeat(2,1fr);}
  .jgrid{grid-template-columns:repeat(2,1fr);}
}
</style>

<!-- SIDEBAR -->
<nav class="sidebar">
  <div class="sb-brand">
    <div class="sb-logo"><i class="bi bi-mortarboard-fill"></i></div>
    <div>
      <div class="sb-brand-name">PMB Online</div>
      <div class="sb-brand-sub">Admin Panel</div>
    </div>
  </div>

  <div class="sb-nav">
    <div class="sb-section">Menu Utama</div>

    <a href="index.php" class="sb-link <?php echo ($page_active=='dashboard')?'active':''; ?>">
      <div class="sb-icon"><i class="bi bi-grid-fill"></i></div>
      Dashboard
    </a>

    <a href="tambah.php" class="sb-link <?php echo ($page_active=='tambah')?'active':''; ?>">
      <div class="sb-icon"><i class="bi bi-person-plus-fill"></i></div>
      Tambah Pendaftar
    </a>

    <div class="sb-section">Data</div>

    <a href="index.php" class="sb-link <?php echo ($page_active=='list')?'active':''; ?>">
      <div class="sb-icon"><i class="bi bi-table"></i></div>
      Semua Pendaftar
    </a>

    <div class="sb-section">Akun</div>

    <a href="logout.php" class="sb-link">
      <div class="sb-icon"><i class="bi bi-box-arrow-left"></i></div>
      Keluar
    </a>
  </div>

  <div class="sb-footer">
    <div class="sb-user">
      <div class="sb-avatar">A</div>
      <div>
        <div class="sb-uname"><?php echo $_SESSION['admin_name'] ?? 'Admin'; ?></div>
        <div class="sb-urole">Administrator</div>
      </div>
    </div>
  </div>
</nav>

<!-- MAIN WRAP START -->
<div class="main-wrap">
  <!-- TOPBAR -->
  <div class="topbar">
    <div class="tb-left">
      <div class="tb-page-title"><?php echo $page_title ?? 'Dashboard'; ?></div>
      <div class="breadcrumb-pill">
        <span>PMB</span>
        <span class="sep">/</span>
        <span class="cur"><?php echo $page_breadcrumb ?? 'Dashboard'; ?></span>
      </div>
    </div>
    <div class="tb-right">
      <a href="tambah.php" class="tb-icon-btn" title="Tambah Pendaftar"><i class="bi bi-plus-lg"></i></a>
      <a href="logout.php" class="tb-user-btn">
        <div class="tb-av">A</div>
        <?php echo $_SESSION['admin_name'] ?? 'Admin'; ?>
        <i class="bi bi-chevron-down" style="font-size:11px;opacity:.6"></i>
      </a>
    </div>
  </div>

  <!-- CONTENT (dibuka di sini, ditutup di halaman masing-masing) -->
  <div class="content">
