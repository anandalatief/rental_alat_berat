-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 10, 2025 at 08:06 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rental_alat_berat`
--

-- --------------------------------------------------------

--
-- Table structure for table `alat_berat`
--

CREATE TABLE `alat_berat` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `alat_berat`
--

INSERT INTO `alat_berat` (`id`, `nama`, `gambar`, `deskripsi`, `harga`) VALUES
(1, 'Excavator', 'gambar/Excavator.jpg', 'Efisien untuk penggalian, penghancuran, dan pemindahan material berat di proyek besar.', 'Rp 3.500.000/hari'),
(2, 'Bulldozer', 'gambar/Bulldozer.jpg', 'Tangguh untuk meratakan lahan dan menangani material dengan optimal.', 'Rp 5.000.000/hari'),
(3, 'Dump Truck', 'gambar/Dump_Truck.jpg', 'Solusi terbaik untuk transportasi material dalam jumlah besar.', 'Rp 4.000.000/hari'),
(4, 'Articulated Dump Truck', 'gambar/Articulated_Dump_Truck.jpg', 'Handal di medan berat dengan kapasitas angkut besar.', 'Rp 4.500.000/hari'),
(5, 'Motor Grader', 'gambar/Motor_Grader.jpg', 'Presisi tinggi untuk meratakan jalan dan persiapan paving.', 'Rp 6.000.000/hari'),
(6, 'Wheel Loader', 'gambar/Wheel_Loader.jpg', 'Cepat dan efisien untuk memindahkan material ke truk pengangkut.', 'Rp 5.500.000/hari'),
(7, 'Crawler Loader', 'gambar/Crawler_Loader.jpg', 'Kombinasi loader dan crawler untuk pekerjaan di medan berat.', 'Rp 4.500.000/hari'),
(8, 'Scraper', 'gambar/Scraper.jpg', 'Menggali, mengangkut, dan meratakan material dalam satu langkah.', 'Rp 6.500.000/hari'),
(9, 'Tower Crane', 'gambar/Tower_Crane.jpg', 'Pilihan utama untuk pengangkatan material pada proyek bertingkat.', 'Rp 10.000.000/hari'),
(10, 'Crawler Crane', 'gambar/Crawler_Crane.jpg', 'Stabil di segala medan untuk mengangkat beban berat.', 'Rp 11.000.000/hari'),
(11, 'Concrete Mixer Truck', 'gambar/Concrete_Mixer_Truck.jpg', 'Menghadirkan beton segar langsung ke lokasi proyek.', 'Rp 4.500.000/hari'),
(12, 'Concrete Pump Truck', 'gambar/Concrete_Pump_Truck.jpg', 'Efisien menuangkan beton ke area sulit dijangkau.', 'Rp 8.000.000/hari'),
(13, 'Asphalt Paver', 'gambar/Asphalt_Paver.jpg', 'Membuat jalan aspal berkualitas tinggi dengan hasil optimal.', 'Rp 7.000.000/hari'),
(14, 'Road Reclaimer', 'gambar/Road_Reclaimer.jpg', 'Mengembalikan kualitas jalan dengan metode modern.', 'Rp 8.500.000/hari'),
(15, 'Pile Driver', 'gambar/Pile_Driver.jpg', 'Penting untuk memasang pondasi kokoh pada proyek besar.', 'Rp 12.000.000/hari'),
(16, 'Drilling Rig', 'gambar/Drilling_Rig.jpg', 'Handal untuk pengeboran fondasi atau eksplorasi.', 'Rp 13.000.000/hari'),
(17, 'Forklift', 'gambar/Forklift.jpg', 'Efisien untuk memindahkan beban berat dengan aman.', 'Rp 3.500.000/hari'),
(18, 'Traktor Roda Empat Besar', 'gambar/Traktor.jpg', 'Traktor kuat untuk pekerjaan pertanian di medan berat.', 'Rp 1.500.000/hari'),
(19, 'Harvester', 'gambar/Harvester.jpg', 'Mesin pemanen cepat untuk berbagai jenis tanaman.', 'Rp 2.000.000/hari'),
(20, 'Forwarder', 'gambar/Forwarder.jpg', 'Pengangkut hasil hutan dengan kapasitas besar.', 'Rp 2.500.000/hari'),
(21, 'Water Tanker', 'gambar/Water_Tanker.jpg', 'Kendaraan pengangkut air untuk berbagai keperluan.', 'Rp 1.200.000/hari'),
(22, 'Roller/Compactor', 'gambar/Roller_Compactor.jpg', 'Alat untuk meratakan atau memadatkan permukaan tanah.', 'Rp 1.800.000/hari');

-- --------------------------------------------------------

--
-- Table structure for table `layanan_keluhan`
--

CREATE TABLE `layanan_keluhan` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `no_tlp` char(15) NOT NULL,
  `pesan` varchar(600) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `layanan_keluhan`
--

INSERT INTO `layanan_keluhan` (`id_user`, `nama_lengkap`, `email`, `no_tlp`, `pesan`) VALUES
(1, 'Ananda Latief', 'anandalatief@gmail.com', '086765633444', 'Pekerjaan terlalu cepat selesainya'),
(3, 'user', 'user@gmail.com', '086765633444', 'mesinnya bagus');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alat_berat` varchar(50) NOT NULL,
  `durasi` int(11) NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `lokasi` text NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `harga` decimal(10,0) NOT NULL,
  `total_harga` decimal(50,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `nama`, `alat_berat`, `durasi`, `tanggal_mulai`, `lokasi`, `telepon`, `catatan`, `created_at`, `harga`, `total_harga`) VALUES
(1, 'nanda', 'Excavator', 2, '2025-01-20', 'Jalan Arifin Ahmad No. 15, Pekanbaru, Riau', '085633452132', 'Robohkan Rumah', '2025-01-10 18:57:52', 3500000, 7000000),
(2, 'nanda', 'Crawler Crane', 5, '2025-01-29', 'Jalan Hangtuah Ujung No. 4, Pekanbaru, Riau', '086674458666', 'bangun gedung', '2025-01-10 18:59:17', 11000000, 55000000),
(3, 'user', 'Harvester', 1, '2025-02-01', 'Jalan Parit Indah No. 8, Pekanbaru, Riau', '0855576733354', 'kebun sawit', '2025-01-10 19:03:14', 2000000, 2000000);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama_user` varchar(255) NOT NULL,
  `username` char(30) NOT NULL,
  `password` char(20) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama_user`, `username`, `password`, `email`) VALUES
(1, 'Ananda Latief', 'nanda', 'nanda1', 'anandalatief@gmail.com'),
(2, 'user', 'user', '12345', 'user@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alat_berat`
--
ALTER TABLE `alat_berat`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `layanan_keluhan`
--
ALTER TABLE `layanan_keluhan`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alat_berat`
--
ALTER TABLE `alat_berat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `layanan_keluhan`
--
ALTER TABLE `layanan_keluhan`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
