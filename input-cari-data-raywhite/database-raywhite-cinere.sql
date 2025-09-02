-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 02, 2025 at 08:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `database-raywhite-cinere`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `login_id` int(11) NOT NULL,
  `username` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`login_id`, `username`, `password`) VALUES
(1, 'Admin-RWC', '0192023a7bbd73250516f069df18b500'),
(2, 'RWC-User', '6ad14ba9986e3615423dfca256d04e3f');

-- --------------------------------------------------------

--
-- Table structure for table `admin_akses`
--

CREATE TABLE `admin_akses` (
  `login_id` int(11) NOT NULL,
  `akses_id` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_akses`
--

INSERT INTO `admin_akses` (`login_id`, `akses_id`) VALUES
(1, 'admin'),
(1, 'user'),
(2, 'user');

-- --------------------------------------------------------

--
-- Table structure for table `master_akses`
--

CREATE TABLE `master_akses` (
  `akses_id` varchar(10) NOT NULL,
  `nama` varchar(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `master_akses`
--

INSERT INTO `master_akses` (`akses_id`, `nama`) VALUES
('admin', 'Admin'),
('user', 'Ini untuk halaman user');

-- --------------------------------------------------------

--
-- Table structure for table `property_daerah`
--

CREATE TABLE `property_daerah` (
  `ID` int(11) NOT NULL,
  `Data` varchar(25) NOT NULL,
  `Tanggal` date NOT NULL,
  `Wilayah` varchar(100) NOT NULL,
  `Nama_ME` varchar(100) NOT NULL,
  `Alamat_Properti` text NOT NULL,
  `Jenis_Properti` varchar(25) NOT NULL,
  `H_Jual` varchar(10) NOT NULL,
  `H_Sewa` varchar(10) NOT NULL,
  `LT` varchar(10) NOT NULL,
  `LB` varchar(10) NOT NULL,
  `KT` varchar(10) NOT NULL,
  `KM` varchar(10) NOT NULL,
  `Lnt` varchar(10) NOT NULL,
  `AC` varchar(10) NOT NULL,
  `Listrik` varchar(10) NOT NULL,
  `Sertifikat` varchar(10) NOT NULL,
  `Form` varchar(10) NOT NULL,
  `Nama_Vendor` varchar(100) NOT NULL,
  `No_Telp` varchar(50) NOT NULL,
  `TTD_Vendor` varchar(10) NOT NULL,
  `Orientasi` varchar(25) NOT NULL,
  `Keterangan` text NOT NULL,
  `Fee` varchar(10) NOT NULL,
  `StatusP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_daerah`
--

INSERT INTO `property_daerah` (`ID`, `Data`, `Tanggal`, `Wilayah`, `Nama_ME`, `Alamat_Properti`, `Jenis_Properti`, `H_Jual`, `H_Sewa`, `LT`, `LB`, `KT`, `KM`, `Lnt`, `AC`, `Listrik`, `Sertifikat`, `Form`, `Nama_Vendor`, `No_Telp`, `TTD_Vendor`, `Orientasi`, `Keterangan`, `Fee`, `StatusP`) VALUES
(4, 'Daerah', '2019-02-16', 'Bandung', 'Elly', 'Terusan Babakan Jeruk IV No 50 Pasteur Bandung', 'RMH', ' 15.000 ', '-', '745', '600', '4+3', '3+1', '2', '-', '-', 'SHM', 'IUM', 'VillaNova', '0818 4949 05', 'YES', '-', '-', '2,5', '-'),
(5, 'Daerah', '2019-04-20', 'Bogor', 'Inneke&Saide', 'Raya Kalisuren Tajur Halang', 'TNH', ' 1 Jt/M', '-', '3000', '-', '-', '-', '-', '-', '-', 'SHM', 'IUM', 'Deni Dharmapala', '0852 9903 9494', 'YES', '-', '-', '3', '-'),
(6, 'Daerah', '2019-05-09', 'Bogor', 'Lala&Saide', 'Ruko Paris Blok C H Kota Wisata Bogor', 'RUKO', ' 5.500 ', '-', '55', '120', '-', '2', '2', '-', '-', '-', 'IUM', 'Utami', '0821 1456 9096', '-', '-', '-', '3', '-'),
(7, 'Daerah', '2019-05-28', 'Surabaya', 'Indriatie', 'Kartomanonggal 7 No 5C', 'RMH', ' 2.500 ', '-', '128', '-', '4+1', '3+1', '2', '-', '-', 'SHM', 'IUM', 'Sri Hastuti', '-', '-', '-', '-', '2,5', '-'),
(8, 'Daerah', '2019-07-22', 'Bogor', 'Lilik&Liana', 'Ganda Manah Perum Bulog Villa Kemuning No 72 Puncak Cisarua', 'VILLA', ' 5.000 ', '-', '-', '-', '6+2', '3+1', '-', '-', '-', 'SHM', 'IUM', 'Retno', '0818 150 517', 'YES', '-', '-', '2,5', '-');

-- --------------------------------------------------------

--
-- Table structure for table `property_depok`
--

CREATE TABLE `property_depok` (
  `ID` int(11) NOT NULL,
  `Data` varchar(25) NOT NULL,
  `Tanggal` date NOT NULL,
  `Wilayah` varchar(100) NOT NULL,
  `Nama_ME` varchar(100) NOT NULL,
  `Alamat_Properti` text NOT NULL,
  `Jenis_Properti` varchar(25) NOT NULL,
  `H_Jual` varchar(10) NOT NULL,
  `H_Sewa` varchar(10) NOT NULL,
  `LT` varchar(10) NOT NULL,
  `LB` varchar(10) NOT NULL,
  `KT` varchar(10) NOT NULL,
  `KM` varchar(10) NOT NULL,
  `Lnt` varchar(10) NOT NULL,
  `AC` varchar(10) NOT NULL,
  `Listrik` varchar(10) NOT NULL,
  `Sertifikat` varchar(10) NOT NULL,
  `Form` varchar(10) NOT NULL,
  `Nama_Vendor` varchar(100) NOT NULL,
  `No_Telp` varchar(50) NOT NULL,
  `TTD_Vendor` varchar(10) NOT NULL,
  `Orientasi` varchar(25) NOT NULL,
  `Keterangan` text NOT NULL,
  `Fee` varchar(10) NOT NULL,
  `StatusP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_depok`
--

INSERT INTO `property_depok` (`ID`, `Data`, `Tanggal`, `Wilayah`, `Nama_ME`, `Alamat_Properti`, `Jenis_Properti`, `H_Jual`, `H_Sewa`, `LT`, `LB`, `KT`, `KM`, `Lnt`, `AC`, `Listrik`, `Sertifikat`, `Form`, `Nama_Vendor`, `No_Telp`, `TTD_Vendor`, `Orientasi`, `Keterangan`, `Fee`, `StatusP`) VALUES
(1, 'Depok', '2019-01-01', 'BCI', 'Soegi', 'Puncak Pesanggrahan 2 No 7', 'RMH', '3.500', '-', '271', '344', '4+1', '3+1', '2', '-', '4.400', 'SHM', 'IUM', 'Anita', '0838 7437 4366', 'YES', 'Utara', '-', '2,5', '-'),
(2, 'Depok', '2019-01-04', 'Sawangan', 'Sofya', 'Puri Depok Mas Blok G No 30', 'RMH', '1.200', '-', '90', '140', '3', '2', '2', '-', '2.200', 'SHM', 'IUM', 'Yoyok', '0821 3501 5364', 'YES', 'Timur', '-', '3', '-'),
(3, 'Depok', '2019-01-07', 'Gandul', 'Sofya', 'APT Cinere Resort TW Senggigi Lt 12B No 33', 'APT', '130', '-', '21', '-', '1', '1', '-', '-', '-', 'PPJB', 'IUM', 'Luddy', '081 111 393', 'YES', '-', '-', '-', '-'),
(4, 'Depok', '2019-01-07', 'BCI', 'Ine', 'Puncak Pesanggrahan 2 No 4', 'RMH', '3.000', '-', '340', '244', '4+2', '1+1', '1', '-', '-', 'SHM', 'IUM', 'Tri Julia Hastobroto', '-', 'YES', '-', '-', '2,5', '-'),
(5, 'Depok', '2019-01-08', 'BCI', 'Wiwie', 'Puncak Pesanggrahan 2 No 31', 'RMH', '5.000', '-', '294', '400', '4+2', '3+1', '3', '-', '3.500', 'SHM', 'IUM', 'Agustina Amalia', '0819 2808 1957', 'YES', 'Utara', '-', '2,5', '-');

-- --------------------------------------------------------

--
-- Table structure for table `property_jakbar`
--

CREATE TABLE `property_jakbar` (
  `ID` int(11) NOT NULL,
  `Data` varchar(25) NOT NULL,
  `Tanggal` date NOT NULL,
  `Wilayah` varchar(100) NOT NULL,
  `Nama_ME` varchar(100) NOT NULL,
  `Alamat_Properti` text NOT NULL,
  `Jenis_Properti` varchar(25) NOT NULL,
  `H_Jual` varchar(10) NOT NULL,
  `H_Sewa` varchar(10) NOT NULL,
  `LT` varchar(10) NOT NULL,
  `LB` varchar(10) NOT NULL,
  `KT` varchar(10) NOT NULL,
  `KM` varchar(10) NOT NULL,
  `Lnt` varchar(10) NOT NULL,
  `AC` varchar(10) NOT NULL,
  `Listrik` varchar(10) NOT NULL,
  `Sertifikat` varchar(10) NOT NULL,
  `Form` varchar(10) NOT NULL,
  `Nama_Vendor` varchar(100) NOT NULL,
  `No_Telp` varchar(50) NOT NULL,
  `TTD_Vendor` varchar(10) NOT NULL,
  `Orientasi` varchar(25) NOT NULL,
  `Keterangan` text NOT NULL,
  `Fee` varchar(10) NOT NULL,
  `StatusP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_jakbar`
--

INSERT INTO `property_jakbar` (`ID`, `Data`, `Tanggal`, `Wilayah`, `Nama_ME`, `Alamat_Properti`, `Jenis_Properti`, `H_Jual`, `H_Sewa`, `LT`, `LB`, `KT`, `KM`, `Lnt`, `AC`, `Listrik`, `Sertifikat`, `Form`, `Nama_Vendor`, `No_Telp`, `TTD_Vendor`, `Orientasi`, `Keterangan`, `Fee`, `StatusP`) VALUES
(1, 'JakBar', '2019-07-07', '-', 'Merry', 'Taman Sari 9 No 9', 'RMH', '2.500', '-', '125', '170', '4+1', '2+1', '1,5', '-', '-', '-', 'IUM', 'Suryati', '0818 178 317', 'YES', '-', '-', '2,5', '-'),
(2, 'JakBar', '2019-07-21', 'Puri Kembangan', 'Soegi&Elly', 'Kembangan Abadi 4 Blok A10 No 13 Puri Indah', 'RMH', ' 8.300 ', '-', '235', '260', '5+1', '4', '2', '-', '5.500 ', 'SHM', 'IUM', 'Ny Ratih Helmy', '08161331424 / 087888731311', 'YES', '-', 'Ada Dokumen', '2,5', '-'),
(3, 'JakBar', '2019-02-14', 'Kedoya', 'Shilky&Didot&Saide', 'Metro Park  Kedoya 20 Unit', 'APT', '-', '-', '-', '-', '-', '-', '-', '-', '-', '-', 'IUM', 'Ningsih Haryati', '-', '-', '-', '-', '3', '-'),
(4, 'JakBar', '2020-07-09', 'Meruya', 'Dewi&Maria', 'Apartemen Magna Residence Tipe Mezanine Loft', 'APT', ' 4.350 ', '-', '138,8', '3', '2', '1', '-', '-', '-', '-', 'IUM', 'Ivan Gunawan', '0811 1885 028 (riris)', 'YES', '-', '-', '2,5', '-'),
(5, 'JakBar', '2021-09-08', 'Kalideres', 'Delsy', 'Prepedan Raya No 57', 'TNH', '12 Jt/M', '-', '600', '-', '-', '-', '-', '-', '-', '-', 'IUM', 'Elny Yunita', '0877 8445 1571', 'YES', '-', '-', '3', '-');

-- --------------------------------------------------------

--
-- Table structure for table `property_jakpus`
--

CREATE TABLE `property_jakpus` (
  `ID` int(11) NOT NULL,
  `Data` varchar(25) NOT NULL,
  `Tanggal` date NOT NULL,
  `Wilayah` varchar(100) NOT NULL,
  `Nama_ME` varchar(100) NOT NULL,
  `Alamat_Properti` text NOT NULL,
  `Jenis_Properti` varchar(25) NOT NULL,
  `H_Jual` varchar(10) NOT NULL,
  `H_Sewa` varchar(10) NOT NULL,
  `LT` varchar(10) NOT NULL,
  `LB` varchar(10) NOT NULL,
  `KT` varchar(10) NOT NULL,
  `KM` varchar(10) NOT NULL,
  `Lnt` varchar(10) NOT NULL,
  `AC` varchar(10) NOT NULL,
  `Listrik` varchar(10) NOT NULL,
  `Sertifikat` varchar(10) NOT NULL,
  `Form` varchar(10) NOT NULL,
  `Nama_Vendor` varchar(100) NOT NULL,
  `No_Telp` varchar(50) NOT NULL,
  `TTD_Vendor` varchar(10) NOT NULL,
  `Orientasi` varchar(25) NOT NULL,
  `Keterangan` text NOT NULL,
  `Fee` varchar(10) NOT NULL,
  `StatusP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_jakpus`
--

INSERT INTO `property_jakpus` (`ID`, `Data`, `Tanggal`, `Wilayah`, `Nama_ME`, `Alamat_Properti`, `Jenis_Properti`, `H_Jual`, `H_Sewa`, `LT`, `LB`, `KT`, `KM`, `Lnt`, `AC`, `Listrik`, `Sertifikat`, `Form`, `Nama_Vendor`, `No_Telp`, `TTD_Vendor`, `Orientasi`, `Keterangan`, `Fee`, `StatusP`) VALUES
(1, 'JakPus', '2019-04-16', 'Kebon Sirih', 'Elly&Rika', 'Taman Kebon Sirih 3 No 16', 'OFFICE', ' 80.000 ', '-', '810', '2500', '-', '10', '-', '-', '-', 'HGB', 'IUM', 'Henny', '0811 811 5219', 'YES', 'Selatan', '-', '2', '-'),
(2, 'JakPus', '2019-06-09', 'Batu Ceper', 'Merry', 'Batu Ceper 4 No 1', 'RMH', ' 3.600 ', '-', '133', '125', '2+1', '2', '1,5', '2', '6600', 'SHM', 'IUM', 'Lonardi', '0815 1808 215', 'YES', 'Selatan', '-', '2', '-'),
(3, 'JakPus', '2019-06-21', 'Petojo', 'Wiwie', 'Petojo Sabangan 1/8', 'RMH', ' 7.500 ', '-', '252', '240', '-', '-', '-', '-', '-', 'SHM', 'IUM', 'Sofiati', '0811 100 147', 'YES', '-', '-', '2,5', '-'),
(4, 'JakPus', '2019-07-18', 'Menteng', 'Rika&Elly', 'Surabaya No 35', 'RMH', ' 21.000 ', '-', '235', '520', '4+1', '4+1', '2', '-', '-', 'SHM', 'IUM', 'Tirta Atmaja Widjaja', '0811 840 712', '-', '-', '-', '-', '-'),
(5, 'JakPus', '2019-07-26', 'Pasar Baru', 'Lala&Elly', 'Kelinci 3 No 40 Sawah Besar', 'RUKO', ' 2.400 ', '-', '240', '-', '-', '-', '3', '-', '-', 'SHM', 'IUM', 'Surya Effendy', '0821 5916 6099', '-', '-', '-', '2,5', '-');

-- --------------------------------------------------------

--
-- Table structure for table `property_jaksel`
--

CREATE TABLE `property_jaksel` (
  `ID` int(11) NOT NULL,
  `Data` varchar(25) NOT NULL,
  `Tanggal` date NOT NULL,
  `Wilayah` varchar(100) NOT NULL,
  `Nama_ME` varchar(100) NOT NULL,
  `Alamat_Properti` text NOT NULL,
  `Jenis_Properti` varchar(25) NOT NULL,
  `H_Jual` varchar(10) NOT NULL,
  `H_Sewa` varchar(10) NOT NULL,
  `LT` varchar(10) NOT NULL,
  `LB` varchar(10) NOT NULL,
  `KT` varchar(10) NOT NULL,
  `KM` varchar(10) NOT NULL,
  `Lnt` varchar(10) NOT NULL,
  `AC` varchar(10) NOT NULL,
  `Listrik` varchar(10) NOT NULL,
  `Sertifikat` varchar(10) NOT NULL,
  `Form` varchar(10) NOT NULL,
  `Nama_Vendor` varchar(100) NOT NULL,
  `No_Telp` varchar(50) NOT NULL,
  `TTD_Vendor` varchar(10) NOT NULL,
  `Orientasi` varchar(25) NOT NULL,
  `Keterangan` text NOT NULL,
  `Fee` varchar(10) NOT NULL,
  `StatusP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_jaksel`
--

INSERT INTO `property_jaksel` (`ID`, `Data`, `Tanggal`, `Wilayah`, `Nama_ME`, `Alamat_Properti`, `Jenis_Properti`, `H_Jual`, `H_Sewa`, `LT`, `LB`, `KT`, `KM`, `Lnt`, `AC`, `Listrik`, `Sertifikat`, `Form`, `Nama_Vendor`, `No_Telp`, `TTD_Vendor`, `Orientasi`, `Keterangan`, `Fee`, `StatusP`) VALUES
(1, 'JakSel', '2019-01-02', 'Jagakarsa', 'Leni', 'Meninjo No 105 Ciganjur Jagakarsa', 'RMH', '5,7', '-', '553', '300', '4+1', '3+1', '1', '5', '-', 'SHM', 'IUM', 'Firman', '0811 1352 571', 'YES', '-', 'Ada Dokumen', '-', '-'),
(2, 'JakSel', '2019-01-03', 'Jagakarsa', 'Imelda', 'Kemenyan Rt07/05 No 7A Ciganjur', 'RMH', '4', '-', '207', '350', '3+2', '3+1', '2', '-', '4,4', 'SHM', 'IUM', 'Imelda', '0813 8312 8968', 'YES', '-', '-', '2,5', '-'),
(3, 'JakSel', '2019-01-03', 'Cipete', 'saide&Sofya', 'Jeruk Purut Kav 1A', 'RMH', '26', '-', '1111', '384', '4+2', '3+1', '1', '-', '7', 'SHM', 'IUM', 'Bambang Yama', '0816 9133 76', 'YES', 'Utara', '-', '2,5', '-'),
(4, 'JakSel', '2019-01-03', 'Jagakarsa', 'saide&Sofya', 'Jagakarsa 1 No 94', 'TNH', '16,5', '-', '1390', '-', '-', '-', '-', '-', '-', 'SHM', 'IUM', 'Bambang Yama', '0816 9133 76', 'YES', 'Barat', '-', '2,5', '-'),
(5, 'JakSel', '2019-01-06', 'Lebak Bulus', 'saide&Leni', 'Gunung Balong No 31', 'RMH', '9,5', '-', '618', '500', '4+1', '4+1', '2', '-', '4,4', 'SHM', 'IUM', 'Eddie Norman Arief', '0878 8965 1945', 'YES', '-', '-', '2,5', '-');

-- --------------------------------------------------------

--
-- Table structure for table `property_jaktim`
--

CREATE TABLE `property_jaktim` (
  `ID` int(11) NOT NULL,
  `Data` varchar(25) NOT NULL,
  `Tanggal` date NOT NULL,
  `Wilayah` varchar(100) NOT NULL,
  `Nama_ME` varchar(100) NOT NULL,
  `Alamat_Properti` text NOT NULL,
  `Jenis_Properti` varchar(25) NOT NULL,
  `H_Jual` varchar(10) NOT NULL,
  `H_Sewa` varchar(10) NOT NULL,
  `LT` varchar(10) NOT NULL,
  `LB` varchar(10) NOT NULL,
  `KT` varchar(10) NOT NULL,
  `KM` varchar(10) NOT NULL,
  `Lnt` varchar(10) NOT NULL,
  `AC` varchar(10) NOT NULL,
  `Listrik` varchar(10) NOT NULL,
  `Sertifikat` varchar(10) NOT NULL,
  `Form` varchar(10) NOT NULL,
  `Nama_Vendor` varchar(100) NOT NULL,
  `No_Telp` varchar(50) NOT NULL,
  `TTD_Vendor` varchar(10) NOT NULL,
  `Orientasi` varchar(25) NOT NULL,
  `Keterangan` text NOT NULL,
  `Fee` varchar(10) NOT NULL,
  `StatusP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_jaktim`
--

INSERT INTO `property_jaktim` (`ID`, `Data`, `Tanggal`, `Wilayah`, `Nama_ME`, `Alamat_Properti`, `Jenis_Properti`, `H_Jual`, `H_Sewa`, `LT`, `LB`, `KT`, `KM`, `Lnt`, `AC`, `Listrik`, `Sertifikat`, `Form`, `Nama_Vendor`, `No_Telp`, `TTD_Vendor`, `Orientasi`, `Keterangan`, `Fee`, `StatusP`) VALUES
(2, 'JakTim', '2019-01-12', 'Bekasi', 'Ika', 'Cluster Widelia Blok G 01/10 Citra Indah City', 'RMH', '-', '-', '200', '72', '2', '1', '1', '-', '1.300', '-', 'IUM', 'Soneta Asmara', '0816 1173 763', 'YES', 'Barat', '-', '3', '-'),
(3, 'JakTim', '2019-02-08', 'Jatinegara', 'Windy&Devy', 'Taman Cipinang No 29 Cipinang Muara', 'TNH', ' 8,5 Jt/M ', '-', '380', '70', '-', '-', '-', '-', '-', '-', 'IUM', 'Teguh Imam Setioso', '0813 1585 3884', 'YES', '-', '-', '2,5', '-'),
(4, 'JakTim', '2019-03-02', 'Jati Asih', 'Dewi&Saide', 'Komp Pemda Jati Asih Jl Yudistira Jati Asih Bekasi', 'RMH', ' 2.500 ', '-', '152', '282', '3+1', '2+1', '2', '-', '3300', '-', 'IUM', 'Dewi Candrawati', '0811 828 1418', 'YES', '-', '-', '3', '-'),
(5, 'JakTim', '2019-05-15', 'Pondok Gede', 'Merry&Rika', 'Sigma Raya Jati Makmur No 55 Kav 3 No 1', 'RMH', ' 1.350 ', '-', '102', '95', '3+1', '2+1', '2', '-', '2200', '-', 'IUM', 'Agoeng Adiwibowo', '0813 8119 9555', 'YES', '-', '-', '3', '-'),
(6, 'JakTim', '2019-05-15', 'Pondok Gede', 'Merry&Rika', 'Sigma Raya Jati Makmur No 55 Kav 3 No 3', 'RMH', '1.100', '-', '102', '95', '3+1', '2+1', '2', '-', '2200', '-', 'IUM', 'Agoeng Adiwibowo', '0813 8119 9555', 'YES', '-', '-', '3', '-');

-- --------------------------------------------------------

--
-- Table structure for table `property_jakut`
--

CREATE TABLE `property_jakut` (
  `ID` int(11) NOT NULL,
  `Data` varchar(25) NOT NULL,
  `Tanggal` date NOT NULL,
  `Wilayah` varchar(100) NOT NULL,
  `Nama_ME` varchar(100) NOT NULL,
  `Alamat_Properti` text NOT NULL,
  `Jenis_Properti` varchar(25) NOT NULL,
  `H_Jual` varchar(10) NOT NULL,
  `H_Sewa` varchar(10) NOT NULL,
  `LT` varchar(10) NOT NULL,
  `LB` varchar(10) NOT NULL,
  `KT` varchar(10) NOT NULL,
  `KM` varchar(10) NOT NULL,
  `Lnt` varchar(10) NOT NULL,
  `AC` varchar(10) NOT NULL,
  `Listrik` varchar(10) NOT NULL,
  `Sertifikat` varchar(10) NOT NULL,
  `Form` varchar(10) NOT NULL,
  `Nama_Vendor` varchar(100) NOT NULL,
  `No_Telp` varchar(50) NOT NULL,
  `TTD_Vendor` varchar(10) NOT NULL,
  `Orientasi` varchar(25) NOT NULL,
  `Keterangan` text NOT NULL,
  `Fee` varchar(10) NOT NULL,
  `StatusP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_jakut`
--

INSERT INTO `property_jakut` (`ID`, `Data`, `Tanggal`, `Wilayah`, `Nama_ME`, `Alamat_Properti`, `Jenis_Properti`, `H_Jual`, `H_Sewa`, `LT`, `LB`, `KT`, `KM`, `Lnt`, `AC`, `Listrik`, `Sertifikat`, `Form`, `Nama_Vendor`, `No_Telp`, `TTD_Vendor`, `Orientasi`, `Keterangan`, `Fee`, `StatusP`) VALUES
(1, 'JakUt', '2019-04-16', 'PIK', 'Elly&Rika', 'Walet Permai 3 No 2', 'RMH', '-', '10.000', '311', '600', '3+2', '3+1', '3', '-', '-', '-', 'IUM', 'Henny', '0811 81152 19', 'YES', '-', '-', '2', '-'),
(2, 'JakUt', '2019-04-08', 'Senen', 'Giena', 'Keramat Lontar Buntu J138', 'KOST', '-', '25', '774', '2000', '106', '51', '4', '-', '-', '-', 'IUM', 'Steve Nicolas', '0878 7878 2560', 'YES', '-', '-', '3', '-'),
(3, 'JakUt', '2020-09-01', 'Ancol', 'Leni&Lala&Ine', 'Coastavila beach resort Ancol EA8', 'RMH', '-', '5.5', '160', '400', '5', '6', '4', '-', '-', '-', 'IUM', 'Fara', '0813 9836 3353', 'YES', '-', '-', '3', '-'),
(4, 'JakUt', '2021-12-27', 'Cempaka Mas', 'Alldo', 'Jl. Raya Sunter Kemayoran RT 08/09 No. 32', 'RMH', '4.7', '-', '185', '200', '4', '3', '1', '-', '1.2', 'SHM', 'PAP', 'Eti Nurbaiti (Anak)', '0878 8606 0523', 'YES', '-', '-', '3', '-'),
(5, 'JakUt', '2022-07-11', 'Sunter', 'Mercy', 'Jl. Paradise XXD13 RT. 014/012', 'RMH', '4000', '-', '120', '160', '3+1', '3+1', '2', '-', '2.200', 'SHM', 'IUM', 'Ika Lehman', '0812 9794 8347', 'YES', '-', '-', '3', '-');

-- --------------------------------------------------------

--
-- Table structure for table `property_tangsel`
--

CREATE TABLE `property_tangsel` (
  `ID` int(11) NOT NULL,
  `Data` varchar(25) NOT NULL,
  `Tanggal` date NOT NULL,
  `Wilayah` varchar(100) NOT NULL,
  `Nama_ME` varchar(100) NOT NULL,
  `Alamat_Properti` text NOT NULL,
  `Jenis_Properti` varchar(25) NOT NULL,
  `H_Jual` varchar(10) NOT NULL,
  `H_Sewa` varchar(10) NOT NULL,
  `LT` varchar(10) NOT NULL,
  `LB` varchar(10) NOT NULL,
  `KT` varchar(10) NOT NULL,
  `KM` varchar(10) NOT NULL,
  `Lnt` varchar(10) NOT NULL,
  `AC` varchar(10) NOT NULL,
  `Listrik` varchar(10) NOT NULL,
  `Sertifikat` varchar(10) NOT NULL,
  `Form` varchar(10) NOT NULL,
  `Nama_Vendor` varchar(100) NOT NULL,
  `No_Telp` varchar(50) NOT NULL,
  `TTD_Vendor` varchar(10) NOT NULL,
  `Orientasi` varchar(25) NOT NULL,
  `Keterangan` text NOT NULL,
  `Fee` varchar(10) NOT NULL,
  `StatusP` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `property_tangsel`
--

INSERT INTO `property_tangsel` (`ID`, `Data`, `Tanggal`, `Wilayah`, `Nama_ME`, `Alamat_Properti`, `Jenis_Properti`, `H_Jual`, `H_Sewa`, `LT`, `LB`, `KT`, `KM`, `Lnt`, `AC`, `Listrik`, `Sertifikat`, `Form`, `Nama_Vendor`, `No_Telp`, `TTD_Vendor`, `Orientasi`, `Keterangan`, `Fee`, `StatusP`) VALUES
(1, 'TangSel', '2019-01-03', 'Cirendeu', 'Windy&Saide', 'Kirai RT 05/05', 'RMH', '1,2', '-', '135', '80', '2', '1', '', '-', '-', 'SHM', 'IUM', 'Fitriani', '0857 7153 4050', 'YES', '-', '-', '2,5', '-'),
(2, 'TangSel', '2019-01-04', 'Ciputat', 'Maria&Wati', 'Jl H Muri Salim Pisangan Ciputat', 'RMH', '5', '-', '600', '400', '5+3', '7+1', '2', '-', '-', 'SHM', 'IUM', 'Dico Adhitya', '0812 8743 0479', 'YES', '-', '-', '3', '-'),
(3, 'TangSel', '2019-01-05', 'Pamulang', 'Dewi&Didot', 'Bukit Pamulang Indah Blok B20/06', 'RMH', '1.3', '-', '302', '200', '7', '3', '1', '2', '2.2', 'SHM', 'IUM', 'Frans Wijaya', '0857 0123 4506', 'YES', 'Hook', '-', '2,5', '-'),
(4, 'TangSel', '2019-01-05', 'Pamulang', 'Windy', 'Green Woods Residence No A7', 'RMH', '1.1', '-', '158', '100', '3', '2', '2', '-', '2.2', 'SHM', 'IUM', 'John Erick', '0812 9463 9322', 'YES', '-', '-', '3', '-'),
(5, 'TangSel', '2019-01-05', 'Bali View', 'Devy&Maria&Wati', 'Denpasar Raya D2 No 10', 'RMH', '1.9', '-', '111', '140', '3+1', '2', '2', '-', '2.2', 'SHM', 'IUM', 'Ana Sutanto', '0811 9223 999', 'YES', '-', '-', '2,5', '-');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`login_id`);

--
-- Indexes for table `admin_akses`
--
ALTER TABLE `admin_akses`
  ADD KEY `akses_id` (`akses_id`),
  ADD KEY `login_id` (`login_id`);

--
-- Indexes for table `master_akses`
--
ALTER TABLE `master_akses`
  ADD PRIMARY KEY (`akses_id`);

--
-- Indexes for table `property_daerah`
--
ALTER TABLE `property_daerah`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `property_depok`
--
ALTER TABLE `property_depok`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `property_jakbar`
--
ALTER TABLE `property_jakbar`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `property_jakpus`
--
ALTER TABLE `property_jakpus`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `property_jaksel`
--
ALTER TABLE `property_jaksel`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `property_jaktim`
--
ALTER TABLE `property_jaktim`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `property_jakut`
--
ALTER TABLE `property_jakut`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `property_tangsel`
--
ALTER TABLE `property_tangsel`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `login_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `property_daerah`
--
ALTER TABLE `property_daerah`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `property_depok`
--
ALTER TABLE `property_depok`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `property_jakbar`
--
ALTER TABLE `property_jakbar`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `property_jakpus`
--
ALTER TABLE `property_jakpus`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `property_jaksel`
--
ALTER TABLE `property_jaksel`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `property_jaktim`
--
ALTER TABLE `property_jaktim`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `property_jakut`
--
ALTER TABLE `property_jakut`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `property_tangsel`
--
ALTER TABLE `property_tangsel`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admin_akses`
--
ALTER TABLE `admin_akses`
  ADD CONSTRAINT `admin_akses_ibfk_1` FOREIGN KEY (`akses_id`) REFERENCES `master_akses` (`akses_id`),
  ADD CONSTRAINT `admin_akses_ibfk_2` FOREIGN KEY (`login_id`) REFERENCES `admin` (`login_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
