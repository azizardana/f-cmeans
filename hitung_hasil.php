<?php
// Definisikan Keterangan Label Cluster
$keterangan_cluster = array(
    '1' => 'Tidak Puas',
    '2' => 'Cukup Puas',
    '3' => 'Puas'
);

// Definisikan Palet Warna Global
$warna_palette = array(
    '1' => '#d9534f', // Merah
    '2' => '#f0ad4e', // Kuning/Oranye
    '3' => '#5cb85c', // Hijau
    '4' => '#5bc0de', // Biru Muda
    '5' => '#337ab7', // Biru Tua
    '6' => '#777777'  // Abu-abu
);

$chart_data = array();
?>

<!-- ======================================================== -->
<!-- PANEL 1: DATASET INPUT                                   -->
<!-- ======================================================== -->
<div class="panel panel-primary">
    <div class="panel-heading">
        <h3 class="panel-title">
            <a data-toggle="collapse" href="#c1" style="color:#ffffff; text-decoration:none; display:block;">
                <span class="glyphicon glyphicon-list-alt"></span> 1. Dataset Responden (Input Data)
            </a>
        </h3>
    </div>
    <div class="table-responsive collapse in" id="c1">
        <table class="table table-bordered table-striped table-hover" style="margin-bottom:0;">
            <thead>
                <tr class="active">
                    <th rowspan="2" class="text-center" style="vertical-align:middle; width:15%;">Kode Responden</th>
                    <th class="text-center" colspan="<?= count($KRITERIA) ?>">Skor Penilaian Variabel (Skala 1 - 5)</th>
                </tr>
                <tr class="active">
                    <?php foreach ($KRITERIA as $key => $val) : ?>
                        <th class="text-center" style="font-size:13px;"><?= htmlspecialchars($val->nama_kriteria) ?></th>
                    <?php endforeach ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $key => $val) : ?>
                    <tr>
                        <td class="text-center"><strong><?= htmlspecialchars($ALTERNATIF[$key]->kode_alternatif) ?></strong></td>
                        <?php foreach ($val as $k => $v) : ?>
                            <td class="text-center"><?= (int)$v ?></td>
                        <?php endforeach ?>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ======================================================== -->
<!-- PANEL 2: LOG ITERASI FCM                                 -->
<!-- ======================================================== -->
<div class="panel panel-info">
    <div class="panel-heading">
        <h3 class="panel-title">
            <a data-toggle="collapse" href="#c2" style="color:#ffffff; text-decoration:none; display:block;">
                <span class="glyphicon glyphicon-console"></span> 2. Log Proses Iterasi Matematis FCM
            </a>
        </h3>
    </div>
    <div class="panel-body collapse" id="c2" style="background-color:#f9f9f9; padding:15px;">
        <pre style="
            font-size     : 11px;
            max-height    : 250px;
            overflow-y    : auto;
            overflow-x    : hidden;
            border        : 1px dashed #ccc;
            background    : #ffffff;
            color         : #333333;
            border-radius : 4px;
            padding       : 10px;
            font-family   : monospace;
            white-space   : pre-wrap;
            word-break    : break-word;
        "><?php
            // PERBAIKAN: seed di-cast (int) agar aman, eksekusi di dalam ob agar log tertangkap di <pre>
            $fcm = new fcm($data, $maksimum, $cluster, $pembobot, $epsilon, (int)$_POST['seed']);
        ?></pre>
        <p class="text-muted small" style="margin-top:10px; margin-bottom:0;">
            <em>* Log menunjukkan tahapan perbaikan matriks derajat keanggotaan sampai kondisi berhenti (epsilon).</em>
        </p>
    </div>
</div>

