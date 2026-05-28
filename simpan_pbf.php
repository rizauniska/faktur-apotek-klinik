<?php
require 'config.php';
try {
    $nama = trim($_POST['nama_pbf'] ?? ''); $kontak = trim($_POST['kontak'] ?? ''); $alamat = trim($_POST['alamat'] ?? ''); $tempo = (int)($_POST['default_tempo_hari'] ?? 30); $catatan = trim($_POST['catatan'] ?? '');
    if (!$nama || $tempo <= 0) throw new Exception('Nama PBF dan tempo wajib diisi.');
    $stmt = $pdo->prepare('INSERT INTO pbf (nama_pbf, kontak, alamat, default_tempo_hari, catatan) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$nama, $kontak, $alamat, $tempo, $catatan]);
    header('Location: pbf.php?success=PBF berhasil disimpan'); exit;
} catch (Exception $e) { header('Location: pbf.php?error=' . urlencode($e->getMessage())); exit; }
