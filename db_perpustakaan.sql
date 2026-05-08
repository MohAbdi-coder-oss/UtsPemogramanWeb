-- phpMyAdmin SQL Dump
-- Host: 127.0.0.1
-- Waktu pembuatan: Hari ini
-- Versi server: 10.4.x-MariaDB
-- Versi PHP: 8.x

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `db_perpustakaan`
--
CREATE DATABASE IF NOT EXISTS `db_perpustakaan` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_perpustakaan`;

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul_buku` varchar(255) NOT NULL,
  `nama_pengarang` varchar(255) NOT NULL,
  `tahun_terbit` year(4) NOT NULL,
  `foto_sampul` varchar(255) NOT NULL DEFAULT 'default.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku` (Opsional untuk testing)
--

INSERT INTO `buku` (`judul_buku`, `nama_pengarang`, `tahun_terbit`, `foto_sampul`) VALUES
('Belajar Pemrograman PHP untuk Pemula', 'Budi Raharjo', 2021, 'default.png'),
('Laskar Pelangi', 'Andrea Hirata', 2005, 'default.png'),
('Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 'default.png');

COMMIT;