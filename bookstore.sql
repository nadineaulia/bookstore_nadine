-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 20, 2025 at 12:50 PM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 8.0.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bookstore`
--

-- --------------------------------------------------------

--
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(11) NOT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `judul` varchar(200) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `penerbit` varchar(100) DEFAULT NULL,
  `tahun` int(4) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `harga` decimal(12,2) NOT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `id_kategori`, `judul`, `penulis`, `penerbit`, `tahun`, `stok`, `harga`, `deskripsi`) VALUES
(1, 5, 'Binatang dalam Gelap', 'Edogawa Ranpo', 'Penerbit Kakatua', 2022, 121, '47000.00', 'Seorang penulis misteri menjadi detektif untuk melindungi wanita yang dicintainya. Ketika wanita itu bercerita kepadanya bahwa dia telah menerima surat ancaman dan sadis dari mantan kekasihnya, si detektif tahu bahwa dia harus membantunya. Namun tanpa disangka-sangka, jejak tersebut mengarah kepada penulis lain, Oe Shundei, penulis misterius yang menulis karya-karya kriminal yang aneh.'),
(2, 5, 'Malam-Malam Putih', 'Fyodor Dostoevsky', 'Penerbit Kakatua', 2023, 87, '64000.00', 'Edisi kumpulan cerita terbaik Dostoevsky yang memuat: Malam-Malam Putih, Pencuri yang Jujur, Pesta Natal dan Pernikahan, Polzunkov, Pohon Natal Surgawi, Si Lembut Hati. dan Mimpi Orang Sinting.'),
(3, 5, 'Bunga-Bunga Lawakan', 'Dazai Osamu', 'Penerbit Kakatua', 2024, 143, '45000.00', 'Kisah Bunga-Bunga Lawakan (The Flowers of Buffoonery) dibuka di sanitarium tepi pantai tempat Yozo Oba—narator Tertolak sebagai Manusia (No Longer Human) di usia muda—dirawat setelah upaya bunuh diri yang gagal. Begitu dia pulih, teman dan keluarga mengunjunginya, dan pasien serta perawat lain keluar masuk kamarnya. Menghadapi latar belakang yang membuat putus asa ini, setiap orang berusaha mempertahankan suasana riang: bermain kartu, merokok, bersaing mendapat perhatian, melontarkan lelucon, dan membuat satu sama lain tertawa.'),
(4, 1, 'Motherhood', 'Minato Kanae', 'Penerbit Haru', 2021, 78, '137000.00', 'Apa artinya menjadi ibu jika tidak memiliki sifat keibuan?'),
(5, 7, 'Giselle', 'Akiyoshi Rikako', 'Penerbit Haru', 2020, 157, '95000.00', 'Lima belas tahun yang lalu, prima balerina Himemiya Mayumi tak sengaja menusuk dirinya sendiri hingga mati dalam usahanya menyerang Karebayashi Reina, saat balet \"Giselle\" ditampilkan. \"Giselle\" pun menjadi judul terlarang dalam Tokyo Grand Ballet.\r\n\r\nLima belas tahun kemudian, sebagai perayaan ulang tahun Tokyo Grand Ballet, \"Giselle\"diputuskan untuk ditampilkan kembali.\r\n\r\nAkan tetapi, saat mereka mulai mempersiapkan pertunjukan, arwah Mayumi mulai muncul. Berbagai kecelakaan dan kejadian nahas pun terjadi beruntun.\r\n\r\nSebenarnya mengapa arwah Mayumi kembali? Apa yang sebenarnya terjadi lima belas tahun silam?'),
(6, 1, 'Pasien', 'Naomi Midori', 'Penerbit Haru', 2024, 148, '75000.00', 'Enam anggota keluarga pemilik toko bangunan  ditemukan terbantai di rumah mereka. Penyelidikan polisi menyimpulkan bahwa mereka saling membunuh karena perebutan warisan. Namun, bagaimana jika insiden tersebut adalah hasil campur tangan orang lain?'),
(7, 8, 'Semua Ikan di Langit', 'Ziggy Zezsyazeoviennazabrizkie', 'Grasindo', 2022, 98, '105000.00', '\"Pekerjaan saya memang kedengaran membosankan—mengelilingi tempat yang itu-itu saja, diisi kaki-kaki berkeringat dan orang-orang berisik, diusik cicak-cicak kurang ajar, mendengar lagu aneh tentang tahu berbentuk bulat dan digoreng tanpa persiapan sebelumnya—tapi saya menggemarinya. Saya senang mengetahui cerita manusia dan kecoa dan tikus dan serangga yang mampir. Saya senang melihat-lihat isi tas yang terbuka, membaca buku yang dibalik-balik di kursi belakang, turut mendengarkan musik yang dinyanyikan di kepala seorang penumpang… bahkan kadang-kadang, menyaksikan aksi pencurian.\r\n\r\nTrayek saya memang hanya melewati Dipatiukur-Leuwipanjang, sebelum akhirnya bertemu Beliau, dan memulai trayek baru: mengelilingi angkasa, melintasi dimensi ruang dan waktu.\"'),
(8, 3, 'Aroma Karsa', 'Dee Lestari', 'Bentang Pustaka', 2021, 63, '125000.00', 'Jati Wesi, pria 26 tahun, tinggal di TPA Bantar Gebang selama hidupnya. Ia diasuh oleh penadah bernama Nurdin Suroso yang memperkerjakan Jati sejak kecil. Di antara berbagai pekerjaan kasar yang dilakukan Jati, ada satu profesi yang paling ia banggakan, yakni peracik parfum. Penciuman Jati yang sangat tajam memampukannya meniru segala parfum dengan akurat, bahkan lebih baik.\r\n\r\nJati bekerja di toko parfum isi ulang bernama Attarwalla. Pemilik Atarwalla, Khalil Batarfi, adalah orang yang dianggap Jati sebagai ayah sendiri.\r\n\r\nPada satu sore, Jati dan seluruh karyawan Attarwalla diciduk oleh polisi.\r\n\r\nSebuah perusahaan kosmetik besar, Kemara, mengadukan produk parfum mereka bernama Puspa Ananta yang telah dibuat tiruannya oleh Jati dan dijual di Attarwalla. Kemara menuntut Khalil dan Jati. Kemara bersedia melepaskan tuntutan dengan syarat Jati seumur hidup bekerja buat mereka. Tak tega jika Khalil dihukum, Jati setuju.\r\n\r\nKehidupan Jati berubah drastis. Pemilik Kemara, perempuan 58 tahun bernama Raras Prayagung, memperlakukan Jati dengan istimewa. Hal itu menimbulkan protes keras dari Tanaya Suma, perempuan sebaya Jati yang merupakan putri tunggal sekaligus tangan kanan Raras Prayagung. Suma menolak kehadiran Jati sejak hari pertama. Diam-diam, Jati mengamati bahwa Suma memiliki kemampuan penciuman serupa dengan dirinya.\r\n\r\nObsesi Raras mencari tanaman mitos bernama Puspa Karsa, yang konon hanya bisa diidentifikasi melalui aroma, akhirnya mengantarkan Jati ke sebuah ekspedisi yang penuh tantangan. Semakin jauh Jati terlibat, semakin banyak misteri yang ia temukan, tentang dirinya sendiri dan masa lalu yang tak pernah ia tahu.'),
(9, 9, 'Di Tanah Lada', 'Ziggy Zezsyazeoviennazabrizkie', 'Gramedia', 2015, 165, '80500.00', 'Namanya Salva. Panggilannya Ava. Namun papanya memanggil dia Saliva atau ludah karena menganggapnya tidak berguna. Ava sekeluarga pindah ke Rusun Nero setelah Kakek Kia meninggal. Kakek Kia, ayahnya Papa, pernah memberi Ava kamus sebagai hadiah ulang tahun yang ketiga. Sejak itu Ava menjadi anak yang pintar berbahasa Indonesia. Sayangnya, kebanyakan orang dewasa lebih menganggap penting anak yang pintar berbahasa Inggris. Setelah pindah ke Rusun Nero, Ava bertemu dengan anak laki-laki bernama P. Iya, namanya hanya terdiri dari satu huruf P. Dari pertemuan itulah, petualangan Ava dan P bermula hingga sampai pada akhir yang mengejutkan.'),
(12, 11, 'Jaringan Komputer', 'Thomas Alfa', 'Gramedia', 2012, 95, '45000.00', 'Lorem Ipsum do9lor sit amet');

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE `chat` (
  `id_chat` int(11) NOT NULL,
  `pengirim_id` int(11) NOT NULL,
  `penerima_id` int(11) NOT NULL,
  `pesan` text NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id_chat`, `pengirim_id`, `penerima_id`, `pesan`, `waktu`) VALUES
