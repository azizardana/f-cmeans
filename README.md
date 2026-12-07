# Sistem Fuzzy C-Means Kepuasan Mahasiswa

**Aplikasi Berbasis Web untuk Pengelompokan Tingkat Kepuasan Mahasiswa terhadap Fasilitas Pendidikan Menggunakan Algoritma Fuzzy C-Means.**

---

## Tentang Proyek

Sistem Fuzzy C-Means Kepuasan Mahasiswa merupakan aplikasi berbasis web yang dirancang untuk menganalisis dan mengelompokkan tingkat kepuasan mahasiswa terhadap fasilitas pendidikan di Fakultas Teknik Universitas Asahan.

Aplikasi ini mengimplementasikan algoritma **Fuzzy C-Means (FCM)** untuk mengolah data hasil kuesioner dan menghasilkan pengelompokan tingkat kepuasan mahasiswa berdasarkan enam variabel fasilitas pendidikan.

Hasil pengelompokan dibagi menjadi tiga kategori, yaitu **Tidak Puas, Cukup Puas, dan Puas**. Sistem juga menyediakan visualisasi hasil analisis serta penyajian saran dan masukan mahasiswa berdasarkan masing-masing kelompok kepuasan.

Proyek ini dikembangkan sebagai bagian dari penelitian tugas akhir Program Studi Teknik Informatika, Fakultas Teknik, Universitas Asahan.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Pengembangan logika backend dan pemrosesan aplikasi |
| MySQL | Pengelolaan dan penyimpanan data |
| JavaScript | Interaksi dan fungsionalitas antarmuka |
| HTML5 | Struktur halaman aplikasi |
| CSS3 | Pengaturan tampilan dan desain antarmuka |
| XAMPP | Lingkungan pengembangan lokal |

## Fitur Aplikasi

### 1. Dashboard
Menampilkan halaman utama sistem, informasi umum aplikasi, identitas penelitian, dan navigasi menuju fitur-fitur sistem.

### 2. Pengelolaan Kriteria
Mengelola enam variabel fasilitas pendidikan yang digunakan sebagai dasar penilaian dan proses clustering.

### 3. Pengelolaan Alternatif
Mengelola dataset responden penelitian yang bersifat anonim dengan penilaian menggunakan skala Likert 1–5. Data mencakup kode responden, nilai setiap variabel, serta catatan saran atau keluhan mahasiswa.

### 4. Proses Perhitungan Fuzzy C-Means
Menjalankan proses pengelompokan data menggunakan algoritma Fuzzy C-Means dengan fitur:
- Pengaturan jumlah cluster.
- Pengaturan pangkat pembobot (*fuzzifier*).
- Pengaturan maksimum iterasi.
- Pengaturan batas error (*epsilon*).
- Pengaturan pembangkit angka acak (*random seed*).
- Penyajian dataset sebagai input perhitungan.
- Log proses iterasi matematis.
- Hasil akhir derajat keanggotaan setiap alternatif.

### 5. Hasil Clustering dan Visualisasi
Menampilkan hasil pengelompokan tingkat kepuasan mahasiswa dalam tiga kategori, dilengkapi ringkasan jumlah responden, persentase distribusi, dan visualisasi grafik.

### 6. Saran dan Masukan Mahasiswa
Menyajikan saran dan keluhan mahasiswa berdasarkan masing-masing kelompok hasil clustering sebagai bahan evaluasi fasilitas pendidikan.

### 7. Cetak Dokumen Hasil Analisis
Menyediakan fitur untuk mencetak dokumen hasil analisis clustering.

### 8. Pengelolaan Password
Menyediakan fitur pengelolaan dan perubahan kata sandi akun administrator.

## Variabel Penelitian

Sistem menggunakan enam variabel penilaian fasilitas pendidikan:

| Kode | Variabel |
|---|---|
| V1 | Ruang Kelas |
| V2 | Laboratorium & Praktikum |
| V3 | Teknologi & Informasi |
| V4 | Pendukung Akademik |
| V5 | Umum Kampus |
| V6 | Area Diskusi dan Kerja Kelompok |

Data penilaian diperoleh melalui kuesioner dengan skala Likert 1–5.

## Metode dan Konfigurasi Algoritma

Algoritma yang digunakan adalah **Fuzzy C-Means (FCM)**, yaitu metode clustering yang memungkinkan setiap data memiliki derajat keanggotaan pada masing-masing kelompok.

Konfigurasi algoritma yang digunakan dalam pengujian sistem:

| Parameter | Nilai |
|---|---:|
| Algoritma | Fuzzy C-Means |
| Jumlah Cluster | 3 |
| Pangkat Pembobot (w) | 2 |
| Maksimum Iterasi | 30 |
| Batas Error (Epsilon) | 0.000001 |
| Random Seed | 1 |
| Iterasi Konvergen | 30 |

