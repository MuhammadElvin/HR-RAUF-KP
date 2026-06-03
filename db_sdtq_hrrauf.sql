-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Bulan Mei 2026 pada 14.28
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
-- Database: `db_sdtq_hrrauf`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL COMMENT 'MD5 hash',
  `role_id` int(11) DEFAULT NULL,
  `level` enum('super_admin','admin','admin_finance') NOT NULL DEFAULT 'admin',
  `dibuat_oleh` int(11) DEFAULT NULL COMMENT 'id super_admin yang membuat',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id`, `nama`, `username`, `password`, `role_id`, `level`, `dibuat_oleh`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrator', 'superadmin', 'ac497cfaba23c4184cb03b97e8c51e0a', 1, 'super_admin', NULL, '2026-05-11 18:55:55', '2026-05-13 19:13:39'),
(5, 'daffa', 'daffa', 'fccd5c4b3cfffe12eb09d65ac7d04b4d', NULL, 'admin_finance', 1, '2026-05-24 09:33:25', '2026-05-24 09:33:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `isi` text DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('publish','draft') DEFAULT 'publish'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `berita`
--

INSERT INTO `berita` (`id`, `judul`, `isi`, `gambar`, `created_at`, `status`) VALUES
(9, 'gfkff', '<p>mlc</p>\r\n', '1779620766_2671.png', '2026-05-24 11:06:06', 'draft');

-- --------------------------------------------------------

--
-- Struktur dari tabel `calon_siswa`
--

CREATE TABLE `calon_siswa` (
  `id` int(11) NOT NULL,
  `no_pendaftaran` varchar(50) DEFAULT NULL,
  `nisn` varchar(50) DEFAULT NULL,
  `nama_lengkap` varchar(255) DEFAULT NULL,
  `nama_panggilan` varchar(255) DEFAULT NULL,
  `jenis_kelamin` varchar(30) DEFAULT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `anak_ke` varchar(20) DEFAULT NULL,
  `jumlah_saudara` varchar(20) DEFAULT NULL,
  `status_ayah` varchar(50) DEFAULT NULL,
  `status_ibu` varchar(50) DEFAULT NULL,
  `status_anak` varchar(100) DEFAULT NULL,
  `nama_sekolah` varchar(255) DEFAULT NULL,
  `alamat_sekolah` text DEFAULT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `nik_ayah` varchar(50) DEFAULT NULL,
  `nama_ayah` varchar(255) DEFAULT NULL,
  `ttl_ayah` varchar(255) DEFAULT NULL,
  `alamat_ayah` text DEFAULT NULL,
  `pendidikan_ayah` varchar(100) DEFAULT NULL,
  `pekerjaan_ayah` varchar(100) DEFAULT NULL,
  `wa_ayah` varchar(30) DEFAULT NULL,
  `nik_ibu` varchar(50) DEFAULT NULL,
  `nama_ibu` varchar(255) DEFAULT NULL,
  `ttl_ibu` varchar(255) DEFAULT NULL,
  `alamat_ibu` text DEFAULT NULL,
  `pendidikan_ibu` varchar(100) DEFAULT NULL,
  `pekerjaan_ibu` varchar(100) DEFAULT NULL,
  `wa_ibu` varchar(30) DEFAULT NULL,
  `nik_wali` varchar(16) DEFAULT NULL,
  `nama_wali` varchar(255) DEFAULT NULL,
  `ttl_wali` varchar(255) DEFAULT NULL,
  `alamat_wali` text DEFAULT NULL,
  `pendidikan_wali` varchar(100) DEFAULT NULL,
  `pekerjaan_wali` varchar(100) DEFAULT NULL,
  `wa_wali` varchar(30) DEFAULT NULL,
  `penghasilan` varchar(100) DEFAULT NULL,
  `penghasilan_wali` varchar(100) DEFAULT NULL,
  `spp` varchar(100) DEFAULT NULL,
  `status_pendaftaran` enum('menunggu','diterima','ditolak') DEFAULT 'menunggu',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `ekstrakulikuler`
--

CREATE TABLE `ekstrakulikuler` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `ekstrakulikuler`
--

INSERT INTO `ekstrakulikuler` (`id`, `nama`, `deskripsi`) VALUES
(1, 'Memanah', 'Latihan teknik dasar memanah, konsentrasi, dan ketepatan.'),
(2, 'Desain Grafis', 'Belajar desain visual menggunakan perangkat lunak kreatif.'),
(3, 'Lukis', 'Mengekspresikan kreativitas melalui seni melukis.'),
(4, 'Public Speaking', 'Melatih kemampuan berbicara di depan umum dan kepercayaan diri.'),
(5, 'Taekwondo', 'Seni bela diri Korea, disiplin, dan pertahanan diri.'),
(6, 'Calistung', 'Membaca, Menulis, & Menghitung');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri`
--

