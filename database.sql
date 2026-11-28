-- =========================================================
--  Database: perpustakaan
--  Perpustakaan D3 RPLA Telkom University
--  Impor lewat phpMyAdmin (tab Import) atau `mysql -u root < database.sql`
-- =========================================================

CREATE DATABASE IF NOT EXISTS `perpustakaan`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `perpustakaan`;

CREATE TABLE IF NOT EXISTS `anggota` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) NOT NULL,
  `nim_nip` varchar(20) NOT NULL,
  `jurusan_prodi` varchar(100) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `buku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_buku` varchar(20) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `pengarang` varchar(255) NOT NULL,
  `tahun_terbit` year NOT NULL,
  `jumlah_stok` int(11) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_anggota` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('Dipinjam','Dikembalikan','Terlambat') NOT NULL DEFAULT 'Dipinjam',
  PRIMARY KEY (`id`),
  KEY `id_anggota` (`id_anggota`),
  KEY `id_buku` (`id_buku`),
  -- Anggota/buku yang masih punya riwayat peminjaman tidak bisa dihapus
  CONSTRAINT `fk_peminjaman_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id`),
  CONSTRAINT `fk_peminjaman_buku` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
--  Data contoh (opsional — hapus blok ini bila tidak perlu)
-- ---------------------------------------------------------
INSERT INTO `anggota` (`nama`, `nim_nip`, `jurusan_prodi`, `no_telepon`) VALUES
  ('Budi Santoso', '1301210001', 'D3 Rekayasa Perangkat Lunak Aplikasi', '081234567890'),
  ('Siti Aminah',  '1301210002', 'D3 Rekayasa Perangkat Lunak Aplikasi', '081298765432'),
  ('Andi Wijaya',  '1301210003', 'D3 Teknik Komputer',                  '081377788899');

INSERT INTO `buku` (`kode_buku`, `judul`, `pengarang`, `tahun_terbit`, `jumlah_stok`) VALUES
  ('BKU-001', 'Laskar Pelangi',        'Andrea Hirata',  2005, 4),
  ('BKU-002', 'Clean Code',            'Robert C. Martin', 2008, 3),
  ('BKU-003', 'Pemrograman PHP Dasar', 'Erlangga',       2019, 5);
