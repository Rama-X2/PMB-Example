<?php
include 'auth_mahasiswa.php';
include 'koneksi.php';

$id   = intval($_SESSION['mhs_id']);
$mhs  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pendaftar WHERE id='$id' LIMIT 1"));

if(!$mhs){
    session_destroy();
    header("Location: login.php?tab=mahasiswa");
    exit;
}

// Badge jurusan
$badge_cls   = ['Teknik Informatika'=>'bp-ti','Sistem Informasi'=>'bp-si','Teknik Komputer'=>'bp-tk','Manajemen Informatika'=>'bp-mi'];
$badge_short = ['Teknik Informatika'=>'Teknik Informatika','Sistem Informasi'=>'Sistem Informasi','Teknik Komputer'=>'Teknik Komputer','Manajemen Informatika'=>'Manajemen Informatika'];
$bc = $badge_cls[$mhs['jurusan']] ?? 'bp-def';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Portal Mahasiswa — PMB</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
:root{
  --primary:#0ea5e9;--primary-light:#e0f2fe;--primary-mid:#38bdf8;
  --text:#1e293b;--text2:#475569;--text3:#94a3b8;
  --border:#e2e8f0;--bg:#f0f9ff;--white:#ffffff;
}
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;}

/* TOPBAR */
.topbar{background:white;border-bottom:1px solid var(--border);padding:0 28px;height:60px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100;}
.tb-brand{display:flex;align-items:center;gap:10px;}
.tb-logo{width:36px;height:36px;border-radius:9px;background:linear-gradient(135deg,var(--primary),var(--primary-mid));display:flex;align-items:center;justify-content:center;color:white;font-size:17px;}
.tb-name{font-weight:800;font-size:15px;color:var(--text);}
.tb-sub{font-size:11px;color:var(--text3);}
.tb-right{display:flex;align-items:center;gap:10px;}
.tb-user{display:flex;align-items:center;gap:8px;padding:6px 12px 6px 6px;border-radius:10px;background:#f0f9ff;border:1px solid #bae6fd;font-size:13px;font-weight:600;color:var(--text);}
.tb-av{width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,var(--primary),var(--primary-mid));display:flex;align-items:center;justify-content:center;font-size:12px;color:white;font-weight:700;}
.btn-logout{display:inline-flex;align-items:center;gap:6px;padding:7px 14px;background:#fee2e2;color:#dc2626;border:none;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;text-decoration:none;font-family:'Plus Jakarta Sans',sans-serif;transition:all .15s;}
.btn-logout:hover{background:#fecaca;}

/* CONTENT */
.content{max-width:800px;margin:32px auto;padding:0 20px 60px;}

/* HERO CARD */
.hero-card{
  background:linear-gradient(135deg,#0ea5e9,#7c3aed);
  border-radius:20px;padding:28px 32px;color:white;
  display:flex;align-items:center;gap:24px;
  margin-bottom:24px;
  position:relative;overflow:hidden;
}
.hero-card::after{content:'';position:absolute;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.07);right:-40px;top:-40px;}
.hero-av{width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,.25);backdrop-filter:blur(10px);border:2px solid rgba(255,255,255,.4);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;flex-shrink:0;position:relative;z-index:1;}
.hero-info{position:relative;z-index:1;}
.hero-label{font-size:12px;opacity:.8;font-weight:500;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;}
.hero-name{font-size:22px;font-weight:800;line-height:1.2;margin-bottom:6px;}
.hero-meta{font-size:13px;opacity:.85;}
.hero-badge{display:inline-block;background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.3);border-radius:8px;padding:4px 12px;font-size:12px;font-weight:600;margin-top:8px;backdrop-filter:blur(6px);}

