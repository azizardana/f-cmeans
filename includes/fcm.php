<?php

/**
 * Class Fuzzy C-Means (FCM) dengan 5 Contoh Manual Teks (Base Asli)
 */
class fcm
{
    protected $data;
    protected $cluster_count;
    protected $max_iterasi;
    protected $pembobot;
    protected $epsilon;

    public $cluster;
    protected $random_cluster;

    public $iterasi = 1;
    protected $is_debug = true; // <-- Pastikan ini true jika ingin ditampilkan

    public $keanggotaan;
    protected $miu_kuadat;
    protected $miu_kuadat_x;
    protected $pusat_cluster;
    protected $xv;
    protected $nilai_l;
    protected $lt;
    protected $fungsi_objektif;

    public $hasil;

    function __construct($data, $max_iterasi, $cluster_count, $pembobot, $epsilon, $seed)
    {
        $this->data = $data;
        $this->max_iterasi = $max_iterasi;
        $this->cluster_count = $cluster_count;
        $this->pembobot = $pembobot;
        $this->epsilon = $epsilon;
        mt_srand($seed);
        for ($a = 1; $a <= $this->cluster_count; $a++) {
            $this->cluster['C' . $a] = 'C' . $a;
        }
        $this->random_cluster();
        $this->hitung();
    }

