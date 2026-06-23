<?php
session_start();
include 'koneksi.php';

$error = '';
$tab   = isset($_POST['tab']) ? $_POST['tab'] : (isset($_GET['tab']) ? $_GET['tab'] : 'admin');

if(isset($_POST['login'])){
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role     = $_POST['tab'] ?? 'admin';

    if($role === 'admin'){
        if($username === 'admin' && $password === 'admin123'){
            $_SESSION['admin_login'] = true;
            $_SESSION['admin_name']  = 'Administrator';
            header("Location: index.php");
            exit;
        } else {
            $error = 'Username atau password admin salah!';
        }
    } else {
        // Login mahasiswa — cari berdasarkan NISN (username) & nama (password)
        $u = mysqli_real_escape_string($conn, $username);
        $p = mysqli_real_escape_string($conn, $password);
        $q = mysqli_query($conn, "SELECT * FROM pendaftar WHERE nisn='$u' AND nama='$p' LIMIT 1");
        if($q && mysqli_num_rows($q) > 0){
            $mhs = mysqli_fetch_assoc($q);
            $_SESSION['mhs_login'] = true;
            $_SESSION['mhs_id']    = $mhs['id'];
            $_SESSION['mhs_nama']  = $mhs['nama'];
            $_SESSION['mhs_nisn']  = $mhs['nisn'];
            header("Location: portal_mahasiswa.php");
            exit;
        } else {
            $error = 'NISN atau Nama tidak ditemukan dalam sistem!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Portal PMB</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{
  font-family:'Plus Jakarta Sans',sans-serif;
  min-height:100vh;
  display:flex;
  background:#f0f4ff;
}

/* LEFT PANEL */
.left-panel{
  flex:1;
  background:linear-gradient(135deg,#4f46e5 0%,#7c3aed 50%,#a855f7 100%);
  display:flex;flex-direction:column;
  align-items:center;justify-content:center;
  padding:48px;position:relative;overflow:hidden;
}
.left-panel::before{content:'';position:absolute;width:400px;height:400px;border-radius:50%;background:rgba(255,255,255,.06);top:-100px;left:-100px;}
.left-panel::after{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.05);bottom:-80px;right:-80px;}
.left-content{position:relative;z-index:1;text-align:center;color:white;}
.left-logo{width:80px;height:80px;background:rgba(255,255,255,.2);border-radius:24px;display:flex;align-items:center;justify-content:center;font-size:36px;margin:0 auto 24px;backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.3);}
.left-title{font-size:28px;font-weight:800;margin-bottom:10px;letter-spacing:-.5px;}
.left-sub{font-size:14px;opacity:.8;line-height:1.6;max-width:300px;}
.stats-row{display:flex;gap:20px;margin-top:40px;justify-content:center;}
.stat-item{background:rgba(255,255,255,.15);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,.2);border-radius:14px;padding:16px 20px;text-align:center;min-width:80px;}
.stat-num{font-size:24px;font-weight:800;}
.stat-lbl{font-size:11px;opacity:.75;margin-top:2px;}
.role-cards{display:flex;gap:12px;margin-top:32px;justify-content:center;flex-wrap:wrap;}
.role-card{background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.25);border-radius:12px;padding:12px 18px;display:flex;align-items:center;gap:8px;font-size:13px;color:white;}
.role-card i{font-size:18px;}

/* RIGHT PANEL */
.right-panel{width:500px;display:flex;align-items:center;justify-content:center;padding:48px;background:white;}
.login-box{width:100%;}

