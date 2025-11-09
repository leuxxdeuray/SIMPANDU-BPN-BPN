-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Jul 2025 pada 10.28
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bpn_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `files`
--

CREATE TABLE `files` (
  `id` int(11) NOT NULL,
  `nama_file` varchar(255) DEFAULT NULL,
  `penambah` varchar(255) DEFAULT NULL,
  `folder_id` int(11) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `nama_file_upload` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `files`
--

INSERT INTO `files` (`id`, `nama_file`, `penambah`, `folder_id`, `tanggal`, `nama_file_upload`) VALUES
(5, 'test1.1', 'ray', 18, '2025-07-30', 'Gambar WhatsApp 2025-07-17 pukul 10.17.12_cef65903.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `folders`
--

CREATE TABLE `folders` (
  `id` int(11) NOT NULL,
  `nama_folder` varchar(255) DEFAULT NULL,
  `nama_penambah` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `file` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `folders`
--

INSERT INTO `folders` (`id`, `nama_folder`, `nama_penambah`, `tanggal`, `file`, `parent_id`) VALUES
(16, 'Test1', 'Ray', '2025-07-30', NULL, NULL),
(18, 'test1.1', 'Ray', '2025-07-30', NULL, 16);

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `dokumen` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `bidang` varchar(255) NOT NULL,
  `alasan` text NOT NULL,
  `arsip` varchar(255) NOT NULL,
  `jenis` varchar(100) NOT NULL,
  `status` enum('Dipinjam','Dikembalikan','Menunggu Konfirmasi') NOT NULL,
  `nama_peminjam` varchar(255) NOT NULL,
  `nama_pengembali` varchar(100) DEFAULT NULL,
  `dasar_pengembalian` varchar(255) DEFAULT NULL,
  `tanggal_pengembalian` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `dokumen`, `tanggal`, `bidang`, `alasan`, `arsip`, `jenis`, `status`, `nama_peminjam`, `nama_pengembali`, `dasar_pengembalian`, `tanggal_pengembalian`) VALUES
(19, 'Arief mentah.psd', '2025-07-29', 'BIDANG IV -  Bidang Pengadaan Tanah dan Pengembangan', 'you', '-', 'Warkah - 89, SK - 09', 'Dikembalikan', 'ray', 'wulan', 'Gambar WhatsApp 2025-07-17 pukul 10.17.12_cef65903.jpg', '2025-07-29'),
(20, 'Cuplikan layar 2025-07-28 133822.png', '2025-07-30', 'BIDANG II - Penetapan Hak dan Pendaftaran', 'tette', '-', 'Warkah - 65', 'Dikembalikan', 'rayy', NULL, NULL, '2025-07-30'),
(21, 'RobloxScreenShot20250204_203306474.png', '2025-07-30', 'BIDANG Tata Usaha', 'bntr', '-', 'Warkah - 77, SK - 21', 'Dikembalikan', 'wuln', 'azril', 'RobloxScreenShot20250204_203927375.png', '2025-07-30'),
(22, 'lampiran penyelesaian K1.pdf', '2025-07-30', 'BIDANG I - Survei dan Pemetaan', 'TELAAH BIDANG HGU', '-', 'SK - 34/HGU/BPN', 'Menunggu Konfirmasi', 'Genio', 'ALFINO', 'lampiran penyelesaian K1.pdf', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user','analis') NOT NULL DEFAULT 'user',
  `bidang` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `bidang`) VALUES
(2, 'admin', 'admin123', 'admin', 'BIDANG II - Penetapan Hak dan Pendaftaran'),
(4, 'tatausaha', 'tu2025', 'user', 'BIDANG Tata Usaha'),
(5, 'BSP', '12345678', 'user', 'BIDANG I - Survei dan Pemetaan'),
(6, 'BPP', '12345678', 'user', 'BIDANG III - Penataan dan Pemberdayaan'),
(7, 'BPTP', '12345678', 'user', 'BIDANG IV -  Bidang Pengadaan Tanah dan Pengembangan'),
(8, 'BPDPS', '12345678', 'user', 'BIDANG V - Pengendalian dan Penanganan Sengketa'),
(10, 'analis1', 'password123', 'analis', 'Perencanaan');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `folder_id` (`folder_id`);

--
-- Indeks untuk tabel `folders`
--
ALTER TABLE `folders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `files`
--
ALTER TABLE `files`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `folders`
--
ALTER TABLE `folders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `files`
--
ALTER TABLE `files`
  ADD CONSTRAINT `files_ibfk_1` FOREIGN KEY (`folder_id`) REFERENCES `folders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