## Hasil Clustering

Berdasarkan hasil pengujian terhadap **200 data responden**, diperoleh distribusi pengelompokan sebagai berikut:

| Kode | Kategori Kepuasan | Jumlah | Persentase |
|---|---|---:|---:|
| C1 | Tidak Puas | 89 | 44,5% |
| C2 | Cukup Puas | 64 | 32% |
| C3 | Puas | 47 | 23,5% |
| **Total** | | **200** | **100%** |

Hasil clustering digunakan untuk memberikan gambaran mengenai tingkat kepuasan mahasiswa terhadap fasilitas pendidikan dan menjadi dasar penyajian saran serta masukan berdasarkan kelompok kepuasan.

## Dokumentasi Tampilan Aplikasi

### Halaman Login

Halaman autentikasi untuk membatasi akses administrator ke dalam sistem.

![Halaman Login](assets/images/login.png)

### 1. Dashboard

Menampilkan halaman utama aplikasi beserta informasi sistem dan navigasi fitur.

![Dashboard Aplikasi](assets/images/dashboard.png)

### 2. Pengelolaan Kriteria

Halaman untuk mengelola variabel fasilitas pendidikan yang digunakan dalam proses clustering.

![Pengelolaan Kriteria](assets/images/kriteria.png)

### 3. Pengelolaan Alternatif

Halaman pengelolaan dataset responden yang berisi kode responden, nilai penilaian V1–V6, dan catatan saran atau keluhan.

![Pengelolaan Alternatif](assets/images/alternatif.png)

### 4. Proses Perhitungan Fuzzy C-Means

Halaman untuk mengatur parameter algoritma, melihat dataset input, log iterasi matematis, dan hasil derajat keanggotaan.

![Proses Perhitungan FCM](assets/images/perhitungan.png)

**Dataset Input**

![Dataset Input Perhitungan](assets/images/dataset.png)

**Hasil Perhitungan**

![Hasil Perhitungan FCM](assets/images/hasil.png)

### 5. Hasil Clustering

Halaman yang menyajikan distribusi kelompok kepuasan dan visualisasi hasil analisis.

![Visualisasi Hasil Clustering](assets/images/visual.png)

### 6. Saran dan Masukan Mahasiswa

Halaman penyajian saran dan keluhan mahasiswa berdasarkan masing-masing kelompok hasil clustering.

![Saran dan Masukan Mahasiswa](assets/images/saran.png)

### 7. Pengelolaan Password

Halaman untuk mengelola dan memperbarui kata sandi akun administrator.

![Pengelolaan Password](assets/images/password.png)

## Instalasi dan Penggunaan

### Persyaratan

Pastikan perangkat telah memiliki:
- PHP
- MySQL
- Apache Web Server
- XAMPP
- Web Browser

### Langkah Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/azizardana/f-cmeans.git
   ```

2. Pindahkan folder proyek ke direktori `htdocs` pada XAMPP.

3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.

4. Buka phpMyAdmin melalui browser.

   ```text
   http://localhost/phpmyadmin
   ```

5. Buat database baru sesuai konfigurasi aplikasi.

6. Import file database SQL yang tersedia di repository.

7. Sesuaikan konfigurasi koneksi database pada file konfigurasi aplikasi.

8. Jalankan aplikasi melalui browser.

   ```text
   http://localhost/f-cmeans
   ```

**Catatan:** Nama database, lokasi file SQL, dan konfigurasi koneksi perlu disesuaikan dengan struktur proyek yang tersedia.

## Tujuan Pengembangan

Proyek ini bertujuan mengimplementasikan algoritma Fuzzy C-Means ke dalam aplikasi berbasis web untuk membantu proses analisis dan pengelompokan tingkat kepuasan mahasiswa terhadap fasilitas pendidikan.

Selain penerapan algoritma clustering, proyek ini juga mencakup pengelolaan database, pengolahan data kuesioner, pengembangan antarmuka web, visualisasi hasil analisis, dan penyajian informasi berdasarkan hasil pengelompokan.

## Pengembang

**Abdul Aziz Ardana**

S1 Teknik Informatika  
Fakultas Teknik, Universitas Asahan

- GitHub: https://github.com/azizardana
- LinkedIn: https://linkedin.com/in/abdul-aziz-ardana

---

**Judul Penelitian:**

*Implementasi Algoritma Fuzzy C-Means dalam Clustering Tingkat Kepuasan Mahasiswa terhadap Fasilitas Pendidikan.*

*Proyek Tugas Akhir — Program Studi Teknik Informatika, Fakultas Teknik, Universitas Asahan.*