<?php

$keterangan_cluster = array(
    '1' => 'Tidak Puas',
    '2' => 'Cukup Puas',
    '3' => 'Puas'
);

$warna_cluster = array(
    '1' => '#c0392b',
    '2' => '#d68910',
    '3' => '#1e8449'
);

// Ambil data dari DB
$q    = isset($_GET['q']) ? esc_field($_GET['q']) : '';
$rows = $db->get_results("SELECT * FROM tb_alternatif WHERE kode_alternatif LIKE '%$q%' ORDER BY cluster, kode_alternatif");

// Hitung ringkasan distribusi
$distribusi = array();
foreach ($rows as $row) {
    if (!$row->cluster) continue;
    $nomor = str_replace('C', '', $row->cluster);
    if (!isset($distribusi[$nomor])) $distribusi[$nomor] = 0;
    $distribusi[$nomor]++;
}
ksort($distribusi);
$total = count($rows);
?>

<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family : Verdana, Geneva, sans-serif;
        font-size   : 11px;
        color       : #111;
        background  : #fff;
    }

    .wrapper {
        width   : 900px;
        margin  : 0 auto;
        padding : 20px 15px 50px;
    }

    /* ── HEADER ── */
    .report-header {
        text-align     : center;
        margin-bottom  : 18px;
        padding-bottom : 12px;
        border-bottom  : 3px double #000;
    }

    .report-header .instansi {
        font-size      : 13px;
        font-weight    : bold;
        text-transform : uppercase;
        letter-spacing : 0.5px;
    }

    .report-header .judul {
        font-size      : 15px;
        font-weight    : bold;
        text-transform : uppercase;
        margin         : 6px 0 3px;
    }

    .report-header .sub {
        font-size : 11px;
        color     : #444;
    }

    .report-header .meta {
        font-size  : 9px;
        color      : #888;
        margin-top : 6px;
    }

    /* ── SECTION TITLE ── */
    .section-title {
        font-size       : 10px;
        font-weight     : bold;
        background      : #222;
        color           : #fff;
        padding         : 5px 10px;
        text-transform  : uppercase;
        letter-spacing  : 0.5px;
        margin          : 18px 0 8px;
    }

    /* ── DISTRIBUSI BOXES ── */
    .dist-grid {
        display               : grid;
        grid-template-columns : repeat(3, 1fr);
        gap                   : 10px;
        margin-bottom         : 5px;
    }

    .dist-box {
        border        : 1px solid #bbb;
        border-radius : 4px;
        padding       : 10px;
        text-align    : center;
    }

    .dist-box .angka {
        font-size   : 28px;
        font-weight : bold;
        line-height : 1.1;
    }

    .dist-box .persen {
        font-size  : 10px;
        color      : #555;
        margin-top : 2px;
    }

    .dist-box .ket {
        font-size      : 9px;
        font-weight    : bold;
        margin-top     : 4px;
        text-transform : uppercase;
        letter-spacing : 0.3px;
    }

    /* ── TABEL ── */
    table {
        width           : 100%;
        border-collapse : collapse;
        font-size       : 10px;
    }

    th, td {
        border   : 1px solid #aaa;
        padding  : 5px 7px;
        vertical-align : middle;
    }

    thead th {
        background  : #e8e8e8;
        font-weight : bold;
        text-align  : center;
    }

    tbody tr:nth-child(even) { background: #f9f9f9; }
    tbody tr:hover           { background: #f0f0f0; }

    .text-center { text-align: center; }

    /* ── BADGE CLUSTER ── */
    .badge-cl {
        display       : inline-block;
        color         : #fff;
        font-size     : 9px;
        font-weight   : bold;
        padding       : 2px 8px;
        border-radius : 3px;
    }

    /* ── TTD ── */
    .ttd-wrap {
        margin-top  : 40px;
        text-align  : right;
        padding-right: 60px;
        font-size   : 11px;
        line-height : 1.8;
    }

    /* ── FOOTER ── */
    .report-footer {
        margin-top  : 30px;
        border-top  : 1px solid #aaa;
        padding-top : 8px;
        font-size   : 9px;
        color       : #888;
        display     : flex;
        justify-content: space-between;
    }

    /* ── PRINT ── */
    @media print {
        .wrapper    { width: 100%; padding: 10px; }
        thead       { display: table-header-group; }
        tr          { page-break-inside: avoid; }
        .page-break { page-break-before: always; }
    }
</style>

<div class="wrapper">

    <!-- ===== HEADER ===== -->
    <div class="report-header">
     
        <div class="instansi">Sistem FCM Kepuasan Mahasiswa FT-UNA</div>
        <div class="judul">Hasil Clustering Tingkat Kepuasan Mahasiswa</div>
        <div class="sub">Terhadap Fasilitas Pendidikan &mdash; Fakultas Teknik Universitas Asahan</div>
        <div class="meta">
            Dicetak pada: <?= date('d F Y, H:i') ?> WIB
            &nbsp;&mdash;&nbsp;
            Total responden: <?= $total ?> orang
        </div>
    </div>

    <!-- ===== RINGKASAN DISTRIBUSI ===== -->
    <div class="section-title">Ringkasan Distribusi Kelompok</div>

    <div class="dist-grid">
        <?php foreach ($distribusi as $nomor => $jml) :
            $warna  = isset($warna_cluster[$nomor]) ? $warna_cluster[$nomor] : '#555';
            $ket    = isset($keterangan_cluster[$nomor]) ? $keterangan_cluster[$nomor] : '';
            $persen = $total > 0 ? round(($jml / $total) * 100, 1) : 0;
        ?>
            <div class="dist-box" style="border-top: 4px solid <?= $warna ?>;">
                <div class="angka" style="color:<?= $warna ?>;"><?= $jml ?></div>
                <div class="persen"><?= $persen ?>% dari total responden</div>
                <div class="ket" style="color:<?= $warna ?>;">
                   Cluster <?= (int)$nomor ?> &mdash; <?= strtoupper(htmlspecialchars($ket)) ?>
                </div>
            </div>
        <?php endforeach ?>
    </div>

    <!-- ===== TABEL HASIL ===== -->
    <div class="section-title" style="margin-top:20px;">Detail Hasil Clustering per Responden</div>

    <!-- Legenda -->
    <div style="margin-bottom:8px;">
        <?php foreach ($keterangan_cluster as $no => $ket) :
            $warna = isset($warna_cluster[$no]) ? $warna_cluster[$no] : '#555';
        ?>
            <span class="badge-cl" style="background:<?= $warna ?>; margin-right:5px;">
                Cluster <?= $no ?> = <?= strtoupper(htmlspecialchars($ket)) ?>
            </span>
        <?php endforeach ?>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width:8%;">No</th>
                <th class="text-center" style="width:42%;">Kode Responden</th>
                <th class="text-center" style="width:30%;">Hasil Cluster</th>
                <th class="text-center" style="width:20%;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 0;
            foreach ($rows as $row) :
                if ($row->cluster) {
                    $nomor  = str_replace('C', '', $row->cluster);
                    $warna  = isset($warna_cluster[$nomor]) ? $warna_cluster[$nomor] : '#555';
                    $ket    = isset($keterangan_cluster[$nomor]) ? $keterangan_cluster[$nomor] : '';
                    $badge  = '<span class="badge-cl" style="background:' . $warna . ';">Cluster ' . (int)$nomor . '</span>';
                } else {
                    $warna = '#aaa';
                    $ket   = '';
                    $badge = '<span style="color:red; font-size:9px; font-style:italic;">Belum Diproses</span>';
                }
            ?>
                <tr>
                    <td class="text-center"><?= ++$no ?></td>
                    <td class="text-center"><strong><?= htmlspecialchars($row->kode_alternatif) ?></strong></td>
                    <td class="text-center"><?= $badge ?></td>
                    <td class="text-center" style="color:<?= $warna ?>; font-weight:bold; font-size:9px;">
                        <?= strtoupper(htmlspecialchars($ket)) ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>

    <!-- ===== TTD ===== -->
    <div class="ttd-wrap">
        <p>Kisaran, <?= date('d F Y') ?></p>
        <br><br><br>
        <p><strong>(................................................)</strong></p>
        <p>Peneliti</p>
    </div>

    <!-- ===== FOOTER ===== -->
    <div class="report-footer">
        <span>Sistem FCM Kepuasan Mahasiswa &mdash; Metode Fuzzy C-Means</span>
        <span>Dicetak: <?= date('d/m/Y H:i') ?> WIB</span>
    </div>

</div>