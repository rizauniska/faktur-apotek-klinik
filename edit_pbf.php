<?php
require 'config.php';
$id=(int)($_GET['id']??0); $stmt=$pdo->prepare('SELECT * FROM pbf WHERE id=?'); $stmt->execute([$id]); $pbf=$stmt->fetch();
if(!$pbf){header('Location: pbf.php?error=PBF tidak ditemukan');exit;}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit PBF</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header><h1>Edit Data PBF</h1><p>Perbarui master data PBF</p></header><main class="container"><nav class="nav-menu"><a href="index.php">Dashboard Faktur</a><a href="pbf.php">Data PBF</a></nav>
<section class="section"><h2>Form Edit PBF</h2><form action="update_pbf.php" method="POST"><input type="hidden" name="id" value="<?= e($pbf['id']) ?>">
<div><label>Nama PBF</label><input type="text" name="nama_pbf" value="<?= e($pbf['nama_pbf']) ?>" required></div><div><label>Kontak</label><input type="text" name="kontak" value="<?= e($pbf['kontak']) ?>"></div><div><label>Default Tempo Hari</label><input type="number" name="default_tempo_hari" min="1" value="<?= e($pbf['default_tempo_hari']) ?>" required></div>
<div class="full"><label>Alamat</label><textarea name="alamat"><?= e($pbf['alamat']) ?></textarea></div><div class="full"><label>Catatan</label><textarea name="catatan"><?= e($pbf['catatan']) ?></textarea></div><div class="full actions"><button type="submit">Update PBF</button><a href="pbf.php" class="btn-link btn-secondary">Kembali</a></div>
</form></section></main></body></html>
