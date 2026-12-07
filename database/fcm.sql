-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 02, 2026 at 10:32 AM
-- Server version: 10.3.16-MariaDB
-- PHP Version: 7.1.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fcm`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `user` varchar(16) NOT NULL,
  `pass` varchar(16) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`user`, `pass`) VALUES
('admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `tb_alternatif`
--

CREATE TABLE `tb_alternatif` (
  `kode_alternatif` varchar(16) NOT NULL,
  `nama_alternatif` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `cluster` varchar(16) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_alternatif`
--

INSERT INTO `tb_alternatif` (`kode_alternatif`, `nama_alternatif`, `keterangan`, `cluster`) VALUES
('A001', 'Pertanian, Kehutanan, dan Perikanan', '', 'C1'),
('A002', 'Pertambangan dan Penggalian', '', 'C3'),
('A003', 'Industri Pengolahan', '', 'C2'),
('A004', 'Pengadaan Listrik dan Gas', '', 'C1'),
('A005', 'Pengadaan Air, Pengolahan Sampah, Limbah dan Daur Ulang', '', 'C3'),
('A006', 'Konstruksi', '', 'C3'),
('A007', 'Perdagangan Besar dan Eceran; Reparasi Mobil dan Sepeda Motor', '', 'C1'),
('A008', 'Transportasi dan Pergudangan', '', 'C3'),
('A009', 'Penyediaan Akomodasi dan Makan Minum', '', 'C2'),
('A010', 'Informasi dan Komunikasi', '', 'C1'),
('A011', 'Jasa Keuangan dan Asuransi', '', 'C2'),
('A012', 'Real Estat', '', 'C3'),
('A013', 'Jasa Perusahaan', '', 'C3'),
('A014', 'Administrasi Pemerintahan, Pertahanan dan Jaminan Sosial Wajib', '', 'C2'),
('A015', 'Jasa Pendidikan', '', 'C1'),
('A016', 'Jasa Kesehatan dan Kegiatan Sosial', '', 'C2'),
('A017', 'Jasa lainnya', '', 'C2');

-- --------------------------------------------------------

--
-- Table structure for table `tb_kriteria`
--