<!-- ======================================================== -->
<!-- PANEL 3: HASIL DERAJAT KEANGGOTAAN                      -->
<!-- ======================================================== -->
<div class="panel panel-success" id="hasil">
    <div class="panel-heading">
        <h3 class="panel-title" style="color:#ffffff;">
            <span class="glyphicon glyphicon-ok-circle"></span>
            3. Hasil Akhir Derajat Keanggotaan (Konvergen pada Iterasi <?= (int)$fcm->iterasi ?>)
        </h3>
    </div>

    <!-- Legenda Cluster -->
    <div class="panel-body" style="background-color:#fdfdfd; border-bottom:1px solid #ddd; padding:12px 15px;">
        <strong style="margin-right:15px;">
            <span class="glyphicon glyphicon-tags"></span> Keterangan Cluster:
        </strong>
        <?php foreach ($keterangan_cluster as $no => $ket) :
            $warna_catatan = isset($warna_palette[$no]) ? $warna_palette[$no] : '#777777';
        ?>
            <span class="label" style="background-color:<?= $warna_catatan ?>; font-size:12px; padding:6px 12px; margin-right:8px; display:inline-block;">
                Cluster <?= (int)$no ?> = <?= htmlspecialchars($ket) ?>
            </span>
        <?php endforeach ?>
    </div>

    <!-- Tabel Keanggotaan -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="margin-bottom:0;">
            <thead>
                <tr style="background-color:#dff0d8;">
                    <th class="text-center" rowspan="2" style="vertical-align:middle; width:15%;">Kode Responden</th>
                    <th class="text-center" colspan="<?= count($fcm->cluster) ?>">Nilai Derajat Keanggotaan (Membership Degree)</th>
                    <th class="text-center" rowspan="2" style="vertical-align:middle; width:15%;">Keputusan Akhir</th>
                </tr>
                <tr style="background-color:#dff0d8;">
                    <?php foreach ($fcm->cluster as $val) : ?>
                        <th class="text-center">Cluster <?= htmlspecialchars(str_replace('C', '', $val)) ?></th>
                    <?php endforeach ?>
                </tr>
            </thead>
            <tbody>
                <?php
                // PERBAIKAN: UPDATE dipisah dulu SEBELUM render tabel
                // agar nilai cluster di DB sudah benar saat query saran dilakukan
                foreach ($fcm->keanggotaan as $key => $val) {
                    // Gunakan addslashes() karena class DB tidak punya method escape()
                    $cluster_esc = addslashes($fcm->hasil[$key]);
                    $key_esc     = addslashes($key);
                    $db->query("UPDATE tb_alternatif SET cluster='$cluster_esc' WHERE kode_alternatif='$key_esc'");
                }

                // Loop render tabel (terpisah dari UPDATE)
                foreach ($fcm->keanggotaan as $key => $val) :
                    $nomor_cluster = str_replace('C', '', $fcm->hasil[$key]);
                    $kode_warna    = isset($warna_palette[$nomor_cluster]) ? $warna_palette[$nomor_cluster] : '#777777';
                ?>
                    <tr>
                        <td class="text-center" style="vertical-align:middle;">
                            <strong><?= htmlspecialchars($ALTERNATIF[$key]->kode_alternatif) ?></strong>
                        </td>
                        <?php foreach ($val as $k => $v) : ?>
                            <td class="text-center" style="font-family:monospace; font-size:14px; vertical-align:middle;">
                                <?= number_format((float)$v, 4) ?>
                            </td>
                        <?php endforeach ?>
                        <td class="text-center" style="vertical-align:middle;">
                            <span class="label" style="background-color:<?= $kode_warna ?>; font-size:12px; padding:5px 10px; color:#fff; display:inline-block;">
                                Cluster <?= (int)$nomor_cluster ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ======================================================== -->
