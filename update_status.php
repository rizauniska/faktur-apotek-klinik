<?php
require 'config.php';

$id = (int)($_GET['id'] ?? 0);
$status = $_GET['status'] ?? '';

if ($id <= 0 || !in_array($status, ['Belum Lunas', 'Lunas'], true)) {
    header('Location: index.php?error=Permintaan tidak valid');
    exit;
}

$tanggalBayar = $status === 'Lunas' ? date('Y-m-d') : null;
$stmt = $pdo->prepare('UPDATE faktur SET status_pembayaran = ?, tanggal_bayar = ? WHERE id = ?');
$stmt->execute([$status, $tanggalBayar, $id]);

header('Location: index.php?success=Status faktur berhasil diperbarui');
exit;