/* TABS */
.tab-row{display:flex;gap:6px;background:#f1f5f9;border-radius:12px;padding:5px;margin-bottom:28px;}
.tab-btn{flex:1;padding:9px;border:none;background:transparent;border-radius:9px;font-family:'Plus Jakarta Sans',sans-serif;font-size:13px;font-weight:600;color:#64748b;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;}
.tab-btn.active{background:white;color:#4f46e5;box-shadow:0 2px 8px rgba(0,0,0,.08);}

.login-header{margin-bottom:24px;}
.login-hello{font-size:13px;color:#7c3aed;font-weight:600;letter-spacing:.5px;text-transform:uppercase;margin-bottom:6px;}
.login-title{font-size:22px;font-weight:800;color:#1e1b4b;letter-spacing:-.5px;}
.login-sub{font-size:13px;color:#64748b;margin-top:5px;line-height:1.5;}

.field-group{margin-bottom:16px;}
.field-label{display:block;font-size:12px;font-weight:600;color:#475569;text-transform:uppercase;letter-spacing:.5px;margin-bottom:7px;}
.field-wrap{position:relative;}
.field-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#94a3b8;font-size:16px;}
.field-input{width:100%;padding:12px 14px 12px 42px;border:2px solid #e2e8f0;border-radius:12px;font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;color:#1e293b;outline:none;transition:border .2s,box-shadow .2s;background:#f8fafc;}
.field-input:focus{border-color:#7c3aed;background:white;box-shadow:0 0 0 4px rgba(124,58,237,.08);}

.btn-login{width:100%;padding:13px;background:linear-gradient(135deg,#4f46e5,#7c3aed);color:white;border:none;border-radius:12px;font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;cursor:pointer;transition:all .2s;margin-top:8px;display:flex;align-items:center;justify-content:center;gap:8px;}
.btn-login:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(79,70,229,.35);}
.btn-login.mhs{background:linear-gradient(135deg,#0ea5e9,#38bdf8);}
.btn-login.mhs:hover{box-shadow:0 8px 24px rgba(14,165,233,.35);}

.alert-error{background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:12px 14px;margin-bottom:16px;font-size:13px;color:#dc2626;display:flex;align-items:center;gap:8px;}

.hint-box{margin-top:18px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;font-size:12px;color:#64748b;}
.hint-box strong{color:#475569;}
.hint-box code{background:#e2e8f0;padding:1px 6px;border-radius:4px;font-size:11px;}

.tab-pane{display:none;}
.tab-pane.show{display:block;}
</style>
</head>
<body>

<div class="left-panel">
  <div class="left-content">
    <div class="left-logo"><i class="bi bi-mortarboard-fill"></i></div>
    <div class="left-title">Portal PMB Online</div>
    <div class="left-sub">Sistem Penerimaan Mahasiswa Baru<br>Tahun Akademik 2025/2026</div>
    <div class="role-cards">
      <div class="role-card"><i class="bi bi-shield-lock-fill"></i> Admin Panel</div>
      <div class="role-card"><i class="bi bi-person-badge-fill"></i> Portal Mahasiswa</div>
    </div>
    <div class="stats-row">
      <div class="stat-item"><div class="stat-num">4</div><div class="stat-lbl">Prodi</div></div>
      <div class="stat-item"><div class="stat-num">24/7</div><div class="stat-lbl">Online</div></div>
      <div class="stat-item"><div class="stat-num">100%</div><div class="stat-lbl">Digital</div></div>
    </div>
  </div>
</div>

<div class="right-panel">
  <div class="login-box">

    <div class="tab-row">
      <button class="tab-btn <?php echo $tab==='admin'?'active':''; ?>" onclick="switchTab('admin')">
        <i class="bi bi-shield-lock-fill"></i> Login Admin
      </button>
      <button class="tab-btn <?php echo $tab==='mahasiswa'?'active':''; ?>" onclick="switchTab('mahasiswa')">
        <i class="bi bi-person-badge-fill"></i> Login Mahasiswa
      </button>
    </div>

    <?php if($error): ?>
    <div class="alert-error">
      <i class="bi bi-exclamation-circle-fill"></i>
      <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>

    <!-- TAB ADMIN -->
    <div class="tab-pane <?php echo $tab==='admin'?'show':''; ?>" id="pane-admin">
      <div class="login-header">
        <div class="login-hello">Akses Administrator</div>
        <div class="login-title">Masuk ke Admin Panel</div>
        <div class="login-sub">Kelola data seluruh pendaftar mahasiswa baru</div>
      </div>
      <form method="POST">
        <input type="hidden" name="tab" value="admin">
        <div class="field-group">
          <label class="field-label">Username</label>
          <div class="field-wrap">
            <i class="bi bi-person-fill field-icon"></i>
            <input type="text" name="username" class="field-input" placeholder="Masukkan username" autocomplete="off">
          </div>
        </div>
        <div class="field-group">
          <label class="field-label">Password</label>
          <div class="field-wrap">
            <i class="bi bi-lock-fill field-icon"></i>
            <input type="password" name="password" class="field-input" placeholder="Masukkan password">
          </div>
        </div>
        <button type="submit" name="login" class="btn-login">
          <i class="bi bi-shield-lock-fill"></i> Masuk sebagai Admin
        </button>
      </form>
      <div class="hint-box">
        <strong>Demo Admin:</strong> username <code>admin</code> &nbsp;·&nbsp; password <code>admin123</code>
      </div>
    </div>

    <!-- TAB MAHASISWA -->
    <div class="tab-pane <?php echo $tab==='mahasiswa'?'show':''; ?>" id="pane-mahasiswa">
      <div class="login-header">
        <div class="login-hello" style="color:#0ea5e9">Akses Mahasiswa</div>
        <div class="login-title">Cek Status Pendaftaran</div>
        <div class="login-sub">Masukkan NISN dan Nama Lengkap sesuai data pendaftaran Anda</div>
      </div>
      <form method="POST">
        <input type="hidden" name="tab" value="mahasiswa">
        <div class="field-group">
          <label class="field-label">NISN (9 digit)</label>
          <div class="field-wrap">
            <i class="bi bi-credit-card-2-front-fill field-icon"></i>
            <input type="text" name="username" class="field-input" placeholder="Masukkan NISN 9 digit" maxlength="9" autocomplete="off">
          </div>
        </div>
        <div class="field-group">
          <label class="field-label">Nama Lengkap</label>
          <div class="field-wrap">
            <i class="bi bi-person-fill field-icon"></i>
            <input type="text" name="password" class="field-input" placeholder="Sesuai data pendaftaran">
          </div>
        </div>
        <button type="submit" name="login" class="btn-login mhs">
          <i class="bi bi-person-badge-fill"></i> Cek Status Pendaftaran
        </button>
      </form>
      <div class="hint-box">
        <strong>Demo Mahasiswa:</strong> gunakan <code>NISN</code> (9 digit) dan <code>Nama Lengkap</code> sesuai yang didaftarkan admin.<br><br>
        <strong>Belum terdaftar?</strong> Hubungi panitia PMB atau gunakan akun admin untuk mendaftar.
      </div>
    </div>

  </div>
</div>

<script>
function switchTab(t){
  document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  document.querySelectorAll('.tab-pane').forEach(p=>p.classList.remove('show'));
  document.querySelector('#pane-'+t).classList.add('show');
  event.currentTarget.classList.add('active');
}
</script>
</body>
</html>
