-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 18, 2025 at 03:24 AM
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
-- Database: `bersinggah`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang`
--

CREATE TABLE `barang` (
  `idBarang` int(11) NOT NULL,
  `namaBarang` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `kategori` enum('Makanan','Minuman','Snack','') NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `gambar` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang`
--

INSERT INTO `barang` (`idBarang`, `namaBarang`, `harga`, `kategori`, `deskripsi`, `gambar`) VALUES
(1, 'Nasi Goreng', 20000, 'Makanan', 'Nasi Goreng dengan suiran ayam dan telur ceplok', '1755438085_9adb7da1b03f6cdb056e.png'),
(3, 'Teh', 5000, 'Minuman', 'Es Teh Manis / Es Teh Tawar', '1755423089_8b2bfbbde6d3af1f1651.png'),
(8, 'Cilok', 2000, 'Snack', 'Aci dicolok', '1755438507_2e155338a0f45e201995.png'),
(9, 'Roti Bakar', 12000, 'Snack', 'Roti Bakar arang', 'Roti_Bakar.png'),
(10, 'Es Jeruk', 5000, 'Minuman', 'Es Jeruk Peras', 'Es_Jeruk.png'),
(11, 'Mendoan', 7000, 'Snack', 'Tempe mendoan (5 pcs)', 'Mendoan.png'),
(12, 'Mix Platter', 20000, 'Snack', 'Mix Platter (Sosis, Otak - otak, Kentang goreng)', 'Mix_Platter.png'),
(13, 'Kentang Goreng', 14000, 'Snack', 'Kentang goreng bertabur bumbu rasa keju', 'Kentang_Goreng.png'),
(14, 'Rice Bowl Barbeque', 22000, 'Makanan', 'Nasi Ayam Katsu + Saus Barbeque', 'Rice_Bowl_Barbeque.png'),
(15, 'Rice Bowl Teriyaki', 22000, 'Makanan', 'Nasi Ayam Katsu + Saus Teriyaki', 'Rice_Bowl_Teriyaki.png'),
(16, 'Matcha Latte', 15000, 'Minuman', 'Matcha khas jepang yang diimpor dari Okinawa', 'Matcha_Latte.png'),
(17, 'Caramel Machiato', 24000, 'Minuman', 'Caramel Machiato khas Italia', 'Caramel_Machiato.png');

-- --------------------------------------------------------

--
-- Table structure for table `detailpesanan`
--

CREATE TABLE `detailpesanan` (
  `idDetailPesanan` int(11) NOT NULL,
  `idPesanan` int(11) NOT NULL,
  `idBarang` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` int(11) NOT NULL,
  `subTotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `idKeranjang` int(11) NOT NULL,
  `idBarang` int(11) NOT NULL,
  `qty` int(11) NOT NULL,
  `waktuPemesanan` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `waktuUpdate` timestamp NOT NULL DEFAULT current_timestamp(),
  `idSession` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `idPengguna` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `wa` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Kasir','Dapur','Pelanggan','') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`idPengguna`, `nama`, `wa`, `email`, `password`, `role`) VALUES
(7, 'br', '123123', 'bahruddinrifqi4@gmail.com', '$2y$10$M1n0GchAnTCXphzGHdNjmeibpUw8IBfG/ImgsmjwqfwZk.AjTe2UW', 'Kasir');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `idPesanan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Pending','Proses','Selesai','Batal') NOT NULL,
  `total` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`idBarang`);

--
-- Indexes for table `detailpesanan`
--
ALTER TABLE `detailpesanan`
  ADD PRIMARY KEY (`idDetailPesanan`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`idKeranjang`),
  ADD KEY `fk1` (`idBarang`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`idPengguna`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`idPesanan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang`
--
ALTER TABLE `barang`
  MODIFY `idBarang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `detailpesanan`
--
ALTER TABLE `detailpesanan`
  MODIFY `idDetailPesanan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `idKeranjang` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `idPengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `idPesanan` int(11) NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `fk1` FOREIGN KEY (`idBarang`) REFERENCES `barang` (`idBarang`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
