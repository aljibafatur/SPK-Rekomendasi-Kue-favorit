<?php
// =====================================================
// Footer laporan cetak (tanda tangan) - dipakai di semua halaman print.php
// =====================================================
?>
<?php if (!isset($show_signature) || $show_signature): ?>
    <div style="text-align:right; margin-top:50px; font-size:13px;">
        <p style="margin:0 0 4px;">Jakarta, <?= tanggal_indonesia() ?></p>
    </div>
    <div style="display:flex; justify-content:flex-end; margin-top:6px;">
        <div class="sig-block" style="text-align:center; width:260px; font-size:13px;">
            <p style="margin:0;">Mengetahui,<br>Pemilik ROS CAKE</p>
            <div style="height:90px;"></div>
            <div class="sig-line" style="border-top:1px solid #222; width:100%;"></div>
            <p style="margin-top:6px; font-size:12px; color:#666;">( &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; )</p>
        </div>
    </div>
<?php endif; ?>
</div>
