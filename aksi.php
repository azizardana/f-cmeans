<?php
require_once 'functions.php';

/** LOGIN & LOGOUT */ 
if ($act=='login'){
    $user = esc_field($_POST['user']);
    $pass = esc_field($_POST['pass']);
    
    $row = $db->get_row("SELECT * FROM tb_admin WHERE user='$user' AND pass='$pass'");
    if($row){
        $_SESSION['login'] = $row->user;
        redirect_js("index.php");
    } else{
        print_msg("Salah kombinasi username dan password.");
    }          
} elseif($act=='logout'){
    unset($_SESSION['login']);
    header("location:login.php");
} 

/** UBAH PASSWORD */
else if ($mod=='password'){
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];
    $pass3 = $_POST['pass3'];
    
    $row = $db->get_row("SELECT * FROM tb_admin WHERE user='$_SESSION[login]' AND pass='$pass1'");        
    
    if($pass1=='' || $pass2=='' || $pass3=='')
        print_msg('Field bertanda * harus diisi.');
    elseif(!$row)
        print_msg('Password lama salah.');
    elseif( $pass2 != $pass3 )
        print_msg('Password baru dan konfirmasi password baru tidak sama.');
    else{        
        $db->query("UPDATE tb_admin SET pass='$pass2' WHERE user='$_SESSION[login]'");                    
        print_msg('Password berhasil diubah.', 'success');
    }
} 

/** DATA RESPONDEN (ALTERNATIF) */
elseif($mod=='alternatif_tambah'){
    $kode_alternatif = $_POST['kode_alternatif'];
    $nama_alternatif = $_POST['nama_alternatif'];
    $keterangan = $_POST['keterangan'];
    $nilai = $_POST['nilai']; // Menangkap inputan V1-V6

    if($kode_alternatif=='' || $nama_alternatif=='')
        print_msg("Field yang bertanda * tidak boleh kosong!");
    elseif($db->get_results("SELECT * FROM tb_alternatif WHERE kode_alternatif='$kode_alternatif'"))
        print_msg("Kode sudah ada!");
    else{
        // Simpan Identitas
        $db->query("INSERT INTO tb_alternatif (kode_alternatif, nama_alternatif, keterangan) VALUES ('$kode_alternatif', '$nama_alternatif', '$keterangan')");
           
        // Simpan Nilai (Langsung masuk sesuai inputan form)
        if (!empty($nilai)) {
            foreach ($nilai as $kode_kriteria => $val) {
                $db->query("INSERT INTO tb_rel_alternatif (kode_alternatif, kode_kriteria, nilai) VALUES ('$kode_alternatif', '$kode_kriteria', '$val')");
            }
        }
        redirect_js("index.php?m=alternatif");
    }
} 

else if($mod=='alternatif_ubah'){
    $nama_alternatif = $_POST['nama_alternatif'];
    $keterangan = $_POST['keterangan'];
    $nilai = $_POST['nilai']; // Menangkap perubahan nilai V1-V6

    if($nama_alternatif=='')
        print_msg("Field yang bertanda * tidak boleh kosong!");
    else{
        // 1. Update Identitas
        $db->query("UPDATE tb_alternatif SET nama_alternatif='$nama_alternatif', keterangan='$keterangan' WHERE kode_alternatif='$_GET[ID]'");
        
        // 2. Update Nilai (PENTING: Agar perubahan skor V1-V6 tersimpan)
        if (!empty($nilai)) {
            foreach ($nilai as $id_relasi => $val) {
                $db->query("UPDATE tb_rel_alternatif SET nilai='$val' WHERE ID='$id_relasi'");
            }
        }
        redirect_js("index.php?m=alternatif");
    }
} 

else if ($act=='alternatif_hapus'){
    $db->query("DELETE FROM tb_alternatif WHERE kode_alternatif='$_GET[ID]'");
    $db->query("DELETE FROM tb_rel_alternatif WHERE kode_alternatif='$_GET[ID]'");
    header("location:index.php?m=alternatif");
} 

else if ($act == 'alternatif_kosongkan') {
    $db->query("TRUNCATE tb_alternatif");
    $db->query("TRUNCATE tb_rel_alternatif");
    header("location:index.php?m=alternatif");
} 

/** DATA VARIABEL (KRITERIA) */    
else if($mod=='kriteria_tambah'){
    $kode_kriteria = $_POST['kode_kriteria'];
    $nama_kriteria = $_POST['nama_kriteria'];
    
    if($kode_kriteria=='' || $nama_kriteria=='')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif($db->get_results("SELECT * FROM tb_kriteria WHERE kode_kriteria='$kode_kriteria'"))
        print_msg("Kode sudah ada!");
    else{
        $db->query("INSERT INTO tb_kriteria (kode_kriteria, nama_kriteria) VALUES ('$kode_kriteria', '$nama_kriteria')");
        
        // Berikan nilai default -1 untuk semua responden yang sudah ada
        $db->query("INSERT INTO tb_rel_alternatif(kode_alternatif, kode_kriteria, nilai) SELECT kode_alternatif, '$kode_kriteria', -1 FROM tb_alternatif");          
        redirect_js("index.php?m=kriteria");
    }                    
} 

else if($mod=='kriteria_ubah'){
    $nama_kriteria = $_POST['nama_kriteria'];
    if($nama_kriteria=='')
        print_msg("Field bertanda * tidak boleh kosong!");
    else{
        $db->query("UPDATE tb_kriteria SET nama_kriteria='$nama_kriteria' WHERE kode_kriteria='$_GET[ID]'");
        redirect_js("index.php?m=kriteria");
    }    
} 

else if ($act=='kriteria_hapus'){
    $db->query("DELETE FROM tb_kriteria WHERE kode_kriteria='$_GET[ID]'");
    $db->query("DELETE FROM tb_rel_alternatif WHERE kode_kriteria='$_GET[ID]'");
    header("location:index.php?m=kriteria");
} 
    
/** RELASI ALTERNATIF (Update Massal) */ 
else if ($act=='rel_alternatif_ubah'){
    foreach($_POST as $key => $value){
        if (strpos($key, 'ID-') !== false) {
            $ID = str_replace('ID-', '', $key);
            $db->query("UPDATE tb_rel_alternatif SET nilai='$value' WHERE ID='$ID'");
        }
    }
    header("location:index.php?m=rel_alternatif");
}