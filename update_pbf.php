<?php
require 'config.php';
try { $id=(int)($_POST['id']??0); $nama=trim($_POST['nama_pbf']??''); $kontak=trim($_POST['kontak']??''); $alamat=trim($_POST['alamat']??''); $tempo=(int)($_POST['default_tempo_hari']??0); $catatan=trim($_POST['catatan']??'');
if($id<=0 || !$nama || $tempo<=0) throw new Exception('Data PBF belum lengkap.');
$stmt=$pdo->prepare('UPDATE pbf SET nama_pbf=?, kontak=?, alamat=?, default_tempo_hari=?, catatan=? WHERE id=?'); $stmt->execute([$nama,$kontak,$alamat,$tempo,$catatan,$id]);
header('Location: pbf.php?success=PBF berhasil diperbarui'); exit; } catch(Exception $e){ header('Location: pbf.php?error='.urlencode($e->getMessage())); exit; }
