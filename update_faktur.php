<?php
require 'config.php';
try {
    $id = (int)($_POST['id'] ?? 0);
    $pbfId = (int)($_POST['pbf_id'] ?? 0);
    $nomorFaktur = trim($_POST['nomor_faktur'] ?? '');
    $tanggalFaktur = $_POST['tanggal_faktur'] ?? '';
    $tempoHari = (int)($_POST['tempo_hari'] ?? 0);
    $tanggalJatuhTempo = $_POST['tanggal_jatuh_tempo'] ?? '';
    $totalTagihan = (float)($_POST['total_tagihan'] ?? 0);
    $statusPembayaran = $_POST['status_pembayaran'] ?? 'Belum Lunas';
    $catatan = trim($_POST['catatan'] ?? '');
    $tanggalBayar = $statusPembayaran === 'Lunas' ? date('Y-m-d') : null;
    if ($id <= 0 || $pbfId <= 0 || !$nomorFaktur || !$tanggalFaktur || !$tanggalJatuhTempo || $tempoHari <= 0) throw new Exception('Data faktur belum lengkap.');
    $stmt = $pdo->prepare('UPDATE faktur SET pbf_id=?, nomor_faktur=?, tanggal_faktur=?, tempo_hari=?, tanggal_jatuh_tempo=?, total_tagihan=?, status_pembayaran=?, tanggal_bayar=?, catatan=? WHERE id=?');
    $stmt->execute([$pbfId, $nomorFaktur, $tanggalFaktur, $tempoHari, $tanggalJatuhTempo, $totalTagihan, $statusPembayaran, $tanggalBayar, $catatan, $id]);
    header('Location: index.php?success=Faktur berhasil diperbarui'); exit;
} catch (Exception $e) { header('Location: index.php?error=' . urlencode($e->getMessage())); exit; }
