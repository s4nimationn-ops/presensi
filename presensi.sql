-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 18 Sep 2025 pada 05.33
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
-- Database: `presensi`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `presensi`
--

CREATE TABLE `presensi` (
  `id` int(11) NOT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `qr_code` varchar(50) DEFAULT NULL,
  `status_hadir` tinyint(1) DEFAULT 0,
  `waktu_presensi` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `presensi`
--

INSERT INTO `presensi` (`id`, `nim`, `nama`, `qr_code`, `status_hadir`, `waktu_presensi`) VALUES
(1, '185410076', 'Adhimi Magfur', '2184DFEC', 0, NULL),
(2, '185410012', 'Agil Budi Prasetyo', '6C984088', 0, NULL),
(3, '185610067', 'Agnes Angela Soares', 'F1BB149B', 0, NULL),
(4, '245611027', 'Agung Adi Saputra', '5A093884', 0, NULL),
(5, '195410159', 'Ahmad Chatami Al-Milany', '8CCBA5D6', 0, NULL),
(6, '195410055', 'Ahmad Maulana Alfa Hakim', '71FE64D0', 0, NULL),
(7, '215410006', 'Ahmad Riky Dzulfikar', '1555CF96', 0, NULL),
(8, '203310013', 'Ahmad Royyan', '0B89F51C', 0, NULL),
(9, '223210013', 'Aisah Amreta Sari', '2F67295E', 0, NULL),
(10, '223110007', 'Aji Seto Prahara', '2D6512B2', 0, NULL),
(11, '245411099', 'Akhmad Dzaky Arrafii Asyam', '0C9377E4', 0, NULL),
(12, '185410052', 'Alfajri Bakade', 'F733C190', 0, NULL),
(13, '215410033', 'Aliif Putra Pandora', '43A2EC7F', 0, NULL),
(14, '223210014', 'Amanda Lulu Khumairoh', 'B83F3EBE', 0, NULL),
(15, '235611033', 'Amarullah Ahmad', '0DACE0F0', 0, NULL),
(16, '223210001', 'Amelia Andra Widiyanti', '5ADF9896', 0, NULL),
(17, '185410074', 'Amran Wahyudi', 'B0E63360', 0, NULL),
(18, '222008008815', 'An Yunas', '9D3F00CD', 0, NULL),
(19, '185611005', 'Andref Giga Kurniawan', '9CCF0FA3', 0, NULL),
(20, '185410030', 'Angga Wahyu Kurniawan', '844F56F5', 0, NULL),
(21, '215610005', 'Anik Oktavia Utami', '8DC88750', 0, NULL),
(22, '205410026', 'Aprianto A.Puangolo', '939CC78B', 0, NULL),
(24, '205410047', 'Ardi Kusuma Febrianta', '6F7B4021', 0, NULL),
(25, '223210010', 'Arinda Nur`aini', '9F50F945', 0, NULL),
(26, '195410156', 'Bernard William Handreano Prayitna', 'DA9CA242', 0, NULL),
(27, '215610048', 'Bintang Nasution', '2FD2C136', 0, NULL),
(28, '223210002', 'Caecilia Jovinta Larasati', '764C75E8', 0, NULL),
(29, '215610049', 'Chairul Nur`insan', '4D438AA2', 0, NULL),
(30, '215410050', 'Chairul Ihsan', '0095F30D', 0, NULL),
(31, '215410018', 'Christiano Imanuel Silooy', 'E887AC53', 0, NULL),
(32, '215410056', 'Defril Baharudin Azis', '7B521605', 0, NULL),
(33, '223210003', 'Della Mamdu Azzahra', '5C758D05', 0, NULL),
(34, '185410164', 'Deni Yohanes Chrisostomus Darot', '6F115333', 0, NULL),
(35, '223210015', 'Dita Ayu Wulandari', '06EC234C', 0, NULL),
(36, '223110003', 'Dita Fajarsari', 'FDA290D3', 0, NULL),
(37, '195410113', 'Dita Widianti', '2FD09825', 0, NULL),
(38, '215610051', 'Dwi Hastuti', 'CDC6FBC1', 0, NULL),
(39, '195610037', 'Dwita Febrianti Langer', '1D77DDDD', 0, NULL),
(40, '215610053', 'Dzikri Fandi Setiowibowo', 'C74D6D4B', 0, NULL),
(41, '215410075', 'Eny Lely Sumarni Pardede', '93D74FD6', 0, NULL),
(42, '185410006', 'Fahmi Syahrul Yahya', 'F2720927', 0, NULL),
(43, '237110015', 'Fahmidin Said', 'AEBABBB3', 0, NULL),
(44, '195610049', 'Fandi Abdillah', 'DD4A6CDB', 0, NULL),
(45, '215610032', 'Fauzan Rafi`i Sulistyanto', 'B0FE94A3', 0, NULL),
(46, '215610088', 'Ferminus Johanes Rendy Jamlean', '683D6014', 0, NULL),
(47, '215610016', 'Fina Febriyani', '097300F1', 0, NULL),
(48, '205410119', 'Frans Bruno Lakesubun', '0E0B8C6B', 0, NULL),
(49, '225611093', 'Fukkar Al Wathoni', '2496F1D8', 0, NULL),
(50, '185410080', 'Gabriel Hendrikus T.Theedens', '7A9359B4', 0, NULL),
(51, '223110001', 'Gilang Rahma Aji Pangestu', '95160374', 0, NULL),
(52, '223210004', 'Hani Dita Pratiwi', '11BE9B00', 0, NULL),
(53, '215610054', 'Hanif Ichsan Maulana', '36AC5C3B', 0, NULL),
(54, '215410034', 'Hellen Nirmalasari', '5B92F275', 0, NULL),
(55, '185610042', 'Hena Sendy Perdana', '8DF0360D', 0, NULL),
(56, '185410038', 'Heru Dwi Pangestu', 'CEF8AC08', 0, NULL),
(57, '195410231', 'Ikhsan Sahfudin', '4E1B579E', 0, NULL),
(58, '215410070', 'Indra Adhi Saputra', '4C3E578B', 0, NULL),
(59, '215610056', 'Intan Putri Predita Sari', 'E5D6897D', 0, NULL),
(60, '223310001', 'Jacobus Sendika Fatubun', 'B6F4A59D', 0, NULL),
(61, '205410077', 'Jalu Gunilang Wibisono', 'E81A2405', 0, NULL),
(62, '195410105', 'Kevin Azaria OEY', '86C02F3D', 0, NULL),
(63, '215610010', 'Keylla Fribri Aura Nugraha', 'EB3C9559', 0, NULL),
(64, '205410129', 'Kharisma Satria Nindhita', 'E562E560', 0, NULL),
(65, '223310005', 'Khoirul Fuadi', '22B17CD1', 0, NULL),
(66, '185410040', 'Klarines Almadea', '54380100', 0, NULL),
(67, '215410023', 'Krisantus Isak Evandri Modu ', 'AFB4553A', 0, NULL),
(68, '195410182', 'Kurnia Al Hafis Bangun', 'CDA5724D', 0, NULL),
(69, '185410051', 'Larobo Firloy', '52EF150A', 0, NULL),
(70, '215610068', 'Leroy Edgar Ihsan', 'C855F49A', 0, NULL),
(71, '223210005', 'Lidya Cantika Ulin Wibowo', 'F4BA26BF', 0, NULL),
(72, '223110008', 'Lucki Trianto', 'BFFC419A', 0, NULL),
(73, '215410092', 'M. Hafiz', '09A0A262', 0, NULL),
(74, '215410140', 'Mahendra Satria Hutama', 'B3759D14', 0, NULL),
(75, '215410103', 'Maria Anita Oka Mite', 'D475509A', 0, NULL),
(76, '215410112', 'Maria Dominika Meme', '79CBB4BE', 0, NULL),
(77, '185610022', 'Marianus Yubilio Armando Pau', '0CB9D4D7', 0, NULL),
(78, '205610059', 'Maulina Dwi Susanti', '29298287', 0, NULL),
(79, '215410001', 'Micel YIzrel Selanno', 'A4548750', 0, NULL),
(80, '237110016', 'Moh. Fauzi', '089E027B', 0, NULL),
(81, '215611075', 'Monika Wahyu Dwi Ambarwati', 'EC94C30A', 0, NULL),
(82, '185410199', 'Moris Kasimirus Sarkol', 'A8A91217', 0, NULL),
(83, '185410172', 'Muansyah Alami Robbi', 'D56B22C2', 0, NULL),
(84, '195610117', 'Muhamad Dahir Essarey', 'E40CEBD8', 0, NULL),
(85, '245411070', 'Muhammad Abu Bakar Siddiq', '334D69AD', 0, NULL),
(86, '223110002', 'Muhammad Arif Rifai', 'C32BC049', 0, NULL),
(87, '205410034', 'Muhammad Bintang Fadillah Hakim', 'E487ECB2', 0, NULL),
(88, '205410163', 'Muhammad Dzriki Adi Prasojo', '11174E93', 0, NULL),
(89, '235411092', 'Muhammad Farhan Najib', '0E9B5E59', 0, NULL),
(90, '235611022', 'Muhammad Irman Raya', '87D86479', 0, NULL),
(91, '205610054', 'Muhammad Marhel Nanda Pratama', '1B0B4C30', 0, NULL),
(92, '223110004', 'Muhammad Samsul Huda', '5E6385E1', 0, NULL),
(93, '235411098', 'Muhammad Thoif Junaidi', 'C9801E0A', 0, NULL),
(94, '185410043', 'Musbihin', '42FF571C', 0, NULL),
(95, '223210006', 'Nanda Amalia Hastuti', '6B5665BF', 0, NULL),
(96, '215610061', 'Novit Saputri', '52050105', 0, NULL),
(97, '215410088', 'Nurul Khofifah', '6DECDE54', 0, NULL),
(98, '215610063', 'Oktarisa Vinarsih', '949A9E8D', 0, NULL),
(99, '185410165', 'Ori Aprianus Manu', '3541AEBF', 0, NULL),
(100, '215410080', 'Ori Genes Julio Armando Watarae', '1405D6F7', 0, NULL),
(101, '215610041', 'Petra Aldevand Hosyo', '52E8EB9C', 0, NULL),
(102, '185410147', 'Ranindya Gilang Saputra ', '56AFF378', 0, NULL),
(103, '215610006', 'Reina Ahlaq Karim Narsa Sari', 'A8DC7103', 0, NULL),
(104, '235411091', 'Retno Jamilah', 'ABBEF0C3', 0, NULL),
(105, '185410090', 'Ridwan Yusuf Bahry', '834600DB', 0, NULL),
(106, '205410164', 'Rio Aziz Ginaldi', '1040285A', 0, NULL),
(107, '223210012', 'Rista Erlina Puspita', '880A00C8', 0, NULL),
(108, '223210007', 'Rizky Cahya Ramadhan', '7DA6C8AA', 0, NULL),
(109, '225411008', 'Rizqi Adi Putra', 'F933B784', 0, NULL),
(110, '215410086', 'Ryan Wildan Edelwise', '6894B972', 0, NULL),
(111, '185610080', 'Sahudi Rohman Pangestu', '3C6429D0', 0, NULL),
(112, '237110014', 'Sandy Ananda Dwi', 'F1F4A24B', 0, NULL),
(113, '237110013', 'Sepfanner kabahing', 'EBB4319F', 0, NULL),
(114, '225411074', 'Setuaji Malik Sidik', '7EB0B346', 0, NULL),
(115, '185410114', 'Sigit Harmadi', '58A0F5E2', 0, NULL),
(116, '223310011', 'Sindhung Trianggana', '5149064D', 0, NULL),
(117, '225411113', 'Sulhaedir', '27A18EF1', 0, NULL),
(118, '215410143', 'Tegar Arif Wibowo', '9B9439BA', 0, NULL),
(119, '185410007', 'Teguh Hayatul Atni Hadi', '33C2C1AD', 0, NULL),
(120, '237110022', 'Teofilus Marpaung', '393F0504', 0, NULL),
(121, '195410109', 'Tidar', '74A955DF', 0, NULL),
(122, '205610048', 'Timotius Natha', '05EB8A9D', 0, NULL),
(123, '235410071', 'Tirza Sarwono', '62C82B22', 0, NULL),
(124, '223210016', 'Tri Wulandari', 'D9584150', 0, NULL),
(125, '237110017', 'Triyan Agung Laksono', '02D83CD2', 0, NULL),
(126, '223210009', 'Uswatun Risky Lestari', 'AE216CC8', 0, NULL),
(127, '195610096', 'Valentinus Firsta Arya Perdana', '87CAF4E6', 0, NULL),
(128, '223210011', 'Vera Rossyana Salsabilla', 'BE1748B5', 0, NULL),
(129, '185411017', 'Wahid Romdhoni', '3075786F', 0, NULL),
(131, '215410121', 'Wahyu Firmansyah', '044EC629', 0, NULL),
(132, '215610003', 'Yanuar Afif Triatmaja', '1F97E0BC', 0, NULL),
(133, '205610008', 'Yanuario Bagas Prayoga', '1D1A5CF7', 0, NULL),
(134, '185410123', 'Yoel Sarira', '7C3F2BB4', 0, NULL),
(135, '195610034', 'Yohanes Baru', '4F18383F', 0, NULL),
(136, '215410125', 'Yosepho Hulu', '5C821967', 0, NULL),
(137, '185410086', 'Yunantian Alif Azhar', 'D655F78D', 0, NULL),
(138, '235411113', 'Yunita Sari', '954A63D6', 0, NULL),
(139, '215410141', 'Zaki Nedhiansyah', '7BE8B6F6', 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `qr_code` (`qr_code`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `presensi`
--
ALTER TABLE `presensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
