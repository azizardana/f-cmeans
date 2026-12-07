<style>
    .text-primary    { font-weight: bold; }
    .help-block      { font-size: 12px; color: #7f8c8d; margin-top: 4px; margin-bottom: 0; font-style: italic; }
    .param-box       { background-color: #f8f9fa; border: 1px solid #e2e6ea; border-radius: 6px; padding: 20px; }
    .btn-proses      { font-size: 16px; font-weight: bold; padding: 12px; letter-spacing: 0.5px; transition: all 0.3s; }
    .btn-proses:hover{ transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); }
</style>

<div class="page-header" style="border-bottom: 2px solid #2c3e50; margin-top: 15px; padding-bottom: 10px;">
    <h2 style="margin-top: 0; color: #2c3e50;">
        <span class="glyphicon glyphicon-tasks"></span> Proses Clustering Fuzzy C-Means
        <br><small style="font-size: 15px; color: #7f8c8d;">Pengaturan Parameter Algoritma &amp; Perhitungan</small>
    </h2>
</div>

<?php

$invalid_values   = $db->get_results("SELECT * FROM tb_rel_alternatif WHERE nilai < 1 OR nilai > 5");
$jumlah_responden = $ALTERNATIF ? count($ALTERNATIF) : 0;

if (!$ALTERNATIF || !$KRITERIA) :
?>
    <div class="alert alert-danger" style="border-left: 5px solid #c0392b;">
        <span class="glyphicon glyphicon-exclamation-sign"></span>
        <strong>ERROR:</strong> Belum ada Data Responden atau Variabel yang diatur.
        Silakan tambahkan minimal <strong>3 responden</strong> dan <strong>2 variabel</strong> pada menu Data terlebih dahulu.
    </div>

<?php elseif (!empty($invalid_values)) :  ?>
    <div class="alert alert-warning" style="border-left: 5px solid #f39c12;">
        <span class="glyphicon glyphicon-warning-sign"></span>
        <strong>PERINGATAN:</strong> Terdapat nilai skala kuesioner yang tidak valid (bukan angka 1–5).
        Silakan periksa dan perbaiki data pada menu <strong>Data Responden</strong>.
    </div>

<?php else :
    $data = get_rel_alternatif();
?>

    <div class="panel panel-primary" style="border-color: #337ab7; box-shadow: 0 3px 6px rgba(0,0,0,0.1);">
        <div class="panel-heading" style="background-color: #337ab7; border-color: #337ab7;">
            <h3 class="panel-title" style="font-weight: bold; font-size: 16px;">
                <span class="glyphicon glyphicon-wrench"></span> Pengaturan Parameter Algoritma FCM
            </h3>
        </div>
        <div class="panel-body" style="padding: 25px;">

            <?php
          
            $succes   = false;
            $cluster  = 3;
            $maksimum = 100;
            $pembobot = 2;
            $epsilon  = 0.000001;
            $seed     = 12345;

            if (!empty($_POST)) {
                // Cast ke tipe yang benar untuk mencegah injeksi
                $cluster  = (int)   $_POST['cluster'];
                $maksimum = (int)   $_POST['maksimum'];
                $pembobot = (float) $_POST['pembobot'];
                $epsilon  = (float) $_POST['epsilon'];
                $seed     = (int)   $_POST['seed'];

                $errors = array();

                if ($cluster < 2) {
                    $errors[] = 'Jumlah cluster minimal adalah <strong>2</strong>.';
                }
                if ($cluster >= $jumlah_responden) {
                    $errors[] = 'Jumlah cluster tidak boleh melebihi atau sama dengan jumlah responden (' . $jumlah_responden . ').';
                }
                if ($maksimum < 10) {
                    $errors[] = 'Maksimum iterasi minimal adalah <strong>10</strong>.';
                }
                if ($pembobot < 1.1) {
                    $errors[] = 'Pangkat pembobot (w) minimal adalah <strong>1.1</strong>.';
                }
                if ($epsilon <= 0) {
                    $errors[] = 'Nilai epsilon harus lebih besar dari 0.';
                }

                if (!empty($errors)) {
                    echo '<div class="alert alert-danger" style="border-left: 5px solid #c0392b;">';
                    echo '<span class="glyphicon glyphicon-exclamation-sign"></span> <strong>Periksa input berikut:</strong><ul style="margin: 8px 0 0 0;">';
                    foreach ($errors as $err) {
                        echo '<li>' . $err . '</li>';
                    }
                    echo '</ul></div>';
                } else {
                    $succes = true;
                }
            }
            ?>

            <form method="post" action="?m=hitung#hasil">
                <div class="row">
                    <div class="col-md-6">
                        <div class="param-box" style="margin-bottom: 20px;">

                            <div class="form-group">
                                <label style="color: #2c3e50;">Jumlah Cluster (c) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-th-large"></i></span>
                                    <input class="form-control" type="number" min="2"
                                           max="<?= $jumlah_responden - 1 ?>"
                                           name="cluster"
                                           value="<?= (int)$cluster ?>"
                                           required
                                           style="font-weight: bold; color: #2980b9; font-size: 16px;" />
                                </div>
                                <p class="help-block">Kelompok target (Default 3: Tidak Puas, Cukup Puas, Puas). Maks: <?= $jumlah_responden - 1 ?>.</p>
                            </div>

                            <div class="form-group" style="margin-top: 15px;">
                                <label style="color: #2c3e50;">Pangkat Pembobot (w) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><b>w</b></span>
                                    <input class="form-control" type="number" step="0.1" min="1.1"
                                           name="pembobot"
                                           value="<?= htmlspecialchars($pembobot) ?>"
                                           required />
                                </div>
                                <p class="help-block">Nilai standar fuzzifier pada FCM adalah 2.</p>
                            </div>

                            <div class="form-group" style="margin-top: 15px; margin-bottom: 0;">
                                <label style="color: #2c3e50;">Maksimum Iterasi <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-repeat"></i></span>
                                    <input class="form-control" type="number" min="10"
                                           name="maksimum"
                                           value="<?= (int)$maksimum ?>"
                                           required />
                                </div>
                                <p class="help-block">Batas maksimal putaran perhitungan (cegah infinite loop).</p>
                            </div>

                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="param-box">

                            <div class="form-group">
                                <label style="color: #2c3e50;">Batas Error / Epsilon (&epsilon;) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><b>&epsilon;</b></span>
                                    <input class="form-control" type="number" step="0.000001" min="0.000001"
                                           name="epsilon"
                                           value="<?= htmlspecialchars($epsilon) ?>"
                                           required />
                                </div>
                                <p class="help-block">Iterasi berhenti jika perubahan nilai &lt; epsilon.</p>
                            </div>

                            <div class="form-group" style="margin-top: 15px;">
                                <label style="color: #2c3e50;">Pembangkit Angka Acak (Seed) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-addon"><i class="glyphicon glyphicon-random"></i></span>
                                    <input class="form-control" type="number"
                                           name="seed"
                                           value="<?= (int)$seed ?>"
                                           required />
                                </div>
                                <p class="help-block">Kunci agar hasil selalu sama saat diuji ulang (reproduktif).</p>
                            </div>

                            <div class="form-group" style="margin-top: 30px; margin-bottom: 0;">
                                <button class="btn btn-primary btn-block btn-proses" type="submit">
                                    <span class="glyphicon glyphicon-cog"></span> PROSES CLUSTERING
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <div id="hasil">
    <?php if ($succes) : ?>

        <div class="alert alert-info" id="loading-indicator" style="border-left: 5px solid #31b0d5; margin-bottom: 20px;">
            <span class="glyphicon glyphicon-hourglass"></span>
            <em> Memproses data dengan Fuzzy C-Means... Harap tunggu.</em>
        </div>

        <?php
      
        include 'hitung_hasil.php';
        ?>

        <script>
        $(window).on('load', function () {
            $('#loading-indicator').fadeOut(400);
        });
        </script>

    <?php endif; ?>
    </div>

<?php endif; ?>