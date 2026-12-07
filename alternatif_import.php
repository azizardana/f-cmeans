<div class="page-header" style="border-bottom: 2px solid #2c3e50; margin-top: 15px; padding-bottom: 10px;">
    <h2 style="margin-top: 0; color: #2c3e50;">
        <span class="glyphicon glyphicon-import"></span> Import Data Responden (CSV)
    </h2>
</div>

<div class="row">
    <div class="col-md-7">
        
        <div class="alert alert-warning" style="border-left: 5px solid #d35400;">
            <span class="glyphicon glyphicon-exclamation-sign"></span> <strong>Perhatian!</strong> Mengimport data baru akan menghapus seluruh data responden lama di sistem. <br><br>
            Pastikan file berformat <strong>.csv (Comma Delimited)</strong> dengan urutan <strong>8 kolom</strong> sebagai berikut:<br>
            <ol style="margin-top: 5px; margin-bottom: 0;">
                <li><strong>Kode Responden</strong> (Contoh: R001)</li>
                <li><strong>Skor V1</strong> (Angka 1-5)</li>
                <li><strong>Skor V2</strong> (Angka 1-5)</li>
                <li><strong>Skor V3</strong> (Angka 1-5)</li>
                <li><strong>Skor V4</strong> (Angka 1-5)</li>
                <li><strong>Skor V5</strong> (Angka 1-5)</li>
                <li><strong>Skor V6</strong> (Angka 1-5)</li>
                <li><strong>Saran / Masukan</strong> (Jika kosong, isi dengan tanda -)</li>
            </ol>
        </div>

        <div class="panel panel-default">
            <div class="panel-body" style="padding: 20px;">
                <form method="post" enctype="multipart/form-data">
                    <?php
                    if ($_POST) {
                        $row = 0;
                        move_uploaded_file($_FILES['alternatif']['tmp_name'], 'import/' . $_FILES['alternatif']['name']) or die('<div class="alert alert-danger">Upload gagal, pastikan folder import tersedia dan memiliki izin akses (CHMOD 777).</div>');

                        $arr = array();

                        if (($handle = fopen('import/' . $_FILES['alternatif']['name'], "r")) !== FALSE) {
                            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                                // Lewati baris jika itu adalah baris judul (Header)
                                // Jika kolom pertama mengandung huruf seperti "Kode" atau "Timestamp"
                                if (strpos(strtolower($data[0]), 'kode') !== false || strpos(strtolower($data[0]), 'timestamp') !== false) {
                                    continue;
                                }

                                $num = count($data);
                                // Masukkan data ke array
                                for ($c = 0; $c < $num; $c++) {
                                    $arr[$row][$c] = $data[$c];
                                }
                                $row++;
                            }
                            fclose($handle);
                        }
                        
                        $alternatif = array();
                        $rel_alternatif = array();
                        $keys = array_keys($KRITERIA); // Mengambil array key V1, V2, V3, V4, V5, V6
                        
                        foreach ($arr as $key => $val) {
                            // Abaikan baris yang kosong atau tidak lengkap
                            if (count($val) < 7) continue;

                            // Menyusun data ke tabel alternatif (Mahasiswa)
                            $alternatif[] = array(
                                'kode_alternatif' => $val[0],      // Kolom 1: Kode (Index 0)
                                'nama_alternatif' => 'Anonim',     // Nama di-hardcode jadi Anonim
                                'keterangan'      => isset($val[7]) ? $val[7] : '-', // Kolom 8: Saran (Index 7)
                            );
                            
                            // Menyusun data ke tabel rel_alternatif (Skor V1 - V6)
                            for ($a = 1; $a <= 6; $a++) {
                                if (isset($keys[$a - 1])) {
                                    $rel_alternatif[] = array(
                                        'kode_alternatif' => $val[0],
                                        'kode_kriteria'   => $keys[$a - 1], // V1, V2...
                                        'nilai'           => $val[$a],      // Kolom 2 sampai 7 (Index 1-6)
                                    );
                                }
                            }
                        }

                        // Hapus data lama dan masukkan data baru
                        $db->query("TRUNCATE tb_alternatif");
                        $db->query("TRUNCATE tb_rel_alternatif");
                        
                        $db->multi_query('tb_alternatif', $alternatif);
                        $db->multi_query('tb_rel_alternatif', $rel_alternatif);

                        print_msg('Sebanyak <strong>'.count($alternatif).' Data Responden</strong> berhasil diimport ke dalam sistem!', 'success');
                    }
                    ?>
                    <div class="form-group">
                        <label>Pilih File CSV Dataset Anda</label>
                        <input class="form-control" type="file" name="alternatif" accept=".csv" required style="border: 2px dashed #ccc; padding: 5px;" />
                    </div>
                    <hr>
                    <div class="form-group" style="margin-bottom: 0;">
                        <button class="btn btn-primary" name="import"><span class="glyphicon glyphicon-import"></span> Proses Import Data</button>
                        <a class="btn btn-default" href="?m=alternatif"><span class="glyphicon glyphicon-arrow-left"></span> Batal & Kembali</a>
                    </div>
                </form>
            </div>
        </div>
        
    </div>
</div>