(1, 2, 1, 'Halo kak, buku Bumi Manusianya masih ada?', '2025-10-20 04:02:52'),
(2, 1, 2, 'Masih kakk', '2025-10-20 05:32:44'),
(3, 3, 1, 'Tes', '2025-10-20 09:07:12');

-- --------------------------------------------------------

--
-- Table structure for table `detail_pesanan`
--

CREATE TABLE `detail_pesanan` (
  `id_detail` int(11) NOT NULL,
  `id_pesanan` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `harga` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `detail_pesanan`
--

INSERT INTO `detail_pesanan` (`id_detail`, `id_pesanan`, `id_buku`, `judul`, `jumlah`, `harga`) VALUES
(1, 4, 1, 'Binatang dalam Gelap', 1, 47000),
(2, 5, 2, 'Malam-Malam Putih', 1, 64000),
(3, 5, 8, 'Aroma Karsa', 1, 125000),
(4, 6, 12, 'Jaringan Komputer', 5, 45000),
(5, 7, 1, 'Binatang dalam Gelap', 1, 47000);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'Thriller'),
(2, 'Komedi'),
(3, 'Roman'),
(4, 'Horor'),
(5, 'Klasik'),
(6, 'Petualangan'),
(7, 'Misteri'),
(8, 'Fantasi'),
(9, 'Literatur Anak'),
(10, 'Fiksi Sejarah'),
(11, 'Komputer');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id_pesanan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL DEFAULT 0,
  `total_harga` int(11) NOT NULL DEFAULT 0,
  `id_user` int(11) NOT NULL,
  `alamat` text NOT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id_pesanan`, `tanggal`, `status`, `harga`, `total_harga`, `id_user`, `alamat`, `metode_pembayaran`, `bukti_pembayaran`) VALUES
(1, '2025-10-20', 'Dibatalkan', 0, 189000, 2, 'Ds. Kendalserut', 'Transfer Bank', 'bukti_1760933084.png'),
(2, '2025-10-20', 'Dibatalkan', 0, 0, 2, '', '', NULL),
(3, '2025-10-20', 'Dibatalkan', 0, 0, 2, '', '', NULL),
(4, '2025-10-20', 'Diproses', 0, 47000, 2, 'Ds. Kendalserut', 'Transfer Bank', 'bukti_1760934108.jpeg'),
(5, '2025-10-20', 'Selesai', 0, 189000, 2, 'Ds. Kendalserut', 'Transfer Bank', 'bukti_1760934152.jpeg'),
(6, '2025-10-20', 'Menunggu Konfirmasi', 0, 225000, 3, 'Desa Kendalserut', 'Transfer Bank', 'bukti_1760951206.jpeg'),
(7, '2025-10-20', 'Menunggu Konfirmasi', 0, 47000, 2, 'P', 'Transfer Bank', 'bukti_1760956263.png');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(250) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `username` varchar(25) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `nama`, `email`, `password`, `username`, `role`) VALUES
(1, 'Admin Bookstore', 'bookstore@gmail.com', '$2y$10$k7lfC/P.KShKFfGpTLAvIuAwCzA/XB2WQ9EkYbtMVuUxQVEIp5Dim', 'admin', 'admin'),
(2, 'Nadine', 'nadinot07@gmail.com', '$2y$10$x76n3U6k7uavhxM3YzFzTOdGgSac2WyM5MrnQTxbY/bipFDrdNseq', 'nadine07', 'user'),
(3, 'Wahidin', 'wahidin@gmail.com', '$2y$10$gp4yEmvXD8P0Ey8i4cCIuuRYyirK3TT0Bp9QrDCvM388ChVp4UTl.', 'wahidin01', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `chat`
--
ALTER TABLE `chat`
  ADD PRIMARY KEY (`id_chat`),
  ADD KEY `pengirim_id` (`pengirim_id`),
  ADD KEY `penerima_id` (`penerima_id`);

--
-- Indexes for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_pesanan` (`id_pesanan`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_buku` (`id_buku`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id_pesanan`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `chat`
--
ALTER TABLE `chat`
  MODIFY `id_chat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id_pesanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `buku`
--
ALTER TABLE `buku`
  ADD CONSTRAINT `buku_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Constraints for table `chat`
--
ALTER TABLE `chat`
  ADD CONSTRAINT `chat_ibfk_1` FOREIGN KEY (`pengirim_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `chat_ibfk_2` FOREIGN KEY (`penerima_id`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `detail_pesanan`
--
ALTER TABLE `detail_pesanan`
  ADD CONSTRAINT `detail_pesanan_ibfk_1` FOREIGN KEY (`id_pesanan`) REFERENCES `pesanan` (`id_pesanan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `detail_pesanan_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id_buku`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