<!-- RINGKASAN + CHART                                        -->
<!-- ======================================================== -->
<div class="row">
    <div class="col-md-5">
        <div class="panel panel-default">
            <div class="panel-heading" style="background-color:#f5f5f5;">
                <h3 class="panel-title"><strong>Ringkasan Distribusi Kelompok</strong></h3>
            </div>
            <table class="table table-bordered table-striped" style="margin-bottom:0;">
                <thead class="active">
                    <tr>
                        <th class="text-center">Nama Kelompok</th>
                        <th class="text-center">Jumlah Responden</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $arr = array();
                    foreach ($fcm->hasil as $key => $val) {
                        if (!isset($arr[$val])) $arr[$val] = 0;
                        $arr[$val]++;
                    }
                    // PERBAIKAN: Urutkan agar tampil C1, C2, C3 berurutan
                    ksort($arr);

                    foreach ($arr as $key => $val) :
                        $nomor_cluster_ringkasan = str_replace('C', '', $key);
                        $kode_warna_ringkasan    = isset($warna_palette[$nomor_cluster_ringkasan]) ? $warna_palette[$nomor_cluster_ringkasan] : '#777777';
                        $nama_label_ringkasan    = 'Cluster ' . (int)$nomor_cluster_ringkasan;
                        $ket_ringkasan           = isset($keterangan_cluster[$nomor_cluster_ringkasan]) ? $keterangan_cluster[$nomor_cluster_ringkasan] : '';

                        // Data untuk Highcharts
                        $chart_data[] = array(
                            'name'  => $nama_label_ringkasan,
                            'ket'   => strtoupper($ket_ringkasan),
                            'y'     => (int)$val,
                            'color' => $kode_warna_ringkasan
                        );
                    ?>
                        <tr>
                            <td class="text-center" style="vertical-align:middle;">
    <span class="label" style="background-color:<?= $kode_warna_ringkasan ?>; font-size:12px; padding:4px 10px; color:#fff; display:inline-block;">
        <?= $nama_label_ringkasan ?>
    </span>
    <?php if (!empty($ket_ringkasan)) : ?>
        <br><span style="color:<?= $kode_warna_ringkasan ?>; font-weight:bold; font-size:13px; display:inline-block; margin-top:4px;">
            <?= strtoupper(htmlspecialchars($ket_ringkasan)) ?>
        </span>
    <?php endif ?>
</td>
                            <td class="text-center" style="vertical-align:middle; font-size:16px;">
                                <strong><?= (int)$val ?></strong> <small class="text-muted">Orang</small>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-7">
        <div class="panel panel-default">
            <div class="panel-body" style="padding:10px;">
                <script src="assets/js/highcharts.js"></script>
                <script src="assets/js/exporting.js"></script>
                <script src="assets/js/highcharts-3d.js"></script>
                <div id="container" style="height:300px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- PANEL SARAN RESPONDEN — FILTER + DEDUPLIKASI            -->
