<?php

/**
 * Class Algoritma Fuzzy C-Means (FCM) - Anti Error + Perhitungan Manual Lengkap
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
    public $is_debug = false; // Matikan default agar rapi di halaman hasil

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
        // PENGAMAN MUTLAK 1: Pastikan data tidak kosong
        if (empty($data)) {
            die("<h3 style='color:red; font-family:sans-serif;'>ERROR FATAL: Data Responden Kosong!</h3><p style='font-family:sans-serif;'>Silakan kembali ke menu Data Responden dan pastikan ada minimal 3 data yang valid sebelum melakukan perhitungan.</p>");
        }

        $this->data = $data;
        $this->max_iterasi = $max_iterasi < 1 ? 10 : $max_iterasi;
        $this->cluster_count = $cluster_count < 2 ? 2 : $cluster_count;
        // PENGAMAN MUTLAK 2: Pembobot (w) tidak boleh 1
        $this->pembobot = $pembobot <= 1 ? 2 : $pembobot; 
        $this->epsilon = $epsilon <= 0 ? 0.000001 : $epsilon;
        
        mt_srand($seed);
        
        for ($a = 1; $a <= $this->cluster_count; $a++) {
            $this->cluster['C' . $a] = 'C' . $a;
        }
        
        $this->random_cluster();
        // $this->hitung(); --> Sengaja dihapus agar bisa dikontrol pemanggilannya pakai tombol
    }

    function hitung()
    {
        $success = false;
        $this->keanggotaan = $this->random_cluster;
        
        // Ambil 5 data pertama untuk contoh manual
        $samples = array_slice(array_keys($this->data), 0, 5);
        $c_first = array_key_first($this->cluster); // Ambil C1
        
        while (!$success && $this->iterasi <= $this->max_iterasi) {
            $this->dd("\n=========================================================");
            $this->dd("\n<b>ITERASI $this->iterasi</b>\n");
            $this->dd("=========================================================\n");

            // --- 1. KEANGGOTAAN ---
            $this->dd("\n<b>1. Keanggotaan $this->iterasi</b>\n");
            $this->dd("    "); // 4 spasi penyeimbang
            foreach ($this->cluster as $c) { $this->dd("\t" . strtolower($c)); }
            
            foreach ($this->keanggotaan as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 4)); }
            }
            $this->dd("\n");

            // --- 2. MIU KUADRAT ---
            $this->miu_kuadat();
            $this->dd("\n<b>2. Miu Kuadrat $this->iterasi</b>\n");
            $this->dd("    ");
            foreach ($this->cluster as $c) { $this->dd("\t" . strtolower($c)); }
            
            foreach ($this->miu_kuadat as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 4)); }
            }
            
            // CONTOH MANUAL TAHAP 2
            $this->dd("\n\n    -- Contoh Manual Tahap 2 (5 Data Pertama, $c_first) --\n");
            $w = $this->pembobot;
            foreach ($samples as $key) {
                $u = round($this->keanggotaan[$key][$c_first], 4);
                $res = round($this->miu_kuadat[$key][$c_first], 4);
                $this->dd("    $key: ($u)^$w = $res\n");
            }
            $this->dd("\n");

            // --- 3. MIU KUADRAT X ---
            $this->miu_kuadat_x();
            foreach ($this->miu_kuadat_x as $key => $val) {
                $this->dd("\n<b>3. Miu Kuadrat $this->iterasi: $key</b>");
                foreach ($val as $k => $v) {
                    $this->dd("\n$k:");
                    foreach ($v as $a => $b) { $this->dd("\t" . round($b, 4)); }
                }
                $this->dd("\n");
            }

            // CONTOH MANUAL TAHAP 3
            $k_first = array_key_first(current($this->data));
            $this->dd("\n    -- Contoh Manual Tahap 3 (5 Data Pertama, $c_first, Kriteria $k_first) --\n");
            foreach ($samples as $key) {
                $uw = round($this->miu_kuadat[$key][$c_first], 4);
                $x = round($this->data[$key][$k_first], 4);
                $res = round($this->miu_kuadat_x[$c_first][$key][$k_first], 4);
                $this->dd("    $key: $uw * $x = $res\n");
            }
            $this->dd("\n");

            // --- 4. PUSAT CLUSTER ---
            $this->pusat_cluster();
            $this->dd("\n<b>4. Pusat Cluster $this->iterasi</b>");
            foreach ($this->pusat_cluster as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 4)); }
            }
            
            // CONTOH MANUAL TAHAP 4
            $this->dd("\n\n    -- Contoh Manual Tahap 4 (Pusat $c_first, Kriteria $k_first) --\n");
            $sum_mx = 0; $sum_m = 0;
            foreach($this->miu_kuadat_x[$c_first] as $k => $v) { $sum_mx += $v[$k_first]; }
            foreach($this->miu_kuadat as $k => $v) { $sum_m += $v[$c_first]; }
            $res_pusat = round($this->pusat_cluster[$c_first][$k_first], 4);
            $this->dd("    V_$c_first = " . round($sum_mx,4) . " / " . round($sum_m,4) . " = $res_pusat\n");
            $this->dd("\n");

            // --- 5. XV (JARAK) ---
            $this->xv();
            $this->dd("\n<b>5. Jarak XV $this->iterasi</b>\n");
            $this->dd("    ");
            foreach ($this->cluster as $c) { $this->dd("\t" . strtolower($c)); }
            
            foreach ($this->xv as $key => $val) {
                $this->dd("\n$key:");
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 4)); }
            }
            
            // CONTOH MANUAL TAHAP 5
            $this->dd("\n\n    -- Contoh Manual Tahap 5 Jarak (5 Data Pertama, $c_first) --\n");
            foreach ($samples as $key) {
                $str = "    $key: ";
                foreach($this->data[$key] as $k_var => $v_var) {
                    $v_c = round($this->pusat_cluster[$c_first][$k_var], 4);
                    $str .= "($v_var - $v_c)^2 + ";
                }
                $str = rtrim($str, " + ");
                $res_jarak = round($this->xv[$key][$c_first], 4);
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
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 4)); }
                $this->dd("\t:" . round(array_sum($val), 4));
            }
            
            // CONTOH MANUAL TAHAP 6
            $this->dd("\n\n    -- Contoh Manual Tahap 6 Nilai L (5 Data Pertama, $c_first) --\n");
            foreach ($samples as $key) {
                $d2 = round($this->xv[$key][$c_first], 4);
                $uw = round($this->miu_kuadat[$key][$c_first], 4);
                $res_l = round($this->nilai_l[$key][$c_first], 4);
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
                foreach ($val as $k => $v) { $this->dd("\t" . round($v, 4)); }
                $this->dd("\t:" . round(array_sum($val), 4));
            }

            // CONTOH MANUAL TAHAP 7 (Dan Keanggotaan Baru)
            $this->dd("\n\n    -- Contoh Manual Tahap 7 LT & U_Baru (5 Data Pertama, $c_first) --\n");
            $pangkat_str = "-1/(" . $this->pembobot . "-1)";
            foreach ($samples as $key) {
                $d2 = round($this->xv[$key][$c_first], 4);
                $lt_val = round($this->lt[$key][$c_first], 4);
                $lt_tot = round(array_sum($this->lt[$key]), 4);
                $u_baru = round($lt_val / $lt_tot, 4);
                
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
                $this->dd("\n<b class='text-info'>Karena Selisih ($selisih) > Epsilon ($this->epsilon), iterasi dilanjutkan.</b>\n<hr>\n");
                $this->fungsi_objektif = $fo;
                $this->anggota_baru();
                $this->iterasi++;
            } else {
                $this->dd("\n<b class='text-success'>Karena Selisih ($selisih) <= Epsilon ($this->epsilon), iterasi dihentikan.</b>\n");
                $success = true;
                $this->hasil();
            }
        }
    }

    function hasil()
    {
        // Hitung rata-rata pusat setiap cluster
        $rata_pusat = array();
        foreach ($this->pusat_cluster as $cluster_key => $dimensi) {
            $rata_pusat[$cluster_key] = array_sum($dimensi) / count($dimensi);
        }

        // Urutkan cluster dari pusat terkecil ke terbesar
        asort($rata_pusat);

        // Buat peta: C_lama => C_baru (berdasarkan urutan pusat)
        $peta = array();
        $urutan = 1;
        foreach ($rata_pusat as $cluster_key => $rata) {
            $peta[$cluster_key] = 'C' . $urutan;
            $urutan++;
        }

        // Terapkan peta ke keanggotaan
        foreach ($this->keanggotaan as $key => $val) {
            $keanggotaan_baru = array();
            foreach ($val as $cluster_key => $derajat) {
                $cluster_baru = $peta[$cluster_key];
                $keanggotaan_baru[$cluster_baru] = $derajat;
            }
            ksort($keanggotaan_baru);
            $this->keanggotaan[$key] = $keanggotaan_baru;
        }

        // Tentukan hasil akhir
        foreach ($this->keanggotaan as $key => $val) {
            $maxs = array_keys($val, max($val));
            $this->hasil[$key] = $maxs[0];
        }

        // Update pusat cluster agar konsisten
        $pusat_baru = array();
        foreach ($peta as $lama => $baru) {
            $pusat_baru[$baru] = $this->pusat_cluster[$lama];
        }
        ksort($pusat_baru);
        $this->pusat_cluster = $pusat_baru;
        $this->cluster = array();
        for ($i = 1; $i <= count($peta); $i++) {
            $this->cluster['C' . $i] = 'C' . $i;
        }
    }

    function anggota_baru()
    {
        foreach ($this->lt as $key => $val) {
            $total = array_sum($val);
            if ($total <= 0) $total = 0.000001; // Pengaman Division by Zero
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
        $pangkat = -1 / ($this->pembobot - 1); 
        foreach ($this->xv as $key => $val) {
            foreach ($val as $k => $v) {
                $this->lt[$key][$k] = pow($v, $pangkat);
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
                $jarak_kuadrat = 0;
                foreach ($v as $a => $b) {
                    $titik_pusat = isset($this->pusat_cluster[$key][$a]) ? $this->pusat_cluster[$key][$a] : 0;
                    $jarak_kuadrat += pow($b - $titik_pusat, 2);
                }
                
                // PENGAMAN SINGULARITY MUTLAK
                if ($jarak_kuadrat <= 0) {
                    $jarak_kuadrat = 0.000001; 
                }
                
                $this->xv[$k][$key] = $jarak_kuadrat;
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
                // Pengaman Division By Zero
                $pembagi = empty($miu_kuadat_total[$key]) ? 0.000001 : $miu_kuadat_total[$key];
                $this->pusat_cluster[$key][$k] = $v / $pembagi;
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
        
        // LOGIKA BARU ANTI-ERROR: Hitung pembagi dalam 1 siklus
        foreach ($this->data as $key => $val) {
            $total_acak = 0;
            
            foreach ($this->cluster as $k) {
                $acak = mt_rand(1, 100); 
                $arr[$key][$k] = $acak;
                $total_acak += $acak;
            }
            
            foreach ($this->cluster as $k) {
                $arr[$key][$k] = $arr[$key][$k] / $total_acak;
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