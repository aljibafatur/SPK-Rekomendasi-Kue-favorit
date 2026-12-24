<?php
// =====================================================
// FUNGSI-FUNGSI PERHITUNGAN METODE WEIGHTED PRODUCT (WP)
// =====================================================

// Ambil semua kriteria beserta bobot ternormalisasi (Wj)
function get_kriteria_normalisasi($conn) {
    $result = [];
    $totalBobot = 0;

    $q = mysqli_query($conn, "SELECT * FROM kriteria ORDER BY id ASC");
    $list = [];
    while ($row = mysqli_fetch_assoc($q)) {
        $list[] = $row;
        $totalBobot += (float)$row['bobot_awal'];
    }

    foreach ($list as $row) {
        $wj = $totalBobot > 0 ? ((float)$row['bobot_awal'] / $totalBobot) : 0;
        $row['bobot_normalisasi'] = $wj;
        $result[] = $row;
    }
    return $result;
}

// Hitung & simpan Vektor S untuk seluruh alternatif ke tabel vektor_s
function hitung_vektor_s($conn) {
    $kriteriaList = get_kriteria_normalisasi($conn);

    $altQ = mysqli_query($conn, "SELECT * FROM alternatif ORDER BY id ASC");
    $alternatifList = [];
    while ($row = mysqli_fetch_assoc($altQ)) {
        $alternatifList[] = $row;
    }

    mysqli_query($conn, "DELETE FROM vektor_s");

    foreach ($alternatifList as $alt) {
        $S = 1.0;
        foreach ($kriteriaList as $k) {
            $ratingQ = mysqli_query($conn, "SELECT nilai FROM rating WHERE alternatif_id = {$alt['id']} AND kriteria_id = {$k['id']}");
            $ratingRow = mysqli_fetch_assoc($ratingQ);
            $nilai = $ratingRow ? (float)$ratingRow['nilai'] : 1; // default 1 jika kosong, hindari pangkat 0

            $wj = $k['bobot_normalisasi'];
            $pangkat = $wj; // bobot_awal sudah bertanda (negatif untuk cost), tidak perlu dibalik lagi

            $S *= pow($nilai, $pangkat);
        }
        $S = mysqli_real_escape_string($conn, $S);
        mysqli_query($conn, "INSERT INTO vektor_s (alternatif_id, nilai_s) VALUES ({$alt['id']}, '{$S}')");
    }
    return true;
}

// Hitung & simpan Vektor V untuk seluruh alternatif ke tabel vektor_v
function hitung_vektor_v($conn) {
    $sumS = 0;
    $q = mysqli_query($conn, "SELECT * FROM vektor_s");
    $sList = [];
    while ($row = mysqli_fetch_assoc($q)) {
        $sList[] = $row;
        $sumS += (float)$row['nilai_s'];
    }

    mysqli_query($conn, "DELETE FROM vektor_v");

    foreach ($sList as $row) {
        $V = $sumS > 0 ? ((float)$row['nilai_s'] / $sumS) : 0;
        $V = mysqli_real_escape_string($conn, $V);
        mysqli_query($conn, "INSERT INTO vektor_v (alternatif_id, nilai_v) VALUES ({$row['alternatif_id']}, '{$V}')");
    }
    return true;
}

// Ambil data perangkingan lengkap (join alternatif + vektor_v), urut V DESC
function get_perangkingan($conn, $limit = null) {
    $sql = "SELECT a.id, a.kode, a.nama_kue, s.nilai_s, v.nilai_v
            FROM alternatif a
            LEFT JOIN vektor_s s ON s.alternatif_id = a.id
            LEFT JOIN vektor_v v ON v.alternatif_id = a.id
            ORDER BY v.nilai_v DESC";
    if ($limit) {
        $sql .= " LIMIT " . (int)$limit;
    }
    $q = mysqli_query($conn, $sql);
    $result = [];
    $rank = 1;
    while ($row = mysqli_fetch_assoc($q)) {
        $row['rank'] = $rank;
        $result[] = $row;
        $rank++;
    }
    return $result;
}

function safe($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

// Format tanggal ke Bahasa Indonesia, contoh: "Selasa, 04 Agustus 2026"
function tanggal_indonesia($timestamp = null) {
    if ($timestamp === null) {
        $timestamp = time();
    }

    $hari = [
        'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
    ];
    $bulan = [
        'January' => 'Januari', 'February' => 'Februari', 'March' => 'Maret',
        'April' => 'April', 'May' => 'Mei', 'June' => 'Juni', 'July' => 'Juli',
        'August' => 'Agustus', 'September' => 'September', 'October' => 'Oktober',
        'November' => 'November', 'December' => 'Desember'
    ];

    $namaHari = $hari[date('l', $timestamp)];
    $tanggal = date('d', $timestamp);
    $namaBulan = $bulan[date('F', $timestamp)];
    $tahun = date('Y', $timestamp);

    return "{$namaHari}, {$tanggal} {$namaBulan} {$tahun}";
}
