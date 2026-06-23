<?php
include 'auth.php';
include 'koneksi.php';

$id   = intval($_GET['id'] ?? 0);
$data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pendaftar WHERE id='$id'"));

if(!$data){ header("Location: index.php"); exit; }

$page_active     = 'list';
$page_title      = 'Edit Pendaftar';
$page_breadcrumb = 'Edit Data';

$errors  = [];
$success = false;

// Daftar program studi (sama dengan tambah.php)
$daftar_prodi = [
    '--- Ilmu Komputer & Teknologi ---' => [],
    'Teknik Informatika'                => 'TI',
    'Sistem Informasi'                  => 'SI',
    'Ilmu Komputer'                     => 'IK',
    'Teknik Komputer'                   => 'TK',
    'Rekayasa Perangkat Lunak'          => 'RPL',
    'Keamanan Siber'                    => 'KS',
    '--- Teknik ---'                    => [],
    'Teknik Elektro'                    => 'TE',
    'Teknik Mesin'                      => 'TM',
    'Teknik Sipil'                      => 'TS',
    'Teknik Industri'                   => 'TIN',
    'Teknik Kimia'                      => 'TKim',
    '--- Ekonomi & Bisnis ---'          => [],
    'Manajemen'                         => 'MNJ',
    'Akuntansi'                         => 'AKT',
    'Ekonomi'                           => 'EKO',
    'Bisnis Digital'                    => 'BD',
    '--- Ilmu Sosial & Humaniora ---'   => [],
    'Hukum'                             => 'HKM',
    'Ilmu Komunikasi'                   => 'IKOM',
    'Psikologi'                         => 'PSI',
    'Administrasi Bisnis'               => 'ABN',
    '--- Kesehatan ---'                 => [],
    'Kedokteran'                        => 'KDK',
    'Keperawatan'                       => 'KPR',
    'Farmasi'                           => 'FRM',
    'Kesehatan Masyarakat'              => 'KMS',
    '--- Pendidikan ---'                => [],
    'Pendidikan Matematika'             => 'PMAT',
    'Pendidikan Bahasa Inggris'         => 'PBI',
    'Pendidikan Guru SD'                => 'PGSD',
];

$valid_prodi = array_filter(array_keys($daftar_prodi), fn($k) => !str_starts_with($k,'---'));