<!-- ======================================================== -->
<div class="row" style="margin-top:15px;">
    <div class="col-md-12">
        <div class="panel panel-warning" style="border-color:#faebcc;">
            <div class="panel-heading" style="background-color:#8a6d3b; border-color:#8a6d3b;">
                <h3 class="panel-title" style="color:#fff; font-weight:bold; font-size:16px;">
                    <span class="glyphicon glyphicon-comment"></span>
                    Saran &amp; Masukan Mahasiswa per Kelompok Kepuasan
                </h3>
            </div>

            <div class="panel-body" style="padding:15px; background-color:#fffef8;">
                <p style="color:#8a6d3b; font-size:13px; margin-bottom:15px;">
                    <span class="glyphicon glyphicon-info-sign"></span>
                    Saran yang terlalu pendek (&lt; 8 karakter) otomatis disaring.
                    Saran yang isinya sama digabung dan ditampilkan sekali beserta jumlah pengirimnya.
                </p>

                <?php
                $MIN_PANJANG_SARAN = 8; // bisa disesuaikan

                $saran_query = $db->get_results(
                    "SELECT kode_alternatif, cluster, keterangan FROM tb_alternatif ORDER BY cluster, kode_alternatif"
                );

                // ------------------------------------------------
                // Bangun struktur: cluster -> saran -> daftar kode
                // ------------------------------------------------
                $saran_per_cluster = array();

                foreach ($saran_query as $row) {
                    // Pastikan responden ini masuk dalam hasil FCM
                    if (!array_key_exists($row->kode_alternatif, $fcm->hasil)) continue;

                    $isi_saran = trim($row->keterangan);

                    // Filter 1: kosong atau tanda strip
                    if (empty($isi_saran) || $isi_saran === '-') continue;

                    // Filter 2: terlalu pendek (ngawur / asal isi)
                    if (mb_strlen($isi_saran, 'UTF-8') < $MIN_PANJANG_SARAN) continue;

                    $nomor_cl = str_replace('C', '', $row->cluster);

                    if (!isset($saran_per_cluster[$nomor_cl])) {
                        $saran_per_cluster[$nomor_cl] = array();
                    }

                    // Deduplikasi: gunakan saran (lowercase+trim) sebagai key
                    // agar "Tingkatkan lab" dan "tingkatkan lab" dianggap sama
                    $key_saran = mb_strtolower(trim($isi_saran), 'UTF-8');

                    if (!isset($saran_per_cluster[$nomor_cl][$key_saran])) {
                        $saran_per_cluster[$nomor_cl][$key_saran] = array(
                            'teks'  => $isi_saran, // simpan teks asli (versi pertama)
                            'kode'  => array(),
                            'jumlah'=> 0,
                        );
                    }

                    $saran_per_cluster[$nomor_cl][$key_saran]['kode'][]   = $row->kode_alternatif;
                    $saran_per_cluster[$nomor_cl][$key_saran]['jumlah']++;
                }

                ksort($saran_per_cluster);

                if (empty($saran_per_cluster)) :
                ?>
                    <div class="alert alert-info" style="margin-bottom:0;">
                        <span class="glyphicon glyphicon-info-sign"></span>
                        <em>Belum ada saran yang valid dari mahasiswa.</em>
                    </div>
                <?php else :
                    foreach ($saran_per_cluster as $nomor_cl => $daftar_saran) :
                        $warna_cl  = isset($warna_palette[$nomor_cl]) ? $warna_palette[$nomor_cl] : '#777';
                        $ket_cl    = isset($keterangan_cluster[$nomor_cl]) ? $keterangan_cluster[$nomor_cl] : '';
                        $total_unik = count($daftar_saran);

                        // Hitung total responden yang punya saran di cluster ini
                        $total_responden_saran = 0;
                        foreach ($daftar_saran as $item) {
                            $total_responden_saran += $item['jumlah'];
                        }
                ?>
                    <div style="margin-bottom:20px; border:1px solid #ddd; border-radius:8px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.06);">

                        <!-- Header Cluster -->
                        <div style="background-color:<?= $warna_cl ?>; padding:10px 18px; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            <span style="color:#fff; font-size:16px; font-weight:bold;">
                                <span class="glyphicon glyphicon-user"></span>
                                Cluster <?= (int)$nomor_cl ?>
                                <?= $ket_cl ? '&nbsp;&mdash;&nbsp;' . htmlspecialchars($ket_cl) : '' ?>
                            </span>
                            <span style="background:rgba(255,255,255,0.25); color:#fff; font-size:12px; padding:2px 10px; border-radius:20px; margin-left:auto;">
                                <?= $total_unik ?> saran unik
                                &nbsp;|&nbsp;
                                <?= $total_responden_saran ?> responden
                            </span>
                        </div>

                        <!-- Daftar Saran -->
                        <div style="background:#fff; padding:12px 15px;">
                            <?php
                            $i = 0;
                            foreach ($daftar_saran as $key_saran => $item) :
                                $i++;
                                $adalah_terakhir = ($i === $total_unik);
                                $jumlah          = $item['jumlah'];
                                $kode_list       = implode(', ', $item['kode']);
                            ?>
                                <div style="
                                    display       : flex;
                                    gap           : 12px;
                                    padding       : 12px 0;
                                    align-items   : flex-start;
                                    <?= !$adalah_terakhir ? 'border-bottom:1px solid #f0f0f0;' : '' ?>
                                ">
                                    <!-- Kolom Kiri: Badge jumlah & kode responden -->
                                    <div style="flex-shrink:0; width:90px; text-align:center;">

                                        <!-- Badge jumlah responden -->
                                        <?php if ($jumlah > 1) : ?>
                                            <div style="
                                                background-color : <?= $warna_cl ?>;
                                                color            : #fff;
                                                font-size        : 12px;
                                                font-weight      : bold;
                                                padding          : 3px 8px;
                                                border-radius    : 12px;
                                                margin-bottom    : 5px;
                                                display          : inline-block;
                                            ">
                                                <?= $jumlah ?> orang
                                            </div>
                                        <?php endif ?>

                                        <!-- Kode-kode responden -->
                                        <div style="font-size:10px; color:#999; line-height:1.6; word-break:break-word;">
                                            <?= htmlspecialchars($kode_list) ?>
                                        </div>
                                    </div>

                                    <!-- Kolom Kanan: Teks saran -->
                                    <div style="
                                        flex        : 1;
                                        font-size   : 13px;
                                        line-height : 1.8;
                                        color       : #333;
                                        word-break  : break-word;
                                        white-space : normal;
                                    ">
                                        <?php if ($jumlah > 1) : ?>
                                            <!-- Label "saran sama" -->
                                            <span style="
                                                background : #fff3cd;
                                                color      : #856404;
                                                font-size  : 10px;
                                                padding    : 1px 6px;
                                                border-radius : 4px;
                                                margin-right  : 6px;
                                                border     : 1px solid #ffc107;
                                            ">
                                                <span class="glyphicon glyphicon-copy" style="font-size:9px;"></span>
                                                Duplikat
                                            </span>
                                        <?php endif ?>
                                        <span class="glyphicon glyphicon-quote-left" style="color:<?= $warna_cl ?>; font-size:10px; margin-right:4px;"></span>
                                        <?= nl2br(htmlspecialchars($item['teks'])) ?>
                                    </div>
                                </div>
                            <?php endforeach ?>
                        </div>

                    </div>
                <?php
                    endforeach;
                endif;
                ?>
            </div>

            <div class="panel-footer" style="background-color:#fffdf5; border-top:1px solid #faebcc; font-size:12px; color:#8a6d3b;">
                <em>
                    * Saran dengan panjang &lt; <?= $MIN_PANJANG_SARAN ?> karakter disaring otomatis.
                    Saran duplikat digabung dan ditampilkan sekali beserta jumlah pengirim.
                </em>
            </div>
        </div>
    </div>
