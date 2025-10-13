-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 13, 2025 at 03:20 AM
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
-- Database: `kasir_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `detailpenjualan`
--

CREATE TABLE `detailpenjualan` (
  `DetailID` int(11) NOT NULL,
  `PenjualanID` int(11) DEFAULT NULL,
  `ProdukID` int(11) DEFAULT NULL,
  `JumlahProduk` int(11) DEFAULT NULL,
  `Subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `detailpenjualan`
--

INSERT INTO `detailpenjualan` (`DetailID`, `PenjualanID`, `ProdukID`, `JumlahProduk`, `Subtotal`) VALUES
(3, 21, 13, 10, 40000.00),
(4, 22, 13, 1, 4000.00),
(5, 22, 14, 1, 5000.00),
(6, 22, 15, 1, 100000.00),
(7, 23, 14, 1, 5000.00),
(8, 24, 13, 3, 12000.00),
(9, 25, 14, 5, 25000.00);

-- --------------------------------------------------------

--
-- Table structure for table `log_produk`
--

CREATE TABLE `log_produk` (
  `LogID` int(11) NOT NULL,
  `ProdukID` int(11) DEFAULT NULL,
  `NamaProduk` varchar(255) DEFAULT NULL,
  `Aksi` enum('Tambah','Update','Hapus') DEFAULT NULL,
  `Waktu` timestamp NOT NULL DEFAULT current_timestamp(),
  `User` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `log_produk`
--

INSERT INTO `log_produk` (`LogID`, `ProdukID`, `NamaProduk`, `Aksi`, `Waktu`, `User`) VALUES
(29, 12, 'Aqua Botol 600ml', 'Hapus', '2025-09-18 11:11:28', 'admin'),
(30, 13, 'Aqua Botol 600ml', 'Tambah', '2025-09-18 11:11:35', 'admin'),
(31, 14, 'BubbleGum', 'Tambah', '2025-09-18 11:47:40', 'petugas'),
(32, 15, 'susu', 'Tambah', '2025-09-29 05:54:59', 'admin'),
(33, 13, 'Aqua Botol', '', '2025-10-08 06:18:48', 'admin'),
(34, 13, 'Aqua Botol', 'Hapus', '2025-10-08 06:26:47', 'admin'),
(35, 14, 'BubbleGum', 'Hapus', '2025-10-08 06:26:53', 'admin'),
(36, 15, 'susu', 'Hapus', '2025-10-08 06:29:06', 'admin'),
(37, 16, 'Aqua Botol 600ml', 'Tambah', '2025-10-08 06:29:19', 'admin'),
(38, 16, 'Aqua Botol 600ml', 'Hapus', '2025-10-08 06:37:38', 'admin'),
(39, 17, 'BubbleGum', 'Tambah', '2025-10-08 06:40:15', 'admin'),
(40, 17, 'BubbleGum', 'Hapus', '2025-10-08 06:40:35', 'admin'),
(41, 18, 'Aqua Botol 600ml', 'Tambah', '2025-10-09 09:58:51', 'admin'),
(42, 18, 'Aqua Botol 600ml', 'Hapus', '2025-10-09 09:58:56', 'admin'),
(43, 19, 'Aqua Botol 600ml', 'Tambah', '2025-10-09 09:59:02', 'admin'),
(44, 5, '', 'Hapus', '2025-10-09 10:09:25', 'admin'),
(45, 19, 'Aqua Botol 600ml', 'Hapus', '2025-10-09 10:35:05', 'petugas'),
(46, 5, '', 'Hapus', '2025-10-09 10:38:42', 'petugas'),
(47, 5, '', 'Hapus', '2025-10-09 10:38:54', 'petugas'),
(48, 5, '', 'Hapus', '2025-10-09 10:39:19', 'admin'),
(49, 5, '', 'Hapus', '2025-10-09 10:50:06', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `PelangganID` int(11) NOT NULL,
  `NamaPelanggan` varchar(255) NOT NULL,
  `Alamat` text DEFAULT NULL,
  `NomorTelepon` varchar(15) DEFAULT NULL,
  `Status` enum('Aktif','Nonaktif') DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`PelangganID`, `NamaPelanggan`, `Alamat`, `NomorTelepon`, `Status`) VALUES
(4, 'Fauzan', 'Depok', '0895383114323', 'Nonaktif'),
(5, 'Budi', 'Jl. Merdeka No. 2', '1208871533', 'Nonaktif'),
(6, 'ayu', 'cilodong', '081286190922', 'Aktif');

-- --------------------------------------------------------

--
-- Table structure for table `penjualan`
--

CREATE TABLE `penjualan` (
  `PenjualanID` int(11) NOT NULL,
  `TanggalPenjualan` date NOT NULL,
  `TotalHarga` decimal(10,2) NOT NULL DEFAULT 0.00,
  `PelangganID` int(11) DEFAULT NULL,
  `UserID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `penjualan`
--

INSERT INTO `penjualan` (`PenjualanID`, `TanggalPenjualan`, `TotalHarga`, `PelangganID`, `UserID`) VALUES
(21, '2025-09-18', 40000.00, 4, NULL),
(22, '2025-09-29', 109000.00, 6, NULL),
(23, '2025-09-29', 5000.00, 4, NULL),
(24, '2025-10-01', 12000.00, 5, NULL),
(25, '2025-10-01', 25000.00, 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `ProdukID` int(11) NOT NULL,
  `NamaProduk` varchar(255) NOT NULL,
  `Harga` decimal(10,2) NOT NULL,
  `Stok` int(11) NOT NULL,
  `Status` enum('Aktif','Nonaktif') DEFAULT 'Aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`ProdukID`, `NamaProduk`, `Harga`, `Stok`, `Status`) VALUES
(13, 'Aqua Botol', 4000.00, 5, 'Nonaktif'),
(14, 'BubbleGum', 5000.00, 13, 'Nonaktif'),
(15, 'susu', 100000.00, 9, 'Nonaktif'),
(16, 'Aqua Botol 600ml', 2500.00, 19, 'Nonaktif'),
(17, 'BubbleGum', 5000.00, 10, 'Nonaktif'),
(18, 'Aqua Botol 600ml', 5000.00, 12, 'Nonaktif'),
(19, 'Aqua Botol 600ml', 5000.00, 12, 'Nonaktif');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','petugas') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin'),
(2, 'petugas', 'afb91ef692fd08c445e8cb1bab2ccf9c', 'petugas');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `detailpenjualan`
--
ALTER TABLE `detailpenjualan`
  ADD PRIMARY KEY (`DetailID`),
  ADD KEY `PenjualanID` (`PenjualanID`),
  ADD KEY `ProdukID` (`ProdukID`);

--
-- Indexes for table `log_produk`
--
ALTER TABLE `log_produk`
  ADD PRIMARY KEY (`LogID`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`PelangganID`);

--
-- Indexes for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`PenjualanID`),
  ADD KEY `PelangganID` (`PelangganID`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`ProdukID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `detailpenjualan`
--
ALTER TABLE `detailpenjualan`
  MODIFY `DetailID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `log_produk`
--
ALTER TABLE `log_produk`
  MODIFY `LogID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `PelangganID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `PenjualanID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `ProdukID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `detailpenjualan`
--
ALTER TABLE `detailpenjualan`
  ADD CONSTRAINT `detailpenjualan_ibfk_1` FOREIGN KEY (`PenjualanID`) REFERENCES `penjualan` (`PenjualanID`) ON DELETE CASCADE,
  ADD CONSTRAINT `detailpenjualan_ibfk_2` FOREIGN KEY (`ProdukID`) REFERENCES `produk` (`ProdukID`);

--
-- Constraints for table `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`PelangganID`) REFERENCES `pelanggan` (`PelangganID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
