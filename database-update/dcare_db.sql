-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 30 Bulan Mei 2026 pada 17.25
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
-- Database: `dcare_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nama_admin` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chatbot`
--

CREATE TABLE `chatbot` (
  `id_chat` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `pertanyaan` text DEFAULT NULL,
  `jawaban` text DEFAULT NULL,
  `waktu_chat` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `edukasi`
--

CREATE TABLE `edukasi` (
  `id_edukasi` int(11) NOT NULL,
  `id_admin` int(11) DEFAULT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `isi_konten` text DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `monitoring_kesehatan`
--

CREATE TABLE `monitoring_kesehatan` (
  `id_monitoring` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `id_riwayat` int(11) DEFAULT NULL,
  `gula_darah` float DEFAULT NULL,
  `gelas_air` int(11) DEFAULT 0,
  `menit_olahraga` int(11) DEFAULT 0,
  `status_gula` varchar(50) DEFAULT NULL,
  `tekanan_darah` varchar(20) DEFAULT NULL,
  `berat_badan` float DEFAULT NULL,
  `kondisi_kesehata` text DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `tanggal_monitoring` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `monitoring_kesehatan`
--

INSERT INTO `monitoring_kesehatan` (`id_monitoring`, `id_user`, `id_riwayat`, `gula_darah`, `gelas_air`, `menit_olahraga`, `status_gula`, `tekanan_darah`, `berat_badan`, `kondisi_kesehata`, `catatan`, `tanggal_monitoring`) VALUES
(2, 1, NULL, 120, 5, 20, 'Aman', NULL, NULL, NULL, NULL, '2026-05-30 14:04:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_pemeriksaan`
--

CREATE TABLE `riwayat_pemeriksaan` (
  `id_riwayat` int(11) NOT NULL,
  `id_monitoring` int(11) DEFAULT NULL,
  `hasil_pemeriksaan` text DEFAULT NULL,
  `status_kesehatan` varchar(50) DEFAULT NULL,
  `tanggal_pemeriksaan` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `screening_diabetes`
--

CREATE TABLE `screening_diabetes` (
  `id_screening` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `gula_darah` float DEFAULT NULL,
  `riwayat_keluarga` varchar(50) DEFAULT NULL,
  `usia` int(11) DEFAULT NULL,
  `berat_badan` float DEFAULT NULL,
  `tinggi_badan` float DEFAULT NULL,
  `hasil_screening` varchar(50) DEFAULT NULL,
  `tanggal_screening` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `jenis_kelamin` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `jenis_kelamin`, `tanggal_lahir`, `no_hp`, `alamat`, `role`) VALUES
(1, 'User Testing', 'test@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indeks untuk tabel `chatbot`
--
ALTER TABLE `chatbot`
  ADD PRIMARY KEY (`id_chat`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `edukasi`
--
ALTER TABLE `edukasi`
  ADD PRIMARY KEY (`id_edukasi`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indeks untuk tabel `monitoring_kesehatan`
--
ALTER TABLE `monitoring_kesehatan`
  ADD PRIMARY KEY (`id_monitoring`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_riwayat` (`id_riwayat`);

--
-- Indeks untuk tabel `riwayat_pemeriksaan`
--
ALTER TABLE `riwayat_pemeriksaan`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_monitoring` (`id_monitoring`);

--
-- Indeks untuk tabel `screening_diabetes`
--
ALTER TABLE `screening_diabetes`
  ADD PRIMARY KEY (`id_screening`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `chatbot`
--
ALTER TABLE `chatbot`
  MODIFY `id_chat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `edukasi`
--
ALTER TABLE `edukasi`
  MODIFY `id_edukasi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `monitoring_kesehatan`
--
ALTER TABLE `monitoring_kesehatan`
  MODIFY `id_monitoring` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `riwayat_pemeriksaan`
--
ALTER TABLE `riwayat_pemeriksaan`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `screening_diabetes`
--
ALTER TABLE `screening_diabetes`
  MODIFY `id_screening` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `chatbot`
--
ALTER TABLE `chatbot`
  ADD CONSTRAINT `chatbot_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Ketidakleluasaan untuk tabel `edukasi`
--
ALTER TABLE `edukasi`
  ADD CONSTRAINT `edukasi_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`);

--
-- Ketidakleluasaan untuk tabel `monitoring_kesehatan`
--
ALTER TABLE `monitoring_kesehatan`
  ADD CONSTRAINT `monitoring_kesehatan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `monitoring_kesehatan_ibfk_2` FOREIGN KEY (`id_riwayat`) REFERENCES `riwayat_pemeriksaan` (`id_riwayat`);

--
-- Ketidakleluasaan untuk tabel `riwayat_pemeriksaan`
--
ALTER TABLE `riwayat_pemeriksaan`
  ADD CONSTRAINT `riwayat_pemeriksaan_ibfk_1` FOREIGN KEY (`id_monitoring`) REFERENCES `monitoring_kesehatan` (`id_monitoring`);

--
-- Ketidakleluasaan untuk tabel `screening_diabetes`
--
ALTER TABLE `screening_diabetes`
  ADD CONSTRAINT `screening_diabetes_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