    function hitung()
    {
        $success = false;
        $this->keanggotaan = $this->random_cluster;
        
        // Mengambil 5 data pertama untuk contoh perhitungan manual
        $samples = array_slice(array_keys($this->data), 0, 5);
        $c_first = array_key_first($this->cluster); // Ambil Cluster 1 (C1)
        
        while (!$success && $this->iterasi <= $this->max_iterasi) {
            $this->dd("\n=========================================================");
            $this->dd("\n<b>ITERASI $this->iterasi</b>\n");
            $this->dd("=========================================================\n");

            // --- 1. KEANGGOTAAN ---
            $this->dd("\n<b>1. Keanggotaan $this->iterasi</b>\n");
            $this->dd("    "); // 4 spasi agar sejajar dengan A01:
            foreach ($this->cluster as $c) { $this->dd("\t" . strtolower($c)); }
            
            foreach ($this->keanggotaan as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 3)); }
            }
            $this->dd("\n");

            // --- 2. MIU KUADRAT ---
            $this->miu_kuadat();
            $this->dd("\n<b>2. Miu Kuadrat $this->iterasi</b>\n");
            $this->dd("    ");
            foreach ($this->cluster as $c) { $this->dd("\t" . strtolower($c)); }
            
            // Siapkan penampung untuk TOTAL MIU KUADRAT
            $total_miu = array();
            foreach ($this->cluster as $c) { $total_miu[$c] = 0; }

            foreach ($this->miu_kuadat as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { 
                    $this->dd("\t" . round($v, 3)); 
                    $total_miu[$k] += $v; // Jumlahkan nilainya
                }
            }
            
            // Cetak Baris Total
            $this->dd("\n---------------------------------------------------------");
            $this->dd("\nTot:");
            foreach ($this->cluster as $c) { 
                $this->dd("\t" . round($total_miu[$c], 3)); 
            }
            
            // CONTOH MANUAL TAHAP 2
            $this->dd("\n\n    -- Contoh Manual Tahap 2 (5 Data Pertama, $c_first) --\n");
            $w = $this->pembobot;
            foreach ($samples as $key) {
                $u = round($this->keanggotaan[$key][$c_first], 3);
                $res = round($this->miu_kuadat[$key][$c_first], 3);
                $this->dd("    $key: ($u)^$w = $res\n");
            }
            $this->dd("\n");

            // --- 3. MIU KUADRAT X ---
            $this->miu_kuadat_x();
            foreach ($this->miu_kuadat_x as $key => $val) {
                $this->dd("\n<b>3. Miu Kuadrat $this->iterasi: $key</b>");
                
                // Ambil Kriteria untuk Array Total
                $first_row = reset($val);
                $kriteria_keys = array_keys($first_row);
                $total_miu_x = array();
                foreach ($kriteria_keys as $ck) { $total_miu_x[$ck] = 0; }

                foreach ($val as $k => $v) {
                    $this->dd("\n$k:");
                    foreach ($v as $a => $b) { 
                        $this->dd("\t" . round($b, 3)); 
                        $total_miu_x[$a] += $b; // Jumlahkan nilainya
                    }
                }
                
                // Cetak Baris Total Miu Kuadrat X
                $this->dd("\n---------------------------------------------------------");
                $this->dd("\nTot:");
                foreach ($kriteria_keys as $ck) { 
                    $this->dd("\t" . round($total_miu_x[$ck], 3)); 
                }
                $this->dd("\n");
            }

            // CONTOH MANUAL TAHAP 3
            $k_first = array_key_first(current($this->data)); // Ambil kriteria pertama
            $this->dd("\n    -- Contoh Manual Tahap 3 (5 Data Pertama, $c_first, Kriteria $k_first) --\n");
            foreach ($samples as $key) {
                $uw = round($this->miu_kuadat[$key][$c_first], 3);
                $x = round($this->data[$key][$k_first], 3);
                $res = round($this->miu_kuadat_x[$c_first][$key][$k_first], 3);
                $this->dd("    $key: $uw * $x = $res\n");
            }
            $this->dd("\n");

            // --- 4. PUSAT CLUSTER ---
            $this->pusat_cluster();
            $this->dd("\n<b>4. Pusat Cluster $this->iterasi</b>");
            foreach ($this->pusat_cluster as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 3)); }
            }
            
            // CONTOH MANUAL TAHAP 4
            $this->dd("\n\n    -- Contoh Manual Tahap 4 (Pusat $c_first, Kriteria $k_first) --\n");
            $sum_mx = 0; $sum_m = 0;
            foreach($this->miu_kuadat_x[$c_first] as $k => $v) { $sum_mx += $v[$k_first]; }
            foreach($this->miu_kuadat as $k => $v) { $sum_m += $v[$c_first]; }
            $res_pusat = round($this->pusat_cluster[$c_first][$k_first], 3);
            
            // Menambahkan Keterangan Rumus Biar Jelas!
            $this->dd("    Rumus = (Total Miu Kuadrat X) / (Total Miu Kuadrat $c_first)\n");
            $this->dd("    V_$c_first  = " . round($sum_mx,3) . " / " . round($sum_m,3) . " = $res_pusat\n");
            $this->dd("\n");

            // --- 5. XV (JARAK) ---
            $this->xv();
            $this->dd("\n<b>5. Jarak XV $this->iterasi</b>\n");
            $this->dd("    ");
            foreach ($this->cluster as $c) { $this->dd("\t" . strtolower($c)); }
            
            foreach ($this->xv as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 3)); }
            }
            
            // CONTOH MANUAL TAHAP 5
            $this->dd("\n\n    -- Contoh Manual Tahap 5 Jarak (5 Data Pertama, $c_first) --\n");
            foreach ($samples as $key) {
                $str = "    $key: ";
                foreach($this->data[$key] as $k_var => $v_var) {
                    $v_c = round($this->pusat_cluster[$c_first][$k_var], 3);
                    $str .= "($v_var - $v_c)^2 + ";
                }
                $str = rtrim($str, " + ");
                $res_jarak = round($this->xv[$key][$c_first], 3);
                $this->dd("$str = $res_jarak\n");
            }
            $this->dd("\n");

            // --- 6. NILAI L ---
            $this->nilai_l();
            $this->dd("\n<b>6. Nilai L $this->iterasi</b>\n");
            $this->dd("    ");
            foreach ($this->cluster as $c) { $this->dd("\t" . strtolower($c)); }
            $this->dd("\tTotal");
            
            foreach ($this->nilai_l as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 3)); }
                $this->dd("\t:" . round(array_sum($val), 3));
            }
            
            // CONTOH MANUAL TAHAP 6
            $this->dd("\n\n    -- Contoh Manual Tahap 6 Nilai L (5 Data Pertama, $c_first) --\n");
            foreach ($samples as $key) {
                $d2 = round($this->xv[$key][$c_first], 3);
                $uw = round($this->miu_kuadat[$key][$c_first], 3);
                $res_l = round($this->nilai_l[$key][$c_first], 3);
                $this->dd("    $key: $d2 * $uw = $res_l\n");
            }
            $this->dd("\n");

            // --- 7. LT ---
            $this->lt();
            $this->dd("\n<b>7. Matriks LT $this->iterasi</b>\n");
            $this->dd("    ");
            foreach ($this->cluster as $c) { $this->dd("\t" . strtolower($c)); }
            $this->dd("\tTotal");
            
            foreach ($this->lt as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 3)); }
                $this->dd("\t:" . round(array_sum($val), 3));
            }

            // CONTOH MANUAL TAHAP 7 (Dan Keanggotaan Baru)
            $this->dd("\n\n    -- Contoh Manual Tahap 7 LT & U_Baru (5 Data Pertama, $c_first) --\n");
            $pangkat_str = "-1/(" . $this->pembobot . "-1)";
            foreach ($samples as $key) {
                $d2 = round($this->xv[$key][$c_first], 3);
                $lt_val = round($this->lt[$key][$c_first], 3);
                $lt_tot = round(array_sum($this->lt[$key]), 3);
                $u_baru = round($lt_val / $lt_tot, 3);
                
                $this->dd("    $key:\n");
                $this->dd("         LT     = ($d2)^($pangkat_str) = $lt_val\n");
                $this->dd("         U_Baru = $lt_val / $lt_tot = $u_baru\n");
            }
            $this->dd("\n");

            // --- 8. FUNGSI OBJEKTIF & PENGECEKAN ---
            $fo = $this->fungsi_objektif();
            $this->dd("\n<b>8. Fungsi Objektif $this->iterasi : " . $fo . "</b>\n");
            $this->dd("$fo - $this->fungsi_objektif\n");
            
            $selisih = abs($fo - $this->fungsi_objektif);
            $this->dd("<b>Selisih Fungsi Objektif $this->iterasi : " . $selisih . "</b>\n");

            if ($selisih > $this->epsilon) {
                $this->dd("<b class='text-info'>Karena Selisih Fungsi Objektif ($selisih) > dari $this->epsilon, maka iterasi dilanjutkan.</b>\n\n");
                $this->fungsi_objektif = $fo;
                $this->anggota_baru();
                $this->iterasi++;
            } else {
                $this->dd("<b class='text-info'>Karena Selisih Fungsi Objektif ($selisih) <= dari $this->epsilon, maka iterasi dihentikan.</b>\n\n");
                $success = true;
                $this->hasil();
            }
        }
    }

    function hasil()
    {
        foreach ($this->keanggotaan as $key => $val) {
            $maxs = array_keys($val, max($val));
            $this->hasil[$key] = $maxs[0];
        }
    }

    function anggota_baru()
    {
        foreach ($this->lt as $key => $val) {
            $total = array_sum($val);
            foreach ($val as $k => $v) {
                $this->keanggotaan[$key][$k] = $v / $total;
            }
        }
    }

    function fungsi_objektif()
    {
        $n = 0;
        foreach ($this->nilai_l as $key => $val) {
            $n += array_sum($val);
        }
        return $n;
    }

    function lt()
    {
        foreach ($this->xv as $key => $val) {
            foreach ($val as $k => $v) {
                $this->lt[$key][$k] = pow($v, -1 / ($this->pembobot - 1));
            }
        }
    }

    function nilai_l()
    {
        foreach ($this->xv as $key => $val) {
            foreach ($val as $k => $v) {
                $this->nilai_l[$key][$k] = $v * $this->miu_kuadat[$key][$k];
            }
        }
    }

    function xv()
    {
        $this->xv = array();
        foreach ($this->cluster as $key => $val) {
            foreach ($this->data as $k => $v) {
                foreach ($v as $a => $b) {
                    if (!isset($this->xv[$k][$key]))
                        $this->xv[$k][$key] = 0;
                    $this->xv[$k][$key] += pow($b - $this->pusat_cluster[$key][$a], 2);
                }
            }
        }
    }

    function pusat_cluster()
    {
        $miu_kuadat_total = array();
        foreach ($this->miu_kuadat as $key => $val) {
            foreach ($val as $k => $v) {
                if (!isset($miu_kuadat_total[$k]))
                    $miu_kuadat_total[$k] = 0;
                $miu_kuadat_total[$k] += $v;
            }
        }
        $miu_kuadat_x_total = array();
        foreach ($this->miu_kuadat_x as $key => $val) {
            foreach ($val as $k => $v) {
                foreach ($v as $a => $b) {
                    if (!isset($miu_kuadat_x_total[$key][$a]))
                        $miu_kuadat_x_total[$key][$a] = 0;
                    $miu_kuadat_x_total[$key][$a] += $b;
                }
            }
        }
        foreach ($miu_kuadat_x_total as $key => $val) {
            foreach ($val as $k => $v) {
                $this->pusat_cluster[$key][$k] = $v / $miu_kuadat_total[$key];
            }
        }
    }

    function miu_kuadat_x()
    {
        foreach ($this->cluster as $key) {
            foreach ($this->data as $k => $v) {
                foreach ($v as $a => $b) {
                    $this->miu_kuadat_x[$key][$k][$a] = $b * $this->miu_kuadat[$k][$key];
                }
            }
        }
    }

    function miu_kuadat()
    {
        foreach ($this->keanggotaan as $key => $val) {
            foreach ($val as $k => $v) {
                $this->miu_kuadat[$key][$k] = pow($v, $this->pembobot);
            }
        }
    }

    function random_cluster()
    {
        $arr = array();
        $total = count($this->data);

        foreach ($this->data as $key => $val) {
            foreach ($this->cluster as $k) {
                $arr[$key][$k] = mt_rand(0, $total - 1);
            }
        }
        foreach ($arr as $key => $val) {
            $total = array_sum($val);
            foreach ($val as $k => $v) {
                $arr[$key][$k] = $v / $total;
            }
        }
        $this->random_cluster = $arr;
    }

    function dd($str)
    {
        if ($this->is_debug)
            echo $str;
    }
}