<?php
require '../../config.php';
require '../../includes/auth.php';
require_role('penjual');

$id = (int)($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM vektor_s WHERE id = $id");

header('Location: index.php?msg=' . urlencode('Data Vektor S berhasil dihapus.'));
exit;