CREATE TABLE `tb_kriteria` (
  `kode_kriteria` varchar(16) NOT NULL,
  `nama_kriteria` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_kriteria`
--

INSERT INTO `tb_kriteria` (`kode_kriteria`, `nama_kriteria`) VALUES
('C01', '2020'),
('C02', '2021'),
('C03', '2022'),
('C04', '2023'),
('C05', '2024');

-- --------------------------------------------------------

--
-- Table structure for table `tb_rel_alternatif`
--

CREATE TABLE `tb_rel_alternatif` (
  `ID` int(11) NOT NULL,
  `kode_alternatif` varchar(16) DEFAULT NULL,
  `kode_kriteria` varchar(16) DEFAULT NULL,
  `nilai` double NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tb_rel_alternatif`
--

INSERT INTO `tb_rel_alternatif` (`ID`, `kode_alternatif`, `kode_kriteria`, `nilai`) VALUES
(1, 'A001', 'C01', 3.19),
(2, 'A002', 'C01', -0.28),
(3, 'A003', 'C01', -1.85),
(4, 'A004', 'C01', 5.53),
(5, 'A005', 'C01', -0.31),
(6, 'A006', 'C01', -4.41),
(7, 'A007', 'C01', 1.5),
(8, 'A008', 'C01', -3.24),
(9, 'A009', 'C01', -5.75),
(10, 'A010', 'C01', 7.47),
(11, 'A011', 'C01', 0.38),
(12, 'A012', 'C01', 1.66),
(13, 'A013', 'C01', 0.33),
(14, 'A014', 'C01', -0.32),
(15, 'A015', 'C01', 3.28),
(16, 'A001', 'C02', 4.8),
(17, 'A002', 'C02', 0.56),
(18, 'A003', 'C02', 1.42),
(19, 'A004', 'C02', 3.39),
(20, 'A005', 'C02', 2.31),
(21, 'A006', 'C02', 0.05),
(22, 'A007', 'C02', 3.6),
(23, 'A008', 'C02', -0.57),
(24, 'A009', 'C02', -0.03),
(25, 'A010', 'C02', 7.04),
(26, 'A011', 'C02', 2.91),
(27, 'A012', 'C02', 0.28),
(28, 'A013', 'C02', -0.31),
(29, 'A014', 'C02', -0.47),
(30, 'A015', 'C02', 1.01),
(31, 'A001', 'C03', 6.24),
(32, 'A002', 'C03', 4.62),
(33, 'A003', 'C03', 2.67),
(34, 'A004', 'C03', 3.47),
(35, 'A005', 'C03', 0.36),
(36, 'A006', 'C03', 0.9),
(37, 'A007', 'C03', 6.52),
(38, 'A008', 'C03', 3.97),
(39, 'A009', 'C03', 4.39),
(40, 'A010', 'C03', 4.56),
(41, 'A011', 'C03', 4.06),
(42, 'A012', 'C03', 2.56),
(43, 'A013', 'C03', 3.67),
(44, 'A014', 'C03', -0.08),
(45, 'A015', 'C03', 3.02),
(46, 'A001', 'C04', 3.16),
(47, 'A002', 'C04', 3.65),
(48, 'A003', 'C04', 4.19),
(49, 'A004', 'C04', 2.71),
(50, 'A005', 'C04', 2.2),
(51, 'A006', 'C04', 2.83),
(52, 'A007', 'C04', 5.92),
(53, 'A008', 'C04', 1.74),
(54, 'A009', 'C04', 7.45),
(55, 'A010', 'C04', 6.08),
(56, 'A011', 'C04', 6.26),
(57, 'A012', 'C04', 2.9),
(58, 'A013', 'C04', 4.86),
(59, 'A014', 'C04', 1.39),
(60, 'A015', 'C04', 3.44),
(61, 'A001', 'C05', 2),
(62, 'A002', 'C05', 1.12),
(63, 'A003', 'C05', 5.71),
(64, 'A004', 'C05', 4.67),
(65, 'A005', 'C05', 2.05),
(66, 'A006', 'C05', -0.42),
(67, 'A007', 'C05', 4.14),
(68, 'A008', 'C05', 2.04),
(69, 'A009', 'C05', 5.72),
(70, 'A010', 'C05', 5.6),
(71, 'A011', 'C05', 4.18),
(72, 'A012', 'C05', 2.29),
(73, 'A013', 'C05', 2.2),
(74, 'A014', 'C05', 10.57),
(75, 'A015', 'C05', 3.39),
(76, 'A016', 'C01', -0.6),
(77, 'A016', 'C02', -1.01),
(78, 'A016', 'C03', 5.53),
(79, 'A016', 'C04', 6.51),
(80, 'A016', 'C05', 6.95),
(81, 'A017', 'C01', -0.47),
(82, 'A017', 'C02', 2.18),
(83, 'A017', 'C03', 7.4),
(84, 'A017', 'C04', 11.95),
(85, 'A017', 'C05', 7.92);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_admin`
--
ALTER TABLE `tb_admin`
  ADD PRIMARY KEY (`user`);

--
-- Indexes for table `tb_alternatif`
--
ALTER TABLE `tb_alternatif`
  ADD PRIMARY KEY (`kode_alternatif`);

--
-- Indexes for table `tb_kriteria`
--
ALTER TABLE `tb_kriteria`
  ADD PRIMARY KEY (`kode_kriteria`);

--
-- Indexes for table `tb_rel_alternatif`
--
ALTER TABLE `tb_rel_alternatif`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_rel_alternatif`
--
ALTER TABLE `tb_rel_alternatif`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
