<?php
/**
 * Contoh konfigurasi database.
 *
 * Cara pakai:
 * 1. Copy file ini menjadi config.php
 * 2. Sesuaikan host, nama database, username, dan password
 * 3. Jangan upload config.php ke GitHub karena berisi kredensial lokal/hosting
 */

$host = 'localhost';
$dbname = 'faktur_apotek';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}

function rupiah($angka) {
    return 'Rp' . number_format((float)$angka, 0, ',', '.');
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function hitungStatusTempo($tanggalJatuhTempo, $statusPembayaran) {
    if ($statusPembayaran === 'Lunas') {
        return ['text' => 'Lunas', 'class' => 'lunas', 'kategori' => 'Lunas'];
    }

    $hariIni = new DateTime(date('Y-m-d'));
    $jatuhTempo = new DateTime($tanggalJatuhTempo);
    $selisih = (int)$hariIni->diff($jatuhTempo)->format('%r%a');

    if ($selisih < 0) {
        return ['text' => 'Lewat ' . abs($selisih) . ' hari', 'class' => 'overdue', 'kategori' => 'Lewat Jatuh Tempo'];
    }

    if ($selisih === 0) {
        return ['text' => 'Jatuh Tempo Hari Ini', 'class' => 'today', 'kategori' => 'Segera Jatuh Tempo'];
    }

    if ($selisih <= 7) {
        return ['text' => 'H-' . $selisih, 'class' => 'warning', 'kategori' => 'Segera Jatuh Tempo'];
    }

    return ['text' => 'Aman H-' . $selisih, 'class' => 'aman', 'kategori' => 'Aman'];
}
?>
