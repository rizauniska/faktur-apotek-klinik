<?php
require 'config.php';
try {
    $pbfId = (int)($_POST['pbf_id'] ?? 0);
    $nomorFaktur = trim($_POST['nomor_faktur'] ?? '');
    $tanggalFaktur = $_POST['tanggal_faktur'] ?? '';
    $tempoInput = $_POST['tempo_hari'] ?? '30';
    $tempoHari = $tempoInput === 'custom' ? (int)($_POST['custom_tempo'] ?? 0) : (int)$tempoInput;
    $tanggalJatuhTempo = $_POST['tanggal_jatuh_tempo'] ?? '';
    $totalTagihan = (float)($_POST['total_tagihan'] ?? 0);
    $statusPembayaran = $_POST['status_pembayaran'] ?? 'Belum Lunas';
    $catatan = trim($_POST['catatan'] ?? '');
    $tanggalBayar = $statusPembayaran === 'Lunas' ? date('Y-m-d') : null;

    if ($pbfId <= 0 || !$nomorFaktur || !$tanggalFaktur || !$tanggalJatuhTempo || $tempoHari <= 0) throw new Exception('Data faktur belum lengkap.');

    $cek = $pdo->prepare('SELECT id FROM pbf WHERE id = ?');
    $cek->execute([$pbfId]);
    if (!$cek->fetch()) throw new Exception('PBF tidak ditemukan.');

    $stmt = $pdo->prepare('INSERT INTO faktur (pbf_id, nomor_faktur, tanggal_faktur, tempo_hari, tanggal_jatuh_tempo, total_tagihan, status_pembayaran, tanggal_bayar, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$pbfId, $nomorFaktur, $tanggalFaktur, $tempoHari, $tanggalJatuhTempo, $totalTagihan, $statusPembayaran, $tanggalBayar, $catatan]);
    header('Location: index.php?success=Faktur berhasil disimpan'); exit;
} catch (Exception $e) { header('Location: index.php?error=' . urlencode($e->getMessage())); exit; }
