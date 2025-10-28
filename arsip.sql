-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Jun 2025 pada 08.45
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
-- Database: `arsip`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `arsip`
--

CREATE TABLE `arsip` (
  `id_arsip` int(11) NOT NULL,
  `ns` text NOT NULL,
  `judul` text NOT NULL,
  `tahun` text NOT NULL,
  `kateg` int(11) NOT NULL,
  `files` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `arsip`
--

INSERT INTO `arsip` (`id_arsip`, `ns`, `judul`, `tahun`, `kateg`, `files`) VALUES
(20, 'Gregorian Alfianus Fridolin Sakera', 'Sistem Pendukung Keputusan Peminatan SMA Menggunakan Metode Weighted Produc (WP)', '2001', 5, 'Syukuran Dies Natalis ke VIII UNIVERSITAS PERSATUAN GURU 1945 NTT.pdf'),
(21, 'Elisius Mariano Mangi Unang', 'Sistem Pendukung Keputusan Gizi balita Menggunakan Metode SAW', '2003', 4, 'Syukuran Dies Natalis ke VIII UNIVERSITAS PERSATUAN GURU 1945 NTT.pdf'),
(22, 'Yossi Adu', 'Sistem Pendukung Keputusan Peminatan SMA Menggunakan Metode Weighted Produc (WP)', '2001', 5, 'Syukuran Dies Natalis ke VIII UNIVERSITAS PERSATUAN GURU 1945 NTT.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `identitas`
--

CREATE TABLE `identitas` (
  `id_identitas` int(11) NOT NULL,
  `nama_app` varchar(50) NOT NULL,
  `alamat_app` text NOT NULL,
  `email_app` varchar(125) NOT NULL,
  `nomor_hp` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `identitas`
--

INSERT INTO `identitas` (`id_identitas`, `nama_app`, `alamat_app`, `email_app`, `nomor_hp`) VALUES
(1, 'ARSIP MAHASISWA', 'Matani', 'aku@gmail.com', '081337165420');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_k` int(11) NOT NULL,
  `k_nama` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_k`, `k_nama`) VALUES
(3, 'Pendidikan'),
(4, 'Tenaga Listrik '),
(5, 'Elkom'),
(6, 'TIK');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_download`
--

CREATE TABLE `riwayat_download` (
  `id` int(11) NOT NULL,
  `id_arsip` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `waktu_download` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `riwayat_download`
--

INSERT INTO `riwayat_download` (`id`, `id_arsip`, `id_user`, `waktu_download`) VALUES
(8, 21, 65, '2025-06-18'),
(9, 20, 65, '2025-06-18'),
(10, 20, 64, '2025-06-18');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `ndn` varchar(12) NOT NULL,
  `email` text NOT NULL,
  `keterangan` text NOT NULL,
  `password` varchar(50) NOT NULL,
  `verif` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `join_date` varchar(125) NOT NULL,
  `terakhir_login` varchar(125) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `username`, `ndn`, `email`, `keterangan`, `password`, `verif`, `role`, `foto`, `join_date`, `terakhir_login`) VALUES
(42, 'admin', '', '', '', 'admin', 'Iya', 'Admin', '', '', '18-06-2025 ( 13:44:06 )'),
(64, 'Alfin', '19120052', 'alvinsakera2@gmail.com', 'Mahasiswa', '123', 'Iya', 'Anggota', '68525feab1eb0.png', '2025-06-18', '18-06-2025 ( 13:41:51 )'),
(65, 'alexa', '19120053', 'alvinsakera245@gmail.com', 'Dosen', '123', 'Iya', 'Anggota', '68525e50733e7.png', '2025-06-18', '18-06-2025 ( 13:34:59 )'),
(66, 'alfin sakera', '19120053', 'alvinsakera267@gmail.com', 'Dosen', '123', 'Iya', 'Anggota', '6852605568310.jpg', '2025-06-18', '18-06-2025 ( 13:44:25 )');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `arsip`
--
ALTER TABLE `arsip`
  ADD PRIMARY KEY (`id_arsip`);

--
-- Indeks untuk tabel `identitas`
--
ALTER TABLE `identitas`
  ADD PRIMARY KEY (`id_identitas`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_k`);

--
-- Indeks untuk tabel `riwayat_download`
--
ALTER TABLE `riwayat_download`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `arsip`
--
ALTER TABLE `arsip`
  MODIFY `id_arsip` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `identitas`
--
ALTER TABLE `identitas`
  MODIFY `id_identitas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_k` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `riwayat_download`
--
ALTER TABLE `riwayat_download`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