CREATE TABLE `galeri` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `tipe` enum('foto','video') NOT NULL DEFAULT 'foto',
  `kategori` enum('akademik','ekskul','tahfidz','prestasi','event','lainnya') NOT NULL DEFAULT 'lainnya',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('publish','draft') DEFAULT 'publish'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `guru`
--

CREATE TABLE `guru` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `mata_pelajaran` varchar(150) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `guru`
--

INSERT INTO `guru` (`id`, `nama`, `mata_pelajaran`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Ahmad Fauzi', 'Guru Matematika', NULL, '2026-05-22 18:57:37', '2026-05-22 18:57:37'),
(2, 'Siti Aminah', 'Guru Bahasa Indonesia', NULL, '2026-05-22 18:57:37', '2026-05-22 18:57:37'),
(3, 'Rizky Maulana', 'Guru IPA', NULL, '2026-05-22 18:57:37', '2026-05-22 18:57:37'),
(4, 'Dewi Lestari', 'Guru Bahasa Inggris', NULL, '2026-05-22 18:57:37', '2026-05-22 18:57:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `konsultasi`
--

CREATE TABLE `konsultasi` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('belum_dibaca','sudah_dibaca') NOT NULL DEFAULT 'belum_dibaca',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `instansi` varchar(200) NOT NULL,
  `jumlah_peserta` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam` varchar(20) NOT NULL COMMENT 'contoh: 08:00 - 10:00',
  `catatan` text DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak') NOT NULL DEFAULT 'menunggu',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_tagihan`
--

CREATE TABLE `master_tagihan` (
  `id` int(11) NOT NULL,
  `nama_tagihan` varchar(150) NOT NULL,
  `jumlah` int(11) NOT NULL DEFAULT 0,
  `bulan` varchar(30) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `master_tagihan`
--

INSERT INTO `master_tagihan` (`id`, `nama_tagihan`, `jumlah`, `bulan`, `tahun`, `keterangan`, `created_at`, `updated_at`) VALUES
(5, 'SPP', 200000, 'Juli', '2026', '', '2026-05-24 01:25:05', '2026-05-24 01:25:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id` int(11) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kelas` tinyint(4) NOT NULL COMMENT '1 s.d. 6',
  `jam_per_minggu` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mata_pelajaran`
--

INSERT INTO `mata_pelajaran` (`id`, `nama`, `kelas`, `jam_per_minggu`) VALUES
(1, 'Bahasa Indonesia', 1, 6),
(2, 'Matematika', 1, 5),
(3, 'IPAS', 1, 4),
(4, 'Pendidikan Agama & Budi Pekerti', 1, 3),
(5, 'Seni Budaya', 1, 2),
(6, 'PJOK', 1, 3),
(7, 'Bahasa Indonesia', 2, 6),
(8, 'Matematika', 2, 5),
(9, 'IPAS', 2, 4),
(10, 'Pendidikan Agama & Budi Pekerti', 2, 3),
(11, 'Seni Budaya', 2, 2),
(12, 'PJOK', 2, 3),
(13, 'Bahasa Indonesia', 3, 6),
(14, 'Matematika', 3, 5),
(15, 'IPAS', 3, 4),
(16, 'Bahasa Inggris', 3, 2),
(17, 'Pendidikan Agama & Budi Pekerti', 3, 3),
(18, 'Seni Budaya', 3, 2),
(19, 'PJOK', 3, 3),
(20, 'Bahasa Indonesia', 4, 6),
(21, 'Matematika', 4, 5),
(22, 'IPAS', 4, 4),
(23, 'Bahasa Inggris', 4, 3),
(24, 'PPKn', 4, 2),
(25, 'Pendidikan Agama & Budi Pekerti', 4, 3),
(26, 'Seni Budaya', 4, 2),
(27, 'PJOK', 4, 3),
(28, 'Bahasa Indonesia', 5, 6),
(29, 'Matematika', 5, 6),
(30, 'IPAS', 5, 5),
(31, 'Bahasa Inggris', 5, 3),
(32, 'PPKn', 5, 2),
(33, 'Pendidikan Agama & Budi Pekerti', 5, 3),
(34, 'Bahasa Indonesia', 6, 6),
(35, 'Matematika', 6, 6),
(36, 'IPAS', 6, 5),
(37, 'Bahasa Inggris', 6, 3),
(38, 'PPKn', 6, 2),
(39, 'Pendidikan Agama & Budi Pekerti', 6, 3);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran_siswa`
--

CREATE TABLE `pembayaran_siswa` (
  `id` int(11) NOT NULL,
  `master_tagihan_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `status` enum('lunas','belum_lunas') NOT NULL DEFAULT 'belum_lunas',
  `tanggal_lunas` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `deskripsi` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `role`
--

INSERT INTO `role` (`id`, `nama`, `deskripsi`) VALUES
(1, 'super_admin', 'Akses penuh termasuk kelola admin'),
(2, 'admin', 'Akses terbatas: siswa, konsultasi, kunjungan'),
(3, 'admin_finance', 'Akses terbatas: tagihan siswa saja');

-- --------------------------------------------------------

--
-- Struktur dari tabel `siswa`
--

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `nisn` varchar(50) DEFAULT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `kelas` enum('Kelas 1','Kelas 2','Kelas 3','Kelas 4','Kelas 5','Kelas 6') NOT NULL,
  `nama_orang_tua` varchar(150) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `file_kk` varchar(255) DEFAULT NULL,
  `file_akta` varchar(255) DEFAULT NULL,
  `file_ktp_ortu` varchar(255) DEFAULT NULL,
  `pas_foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tagihan_siswa`
--

CREATE TABLE `tagihan_siswa` (
  `id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  `nama_tagihan` varchar(100) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `bulan` varchar(30) DEFAULT NULL,
  `tahun` year(4) DEFAULT NULL,
  `status` enum('lunas','belum_lunas') DEFAULT 'belum_lunas',
  `tanggal_lunas` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tagihan_siswa`
--

INSERT INTO `tagihan_siswa` (`id`, `siswa_id`, `nama_tagihan`, `jumlah`, `bulan`, `tahun`, `status`, `tanggal_lunas`, `created_at`) VALUES
(1, 1, 'REGISTRASI', 400000, 'Januari', '2026', 'lunas', NULL, '2026-05-20 14:48:43'),
(2, 1, 'ANGSURAN KE-2', 200000, 'Maret', '2026', 'lunas', NULL, '2026-05-20 14:48:43'),
(3, 1, 'ANGSURAN KE-3', 200000, 'Maret', '2026', 'lunas', NULL, '2026-05-20 14:48:43'),
(4, 1, 'UTS', 250000, 'April', '2026', 'lunas', NULL, '2026-05-20 14:48:43'),
(5, 1, 'ANGSURAN KE-4', 200000, 'April', '2026', 'lunas', NULL, '2026-05-20 14:48:43'),
(6, 1, 'ANGSURAN KE-5', 200000, 'Mei', '2026', 'belum_lunas', NULL, '2026-05-20 14:48:43'),
(7, 1, 'ANGSURAN KE-6', 200000, 'Juni', '2026', 'belum_lunas', NULL, '2026-05-20 14:48:43'),
(9, 12, 'Registrasi', 450000, 'Januari', '2026', 'lunas', '2026-05-20', '2026-05-20 15:54:07'),
(10, 12, 'SPP', 200000, 'Februari', '2026', 'belum_lunas', NULL, '2026-05-20 15:54:28'),
(11, 12, 'SPP', 200000, 'Maret', '2026', 'belum_lunas', NULL, '2026-05-20 15:55:42'),
(12, 7, 'Registrasi', 400000, 'Januari', '2026', 'lunas', '2026-05-20', '2026-05-20 15:58:16'),
(25, 13, 'SPP', 200000, 'Juli', '2026', 'belum_lunas', NULL, '2026-05-21 01:06:00'),
(26, 13, 'SPP', 200000, 'Agustus', '2026', 'belum_lunas', NULL, '2026-05-21 01:06:21'),
(27, 13, 'SPP', 200000, 'September', '2026', 'belum_lunas', NULL, '2026-05-21 01:07:22'),
(28, 13, 'SPP', 200000, 'Oktober', '2026', 'belum_lunas', NULL, '2026-05-21 01:08:04'),
(29, 13, 'SPP', 200000, 'November', '2026', 'belum_lunas', NULL, '2026-05-21 01:08:21'),
(30, 13, 'SPP', 200000, 'Desember', '2026', 'belum_lunas', NULL, '2026-05-21 01:08:40'),
(31, 13, 'SPP', 200000, 'Januari', '2027', 'belum_lunas', NULL, '2026-05-21 01:09:04'),
(32, 13, 'SPP', 200000, 'Februari', '2027', 'belum_lunas', NULL, '2026-05-21 01:09:35'),
(33, 13, 'SPP', 200000, 'Maret', '2027', 'belum_lunas', NULL, '2026-05-21 01:09:51'),
(34, 13, 'SPP', 200000, 'April', '2027', 'belum_lunas', NULL, '2026-05-21 01:10:10'),
(35, 13, 'SPP', 200000, 'Mei', '2027', 'belum_lunas', NULL, '2026-05-21 01:11:03'),
(36, 13, 'SPP', 200000, 'Juni', '2027', 'belum_lunas', NULL, '2026-05-21 01:11:23'),
(37, 14, 'SPP Bulan Januari 2026', 450000, 'Januari', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(38, 14, 'SPP Bulan Februari 2026', 450000, 'Februari', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(39, 14, 'SPP Bulan Maret 2026', 450000, 'Maret', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(40, 14, 'SPP Bulan April 2026', 450000, 'April', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(41, 14, 'SPP Bulan Mei 2026', 450000, 'Mei', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(42, 14, 'SPP Bulan Juni 2026', 450000, 'Juni', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(43, 14, 'SPP Bulan Juli 2026', 450000, 'Juli', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(44, 14, 'SPP Bulan Agustus 2026', 450000, 'Agustus', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(45, 14, 'SPP Bulan September 2026', 450000, 'September', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(46, 14, 'SPP Bulan Oktober 2026', 450000, 'Oktober', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(47, 14, 'SPP Bulan November 2026', 450000, 'November', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(48, 14, 'SPP Bulan Desember 2026', 450000, 'Desember', '2026', 'belum_lunas', NULL, '2026-05-21 11:52:44'),
(49, 18, 'SPP Bulan Januari 2026', 450000, 'Januari', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(50, 18, 'SPP Bulan Februari 2026', 450000, 'Februari', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(51, 18, 'SPP Bulan Maret 2026', 450000, 'Maret', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(52, 18, 'SPP Bulan April 2026', 450000, 'April', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(53, 18, 'SPP Bulan Mei 2026', 450000, 'Mei', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(54, 18, 'SPP Bulan Juni 2026', 450000, 'Juni', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(55, 18, 'SPP Bulan Juli 2026', 450000, 'Juli', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(56, 18, 'SPP Bulan Agustus 2026', 450000, 'Agustus', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(57, 18, 'SPP Bulan September 2026', 450000, 'September', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(58, 18, 'SPP Bulan Oktober 2026', 450000, 'Oktober', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(59, 18, 'SPP Bulan November 2026', 450000, 'November', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(60, 18, 'SPP Bulan Desember 2026', 450000, 'Desember', '2026', 'belum_lunas', NULL, '2026-05-22 22:53:56'),
(61, 19, 'SPP Bulan Januari 2026', 450000, 'Januari', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(62, 19, 'SPP Bulan Februari 2026', 450000, 'Februari', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(63, 19, 'SPP Bulan Maret 2026', 450000, 'Maret', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(64, 19, 'SPP Bulan April 2026', 450000, 'April', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(65, 19, 'SPP Bulan Mei 2026', 450000, 'Mei', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(66, 19, 'SPP Bulan Juni 2026', 450000, 'Juni', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(67, 19, 'SPP Bulan Juli 2026', 450000, 'Juli', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(68, 19, 'SPP Bulan Agustus 2026', 450000, 'Agustus', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(69, 19, 'SPP Bulan September 2026', 450000, 'September', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(70, 19, 'SPP Bulan Oktober 2026', 450000, 'Oktober', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(71, 19, 'SPP Bulan November 2026', 450000, 'November', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(72, 19, 'SPP Bulan Desember 2026', 450000, 'Desember', '2026', 'belum_lunas', NULL, '2026-05-23 01:27:21'),
(73, 20, 'SPP Bulan Januari 2026', 450000, 'Januari', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(74, 20, 'SPP Bulan Februari 2026', 450000, 'Februari', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(75, 20, 'SPP Bulan Maret 2026', 450000, 'Maret', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(76, 20, 'SPP Bulan April 2026', 450000, 'April', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(77, 20, 'SPP Bulan Mei 2026', 450000, 'Mei', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(78, 20, 'SPP Bulan Juni 2026', 450000, 'Juni', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(79, 20, 'SPP Bulan Juli 2026', 450000, 'Juli', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(80, 20, 'SPP Bulan Agustus 2026', 450000, 'Agustus', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(81, 20, 'SPP Bulan September 2026', 450000, 'September', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(82, 20, 'SPP Bulan Oktober 2026', 450000, 'Oktober', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(83, 20, 'SPP Bulan November 2026', 450000, 'November', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37'),
(84, 20, 'SPP Bulan Desember 2026', 450000, 'Desember', '2026', 'belum_lunas', NULL, '2026-05-24 01:24:37');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `dibuat_oleh` (`dibuat_oleh`),
  ADD KEY `fk_admin_role` (`role_id`);

--
-- Indeks untuk tabel `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `calon_siswa`
--
ALTER TABLE `calon_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `ekstrakulikuler`
--
ALTER TABLE `ekstrakulikuler`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri`
--
ALTER TABLE `galeri`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `master_tagihan`
--
ALTER TABLE `master_tagihan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pembayaran_siswa`
--
ALTER TABLE `pembayaran_siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_tagihan_siswa` (`master_tagihan_id`,`siswa_id`),
  ADD KEY `fk_ps_master` (`master_tagihan_id`),
  ADD KEY `fk_ps_siswa` (`siswa_id`);

--
-- Indeks untuk tabel `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tagihan_siswa`
--
ALTER TABLE `tagihan_siswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `calon_siswa`
--
ALTER TABLE `calon_siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `ekstrakulikuler`
--
ALTER TABLE `ekstrakulikuler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `galeri`
--
ALTER TABLE `galeri`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `guru`
--
ALTER TABLE `guru`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `konsultasi`
--
ALTER TABLE `konsultasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `master_tagihan`
--
ALTER TABLE `master_tagihan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `pembayaran_siswa`
--
ALTER TABLE `pembayaran_siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `tagihan_siswa`
--
ALTER TABLE `tagihan_siswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD CONSTRAINT `admin_ibfk_1` FOREIGN KEY (`dibuat_oleh`) REFERENCES `admin` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_admin_role` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `pembayaran_siswa`
--
ALTER TABLE `pembayaran_siswa`
  ADD CONSTRAINT `fk_ps_master` FOREIGN KEY (`master_tagihan_id`) REFERENCES `master_tagihan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ps_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
