<?php
require '../../config.php';
require '../../includes/auth.php';
require '../../includes/functions.php';
require_role('penjual');

$page_title = 'Kelola Rating';
$altId = (int)($_GET['id'] ?? 0);

$alt = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM alternatif WHERE id = $altId"));
if (!$alt) {
    header('Location: index.php?msg=' . urlencode('Data alternatif tidak ditemukan.'));
    exit;
}

$kriteriaList = [];
$q = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
while ($row = mysqli_fetch_assoc($q)) $kriteriaList[] = $row;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($kriteriaList as $k) {
        $nilai = (int)($_POST['nilai_' . $k['id']] ?? 0);
        if ($nilai < 1) $nilai = 1;
        if ($nilai > 5) $nilai = 5;

        $stmt = mysqli_prepare($conn, "INSERT INTO rating (alternatif_id, kriteria_id, nilai) VALUES (?, ?, ?)
                                        ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)");
        mysqli_stmt_bind_param($stmt, 'iii', $altId, $k['id'], $nilai);
        mysqli_stmt_execute($stmt);
    }
    header('Location: index.php?msg=' . urlencode('Rating untuk ' . $alt['kode'] . ' berhasil disimpan. Jangan lupa hitung ulang Vektor S & V.'));
    exit;
}

$existing = [];
$q2 = mysqli_query($conn, "SELECT * FROM rating WHERE alternatif_id = $altId");
while ($row = mysqli_fetch_assoc($q2)) $existing[$row['kriteria_id']] = $row['nilai'];

require '../../includes/header.php';
?>

<h1 class="page-title">Kelola Rating: <?= safe($alt['kode']) ?> - <?= safe($alt['nama_kue']) ?></h1>
<p class="page-subtitle">Isi nilai rating kecocokan (skala 1-5) untuk setiap kriteria.</p>

<div class="card" style="max-width:600px">
<form method="POST" action="">
    <?php foreach ($kriteriaList as $k): ?>
    <div class="form-group">
        <label><?= safe($k['kode']) ?> - <?= safe($k['nama_kriteria']) ?>
            <span class="badge badge-<?= $k['tipe'] ?>"><?= ucfirst($k['tipe']) ?></span>
        </label>
        <select name="nilai_<?= $k['id'] ?>">
            <?php for ($v = 1; $v <= 5; $v++): ?>
                <option value="<?= $v ?>" <?= (isset($existing[$k['id']]) && $existing[$k['id']] == $v) ? 'selected' : '' ?>><?= $v ?></option>
            <?php endfor; ?>
        </select>
    </div>
    <?php endforeach; ?>
    <button type="submit" class="btn btn-primary">Simpan Semua Rating</button>
    <a href="index.php" class="btn btn-secondary">Batal</a>
</form>
</div>

<?php require '../../includes/footer.php'; ?>
