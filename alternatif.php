<?php
?>

<div class="page-header" style="border-bottom: 2px solid #2c3e50; margin-top: 15px; padding-bottom: 10px;">
    <h2 style="margin-top: 0; color: #2c3e50;">
        <span class="glyphicon glyphicon-th-list"></span> Manajemen Data Responden 
        <br><small style="font-size: 15px; color: #7f8c8d;">Dataset Anonim untuk Clustering (Skala 1-5)</small>
    </h2>
</div>

<div class="panel panel-default" style="border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-color: #d2d6de;">
    <div class="panel-heading" style="background-color: #f8f9fa; padding: 15px; border-bottom: 1px solid #d2d6de;">
        <div class="row">
            <div class="col-md-5 col-sm-12" style="margin-bottom: 10px;">
                <form method="GET" action="index.php">
                    <input type="hidden" name="m" value="alternatif" />
                    <div class="input-group">
                        <input class="form-control" type="text" placeholder="Cari Kode Responden..." name="q" value="<?= _get('q') ?>" />
                        <span class="input-group-btn">
                            <button class="btn btn-primary" type="submit" title="Cari Data">
                                <span class="glyphicon glyphicon-search"></span> Cari
                            </button>
                            <a href="?m=alternatif" class="btn btn-default" title="Refresh / Tampilkan Semua">
                                <span class="glyphicon glyphicon-refresh"></span>
                            </a>
                        </span>
                    </div>
                </form>
            </div>
            
            <div class="col-md-7 col-sm-12 text-right">
                <a class="btn btn-success" href="?m=alternatif_tambah">
                    <span class="glyphicon glyphicon-plus"></span> Tambah Data
                </a>
                <a class="btn btn-info" href="?m=alternatif_import" style="margin-left: 5px;">
                    <span class="glyphicon glyphicon-import"></span> Import CSV
                </a>
                <a class="btn btn-danger" 
                   href="aksi.php?act=alternatif_kosongkan" 
                   onclick="return confirm('AWAS! Apakah Anda yakin ingin menghapus SEMUA data responden?\n\nTindakan ini tidak dapat dibatalkan dan akan mereset hasil clustering.')" 
                   style="margin-left: 5px;">
                    <span class="glyphicon glyphicon-trash"></span> Kosongkan Data
                </a>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped" style="margin-bottom: 0; table-layout: fixed; width: 100%;">
            <thead>
                <tr style="background-color: #e8ecf1; color: #333;">
                    <th class="text-center" style="vertical-align: middle; width: 40px;">No</th>
                    <th class="text-center" style="vertical-align: middle; width: 90px;">Kode Responden</th>
                    
                    <?php foreach ($KRITERIA as $key => $val) : ?>
                        <th class="text-center" style="vertical-align: middle; font-size: 13px; width: 55px;" title="<?= htmlspecialchars($val->nama_kriteria) ?>">
                            <?= htmlspecialchars($key) ?> <br><small class="text-muted">(V<?= substr($key, -1) ?>)</small>
                        </th>
                    <?php endforeach ?>
                    
                    <th class="text-center" style="vertical-align: middle; width: 220px; word-break: break-word;">
                        Catatan Saran / Keluhan
                    </th>
                    <th class="text-center" style="vertical-align: middle; width: 90px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q   = esc_field(_get('q'));
                $rows = $db->get_results("SELECT * FROM tb_alternatif WHERE kode_alternatif LIKE '%$q%' ORDER BY kode_alternatif");
                $rel_alternatif = get_rel_alternatif();
                $no  = 0;
                
                if (empty($rows)) {
                    echo '<tr><td colspan="100%" class="text-center text-danger" style="padding: 30px;">
                            <strong><span class="glyphicon glyphicon-warning-sign"></span> Belum ada data responden yang dimasukkan. Silakan Tambah Data atau Import CSV.</strong>
                          </td></tr>';
                } else {
                    foreach ($rows as $row) :
                        $isi_saran = trim($row->keterangan);

                        if (!empty($isi_saran) && $isi_saran != '-') {
                            /*
                             * PERBAIKAN UTAMA:
                             * - width: 100%          → ikuti lebar kolom, tidak keluar
                             * - max-width: 200px     → batas keras agar tidak melebar
                             * - height: 90px         → tinggi tetap, teks panjang di-scroll
                             * - overflow-y: auto     → scroll vertikal jika teks panjang
                             * - overflow-x: hidden   → CEGAH melebar ke samping
                             * - word-break: break-word → paksa kata/karakter panjang turun baris
                             * - white-space: normal  → pastikan teks wrap normal
                             */
                            $tampilan_saran = '
                                <div style="
                                    text-align    : left;
                                    font-size     : 12px;
                                    line-height   : 1.5;
                                    width         : 100%;
                                    max-width     : 200px;
                                    height        : 90px;
                                    display       : block;
                                    overflow-y    : auto;
                                    overflow-x    : hidden;
                                    padding       : 6px;
                                    border        : 1px solid #ccc;
                                    background    : #fff;
                                    border-radius : 4px;
                                    color         : #333;
                                    word-wrap     : break-word;
                                    word-break    : break-word;
                                    white-space   : normal;
                                    box-sizing    : border-box;
                                ">'
                                . nl2br(htmlspecialchars($isi_saran)) .
                                '</div>';
                        } else {
                            $tampilan_saran = '<span class="text-muted" style="font-size: 12px;"><i>- Tidak ada saran -</i></span>';
                        }
                ?>
                    <tr>
                        <td class="text-center" style="vertical-align: middle;"><?= ++$no ?></td>
                        <td class="text-center" style="vertical-align: middle;">
                            <strong style="color: #2980b9; font-size: 15px;"><?= htmlspecialchars($row->kode_alternatif) ?></strong>
                        </td>
                        
                        <?php foreach ($rel_alternatif[$row->kode_alternatif] as $k => $v): ?>
                            <td class="text-center" style="
                                vertical-align : middle;
                                font-size      : 14px;
                                font-weight    : bold;
                                color          : <?= ($v < 3) ? '#c0392b' : '#27ae60' ?>;
                            ">
                                <?= (int)$v ?>
                            </td>
                        <?php endforeach ?>
                        
                        <td style="vertical-align: middle; padding: 8px; max-width: 220px; overflow: hidden;">
                            <?= $tampilan_saran ?>
                        </td>
                        
                        <td class="text-center" style="vertical-align: middle;">
                            <a class="btn btn-sm btn-warning" 
                               href="?m=alternatif_ubah&ID=<?= urlencode($row->kode_alternatif) ?>" 
                               title="Edit Data & Saran">
                                <span class="glyphicon glyphicon-edit"></span>
                            </a>
                            <a class="btn btn-sm btn-danger" 
                               href="aksi.php?act=alternatif_hapus&ID=<?= urlencode($row->kode_alternatif) ?>" 
                               onclick="return confirm('Hapus data responden <?= htmlspecialchars($row->kode_alternatif) ?>?')" 
                               title="Hapus Data">
                                <span class="glyphicon glyphicon-trash"></span>
                            </a>
                        </td>
                    </tr>
                <?php 
                    endforeach;
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <div class="panel-footer" style="background-color: #f8f9fa;">
        <span class="text-muted">
            <span class="glyphicon glyphicon-info-sign"></span>
            <strong>Tips:</strong> 
            Jika nilai skor berwarna <span style="color: #c0392b; font-weight:bold;">Merah</span>, berarti skor di bawah 3 (Kurang Puas). 
            Jika berwarna <span style="color: #27ae60; font-weight:bold;">Hijau</span>, berarti skor 3 ke atas (Puas). 
            Scroll pada kotak saran jika teks terlalu panjang.
        </span>
    </div>
</div>