if(isset($_POST['update'])){
    $nisn          = trim($_POST['nisn'] ?? '');
    $nama          = trim($_POST['nama'] ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
    $alamat        = trim($_POST['alamat'] ?? '');
    $jurusan       = trim($_POST['jurusan'] ?? '');
    $no_hp         = trim($_POST['no_hp'] ?? '');
    $email         = trim($_POST['email'] ?? '');

    if(empty($nisn))            $errors[] = 'NISN wajib diisi.';
    elseif(!preg_match('/^\d{9}$/',$nisn)) $errors[] = 'NISN harus tepat 9 digit angka.';
    if(empty($nama))            $errors[] = 'Nama wajib diisi.';
    if(empty($tanggal_lahir))   $errors[] = 'Tanggal lahir wajib diisi.';
    if(empty($alamat))          $errors[] = 'Alamat wajib diisi.';
    if(empty($jurusan) || !in_array($jurusan,$valid_prodi)) $errors[] = 'Pilih program studi.';
    if(empty($no_hp))           $errors[] = 'No HP wajib diisi.';
    if(empty($email)||!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';

    if(empty($errors)){
        $ne=mysqli_real_escape_string($conn,$nisn);
        $nm=mysqli_real_escape_string($conn,$nama);
        $tl=mysqli_real_escape_string($conn,$tanggal_lahir);
        $al=mysqli_real_escape_string($conn,$alamat);
        $ju=mysqli_real_escape_string($conn,$jurusan);
        $hp=mysqli_real_escape_string($conn,$no_hp);
        $em=mysqli_real_escape_string($conn,$email);
        mysqli_query($conn,"UPDATE pendaftar SET nisn='$ne',nama='$nm',tanggal_lahir='$tl',alamat='$al',jurusan='$ju',no_hp='$hp',email='$em' WHERE id='$id'");
        $success = true;
        $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pendaftar WHERE id='$id'"));
    }
}

$val = fn($k) => htmlspecialchars($data[$k] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Pendaftar — PMB Admin</title>
<?php include 'layout_top.php'; ?>

  <?php if($success): ?>
  <div class="alert alert-success">
    <i class="bi bi-check-circle-fill"></i>
    <div class="alert-body">
      <div class="alert-title">Data berhasil diperbarui!</div>
      <a href="index.php" style="color:#166534;font-weight:600">← Kembali ke daftar pendaftar</a>
    </div>
  </div>
  <?php endif; ?>

  <?php if(!empty($errors)): ?>
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div class="alert-body">
      <div class="alert-title">Terdapat kesalahan:</div>
      <ul><?php foreach($errors as $e) echo '<li>'.$e.'</li>'; ?></ul>
    </div>
  </div>
  <?php endif; ?>

  <div class="profile-chip">
    <div class="pc-av"><?php echo strtoupper(substr($data['nama'],0,1)); ?></div>
    <div>
      <div class="pc-name"><?php echo htmlspecialchars($data['nama']); ?></div>
      <div class="pc-meta">ID #<?php echo $data['id']; ?> &nbsp;·&nbsp; NISN: <?php echo $data['nisn']; ?> &nbsp;·&nbsp; <?php echo $data['jurusan']; ?></div>
    </div>
  </div>

  <div class="panel" style="max-width:780px">
    <div class="panel-header">
      <div class="ph-left">
        <div class="ph-icon" style="background:#e0f2fe;color:#0369a1"><i class="bi bi-pencil-fill"></i></div>
        <div>
          <div class="ph-title">Edit Data Pendaftar</div>
          <div class="ph-sub">Perbarui informasi pendaftar di bawah ini</div>
        </div>
      </div>
    </div>

    <form method="POST">

      <div class="form-section">
        <div class="fs-title"><i class="bi bi-person-vcard" style="color:var(--primary)"></i> Data Identitas</div>
        <div class="f-grid">
          <div class="f-group">
            <label class="f-label">NISN <span class="req">*</span></label>
            <input type="text" name="nisn" class="f-input" placeholder="9 digit angka" maxlength="9" value="<?php echo $val('nisn'); ?>">
          </div>
          <div class="f-group">
            <label class="f-label">Tanggal Lahir <span class="req">*</span></label>
            <input type="date" name="tanggal_lahir" class="f-input" value="<?php echo $val('tanggal_lahir'); ?>">
          </div>
        </div>
        <div class="f-grid single" style="margin-top:16px">
          <div class="f-group">
            <label class="f-label">Nama Lengkap <span class="req">*</span></label>
            <input type="text" name="nama" class="f-input" value="<?php echo $val('nama'); ?>">
          </div>
        </div>
        <div class="f-grid single" style="margin-top:16px">
          <div class="f-group">
            <label class="f-label">Alamat <span class="req">*</span></label>
            <textarea name="alamat" class="f-input"><?php echo $val('alamat'); ?></textarea>
          </div>
        </div>
      </div>

      <div class="form-section">
        <div class="fs-title"><i class="bi bi-journal-bookmark-fill" style="color:#0ea5e9"></i> Pilihan Studi & Kontak</div>
        <div class="f-grid">
          <div class="f-group">
            <label class="f-label">Program Studi <span class="req">*</span></label>
            <select name="jurusan" class="f-input">
              <option value="">— Pilih Program Studi —</option>
              <?php
              foreach($daftar_prodi as $nama_prodi => $kode):
                if(is_array($kode)):
                  echo '<option value="" disabled style="font-weight:700;color:#64748b;background:#f1f5f9">'.$nama_prodi.'</option>';
                else:
                  $sel = ($data['jurusan'] === $nama_prodi) ? 'selected' : '';
                  echo '<option value="'.htmlspecialchars($nama_prodi).'" '.$sel.'>'.htmlspecialchars($nama_prodi).' ('.$kode.')</option>';
                endif;
              endforeach;
              ?>
            </select>
          </div>
          <div class="f-group">
            <label class="f-label">No HP <span class="req">*</span></label>
            <input type="text" name="no_hp" class="f-input" value="<?php echo $val('no_hp'); ?>">
          </div>
        </div>
        <div class="f-grid single" style="margin-top:16px">
          <div class="f-group">
            <label class="f-label">Email <span class="req">*</span></label>
            <input type="email" name="email" class="f-input" value="<?php echo $val('email'); ?>">
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" name="update" class="btn-update"><i class="bi bi-check-lg"></i> Simpan Perubahan</button>
        <a href="index.php" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali</a>
      </div>
    </form>
  </div>

<?php include 'layout_bottom.php'; ?>
