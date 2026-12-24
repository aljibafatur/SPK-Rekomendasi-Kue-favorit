<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

hitung_vektor_s($conn);

header('Location: index.php?msg=' . urlencode('Vektor S berhasil dihitung ulang untuk seluruh alternatif.'));
exit;
