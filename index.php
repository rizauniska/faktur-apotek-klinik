<?php
require 'config.php';

$search = $_GET['search'] ?? '';
$filter = $_GET['filter'] ?? 'semua';

$pbfList = $pdo->query('SELECT * FROM pbf ORDER BY nama_pbf ASC')->fetchAll();

$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(p.nama_pbf LIKE :search OR f.nomor_faktur LIKE :search)';
    $params[':search'] = '%' . $search . '%';
}

if ($filter === 'Belum Lunas' || $filter === 'Lunas') {
    $where[] = 'f.status_pembayaran = :filter_status';
    $params[':filter_status'] = $filter;
}

$sql = 'SELECT f.*, p.nama_pbf, p.kontak AS kontak_pbf FROM faktur f JOIN pbf p ON f.pbf_id = p.id';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY f.tanggal_jatuh_tempo ASC, f.id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$fakturList = $stmt->fetchAll();

$allRows = $pdo->query('SELECT f.*, p.nama_pbf FROM faktur f JOIN pbf p ON f.pbf_id = p.id')->fetchAll();
$totalFaktur = count($allRows);
$totalPbf = count($pbfList);
$belumLunas = 0;
$segeraJatuhTempo = 0;
$lewatJatuhTempo = 0;
$totalHutang = 0;

foreach ($allRows as $row) {
    $status = hitungStatusTempo($row['tanggal_jatuh_tempo'], $row['status_pembayaran']);
    if ($row['status_pembayaran'] !== 'Lunas') {
        $belumLunas++;
        $totalHutang += (float)$row['total_tagihan'];
        if ($status['kategori'] === 'Segera Jatuh Tempo') $segeraJatuhTempo++;
        if ($status['kategori'] === 'Lewat Jatuh Tempo') $lewatJatuhTempo++;
    }
}

