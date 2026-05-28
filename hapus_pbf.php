<?php
require 'config.php';
try { $id=(int)($_GET['id']??0); if($id<=0) throw new Exception('ID PBF tidak valid.');
$cek=$pdo->prepare('SELECT COUNT(*) FROM faktur WHERE pbf_id=?'); $cek->execute([$id]); if((int)$cek->fetchColumn()>0) throw new Exception('PBF tidak bisa dihapus karena sudah digunakan pada data faktur.');
$stmt=$pdo->prepare('DELETE FROM pbf WHERE id=?'); $stmt->execute([$id]); header('Location: pbf.php?success=PBF berhasil dihapus'); exit; } catch(Exception $e){ header('Location: pbf.php?error='.urlencode($e->getMessage())); exit; }
