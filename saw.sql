-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 01 Bulan Mei 2024 pada 19.18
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
-- Database: `saw`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `alternatif`
--

CREATE TABLE `alternatif` (
  `id_alternatif` int(11) NOT NULL,
  `kode_alternatif` varchar(20) NOT NULL,
  `nama` text NOT NULL,
  `jk` text NOT NULL,
  `tl` date NOT NULL,
  `alamat` text NOT NULL,
  `pekerjaan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `alternatif`
--

INSERT INTO `alternatif` (`id_alternatif`, `kode_alternatif`, `nama`, `jk`, `tl`, `alamat`, `pekerjaan`) VALUES
(67, 'A1', 'YUSTINA ETI', 'P', '1970-07-08', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(68, 'A2', 'HENDRIKUS RADHO', 'L', '1969-10-16', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(69, 'A3', 'LUSIA SEDHO', 'P', '1983-11-01', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(70, 'A4', 'KORNELIA NGGANDO', 'P', '1987-06-08', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(71, 'A5', 'EMILIANA KEGO', 'P', '1984-05-15', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(72, 'A6', 'SUSANA DHASO', 'P', '1981-09-22', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(73, 'A7', 'VERONIKA MAKO', 'P', '1988-02-26', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(74, 'A8', 'MARIA DETE', 'P', '1978-05-17', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(75, 'A9', 'MARGARETA BARA', 'P', '1985-04-15', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'Petani'),
(76, 'A10', 'AGUSTINA TEMU', 'P', '1980-05-25', 'Wologai Rt 001 Rw 001 Dusun kombareke', 'wiraswasta'),
(79, 'A11', 'Yustina ', 'P', '2024-05-11', 'Petuuk Rw.01 Rt.041', 'PNS');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_saw`
--

CREATE TABLE `hasil_saw` (
  `id_saw` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL,
  `nilai` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hasil_saw`
--

INSERT INTO `hasil_saw` (`id_saw`, `id_alternatif`, `nilai`) VALUES
(31, 67, 0.9275),
(32, 68, 0.8775),
(33, 69, 0.8775),
(34, 70, 0.860833),
(35, 71, 0.8775),
(36, 72, 0.8775),
(37, 73, 0.780833),
(38, 74, 0.87),
(39, 75, 0.8475),
(40, 76, 0.770833);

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
(1, 'SPK SAW', 'Matani', 'Marvellaka@gmail.com', '081337165420');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kriteria`
--

CREATE TABLE `kriteria` (
  `id_kriteria` int(11) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `kode_kriteria` varchar(100) NOT NULL,
  `bobot` varchar(100) NOT NULL,
  `jenis` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kriteria`
--

INSERT INTO `kriteria` (`id_kriteria`, `keterangan`, `kode_kriteria`, `bobot`, `jenis`) VALUES
(1, 'pekerjaan', 'C1', '0.1', 'Cost'),
(2, 'Penghasilan', 'C2', '0.1', 'Cost'),
(3, 'pendidikan', 'C3', '0.1', 'Benefit'),
(4, 'Kondisi rumah', 'C4', '0.1', 'Benefit'),
(5, 'Status kepemilikan rumah', 'C5', '0.1', 'Benefit'),
(6, 'Aset yang di miliki', 'C6', '0.1', 'Cost'),
(7, 'Ibu Hamil/Menyusui', 'C7', '0.1', 'Benefit'),
(8, 'Lansia/lanjut usia', 'C8', '0.1', 'Benefit'),
(9, 'Penyandang Disabilitas Berat', 'C9', '0.1', 'Benefit'),
(10, 'Pernah menerima bantuan lain selain PKH', 'C10', '0.1', 'Cost');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penilaian`
--

CREATE TABLE `penilaian` (
  `id_penilaian` int(11) NOT NULL,
  `id_alternatif` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nilai` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penilaian`
--

INSERT INTO `penilaian` (`id_penilaian`, `id_alternatif`, `id_kriteria`, `nilai`) VALUES
(1098, 67, 1, 1),
(1099, 67, 2, 1),
(1100, 67, 3, 9),
(1101, 67, 4, 9),
(1102, 67, 5, 10),
(1103, 67, 6, 1),
(1104, 67, 7, 6),
(1105, 67, 8, 7),
(1106, 67, 9, 7),
(1107, 67, 10, 2),
(1108, 68, 1, 1),
(1109, 68, 2, 1),
(1110, 68, 3, 8),
(1111, 68, 4, 10),
(1112, 68, 5, 10),
(1113, 68, 6, 2),
(1114, 68, 7, 6),
(1115, 68, 8, 7),
(1116, 68, 9, 7),
(1117, 68, 10, 2),
(1118, 69, 1, 1),
(1119, 69, 2, 2),
(1120, 69, 3, 10),
(1121, 69, 4, 8),
(1122, 69, 5, 10),
(1123, 69, 6, 1),
(1124, 69, 7, 6),
(1125, 69, 8, 7),
(1126, 69, 9, 7),
(1127, 69, 10, 2),
(1128, 70, 1, 1),
(1129, 70, 2, 1),
(1130, 70, 3, 8),
(1131, 70, 4, 10),
(1132, 70, 5, 10),
(1133, 70, 6, 3),
(1134, 70, 7, 6),
(1135, 70, 8, 7),
(1136, 70, 9, 7),
(1137, 70, 10, 2),
(1138, 71, 1, 1),
(1139, 71, 2, 2),
(1140, 71, 3, 8),
(1141, 71, 4, 10),
(1142, 71, 5, 10),
(1143, 71, 6, 1),
(1144, 71, 7, 6),
(1145, 71, 8, 7),
(1146, 71, 9, 7),
(1147, 71, 10, 2),
(1148, 72, 1, 1),
(1149, 72, 2, 1),
(1150, 72, 3, 9),
(1151, 72, 4, 9),
(1152, 72, 5, 10),
(1153, 72, 6, 2),
(1154, 72, 7, 6),
(1155, 72, 8, 7),
(1156, 72, 9, 7),
(1157, 72, 10, 2),
(1158, 73, 1, 1),
(1159, 73, 2, 2),
(1160, 73, 3, 6),
(1161, 73, 4, 9),
(1162, 73, 5, 10),
(1163, 73, 6, 3),
(1164, 73, 7, 6),
(1165, 73, 8, 7),
(1166, 73, 9, 7),
(1167, 73, 10, 2),
(1168, 74, 1, 1),
(1169, 74, 2, 1),
(1170, 74, 3, 8),
(1171, 74, 4, 8),
(1172, 74, 5, 10),
(1173, 74, 6, 2),
(1174, 74, 7, 6),
(1175, 74, 8, 8),
(1176, 74, 9, 7),
(1177, 74, 10, 2),
(1178, 75, 1, 1),
(1179, 75, 2, 2),
(1180, 75, 3, 10),
(1181, 75, 4, 10),
(1182, 75, 5, 10),
(1183, 75, 6, 2),
(1184, 75, 7, 6),
(1185, 75, 8, 7),
(1186, 75, 9, 7),
(1187, 75, 10, 2),
(1188, 76, 1, 2),
(1189, 76, 2, 2),
(1190, 76, 3, 7),
(1191, 76, 4, 8),
(1192, 76, 5, 10),
(1193, 76, 6, 3),
(1194, 76, 7, 10),
(1195, 76, 8, 7),
(1196, 76, 9, 7),
(1197, 76, 10, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `sub_kriteria`
--

CREATE TABLE `sub_kriteria` (
  `id_subkriteria` int(11) NOT NULL,
  `id_kriteria` int(11) NOT NULL,
  `nama_sub` varchar(255) NOT NULL,
  `bobot` decimal(10,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `sub_kriteria`
--

INSERT INTO `sub_kriteria` (`id_subkriteria`, `id_kriteria`, `nama_sub`, `bobot`) VALUES
(94, 1, 'Sangat Tinggi', 1),
(95, 1, 'Sedang', 2),
(96, 1, 'Rendah', 3),
(97, 2, 'Sangat Tinggi', 1),
(98, 2, 'Sedang', 2),
(99, 2, 'Rendah', 3),
(100, 3, 'Sangat Tinggi', 10),
(101, 3, 'Tinggi', 9),
(102, 3, 'sedang', 8),
(103, 3, 'cukup', 7),
(104, 3, 'rendah', 6),
(107, 4, 'Sangat Tinggi', 10),
(108, 4, 'Tinggi', 9),
(109, 4, 'sedang', 8),
(110, 5, 'Sangat Tinggi', 10),
(111, 5, 'Tinggi', 9),
(112, 5, 'sedang', 8),
(113, 6, 'Sangat Tinggi', 1),
(114, 6, 'Tinggi', 2),
(115, 6, 'sedang', 3),
(116, 7, 'Sangat Tinggi', 10),
(117, 7, 'Tinggi', 9),
(118, 7, 'sedang', 8),
(119, 7, 'rendah', 7),
(120, 7, 'sangat rendah', 6),
(121, 8, 'Sangat Tinggi', 10),
(122, 8, 'Tinggi', 9),
(123, 8, 'sedang', 8),
(124, 8, 'cukup', 7),
(125, 9, 'Sangat Tinggi', 10),
(126, 9, 'Tinggi', 9),
(127, 9, 'sedang', 8),
(128, 10, 'Sangat Tinggi', 1),
(129, 10, 'Tinggi', 2),
(130, 9, 'Cukup', 7);

-- --------------------------------------------------------

--
-- Struktur dari tabel `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `kode_user` varchar(25) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `verif` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `join_date` varchar(125) NOT NULL,
  `terakhir_login` varchar(125) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `user`
--

INSERT INTO `user` (`id_user`, `kode_user`, `username`, `password`, `verif`, `role`, `join_date`, `terakhir_login`) VALUES
(1, '-', 'vinsensius julianus laka', 'admin', 'Iya', 'Admin', '04-05-2021', '02-05-2024 ( 00:18:47 )'),
(15, 'AP001', 'yustina eti', '1', 'Tidak', 'Anggota', '01-05-2024', '02-05-2024 ( 00:13:58 )');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `alternatif`
--
ALTER TABLE `alternatif`
  ADD PRIMARY KEY (`id_alternatif`);

--
-- Indeks untuk tabel `hasil_saw`
--
ALTER TABLE `hasil_saw`
  ADD PRIMARY KEY (`id_saw`);

--
-- Indeks untuk tabel `identitas`
--
ALTER TABLE `identitas`
  ADD PRIMARY KEY (`id_identitas`);

--
-- Indeks untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  ADD PRIMARY KEY (`id_kriteria`);

--
-- Indeks untuk tabel `penilaian`
--
ALTER TABLE `penilaian`
  ADD PRIMARY KEY (`id_penilaian`);

--
-- Indeks untuk tabel `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  ADD PRIMARY KEY (`id_subkriteria`);

--
-- Indeks untuk tabel `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `alternatif`
--
ALTER TABLE `alternatif`
  MODIFY `id_alternatif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT untuk tabel `hasil_saw`
--
ALTER TABLE `hasil_saw`
  MODIFY `id_saw` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `identitas`
--
ALTER TABLE `identitas`
  MODIFY `id_identitas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kriteria`
--
ALTER TABLE `kriteria`
  MODIFY `id_kriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT untuk tabel `penilaian`
--
ALTER TABLE `penilaian`
  MODIFY `id_penilaian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1198;

--
-- AUTO_INCREMENT untuk tabel `sub_kriteria`
--
ALTER TABLE `sub_kriteria`
  MODIFY `id_subkriteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT untuk tabel `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
