<?php
include 'auth.php';
include 'koneksi.php';

$page_active     = 'tambah';
$page_title      = 'Tambah Pendaftar';
$page_breadcrumb = 'Tambah Data';

$errors  = [];
$success = false;

// Daftar program studi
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

if(isset($_POST['simpan'])){
    $nisn          = trim($_POST['nisn'] ?? '');
    $nama          = trim($_POST['nama'] ?? '');
    $tanggal_lahir = trim($_POST['tanggal_lahir'] ?? '');
    $alamat        = trim($_POST['alamat'] ?? '');
    $jurusan       = trim($_POST['jurusan'] ?? '');
    $no_hp         = trim($_POST['no_hp'] ?? '');
    $email         = trim($_POST['email'] ?? '');

    // Validasi jurusan tidak boleh pilih separator
    $valid_prodi = array_filter(array_keys($daftar_prodi), fn($k) => !str_starts_with($k,'---'));

    if(empty($nisn))            $errors[] = 'NISN wajib diisi.';
    elseif(!preg_match('/^\d{9}$/',$nisn)) $errors[] = 'NISN harus tepat 9 digit angka.';
    if(empty($nama))            $errors[] = 'Nama lengkap wajib diisi.';
    if(empty($tanggal_lahir))   $errors[] = 'Tanggal lahir wajib diisi.';
    if(empty($alamat))          $errors[] = 'Alamat wajib diisi.';
    if(empty($jurusan) || !in_array($jurusan,$valid_prodi)) $errors[] = 'Pilih program studi terlebih dahulu.';
    if(empty($no_hp))           $errors[] = 'No HP wajib diisi.';
    elseif(!preg_match('/^[0-9+\-\s]{8,15}$/',$no_hp)) $errors[] = 'Format No HP tidak valid.';
    if(empty($email))           $errors[] = 'Email wajib diisi.';
    elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';

    if(empty($errors)){
        $ne = mysqli_real_escape_string($conn,$nisn);
        $nm = mysqli_real_escape_string($conn,$nama);
        $tl = mysqli_real_escape_string($conn,$tanggal_lahir);
        $al = mysqli_real_escape_string($conn,$alamat);
        $ju = mysqli_real_escape_string($conn,$jurusan);
        $hp = mysqli_real_escape_string($conn,$no_hp);
        $em = mysqli_real_escape_string($conn,$email);
        mysqli_query($conn,"INSERT INTO pendaftar (nisn,nama,tanggal_lahir,alamat,jurusan,no_hp,email) VALUES ('$ne','$nm','$tl','$al','$ju','$hp','$em')");
        $success = true;
        $nisn=$nama=$tanggal_lahir=$alamat=$jurusan=$no_hp=$email='';
    }
}

$v = fn($k) => htmlspecialchars($_POST[$k] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tambah Pendaftar — PMB Admin</title>
<?php include 'layout_top.php'; ?>

  <?php if($success): ?>
  <div class="alert alert-success">
    <i class="bi bi-check-circle-fill"></i>
    <div class="alert-body">
      <div class="alert-title">Data berhasil disimpan!</div>
      <a href="index.php" style="color:#166534;font-weight:600">← Lihat semua data pendaftar</a>
    </div>
  </div>
  <?php endif; ?>

  <?php if(!empty($errors)): ?>
  <div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div class="alert-body">
      <div class="alert-title">Terdapat kesalahan pada input:</div>
      <ul><?php foreach($errors as $e) echo '<li>'.$e.'</li>'; ?></ul>
    </div>
  </div>
  <?php endif; ?>

  <div class="panel" style="max-width:780px">
    <div class="panel-header">
      <div class="ph-left">
        <div class="ph-icon" style="background:#ede9fe;color:#7c3aed"><i class="bi bi-person-plus-fill"></i></div>
        <div>
          <div class="ph-title">Form Pendaftaran Mahasiswa Baru</div>
          <div class="ph-sub">Lengkapi semua data yang bertanda <span style="color:#ef4444">*</span> dengan benar</div>
        </div>
      </div>
    </div>

    <form method="POST">

      <div class="form-section">
        <div class="fs-title"><i class="bi bi-person-vcard" style="color:var(--primary)"></i> Data Identitas</div>
        <div class="f-grid">
          <div class="f-group">
            <label class="f-label">NISN <span class="req">*</span></label>
            <input type="text" name="nisn" class="f-input" placeholder="9 digit angka" maxlength="9" value="<?php echo $v('nisn'); ?>">
          </div>
          <div class="f-group">
            <label class="f-label">Tanggal Lahir <span class="req">*</span></label>
            <input type="date" name="tanggal_lahir" class="f-input" value="<?php echo $v('tanggal_lahir'); ?>">
          </div>
        </div>
        <div class="f-grid single" style="margin-top:16px">
          <div class="f-group">
            <label class="f-label">Nama Lengkap <span class="req">*</span></label>
            <input type="text" name="nama" class="f-input" placeholder="Sesuai ijazah/KK" value="<?php echo $v('nama'); ?>">
          </div>
        </div>
        <div class="f-grid single" style="margin-top:16px">
          <div class="f-group">
            <label class="f-label">Alamat Lengkap <span class="req">*</span></label>
            <textarea name="alamat" class="f-input" placeholder="Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten"><?php echo $v('alamat'); ?></textarea>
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
              $selected_prodi = $_POST['jurusan'] ?? '';
              foreach($daftar_prodi as $nama_prodi => $kode):
                if(is_array($kode)):
                  // Ini separator/grup
                  echo '<option value="" disabled style="font-weight:700;color:#64748b;background:#f1f5f9">'.$nama_prodi.'</option>';
                else:
                  $sel = ($selected_prodi === $nama_prodi) ? 'selected' : '';
                  echo '<option value="'.htmlspecialchars($nama_prodi).'" '.$sel.'>'.htmlspecialchars($nama_prodi).' ('.$kode.')</option>';
                endif;
              endforeach;
              ?>
            </select>
          </div>
          <div class="f-group">
            <label class="f-label">No HP / WhatsApp <span class="req">*</span></label>
            <input type="text" name="no_hp" class="f-input" placeholder="Contoh: 08123456789" value="<?php echo $v('no_hp'); ?>">
          </div>
        </div>
        <div class="f-grid single" style="margin-top:16px">
          <div class="f-group">
            <label class="f-label">Alamat Email <span class="req">*</span></label>
            <input type="email" name="email" class="f-input" placeholder="nama@email.com" value="<?php echo $v('email'); ?>">
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" name="simpan" class="btn-save"><i class="bi bi-save-fill"></i> Simpan Data</button>
        <a href="index.php" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali</a>
      </div>
    </form>
  </div>

<?php include 'layout_bottom.php'; ?>
