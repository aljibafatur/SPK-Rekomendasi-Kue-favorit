<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

hitung_vektor_v($conn);

header('Location: index.php?msg=' . urlencode('Vektor V berhasil dihitung ulang untuk seluruh alternatif.'));
exit;