</div>

<!-- ======================================================== -->
<!-- TOMBOL CETAK                                             -->
<!-- ======================================================== -->
<div class="text-center" style="margin-top:20px; margin-bottom:30px;">
    <a class="btn btn-primary btn-lg" href="cetak.php?m=hitung" target="_blank" style="padding:10px 30px; font-weight:bold;">
        <span class="glyphicon glyphicon-print"></span> Cetak Dokumen Hasil Analisis
    </a>
</div>

<!-- ======================================================== -->
<!-- HIGHCHARTS                                               -->
<!-- ======================================================== -->
<script>
$(function () {
    Highcharts.chart('container', {
        chart: {
            type: 'pie',
            options3d: { enabled: true, alpha: 45, beta: 0 },
            backgroundColor: 'transparent'
        },
        title: {
            text: 'Visualisasi Distribusi Kepuasan',
            style: { fontSize: '16px', fontWeight: 'bold', fontFamily: 'Arial, sans-serif' }
        },
tooltip: {
    // Tambahkan headerFormat untuk memunculkan keterangan di tooltip saat di-hover
    headerFormat: '<span style="font-size:12px; font-weight:bold; color:{point.color}">{point.key} ({point.ket})</span><br/>',
    pointFormat: 'Total: <b>{point.y} Orang</b><br>Porsi: <b>{point.percentage:.1f}%</b>',
    backgroundColor: 'rgba(255,255,255,0.9)',
    borderColor: '#337ab7',
    borderRadius: 5,
    borderWidth: 2
},
plotOptions: {
    pie: {
        allowPointSelect: true,
        cursor: 'pointer',
        depth: 35,
        dataLabels: {
            enabled: true,
            // Panggil {point.ket} dengan warna sesuai cluster
            format: '<b>{point.name}</b><br><span style="color:{point.color}; font-weight:bold;">{point.ket}</span><br>{point.percentage:.1f}%',
            style: { fontSize: '11px', textAlign: 'center' }
        }
    }
},
        series: [{
            name: 'Persentase',
            data: <?= json_encode($chart_data) ?>
        }],
        credits: { enabled: false }
    });
});
</script>