/* STATUS BANNER */
.status-banner{
  background:white;border:1px solid #bbf7d0;border-left:4px solid #22c55e;
  border-radius:12px;padding:14px 18px;margin-bottom:24px;
  display:flex;align-items:center;gap:12px;
}
.sb-icon{width:38px;height:38px;border-radius:10px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;font-size:18px;color:#22c55e;flex-shrink:0;}
.sb-title{font-weight:700;font-size:14px;color:#166534;}
.sb-sub{font-size:12px;color:#4ade80;margin-top:2px;}

/* PANEL */
.panel{background:white;border-radius:16px;border:1px solid var(--border);overflow:hidden;margin-bottom:20px;}
.panel-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:10px;}
.ph-icon{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;background:var(--primary-light);color:var(--primary);}
.ph-title{font-weight:700;font-size:14px;color:var(--text);}
.ph-sub{font-size:11px;color:var(--text3);}

/* DATA TABLE */
.data-table{width:100%;border-collapse:collapse;}
.data-table tr{border-bottom:1px solid #f1f5f9;}
.data-table tr:last-child{border-bottom:none;}
.data-table td{padding:13px 20px;font-size:14px;vertical-align:top;}
.data-table td:first-child{width:180px;color:var(--text3);font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:.4px;}
.data-table td:last-child{color:var(--text);font-weight:500;}

/* BADGE */
.badge-pill{display:inline-block;font-size:12px;font-weight:700;padding:4px 12px;border-radius:20px;}
.bp-ti{background:#ede9fe;color:#6d28d9;}
.bp-si{background:#e0f2fe;color:#0369a1;}
.bp-tk{background:#fce7f3;color:#9d174d;}
.bp-mi{background:#fef3c7;color:#92400e;}
.bp-def{background:#f1f5f9;color:#64748b;}

/* FOOTER NOTE */
.footer-note{text-align:center;font-size:12px;color:var(--text3);margin-top:28px;line-height:1.7;}
</style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <div class="tb-brand">
    <div class="tb-logo"><i class="bi bi-mortarboard-fill"></i></div>
    <div>
      <div class="tb-name">Portal PMB Online</div>
      <div class="tb-sub">Portal Mahasiswa — Status Pendaftaran</div>
    </div>
  </div>
  <div class="tb-right">
    <div class="tb-user">
      <div class="tb-av"><?php echo strtoupper(substr($mhs['nama'],0,1)); ?></div>
      <?php echo htmlspecialchars($mhs['nama']); ?>
    </div>
    <a href="logout_mahasiswa.php" class="btn-logout">
      <i class="bi bi-box-arrow-left"></i> Keluar
    </a>
  </div>
</div>

<!-- CONTENT -->
<div class="content">

  <!-- HERO -->
  <div class="hero-card">
    <div class="hero-av"><?php echo strtoupper(substr($mhs['nama'],0,1)); ?></div>
    <div class="hero-info">
      <div class="hero-label">Pendaftar PMB 2025/2026</div>
      <div class="hero-name"><?php echo htmlspecialchars($mhs['nama']); ?></div>
      <div class="hero-meta">NISN: <?php echo htmlspecialchars($mhs['nisn']); ?></div>
      <div class="hero-badge"><i class="bi bi-check-circle-fill"></i> &nbsp;Terdaftar di Sistem</div>
    </div>
  </div>

  <!-- STATUS BANNER -->
  <div class="status-banner">
    <div class="sb-icon"><i class="bi bi-check-circle-fill"></i></div>
    <div>
      <div class="sb-title">Pendaftaran Berhasil Diterima</div>
      <div class="sb-sub">Data Anda telah tersimpan dalam sistem PMB. Pantau terus pengumuman selanjutnya.</div>
    </div>
  </div>

  <!-- DATA DIRI -->
  <div class="panel">
    <div class="panel-header">
      <div class="ph-icon"><i class="bi bi-person-vcard-fill"></i></div>
      <div>
        <div class="ph-title">Data Identitas Pendaftar</div>
        <div class="ph-sub">Informasi ini tidak dapat diubah melalui portal mahasiswa</div>
      </div>
    </div>
    <table class="data-table">
      <tr>
        <td>No. Daftar</td>
        <td><strong>#<?php echo str_pad($mhs['id'],4,'0',STR_PAD_LEFT); ?></strong></td>
      </tr>
      <tr>
        <td>NISN</td>
        <td style="font-family:monospace"><?php echo htmlspecialchars($mhs['nisn']); ?></td>
      </tr>
      <tr>
        <td>Nama Lengkap</td>
        <td><?php echo htmlspecialchars($mhs['nama']); ?></td>
      </tr>
      <tr>
        <td>Tanggal Lahir</td>
        <td><?php echo $mhs['tanggal_lahir'] ? date('d F Y', strtotime($mhs['tanggal_lahir'])) : '—'; ?></td>
      </tr>
      <tr>
        <td>Alamat</td>
        <td><?php echo nl2br(htmlspecialchars($mhs['alamat'])); ?></td>
      </tr>
    </table>
  </div>

  <!-- PRODI & KONTAK -->
  <div class="panel">
    <div class="panel-header">
      <div class="ph-icon" style="background:#fef3c7;color:#d97706"><i class="bi bi-journal-bookmark-fill"></i></div>
      <div>
        <div class="ph-title">Program Studi & Kontak</div>
        <div class="ph-sub">Pilihan program studi dan informasi kontak</div>
      </div>
    </div>
    <table class="data-table">
      <tr>
        <td>Program Studi</td>
        <td>
          <span class="badge-pill <?php echo $bc; ?>"><?php echo htmlspecialchars($mhs['jurusan']); ?></span>
        </td>
      </tr>
      <tr>
        <td>No HP / WA</td>
        <td>
          <a href="tel:<?php echo htmlspecialchars($mhs['no_hp']); ?>" style="color:#0ea5e9;text-decoration:none;font-weight:600">
            <i class="bi bi-telephone-fill" style="font-size:12px"></i> <?php echo htmlspecialchars($mhs['no_hp']); ?>
          </a>
        </td>
      </tr>
      <tr>
        <td>Email</td>
        <td>
          <a href="mailto:<?php echo htmlspecialchars($mhs['email']); ?>" style="color:#0ea5e9;text-decoration:none">
            <i class="bi bi-envelope-fill" style="font-size:12px"></i> <?php echo htmlspecialchars($mhs['email']); ?>
          </a>
        </td>
      </tr>
    </table>
  </div>

  <div class="footer-note">
    Data ini bersifat <strong>read-only</strong>. Jika ada kesalahan data, hubungi panitia PMB.<br>
    &copy; <?php echo date('Y'); ?> Sistem Penerimaan Mahasiswa Baru — Portal Online
  </div>

</div>

</body>
</html>
