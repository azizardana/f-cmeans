<?php
$row = $db->get_row("SELECT * FROM tb_alternatif WHERE kode_alternatif='$_GET[ID]'");
?>
<div class="page-header" style="border-bottom: 2px solid #2c3e50; margin-top: 15px; padding-bottom: 10px;">
    <h2 style="margin-top: 0; color: #2c3e50;">
        <span class="glyphicon glyphicon-edit"></span> Ubah Data Responden
    </h2>
</div>

<div class="row">
    <div class="col-sm-8 col-md-6">
        <?php if ($_POST) include 'aksi.php' ?>
        
        <div class="panel panel-default" style="box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-color: #d2d6de;">
            <div class="panel-body" style="padding: 20px;">
                <form method="post">
                    
                    <div class="form-group">
                        <label>Kode Responden <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" name="kode_alternatif" value="<?= $row->kode_alternatif ?>" readonly style="background-color: #f8f9fa; font-weight: bold; color: #2980b9;" />
                    </div>

                    <div class="form-group" style="display: none;">
                        <label>Nama Alternatif <span class="text-danger">*</span></label>
                        <input class="form-control" type="text" name="nama_alternatif" value="<?= set_value('nama_alternatif', $row->nama_alternatif) ?>" />
                    </div>
                    
                    <div class="form-group">
                        <label>Catatan Saran / Keluhan <span class="text-muted" style="font-weight: normal;">(Opsional)</span></label>
                        <textarea class="form-control" name="keterangan" rows="4" placeholder="Contoh:&#10;V1: Ruangan kelas terlalu panas.&#10;V6: Lahan parkir sempit."><?= set_value('keterangan', $row->keterangan) ?></textarea>
                        <span class="help-block" style="font-size: 12px; margin-bottom: 0;">
                            <i class="glyphicon glyphicon-info-sign"></i> <em>Ketikkan saran responden di sini. Biarkan kosong jika tidak ada saran.</em>
                        </span>
                    </div>

                    <hr style="border-top: 1px dashed #ccc;">
                    
                    <div class="alert alert-warning" style="padding: 10px; margin-bottom: 20px; background-color: #fcf8e3; border-color: #faebcc; color: #8a6d3b;">
                        <span class="glyphicon glyphicon-tasks"></span> <strong>Ubah Skor Penilaian Variabel (Skala 1 - 5)</strong>
                    </div>

                    <div class="well well-sm" style="background-color: #fdfdfd; border: 1px solid #eee;">
                    <?php
                    // Menampilkan input nilai (V1 - V6)
                    $rows = $db->get_results("SELECT * FROM tb_rel_alternatif WHERE kode_alternatif='$_GET[ID]' ORDER BY kode_kriteria");
                    foreach ($rows as $r) : ?>
                        <div class="form-group row" style="margin-bottom: 12px;">
                            <label class="col-sm-8 control-label" style="font-weight: normal; margin-top: 6px;">
                                <strong><?= $r->kode_kriteria ?></strong> - <?= $KRITERIA[$r->kode_kriteria]->nama_kriteria ?>
                            </label>
                            <div class="col-sm-4">
                                <input class="form-control text-center" type="number" min="1" max="5" name="nilai[<?= $r->ID ?>]" value="<?= $r->nilai ?>" required style="font-weight: bold; color: #333;" />
                            </div>
                        </div>
                    <?php endforeach ?>
                    </div>

                    <hr>
                    <div class="form-group" style="margin-bottom: 0;">
                        <button class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Simpan Perubahan</button>
                        <a class="btn btn-default" href="?m=alternatif"><span class="glyphicon glyphicon-arrow-left"></span> Batal & Kembali</a>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</div>