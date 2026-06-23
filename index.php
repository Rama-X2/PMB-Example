<?php
include 'auth.php';
include 'koneksi.php';

$page_active     = 'dashboard';
$page_title      = 'Dashboard';
$page_breadcrumb = 'Beranda';

$total = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM pendaftar"));

// Hitung per jurusan (ambil top 4 terbanyak untuk stat card)
$res_prodi = mysqli_query($conn,"SELECT jurusan, COUNT(*) as jml FROM pendaftar GROUP BY jurusan ORDER BY jml DESC");
$prodi_counts = [];
while($r = mysqli_fetch_assoc($res_prodi)){
    $prodi_counts[$r['jurusan']] = $r['jml'];
}

// Search
$search = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$where  = '';
if(!empty($search)){
    $s     = mysqli_real_escape_string($conn, $search);
    $where = "WHERE nisn LIKE '%$s%' OR nama LIKE '%$s%' OR jurusan LIKE '%$s%' OR email LIKE '%$s%' OR no_hp LIKE '%$s%'";
}
$rows    = mysqli_query($conn,"SELECT * FROM pendaftar $where ORDER BY id DESC");
$filtered= mysqli_num_rows($rows);

// Warna badge dinamis
function badge_color($jurusan){
    $map = [
        'Teknik Informatika'       => ['bg'=>'#ede9fe','color'=>'#6d28d9'],
        'Sistem Informasi'         => ['bg'=>'#e0f2fe','color'=>'#0369a1'],
        'Ilmu Komputer'            => ['bg'=>'#dbeafe','color'=>'#1d4ed8'],
        'Teknik Komputer'          => ['bg'=>'#fce7f3','color'=>'#9d174d'],
        'Rekayasa Perangkat Lunak' => ['bg'=>'#d1fae5','color'=>'#065f46'],
        'Keamanan Siber'           => ['bg'=>'#fef3c7','color'=>'#92400e'],
        'Teknik Elektro'           => ['bg'=>'#fee2e2','color'=>'#991b1b'],
        'Teknik Mesin'             => ['bg'=>'#f3f4f6','color'=>'#374151'],
        'Teknik Sipil'             => ['bg'=>'#fef9c3','color'=>'#713f12'],
        'Teknik Industri'          => ['bg'=>'#ffe4e6','color'=>'#9f1239'],
        'Teknik Kimia'             => ['bg'=>'#ecfdf5','color'=>'#14532d'],
        'Manajemen'                => ['bg'=>'#fef3c7','color'=>'#92400e'],
        'Akuntansi'                => ['bg'=>'#e0f2fe','color'=>'#075985'],
        'Ekonomi'                  => ['bg'=>'#fdf4ff','color'=>'#6b21a8'],
        'Bisnis Digital'           => ['bg'=>'#fff7ed','color'=>'#c2410c'],
        'Hukum'                    => ['bg'=>'#f1f5f9','color'=>'#334155'],
        'Ilmu Komunikasi'          => ['bg'=>'#fce7f3','color'=>'#831843'],
        'Psikologi'                => ['bg'=>'#ede9fe','color'=>'#4c1d95'],
        'Administrasi Bisnis'      => ['bg'=>'#ecfeff','color'=>'#155e75'],
        'Kedokteran'               => ['bg'=>'#fee2e2','color'=>'#7f1d1d'],
        'Keperawatan'              => ['bg'=>'#d1fae5','color'=>'#064e3b'],
        'Farmasi'                  => ['bg'=>'#fef9c3','color'=>'#78350f'],
        'Kesehatan Masyarakat'     => ['bg'=>'#ecfdf5','color'=>'#166534'],
        'Pendidikan Matematika'    => ['bg'=>'#dbeafe','color'=>'#1e3a8a'],
        'Pendidikan Bahasa Inggris'=> ['bg'=>'#f0fdf4','color'=>'#14532d'],
        'Pendidikan Guru SD'       => ['bg'=>'#fff7ed','color'=>'#9a3412'],
    ];
    return $map[$jurusan] ?? ['bg'=>'#f1f5f9','color'=>'#475569'];
}

// Kode singkat prodi
function prodi_kode($jurusan){
    $map = [
        'Teknik Informatika'=>'TI','Sistem Informasi'=>'SI','Ilmu Komputer'=>'IK',
        'Teknik Komputer'=>'TK','Rekayasa Perangkat Lunak'=>'RPL','Keamanan Siber'=>'KS',
        'Teknik Elektro'=>'TE','Teknik Mesin'=>'TM','Teknik Sipil'=>'TS',
        'Teknik Industri'=>'TIN','Teknik Kimia'=>'TKim',
        'Manajemen'=>'MNJ','Akuntansi'=>'AKT','Ekonomi'=>'EKO','Bisnis Digital'=>'BD',
        'Hukum'=>'HKM','Ilmu Komunikasi'=>'IKOM','Psikologi'=>'PSI','Administrasi Bisnis'=>'ABN',
        'Kedokteran'=>'KDK','Keperawatan'=>'KPR','Farmasi'=>'FRM','Kesehatan Masyarakat'=>'KMS',
        'Pendidikan Matematika'=>'PMAT','Pendidikan Bahasa Inggris'=>'PBI','Pendidikan Guru SD'=>'PGSD',
    ];
    return $map[$jurusan] ?? strtoupper(substr($jurusan,0,3));
}

