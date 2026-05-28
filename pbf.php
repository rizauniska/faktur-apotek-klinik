<?php
require 'config.php';
$pbfList = $pdo->query('SELECT p.*, COUNT(f.id) AS jumlah_faktur FROM pbf p LEFT JOIN faktur f ON p.id = f.pbf_id GROUP BY p.id ORDER BY p.nama_pbf ASC')->fetchAll();
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Data PBF</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header><h1>Master Data PBF</h1><p>Input dan kelola nama PBF beserta default tempo pembayaran</p></header>
<main class="container">
<nav class="nav-menu"><a href="index.php">Dashboard Faktur</a><a href="pbf.php">Data PBF</a></nav>
<?php if (isset($_GET['success'])): ?><div class="alert success"><?= e($_GET['success']) ?></div><?php endif; ?>
<?php if (isset($_GET['error'])): ?><div class="alert error"><?= e($_GET['error']) ?></div><?php endif; ?>
<section class="section"><h2>Tambah PBF Baru</h2>
<form action="simpan_pbf.php" method="POST">
<div><label>Nama PBF</label><input type="text" name="nama_pbf" required placeholder="Contoh: Enseval"></div>
<div><label>Kontak</label><input type="text" name="kontak" placeholder="Nomor WA / Sales"></div>
<div><label>Default Tempo Hari</label><input type="number" name="default_tempo_hari" min="1" value="30" required></div>
<div class="full"><label>Alamat</label><textarea name="alamat" placeholder="Alamat PBF"></textarea></div>
<div class="full"><label>Catatan</label><textarea name="catatan" placeholder="Catatan rekening, sales, atau info lain"></textarea></div>
<div class="full"><button type="submit">Simpan PBF</button></div>
</form></section>
<section class="section"><h2>Daftar PBF</h2><div class="table-wrapper"><table><thead><tr><th>No</th><th>Nama PBF</th><th>Kontak</th><th>Default Tempo</th><th>Jumlah Faktur</th><th>Catatan</th><th>Aksi</th></tr></thead><tbody>
<?php if (empty($pbfList)): ?><tr><td colspan="7" class="empty">Belum ada data PBF.</td></tr><?php endif; ?>
<?php $no=1; foreach ($pbfList as $pbf): ?><tr>
<td><?= $no++ ?></td><td><?= e($pbf['nama_pbf']) ?></td><td><?= e($pbf['kontak'] ?: '-') ?></td><td><?= e($pbf['default_tempo_hari']) ?> hari</td><td><?= e($pbf['jumlah_faktur']) ?></td><td><?= e($pbf['catatan'] ?: '-') ?></td>
<td><div class="actions"><a href="edit_pbf.php?id=<?= $pbf['id'] ?>" class="btn-small btn-warning">Edit</a><a href="hapus_pbf.php?id=<?= $pbf['id'] ?>" class="btn-small btn-danger" onclick="return confirm('Hapus PBF ini? PBF yang sudah punya faktur tidak bisa dihapus.')">Hapus</a></div></td>
</tr><?php endforeach; ?></tbody></table></div></section></main></body></html>
