<?php
require '../config.php';
require '../includes/auth.php';
require '../includes/functions.php';
require_role('pembeli');

$page_title = 'Rekomendasi Kue Favorit';
$top20 = get_perangkingan($conn, 20);   // untuk tampilan kartu Top 20
$semua = get_perangkingan($conn);       // seluruh 100 data untuk tabel perangkingan

require '../includes/header.php';
?>

<h1 class="page-title">🍰 Rekomendasi Kue Favorit di Toko Kue Ros Cake Untuk Anda</h1>
<p class="page-subtitle">Diurutkan berdasarkan hasil perhitungan Sistem Pendukung Keputusan (Metode Weighted Product)</p>

<?php if (empty($top20) || $top20[0]['nilai_v'] === null): ?>
    <div class="alert alert-info">Hasil rekomendasi belum tersedia. Silakan hubungi admin/penjual untuk memproses perhitungan terlebih dahulu.</div>
<?php else: ?>

<h3 style="color:var(--primary-dark); margin-bottom:14px;">🏆 Top 20 Kue Favorit</h3>
<div class="kue-list">
    <?php foreach ($top20 as $item): ?>
        <div class="kue-card">
            <span class="rank-badge">#<?= $item['rank'] ?></span>
            <div class="kode"><?= safe($item['kode']) ?></div>
            <h4><?= safe($item['nama_kue']) ?></h4>
            <div class="score">Skor preferensi: <strong><?= number_format($item['nilai_v'], 4) ?></strong></div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card" style="margin-top:32px;">
    <h3 style="color:var(--primary-dark); margin-top:0;">📋 Hasil Perangkingan Seluruh 100 Data Alternatif</h3>
    <p class="page-subtitle">Daftar lengkap seluruh kue yang dinilai, diurutkan dari skor preferensi tertinggi ke terendah.</p>

    <div class="btn-group no-print">
        <a href="print.php" class="btn btn-secondary">🖨 Print Perangkingan</a>
    </div>

    <div class="table-responsive">
    <table>
        <thead>
            <tr><th>Peringkat</th><th>Kode</th><th class="text-left">Nama Kue</th><th>Skor Preferensi (V)</th></tr>
        </thead>
        <tbody>
            <?php foreach ($semua as $row): ?>
            <tr>
                <td>
                    <?php if ($row['rank'] == 1): ?><span class="badge badge-rank1">#1</span>
                    <?php elseif ($row['rank'] == 2): ?><span class="badge badge-rank2">#2</span>
                    <?php elseif ($row['rank'] == 3): ?><span class="badge badge-rank3">#3</span>
                    <?php else: ?>#<?= $row['rank'] ?><?php endif; ?>
                </td>
                <td><?= safe($row['kode']) ?></td>
                <td class="text-left"><?= safe($row['nama_kue']) ?></td>
                <td><strong><?= number_format($row['nilai_v'], 4) ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>

<?php endif; ?>

<?php require '../includes/footer.php'; ?>