if ($filter === 'Segera Jatuh Tempo' || $filter === 'Lewat Jatuh Tempo') {
    $fakturList = array_filter($fakturList, function($row) use ($filter) {
        $status = hitungStatusTempo($row['tanggal_jatuh_tempo'], $row['status_pembayaran']);
        return $status['kategori'] === $filter;
    });
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Aplikasi Faktur Apotek MySQL</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
  <h1>Aplikasi Faktur Jatuh Tempo Apotek</h1>
  <p>Versi PHP Native + MySQL dengan Master Data PBF</p>
</header>

<main class="container">
  <nav class="nav-menu">
    <a href="index.php">Dashboard Faktur</a>
    <a href="pbf.php">Data PBF</a>
    <a href="export_csv.php">Export CSV</a>
  </nav>

  <?php if (isset($_GET['success'])): ?><div class="alert success"><?= e($_GET['success']) ?></div><?php endif; ?>
  <?php if (isset($_GET['error'])): ?><div class="alert error"><?= e($_GET['error']) ?></div><?php endif; ?>

  <div class="cards">
    <div class="card"><h3>Total PBF</h3><div class="value"><?= $totalPbf ?></div></div>
    <div class="card"><h3>Total Faktur</h3><div class="value"><?= $totalFaktur ?></div></div>
    <div class="card"><h3>Belum Lunas</h3><div class="value"><?= $belumLunas ?></div></div>
    <div class="card"><h3>Jatuh Tempo ≤ 7 Hari</h3><div class="value"><?= $segeraJatuhTempo ?></div></div>
    <div class="card"><h3>Lewat Jatuh Tempo</h3><div class="value"><?= $lewatJatuhTempo ?></div></div>
    <div class="card"><h3>Total Hutang</h3><div class="value"><?= rupiah($totalHutang) ?></div></div>
  </div>

  <section class="section">
    <h2>Input Faktur Baru</h2>
    <?php if (empty($pbfList)): ?>
      <div class="alert error">Data PBF masih kosong. Silakan input PBF terlebih dahulu di menu Data PBF.</div>
      <a class="btn-link" href="pbf.php">Tambah Data PBF</a>
    <?php else: ?>
    <form action="simpan_faktur.php" method="POST">
      <div>
        <label>Nama PBF</label>
        <select name="pbf_id" id="pbf_id" required>
          <option value="">-- Pilih PBF --</option>
          <?php foreach ($pbfList as $pbf): ?>
            <option value="<?= e($pbf['id']) ?>" data-tempo="<?= e($pbf['default_tempo_hari']) ?>"><?= e($pbf['nama_pbf']) ?> - Tempo <?= e($pbf['default_tempo_hari']) ?> hari</option>
          <?php endforeach; ?>
        </select>
        <small>PBF diambil dari master data. <a href="pbf.php">Kelola PBF</a></small>
      </div>
      <div><label>Nomor Faktur</label><input type="text" name="nomor_faktur" required placeholder="Contoh: FK-00123"></div>
      <div><label>Tanggal Faktur</label><input type="date" name="tanggal_faktur" id="tanggal_faktur" required></div>
      <div>
        <label>Tempo Pembayaran</label>
        <select name="tempo_hari" id="tempo_hari" required>
          <option value="21">21 Hari</option>
          <option value="30" selected>30 Hari</option>
          <option value="45">45 Hari</option>
          <option value="custom">Custom</option>
        </select>
      </div>
      <div id="custom_tempo_wrap" style="display:none;"><label>Custom Tempo Hari</label><input type="number" name="custom_tempo" id="custom_tempo" min="1" placeholder="Contoh: 60"></div>
      <div><label>Tanggal Jatuh Tempo</label><input type="date" name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" readonly required></div>
      <div><label>Total Tagihan</label><input type="number" name="total_tagihan" min="0" required placeholder="Contoh: 1500000"></div>
      <div><label>Status Pembayaran</label><select name="status_pembayaran"><option value="Belum Lunas">Belum Lunas</option><option value="Lunas">Lunas</option></select></div>
      <div class="full"><label>Catatan</label><textarea name="catatan" placeholder="Catatan tambahan"></textarea></div>
      <div class="full"><button type="submit">Simpan Faktur</button></div>
    </form>
    <?php endif; ?>
  </section>

  <section class="section">
    <h2>Daftar Faktur</h2>
    <form method="GET" class="filters">
      <input type="text" name="search" value="<?= e($search) ?>" placeholder="Cari PBF / nomor faktur...">
      <select name="filter">
        <option value="semua" <?= $filter === 'semua' ? 'selected' : '' ?>>Semua Status</option>
        <option value="Belum Lunas" <?= $filter === 'Belum Lunas' ? 'selected' : '' ?>>Belum Lunas</option>
        <option value="Lunas" <?= $filter === 'Lunas' ? 'selected' : '' ?>>Lunas</option>
        <option value="Segera Jatuh Tempo" <?= $filter === 'Segera Jatuh Tempo' ? 'selected' : '' ?>>Segera Jatuh Tempo</option>
        <option value="Lewat Jatuh Tempo" <?= $filter === 'Lewat Jatuh Tempo' ? 'selected' : '' ?>>Lewat Jatuh Tempo</option>
      </select>
      <button type="submit" class="btn-secondary">Filter</button>
      <a class="btn-link" href="index.php">Reset</a>
    </form>

    <div class="table-wrapper">
      <table>
        <thead><tr><th>No</th><th>PBF</th><th>No. Faktur</th><th>Tgl Faktur</th><th>Jatuh Tempo</th><th>Total</th><th>Status</th><th>Catatan</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php if (empty($fakturList)): ?><tr><td colspan="9" class="empty">Belum ada data faktur.</td></tr><?php endif; ?>
        <?php $no = 1; foreach ($fakturList as $row): $status = hitungStatusTempo($row['tanggal_jatuh_tempo'], $row['status_pembayaran']); ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= e($row['nama_pbf']) ?></td>
            <td><?= e($row['nomor_faktur']) ?></td>
            <td><?= e($row['tanggal_faktur']) ?></td>
            <td><?= e($row['tanggal_jatuh_tempo']) ?></td>
            <td><?= rupiah($row['total_tagihan']) ?></td>
            <td><span class="status <?= e($status['class']) ?>"><?= e($status['text']) ?></span></td>
            <td><?= e($row['catatan'] ?: '-') ?></td>
            <td><div class="actions">
              <?php if ($row['status_pembayaran'] !== 'Lunas'): ?>
                <a href="update_status.php?id=<?= $row['id'] ?>&status=Lunas" class="btn-small" onclick="return confirm('Tandai faktur ini lunas?')">Lunas</a>
              <?php else: ?>
                <a href="update_status.php?id=<?= $row['id'] ?>&status=Belum%20Lunas" class="btn-small btn-secondary" onclick="return confirm('Ubah kembali menjadi belum lunas?')">Belum Lunas</a>
              <?php endif; ?>
              <a href="edit_faktur.php?id=<?= $row['id'] ?>" class="btn-small btn-warning">Edit</a>
              <a href="hapus_faktur.php?id=<?= $row['id'] ?>" class="btn-small btn-danger" onclick="return confirm('Yakin ingin menghapus faktur ini?')">Hapus</a>
            </div></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
<script src="assets/js/script.js"></script>
</body>
</html>
