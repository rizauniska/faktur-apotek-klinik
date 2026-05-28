<?php
require 'config.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php?error=ID faktur tidak valid');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM faktur WHERE id = ?');
$stmt->execute([$id]);

header('Location: index.php?success=Faktur berhasil dihapus');
exit;
