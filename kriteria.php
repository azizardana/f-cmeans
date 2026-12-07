<div class="page-header">
    <h1>Data Variabel Fasilitas</h1>
</div>
<div class="panel panel-default">
    <div class="panel-heading">
        <form class="form-inline">
            <input type="hidden" name="m" value="kriteria" />
            <div class="form-group">
                <input class="form-control" type="text" placeholder="Pencarian Variabel. . ." name="q" value="<?= _get('q') ?>" />
            </div>
            <div class="form-group">
                <button class="btn btn-success"><span class="glyphicon glyphicon-refresh"></span> Refresh</button>
            </div>
            <div class="form-group">
                <a class="btn btn-primary" href="?m=kriteria_tambah"><span class="glyphicon glyphicon-plus"></span> Tambah Variabel</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th class="text-center" width="15%">Kode Variabel</th>
                    <th>Nama Variabel</th>
                    <th class="text-center" width="15%">Aksi</th>
                </tr>
            </thead>
            <?php
            $q = esc_field(_get('q'));
            // Query database tetap memanggil tb_kriteria agar sistem tetap jalan normal
            $rows = $db->get_results("SELECT * FROM tb_kriteria WHERE nama_kriteria LIKE '%$q%' ORDER BY kode_kriteria");
            foreach ($rows as $row) : ?>
                <tr>
                    <td class="text-center"><strong><?= $row->kode_kriteria ?></strong></td>
                    <td><?= $row->nama_kriteria ?></td>
                    <td class="text-center">
                        <a class="btn btn-xs btn-warning" href="?m=kriteria_ubah&ID=<?= $row->kode_kriteria ?>" title="Ubah Variabel"><span class="glyphicon glyphicon-edit"></span> Ubah</a>
                        <a class="btn btn-xs btn-danger" href="aksi.php?act=kriteria_hapus&ID=<?= $row->kode_kriteria ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus variabel ini?')" title="Hapus Variabel"><span class="glyphicon glyphicon-trash"></span> Hapus</a>
                    </td>
                </tr>
            <?php endforeach ?>
        </table>
    </div>
</div>