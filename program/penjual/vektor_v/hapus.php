<?php
require '../../config.php';
require '../../includes/auth.php';
require_role('penjual');

$id = (int)($_GET['id'] ?? 0);
mysqli_query($conn, "DELETE FROM vektor_v WHERE id = $id");

header('Location: index.php?msg=' . urlencode('Data Vektor V berhasil dihapus.'));
exit;
