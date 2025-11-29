-- Database: `toko_buku`

-- Buat tabel `user` untuk login dan register
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Buat tabel `Buku` (jika belum ada)
CREATE TABLE IF NOT EXISTS `Buku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_buku` varchar(20) NOT NULL,
  `nama_buku` varchar(100) NOT NULL,
  `jenis_buku` varchar(50) NOT NULL,
  `tahun_terbit` varchar(4) NOT NULL,
  `kategori_buku` varchar(50) NOT NULL,
  `gambar` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Buat tabel `kategori`
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
