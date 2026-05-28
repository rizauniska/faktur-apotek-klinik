<?php
require 'config.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=data-faktur-apotek.csv');
$output = fopen('php://output', 'w');
fputcsv($output, ['Nama PBF', 'Nomor Faktur', 'Tanggal Faktur', 'Tempo Hari', 'Tanggal Jatuh Tempo', 'Total Tagihan', 'Status Pembayaran', 'Tanggal Bayar', 'Catatan']);
$stmt = $pdo->query('SELECT f.*, p.nama_pbf FROM faktur f JOIN pbf p ON f.pbf_id = p.id ORDER BY f.tanggal_jatuh_tempo ASC');
while ($row = $stmt->fetch()) { fputcsv($output, [$row['nama_pbf'],$row['nomor_faktur'],$row['tanggal_faktur'],$row['tempo_hari'],$row['tanggal_jatuh_tempo'],$row['total_tagihan'],$row['status_pembayaran'],$row['tanggal_bayar'],$row['catatan']]); }
fclose($output); exit;