// Top 4 prodi untuk stat cards
$top4 = array_slice($prodi_counts, 0, 4, true);
$card_icons = ['bi-laptop-fill','bi-diagram-3-fill','bi-cpu-fill','bi-journal-bookmark-fill'];
$card_cls   = ['scard-c2','scard-c3','scard-c4','scard-c5'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard — PMB Admin</title>
<?php include 'layout_top.php'; ?>

  <!-- STAT CARDS -->
  <div class="stat-row">
    <div class="scard scard-c1">
      <div class="scard-icon"><i class="bi bi-people-fill"></i></div>
      <div class="scard-label">Total Pendaftar</div>
      <div class="scard-value"><?php echo $total; ?></div>
      <div class="scard-sub">Semua program studi</div>
    </div>
    <?php
    $i = 0;
    foreach($top4 as $pnama => $pjml):
      $ic = $card_icons[$i] ?? 'bi-mortarboard-fill';
      $cc = $card_cls[$i] ?? 'scard-c4';
    ?>
    <div class="scard <?php echo $cc; ?>">
      <div class="scard-icon"><i class="bi <?php echo $ic; ?>"></i></div>
      <div class="scard-label"><?php echo htmlspecialchars($pnama); ?></div>
      <div class="scard-value"><?php echo $pjml; ?></div>
      <div class="scard-sub">Pendaftar prodi <?php echo prodi_kode($pnama); ?></div>
    </div>
    <?php $i++; endforeach; ?>
  </div>

  <!-- PRODI GRID (semua prodi yang ada datanya) -->
  <?php if(!empty($prodi_counts)): ?>
  <div class="jgrid" style="grid-template-columns:repeat(auto-fill,minmax(200px,1fr))">
    <?php foreach($prodi_counts as $pnama => $pjml):
      $bc = badge_color($pnama);
    ?>
    <div class="jcard">
      <div class="jdot" style="background:<?php echo $bc['color']; ?>"></div>
      <div>
        <div class="jname"><?php echo htmlspecialchars($pnama); ?></div>
        <div class="jcount"><?php echo $pjml; ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <!-- TABLE PANEL -->
  <div class="panel">
    <div class="panel-header">
      <div class="ph-left">
        <div class="ph-icon"><i class="bi bi-table"></i></div>
        <div>
          <div class="ph-title">Data Pendaftar Mahasiswa Baru</div>
          <div class="ph-sub"><?php echo $filtered; ?> dari <?php echo $total; ?> total pendaftar<?php echo !empty($search) ? ' · Pencarian: "<strong>'.htmlspecialchars($search).'</strong>"' : ''; ?></div>
        </div>
      </div>
      <div style="display:flex;gap:8px;align-items:center">
        <form method="GET" style="display:flex;gap:8px;align-items:center">
          <div class="search-bar">
            <i class="bi bi-search"></i>
            <input type="text" name="cari" placeholder="Cari nama, NISN, jurusan…" value="<?php echo htmlspecialchars($search); ?>">
          </div>
          <button type="submit" class="btn-search">Cari</button>
          <?php if(!empty($search)): ?>
          <a href="index.php" class="btn-reset" title="Reset"><i class="bi bi-x-lg"></i></a>
          <?php endif; ?>
        </form>
        <a href="tambah.php" class="btn-add"><i class="bi bi-plus-lg"></i> Tambah</a>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>NISN</th>
          <th>Nama Lengkap</th>
          <th>Tgl Lahir</th>
          <th>Program Studi</th>
          <th>No HP</th>
          <th>Email</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if($filtered == 0): ?>
        <tr>
          <td colspan="8">
            <div class="empty-state">
              <i class="bi bi-inbox-fill"></i>
              <p><?php echo empty($search) ? 'Belum ada data pendaftar. <a href="tambah.php">Tambah sekarang →</a>' : 'Tidak ada hasil untuk "<strong>'.htmlspecialchars($search).'</strong>"'; ?></p>
            </div>
          </td>
        </tr>
        <?php else: $no=1; while($row=mysqli_fetch_assoc($rows)): ?>
        <tr>
          <td><span class="no-badge"><?php echo $no++; ?></span></td>
          <td><span class="nisn-mono"><?php echo htmlspecialchars($row['nisn']); ?></span></td>
          <td class="td-name"><?php echo htmlspecialchars($row['nama']); ?></td>
          <td><?php echo $row['tanggal_lahir'] ? date('d M Y',strtotime($row['tanggal_lahir'])) : '—'; ?></td>
          <td>
            <?php
            $bc = badge_color($row['jurusan']);
            $kd = prodi_kode($row['jurusan']);
            echo '<span class="badge-pill" style="background:'.$bc['bg'].';color:'.$bc['color'].'">'.$kd.'</span>';
            echo '<div style="font-size:11px;color:#94a3b8;margin-top:3px">'.htmlspecialchars($row['jurusan']).'</div>';
            ?>
          </td>
          <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
          <td style="font-size:12.5px;color:var(--text3)"><?php echo htmlspecialchars($row['email']); ?></td>
          <td>
            <div class="act-btns">
              <a href="edit.php?id=<?php echo $row['id']; ?>" class="act-btn act-edit" title="Edit"><i class="bi bi-pencil-fill"></i></a>
              <a href="hapus.php?id=<?php echo $row['id']; ?>" class="act-btn act-del" title="Hapus"
                 onclick="return confirm('Hapus data <?php echo addslashes(htmlspecialchars($row['nama'])); ?>?')">
                <i class="bi bi-trash-fill"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>

<?php include 'layout_bottom.php'; ?>
