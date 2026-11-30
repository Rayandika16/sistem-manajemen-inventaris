-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 23 Nov 2026 pada 17.40
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_hac`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barangkeluar`
--

CREATE TABLE `barangkeluar` (
  `id_keluar` int(11) NOT NULL,
  `kode_keluar` varchar(100) NOT NULL,
  `id_barang` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_keluar` date NOT NULL DEFAULT current_timestamp(),
  `id_user` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('pending','diterima','ditolak') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barangkeluar`
--

INSERT INTO `barangkeluar` (`id_keluar`, `kode_keluar`, `id_barang`, `jumlah`, `tanggal_keluar`, `id_user`, `keterangan`, `status`) VALUES
(94, 'TRK-20250525-001', 97, 20, '2025-05-25', NULL, '', 'diterima');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barangmasuk`
--

CREATE TABLE `barangmasuk` (
  `id_masuk` int(11) NOT NULL,
  `kode_masuk` varchar(100) NOT NULL,
  `id_barang` int(11) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal_masuk` date NOT NULL DEFAULT current_timestamp(),
  `id_supplier` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('pending','diterima','ditolak') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barangmasuk`
--

INSERT INTO `barangmasuk` (`id_masuk`, `kode_masuk`, `id_barang`, `jumlah`, `tanggal_masuk`, `id_supplier`, `keterangan`, `status`) VALUES
(272, 'TRM-20250525-001', 97, 20, '2025-05-25', 3, '', 'diterima'),
(273, 'TRM-20250525-001', 99, 20, '2025-05-25', 3, '', 'diterima'),
(274, 'TRM-20250525-002', 97, 20, '2025-05-26', 3, '', 'diterima'),
(275, 'TRM-20250525-003', 97, 50, '2025-05-25', 3, '', 'diterima'),
(276, 'TRM-20250525-004', 119, 2, '2025-05-27', 3, '', 'pending');

-- --------------------------------------------------------

--
-- Struktur dari tabel `databarang`
--

CREATE TABLE `databarang` (
  `id_barang` int(11) NOT NULL,
  `nama_barang` varchar(255) NOT NULL,
  `id_jenis` int(11) DEFAULT NULL,
  `id_satuan` int(11) DEFAULT NULL,
  `stok` int(11) NOT NULL,
  `tanggal_ditambahkan` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_supplier` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `databarang`
--

INSERT INTO `databarang` (`id_barang`, `nama_barang`, `id_jenis`, `id_satuan`, `stok`, `tanggal_ditambahkan`, `id_supplier`) VALUES
(97, 'Alkohol', 15, 163, 70, '2025-05-15 12:35:34', 3),
(98, 'RWH', 15, 163, 0, '2025-05-15 12:36:30', 4),
(99, 'Spargum', 15, 163, 20, '2025-05-15 12:58:41', 3),
(100, 'Plat Cleanser', 15, 163, 0, '2025-05-15 13:00:53', 3),
(101, 'Spray Powder', 15, 163, 0, '2025-05-15 13:01:52', 4),
(102, 'ABC', 15, 163, 0, '2025-05-15 13:02:10', 4),
(103, 'Spontek', 15, 163, 0, '2025-05-15 13:02:19', 4),
(104, 'Tinta Yellow', 15, 163, 0, '2025-05-15 13:03:41', 4),
(105, 'Tinta Magenta', 15, 163, 0, '2025-05-15 13:06:55', 3),
(106, 'Tinta Black', 15, 163, 0, '2025-05-15 13:07:19', 3),
(107, 'Tinta Cyan', 15, 163, 0, '2025-05-15 13:07:28', 4),
(108, 'TC 700 White', 15, 163, 0, '2025-05-15 13:07:45', 3),
(110, 'TC 3005 Reflek Blue', 15, 163, 0, '2025-05-15 13:08:30', 3),
(111, 'TC 6409 Silver', 15, 163, 0, '2025-05-15 13:08:43', 4),
(112, 'Vanish', 15, 163, 0, '2025-05-15 13:08:56', 3),
(113, 'Blanket', 15, 163, 0, '2025-05-15 13:09:07', 3),
(114, 'Founten', 15, 163, 0, '2025-05-15 13:09:18', 3),
(115, 'Developer', 14, 163, 0, '2025-05-15 13:10:12', 3),
(116, 'Plat 52', 14, 163, 0, '2025-05-15 13:10:29', 3),
(117, 'Plat 74', 14, 163, 0, '2025-05-15 13:10:38', 4),
(118, 'Plat GTO', 14, 163, 0, '2025-05-15 13:10:56', 4),
(119, 'Plat Gestener', 14, 163, 0, '2025-05-15 13:11:11', 3),
(120, 'Plat MO', 14, 163, 0, '2025-05-15 13:11:20', 3),
(121, 'Plat  Toko', 14, 163, 0, '2025-05-15 13:11:37', 3),
(122, 'Plat 66', 14, 163, 0, '2025-05-15 13:11:54', 3),
(123, 'Gum', 14, 163, 0, '2025-05-15 13:12:06', 4);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenisbarang`
--

CREATE TABLE `jenisbarang` (
  `id_jenis` int(11) NOT NULL,
  `nama_jenis` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `jenisbarang`
--

INSERT INTO `jenisbarang` (`id_jenis`, `nama_jenis`, `deskripsi`) VALUES
(14, 'CTP', NULL),
(15, 'CETAK', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `satuan`
--

CREATE TABLE `satuan` (
  `id_satuan` int(11) NOT NULL,
  `satuan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `satuan`
--

INSERT INTO `satuan` (`id_satuan`, `satuan`) VALUES
(163, 'PCS');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int(11) NOT NULL,
  `nama_supplier` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tanggal_dibuat` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `alamat`, `telepon`, `email`, `tanggal_dibuat`) VALUES
(3, 'PT. Artha Gemilang', 'd', '08810246666686757', 'rayandika10@gmail.com', '2025-05-01 20:20:59'),
(4, 'PT. Ngalor Ngidul', 'JL. Rawa Simprug 9 No.33', '0881024686757', 'wkwkk@gmail.com', '2025-05-24 06:13:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','head','owner') NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `role`, `nama_lengkap`) VALUES
(27, 'rayandika', '$2y$10$sAz/LUkIpRJbvd8ucRbvVOz3WmHuV7F9iGHE5DRUwIjKiNSwipePe', 'admin', 'WILI'),
(38, 'owner', '$2y$10$Na0agS3ftrGstpQISC2aku7Dgzv/y088cV2.9qmQOxjJKaQb3n916', 'owner', 'rayandika'),
(39, 'staff', '$2y$10$Am3grqcHxzHw3sNJtppmIej8ZglVOa7513lFod8nZFBnpgCRfLly.', 'staff', 'rayandika'),
(40, 'head', '$2y$10$.GAGxMEplsdmNMh/C2FHp.1y/YqIicZ75.u2BGGbdxFYHk.9n9PTO', 'head', 'rayandika');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `barangkeluar`
--
ALTER TABLE `barangkeluar`
  ADD PRIMARY KEY (`id_keluar`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `barangmasuk`
--
ALTER TABLE `barangmasuk`
  ADD PRIMARY KEY (`id_masuk`),
  ADD KEY `id_barang` (`id_barang`) USING BTREE,
  ADD KEY `id_supplier` (`id_supplier`) USING BTREE;

--
-- Indeks untuk tabel `databarang`
--
ALTER TABLE `databarang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `id_jenis` (`id_jenis`),
  ADD KEY `id_satuan` (`id_satuan`),
  ADD KEY `id_supplier` (`id_supplier`) USING BTREE;

--
-- Indeks untuk tabel `jenisbarang`
--
ALTER TABLE `jenisbarang`
  ADD PRIMARY KEY (`id_jenis`);

--
-- Indeks untuk tabel `satuan`
--
ALTER TABLE `satuan`
  ADD PRIMARY KEY (`id_satuan`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barangkeluar`
--
ALTER TABLE `barangkeluar`
  MODIFY `id_keluar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=95;

--
-- AUTO_INCREMENT untuk tabel `barangmasuk`
--
ALTER TABLE `barangmasuk`
  MODIFY `id_masuk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=277;

--
-- AUTO_INCREMENT untuk tabel `databarang`
--
ALTER TABLE `databarang`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT untuk tabel `jenisbarang`
--
ALTER TABLE `jenisbarang`
  MODIFY `id_jenis` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `satuan`
--
ALTER TABLE `satuan`
  MODIFY `id_satuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=164;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `barangkeluar`
--
ALTER TABLE `barangkeluar`
  ADD CONSTRAINT `barangkeluar_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `barangkeluar_ibfk_3` FOREIGN KEY (`id_barang`) REFERENCES `databarang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `barangmasuk`
--
ALTER TABLE `barangmasuk`
  ADD CONSTRAINT `barangmasuk_ibfk_2` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`),
  ADD CONSTRAINT `barangmasuk_ibfk_3` FOREIGN KEY (`id_barang`) REFERENCES `databarang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `databarang`
--
ALTER TABLE `databarang`
  ADD CONSTRAINT `databarang_ibfk_1` FOREIGN KEY (`id_jenis`) REFERENCES `jenisbarang` (`id_jenis`),
  ADD CONSTRAINT `databarang_ibfk_2` FOREIGN KEY (`id_satuan`) REFERENCES `satuan` (`id_satuan`),
  ADD CONSTRAINT `fk_databarang_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
