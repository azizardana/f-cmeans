<div class="page-header">
    <h1>Import Alternatif</h1>
</div>
<div class="row">
    <div class="col-md-6">
        <form method="post" enctype="multipart/form-data">
            <?php
            if ($_POST) {

                $row = 0;
                move_uploaded_file($_FILES['alternatif']['tmp_name'], 'import/' . $_FILES['alternatif']['name']) or die('Upload gagal');

                $arr = array();

                if (($handle = fopen('import/' . $_FILES['alternatif']['name'], "r")) !== FALSE) {
                    while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                        $num = count($data);

                        if ($row > 0) {
                            for ($c = 0; $c < $num; $c++) {
                                $arr[$row][$c] = $data[$c];
                            }
                        }
                        $row++;
                    }
                    fclose($handle);
                }
                $alternatif = array();
                $rel_alternatif = array();
                $keys = array_keys($KRITERIA);
                foreach ($arr as $key => $val) {
                    $alternatif[] = array(
                        'kode_alternatif' => $val[0],
                        'nama_alternatif' => $val[1],
                        'keterangan' => $val[2],
                    );
                    for ($a = 3; $a < count($val); $a++) {
                        $rel_alternatif[] = array(
                            'kode_alternatif' => $val[0],
                            'kode_kriteria' => $keys[$a - 3],
                            'nilai' => $val[$a],
                        );
                    }
                }
                // echo '<pre>' . print_r($rel_alternatif, 1) . '</pre>';

                $db->query("TRUNCATE tb_alternatif");
                $db->query("TRUNCATE tb_rel_alternatif");
                $db->multi_query('tb_alternatif', $alternatif);
                $db->multi_query('tb_rel_alternatif', $rel_alternatif);

                print_msg('alternatif berhasil diimport!', 'success');
            }
            ?>
            <div class="form-group">
                <label>Pilih file</label>
                <input class="form-control" type="file" name="alternatif" />
            </div>
            <div class="form-group">
                <button class="btn btn-primary" name="import"><span class="glyphicon glyphicon-import"></span> Import</button>
                <a class="btn btn-danger" href="?m=alternatif"><span class="glyphicon glyphicon-arrow-left"></span> Kembali</a>
            </div>
        </form>
    </div>
</div>