<?php
require '../../config.php';
require '../../includes/auth.php';
require_role('penjual');

$id = (int)($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM rating WHERE alternatif_id = $id");

header('Location: index.php?msg=' . urlencode('Rating berhasil dihapus.'));
exit;
