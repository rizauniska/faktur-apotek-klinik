<?php
require 'config.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM faktur WHERE id = ?');
$stmt->execute([$id]);
$faktur = $stmt->fetch();
$pbfList = $pdo->query('SELECT * FROM pbf ORDER BY nama_pbf ASC')->fetchAll();
if (!$faktur) { header('Location: index.php?error=Faktur tidak ditemukan'); exit; }
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Faktur</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<header><h1>Edit Faktur</h1><p>Perbarui data faktur PBF</p></header>
<main class="container">
<nav class="nav-menu"><a href="index.php">Dashboard Faktur</a><a href="pbf.php">Data PBF</a></nav>
<section class="section"><h2>Form Edit Faktur</h2>
<form action="update_faktur.php" method="POST">
<input type="hidden" name="id" value="<?= e($faktur['id']) ?>">
<div><label>Nama PBF</label><select name="pbf_id" id="pbf_id" required><?php foreach ($pbfList as $pbf): ?><option value="<?= e($pbf['id']) ?>" data-tempo="<?= e($pbf['default_tempo_hari']) ?>" <?= (int)$pbf['id'] === (int)$faktur['pbf_id'] ? 'selected' : '' ?>><?= e($pbf['nama_pbf']) ?> - Tempo <?= e($pbf['default_tempo_hari']) ?> hari</option><?php endforeach; ?></select></div>
<div><label>Nomor Faktur</label><input type="text" name="nomor_faktur" value="<?= e($faktur['nomor_faktur']) ?>" required></div>
<div><label>Tanggal Faktur</label><input type="date" name="tanggal_faktur" id="tanggal_faktur" value="<?= e($faktur['tanggal_faktur']) ?>" required></div>
<div><label>Tempo Hari</label><input type="number" name="tempo_hari" id="tempo_hari_edit" value="<?= e($faktur['tempo_hari']) ?>" min="1" required></div>
<div><label>Tanggal Jatuh Tempo</label><input type="date" name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" value="<?= e($faktur['tanggal_jatuh_tempo']) ?>" readonly required></div>
<div><label>Total Tagihan</label><input type="number" name="total_tagihan" value="<?= e($faktur['total_tagihan']) ?>" min="0" required></div>
<div><label>Status Pembayaran</label><select name="status_pembayaran"><option value="Belum Lunas" <?= $faktur['status_pembayaran'] === 'Belum Lunas' ? 'selected' : '' ?>>Belum Lunas</option><option value="Lunas" <?= $faktur['status_pembayaran'] === 'Lunas' ? 'selected' : '' ?>>Lunas</option></select></div>
<div class="full"><label>Catatan</label><textarea name="catatan"><?= e($faktur['catatan']) ?></textarea></div>
<div class="full actions"><button type="submit">Update Faktur</button><a href="index.php" class="btn-link btn-secondary">Kembali</a></div>
</form></section></main><script src="assets/js/script.js"></script></body></html>
